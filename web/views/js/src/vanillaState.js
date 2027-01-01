// Pure Vanilla JS replacement for Alpine.js (globals, form dirty state, BulkEdit, notifications, and reactive x-* directives)

export function getGlobals() {
	return window.HestiaGlobals || {};
}

export const formState = {
	dirty: false,
	makeDirty() {
		this.dirty = true;
	},
	reset() {
		this.dirty = false;
	},
};

window.HestiaFormState = formState;

export function initFormDirtyTracking(scope = document, signal) {
	formState.reset();
	scope
		.querySelectorAll("#main-form input, #main-form select, #main-form textarea")
		.forEach((el) => {
			el.addEventListener(
				"change",
				() => {
					formState.makeDirty();
				},
				signal ? { signal } : undefined,
			);
		});
}

export function initBulkEdit(scope = document, signal) {
	scope.querySelectorAll('form[x-bind="BulkEdit"], form[data-bulk-edit]').forEach((form) => {
		if (form.dataset.bulkBound === "1") {
			return;
		}
		form.dataset.bulkBound = "1";
		form.addEventListener(
			"submit",
			(evt) => {
				evt.preventDefault();
				form.querySelectorAll("input[data-bulk-injected='1']").forEach((n) => n.remove());
				document.querySelectorAll(".js-unit-checkbox").forEach((el) => {
					if (el.checked) {
						const input = document.createElement("input");
						input.type = "hidden";
						input.name = el.name;
						input.value = el.value;
						input.dataset.bulkInjected = "1";
						form.appendChild(input);
					}
				});
				form.submit();
			},
			signal ? { signal } : undefined,
		);
	});
}

