// Pure Vanilla JS PJAX navigation engine (PushState + fetch + DOMParser + AbortController)

const EXCLUDED_PATH_PREFIXES = [
	"/login",
	"/logout",
	"/reset",
	"/download/",
	"/fm",
	"/list/terminal",
	"/edit/git",
	"/list/github",
	"/api/",
];

function isExcludedUrl(urlObj) {
	if (urlObj.origin !== window.location.origin) {
		return true;
	}
	const path = urlObj.pathname;
	if (EXCLUDED_PATH_PREFIXES.some((prefix) => path === prefix || path.startsWith(prefix))) {
		return true;
	}
	const qs = urlObj.searchParams;
	if (qs.has("loginas") || qs.has("logout") || qs.has("action")) {
		return true;
	}
	return false;
}

function shouldInterceptLink(link, event) {
	if (!link || event.defaultPrevented) {
		return false;
	}
	if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
		return false;
	}
	if (link.hasAttribute("download") || link.hasAttribute("data-no-pjax")) {
		return false;
	}
	if (link.target && link.target !== "" && link.target !== "_self") {
		return false;
	}
	if (link.classList.contains("js-confirm-action")) {
		return false;
	}
	const href = link.getAttribute("href");
	if (!href || href.startsWith("#") || href.startsWith("javascript:") || href.startsWith("mailto:")) {
		return false;
	}
	let urlObj;
	try {
		urlObj = new URL(link.href, window.location.origin);
	} catch (_) {
		return false;
	}
	if (urlObj.pathname === window.location.pathname && urlObj.search === window.location.search && urlObj.hash) {
		return false;
	}
	return !isExcludedUrl(urlObj);
}

function ensureProgressBar() {
	let bar = document.querySelector(".js-pjax-progress");
	if (!bar) {
		bar = document.createElement("div");
		bar.className = "pjax-progress-bar js-pjax-progress";
		document.body.appendChild(bar);
	}
	return bar;
}

function syncGlobalsFromDoc(doc) {
	const globalsScript = doc.querySelector("script#hestia-globals-json");
	if (globalsScript && globalsScript.textContent) {
		try {
			const parsed = JSON.parse(globalsScript.textContent);
			if (parsed && typeof parsed === "object") {
				window.HestiaGlobals = parsed;
			}
		} catch (_) {}
	}
}

export default function initPjax(onAfterSwap) {
	if (window.__hestiaPjaxInitialized) {
		return;
	}
	window.__hestiaPjaxInitialized = true;

	const mainSelector = "main.app-content";
	if (!document.querySelector(mainSelector)) {
		return;
	}

	let activeController = null;
	const progressBar = ensureProgressBar();
	let progressTimer = null;

	function startProgress() {
		clearTimeout(progressTimer);
		progressBar.classList.remove("is-done");
		progressBar.classList.add("is-loading");
	}

	function finishProgress() {
		progressBar.classList.remove("is-loading");
		progressBar.classList.add("is-done");
		progressTimer = setTimeout(() => {
			progressBar.classList.remove("is-done");
		}, 260);
	}

	async function navigate(url, { push = true, scrollY = 0 } = {}) {
		if (activeController) {
			activeController.abort();
		}
		activeController = new AbortController();
		startProgress();

		try {
			const response = await fetch(url, {
				method: "GET",
				credentials: "same-origin",
				headers: {
					"X-PJAX": "true",
					"X-Requested-With": "XMLHttpRequest",
				},
				signal: activeController.signal,
			});

			const finalUrl = response.url || url;
			let finalUrlObj;
			try {
				finalUrlObj = new URL(finalUrl, window.location.origin);
			} catch (_) {
				window.location.href = finalUrl;
				return;
			}

			const contentType = response.headers.get("content-type") || "";
			if (!response.ok || !contentType.includes("text/html") || isExcludedUrl(finalUrlObj)) {
				window.location.href = finalUrl;
				return;
			}

			const html = await response.text();
			const parser = new DOMParser();
			const nextDoc = parser.parseFromString(html, "text/html");
			const nextMain = nextDoc.querySelector(mainSelector);
			const currentMain = document.querySelector(mainSelector);

			if (!nextMain || !currentMain) {
				window.location.href = finalUrl;
				return;
			}

			// Notify active page modules to clean up sockets, intervals, charts, etc.
			document.dispatchEvent(new CustomEvent("pjax:before-swap", { detail: { url: finalUrl } }));

			// Swap main content
			currentMain.innerHTML = nextMain.innerHTML;

			// Sync document title and body classes
			if (nextDoc.title) {
				document.title = nextDoc.title;
			}
			if (nextDoc.body && nextDoc.body.className) {
				document.body.className = nextDoc.body.className;
			}

			// Sync CSRF token element
			const nextToken = nextDoc.querySelector("#token");
			const currentToken = document.querySelector("#token");
			if (nextToken && currentToken) {
				currentToken.setAttribute("token", nextToken.getAttribute("token") || "");
			}

			// Sync main menu active state and counters
			const nextMenu = nextDoc.querySelector(".main-menu-list");
			const currentMenu = document.querySelector(".main-menu-list");
			if (nextMenu && currentMenu) {
				currentMenu.innerHTML = nextMenu.innerHTML;
			}

			const nextUsage = nextDoc.querySelector(".top-bar-usage");
			const currentUsage = document.querySelector(".top-bar-usage");
			if (nextUsage && currentUsage) {
				currentUsage.innerHTML = nextUsage.innerHTML;
			}

			// Sync globals (USER_PREFIX, ERROR_MESSAGE, etc.)
			syncGlobalsFromDoc(nextDoc);

			// Update history
			if (push) {
				const currentState = history.state || {};
				history.replaceState({ ...currentState, pjax: true, scrollY: window.scrollY }, "", window.location.href);
				history.pushState({ pjax: true, scrollY: 0 }, "", finalUrl);
			}

			// Re-initialize page scripts and listeners on the new <main>
			if (typeof onAfterSwap === "function") {
				onAfterSwap(currentMain);
			}

			document.dispatchEvent(new CustomEvent("pjax:after-swap", { detail: { url: finalUrl, container: currentMain } }));
			window.scrollTo({ top: scrollY, behavior: "auto" });
		} catch (err) {
			if (err && err.name === "AbortError") {
				return;
			}
			window.location.href = url;
		} finally {
			finishProgress();
		}
	}

	// Mark initial history state
	history.replaceState({ pjax: true, scrollY: window.scrollY }, "", window.location.href);

	// Delegated link click interception
	document.addEventListener("click", (event) => {
		const link = event.target instanceof Element ? event.target.closest("a[href]") : null;
		if (!shouldInterceptLink(link, event)) {
			return;
		}
		event.preventDefault();
		navigate(link.href, { push: true, scrollY: 0 });
	});

	// Browser Back / Forward navigation
	window.addEventListener("popstate", (event) => {
		const scrollY = event.state && typeof event.state.scrollY === "number" ? event.state.scrollY : 0;
		navigate(window.location.href, { push: false, scrollY });
	});

	window.HestiaPjax = { navigate };
}