export function initNotifications() {
	const root = document.querySelector(".js-notifications");
	if (!root || root.dataset.notifBound === "1") {
		return;
	}
	root.dataset.notifBound = "1";

	const toggleBtn = root.querySelector(".js-notifications-toggle");
	const bellIcon = root.querySelector(".js-notifications-icon");
	const panel = root.querySelector(".js-notifications-panel");
	const loadingEl = root.querySelector(".js-notifications-loading");
	const emptyEl = root.querySelector(".js-notifications-empty");
	const listEl = root.querySelector(".js-notifications-list");
	const deleteAllBtn = root.querySelector(".js-notifications-delete-all");

	let initialized = false;
	let open = false;
	let notifications = [];
	const hasInitialUnread = root.dataset.hasUnread === "true";

	function getToken() {
		const el = document.querySelector("#token");
		return el ? el.getAttribute("token") || "" : "";
	}

	function syncBell() {
		const activeUnread = (!initialized && hasInitialUnread) || notifications.length > 0;
		if (bellIcon) {
			bellIcon.classList.toggle("animate__animated", activeUnread);
			bellIcon.classList.toggle("animate__swing", activeUnread);
			bellIcon.classList.toggle("icon-orange", activeUnread);
		}
		if (toggleBtn) {
			toggleBtn.classList.toggle("active", open);
		}
		if (panel) {
			panel.hidden = !open;
		}
	}

	function renderList() {
		if (loadingEl) {
			loadingEl.hidden = initialized;
		}
		if (emptyEl) {
			emptyEl.hidden = !initialized || notifications.length > 0;
		}
		if (listEl) {
			listEl.hidden = !initialized || notifications.length === 0;
			listEl.textContent = "";

			notifications.forEach((n) => {
				const li = document.createElement("li");
				li.id = `notification-${n.ID}`;
				li.className = `top-bar-notification-item${n.ACK ? " unseen" : ""}`;

				const inner = document.createElement("div");
				inner.className = "top-bar-notification-inner";

				const header = document.createElement("div");
				header.className = "top-bar-notification-header";

				const title = document.createElement("p");
				title.className = "top-bar-notification-title";
				title.textContent = n.TOPIC || "";

				const delBtn = document.createElement("button");
				delBtn.type = "button";
				delBtn.className = "top-bar-notification-delete";
				delBtn.title = "Borrar notificación";
				delBtn.innerHTML = '<i class="bi bi-x-lg"></i><span class="u-hidden-visually">Borrar notificación</span>';
				delBtn.addEventListener("click", () => {
					li.style.opacity = "0";
					setTimeout(() => removeNotification(n.ID), 200);
				});

				header.appendChild(title);
				header.appendChild(delBtn);

				const content = document.createElement("div");
				content.className = "top-bar-notification-content";
				content.innerHTML = n.NOTICE || "";

				const tsWrap = document.createElement("p");
				tsWrap.className = "top-bar-notification-timestamp";
				const timeEl = document.createElement("time");
				if (n.TIMESTAMP_ISO) timeEl.setAttribute("datetime", String(n.TIMESTAMP_ISO));
				if (n.TIMESTAMP_TITLE) timeEl.setAttribute("title", String(n.TIMESTAMP_TITLE));
				timeEl.textContent = n.TIMESTAMP_TEXT || "";
				tsWrap.appendChild(timeEl);

				inner.appendChild(header);
				inner.appendChild(content);
				inner.appendChild(tsWrap);
				li.appendChild(inner);
				listEl.appendChild(li);
			});
		}
		if (deleteAllBtn) {
			deleteAllBtn.hidden = !initialized || notifications.length <= 2;
		}
		syncBell();
	}

	async function fetchNotifications() {
		try {
			const res = await fetch(`/list/notifications/?ajax=1&token=${encodeURIComponent(getToken())}`, {
				credentials: "same-origin",
			});
			initialized = true;
			if (res.ok) {
				const data = await res.json();
				notifications = data && typeof data === "object" ? Object.values(data) : [];
			}
		} catch (_) {
			initialized = true;
			notifications = [];
		}
		renderList();
	}

	async function removeNotification(id) {
		try {
			await fetch(`/delete/notification/?delete=1&notification_id=${encodeURIComponent(id)}&token=${encodeURIComponent(getToken())}`, {
				credentials: "same-origin",
			});
		} catch (_) {}
		notifications = notifications.filter((n) => String(n.ID) !== String(id));
		if (notifications.length === 0) {
			open = false;
		}
		renderList();
	}

	async function removeAllNotifications() {
		try {
			await fetch(`/delete/notification/?delete=1&token=${encodeURIComponent(getToken())}`, {
				credentials: "same-origin",
			});
		} catch (_) {}
		notifications = [];
		open = false;
		renderList();
	}

	if (toggleBtn) {
		toggleBtn.addEventListener("click", (evt) => {
			evt.stopPropagation();
			open = !open;
			renderList();
			if (open && !initialized) {
				fetchNotifications();
			}
		});
	}

	if (deleteAllBtn) {
		deleteAllBtn.addEventListener("click", removeAllNotifications);
	}

	document.addEventListener("click", (evt) => {
		if (open && !root.contains(evt.target)) {
			open = false;
			syncBell();
		}
	});

	syncBell();
}

// Lightweight Vanilla JS evaluator for legacy x-data / x-show / x-model / x-on / x-bind / x-text directives
function evalExpr(expr, state, extra = {}) {
	try {
		const keys = Object.keys(state);
		const extraKeys = Object.keys(extra);
		const fn = new Function(...keys, ...extraKeys, `return (${expr});`);
		return fn(...keys.map((k) => state[k]), ...extraKeys.map((k) => extra[k]));
	} catch (_) {
		return undefined;
	}
}

function execStmt(stmt, state, extra = {}) {
	try {
		const keys = Object.keys(state);
		const extraKeys = Object.keys(extra);
		const fn = new Function(
			"__state",
			...extraKeys,
			`with (__state) { ${stmt}; }`,
		);
		fn(state, ...extraKeys.map((k) => extra[k]));
	} catch (_) {}
}

function parseInitialState(raw) {
	const trimmed = (raw || "").trim();
	if (!trimmed) {
		return {};
	}
	try {
		const fn = new Function(`return (${trimmed});`);
		const result = fn();
		return result && typeof result === "object" ? result : {};
	} catch (_) {
		return {};
	}
}

export function initReactiveComponents(scope = document, signal) {
	const roots = [];
	if (scope instanceof Element && scope.hasAttribute("x-data")) {
		roots.push(scope);
	}
	scope.querySelectorAll("[x-data]").forEach((el) => roots.push(el));

	roots.forEach((rootEl) => {
		const rawData = (rootEl.getAttribute("x-data") || "").trim();
		if (rawData === "" || rootEl.dataset.vanillaBound === "1") {
			return;
		}
		rootEl.dataset.vanillaBound = "1";

		const state = parseInitialState(rawData);

		// Collect direct scope elements (skip elements belonging to nested x-data roots)
		const elements = [rootEl];
		rootEl.querySelectorAll("*").forEach((el) => {
			const closestData = el.closest("[x-data]");
			if (closestData === rootEl) {
				elements.push(el);
			}
		});

		const render = () => {
			elements.forEach((el) => {
				if (el.hasAttribute("x-cloak")) {
					el.removeAttribute("x-cloak");
				}

				if (el.hasAttribute("x-show")) {
					const visible = Boolean(evalExpr(el.getAttribute("x-show"), state));
					el.style.display = visible ? "" : "none";
				}

				if (el.hasAttribute("x-text")) {
					const val = evalExpr(el.getAttribute("x-text"), state);
					el.textContent = val === undefined || val === null ? "" : String(val);
				}

				const bindClassAttr = el.getAttribute("x-bind:class") || el.getAttribute(":class");
				if (bindClassAttr) {
					const evaluated = evalExpr(bindClassAttr, state);
					if (typeof evaluated === "string") {
						const tokens = evaluated.split(/\s+/).filter(Boolean);
						tokens.forEach((cls) => el.classList.add(cls));
					} else if (evaluated && typeof evaluated === "object") {
						Object.entries(evaluated).forEach(([clsList, active]) => {
							clsList
								.split(/\s+/)
								.filter(Boolean)
								.forEach((cls) => el.classList.toggle(cls, Boolean(active)));
						});
					} else if (!evaluated && el.dataset.prevBindClass) {
						el.dataset.prevBindClass
							.split(/\s+/)
							.filter(Boolean)
							.forEach((cls) => el.classList.remove(cls));
					}
					if (typeof evaluated === "string") {
						el.dataset.prevBindClass = evaluated;
					}
				}

				if (el.hasAttribute("x-model")) {
					const prop = el.getAttribute("x-model").trim();
					if (el.type === "checkbox") {
						el.checked = Boolean(state[prop]);
					} else if (el.type === "radio") {
						el.checked = String(state[prop]) === String(el.value);
					} else if (document.activeElement !== el && state[prop] !== undefined) {
						el.value = String(state[prop]);
					}
				}
			});
		};

		const listenerOpts = signal ? { signal } : undefined;

		elements.forEach((el) => {
			if (el.hasAttribute("x-model")) {
				const prop = el.getAttribute("x-model").trim();
				const evtName = el.type === "checkbox" || el.type === "radio" || el.tagName === "SELECT" ? "change" : "input";
				el.addEventListener(
					evtName,
					() => {
						if (el.type === "checkbox") {
							state[prop] = el.checked;
						} else if (el.type === "radio") {
							if (el.checked) state[prop] = el.value;
						} else {
							state[prop] = el.value;
						}
						render();
					},
					listenerOpts,
				);
			}

			const clickExpr = el.getAttribute("x-on:click") || el.getAttribute("@click");
			if (clickExpr) {
				el.addEventListener(
					"click",
					(evt) => {
						execStmt(clickExpr, state, { $event: evt, $el: el });
						render();
					},
					listenerOpts,
				);
			}

			const outsideExpr = el.getAttribute("x-on:click.outside") || el.getAttribute("@click.outside");
			if (outsideExpr) {
				document.addEventListener(
					"click",
					(evt) => {
						if (!rootEl.contains(evt.target)) {
							execStmt(outsideExpr, state, { $event: evt, $el: el });
							render();
						}
					},
					listenerOpts,
				);
			}
		});

		render();
	});
}
