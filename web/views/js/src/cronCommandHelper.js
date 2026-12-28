// Interactive command builder and file picker for Cron Job add/edit forms
export default function handleCronCommandHelper() {
	const root = document.querySelector(".js-cron-command-helper");
	if (!root) {
		return;
	}

	const cmdInput = document.querySelector("#v_cmd");
	const toggleBuilderBtn = root.querySelector(".js-cron-toggle-builder");
	const builderPanel = root.querySelector(".js-cron-builder-panel");
	const typeSelect = root.querySelector(".js-cron-cmd-type");
	const phpGroup = root.querySelector(".js-cron-php-group");
	const phpSelect = root.querySelector(".js-cron-php-bin");
	const domainSelect = root.querySelector(".js-cron-domain");
	const targetLabel = root.querySelector(".js-cron-target-label");
	const targetInput = root.querySelector(".js-cron-target");
	const builderBrowseBtn = root.querySelector(".js-cron-builder-browse");
	const silenceCheckbox = root.querySelector(".js-cron-silence");
	const previewEl = root.querySelector(".js-cron-preview");
	const applyBtn = root.querySelector(".js-cron-apply-command");
	const openPickerButtons = root.querySelectorAll(".js-cron-open-picker");

	const dialog = root.querySelector(".js-cron-file-picker");
	const closeButtons = root.querySelectorAll(".js-cron-picker-close");
	const shortcutButtons = root.querySelectorAll(".js-cron-picker-shortcut");
	const upButton = root.querySelector(".js-cron-picker-up");
	const breadcrumbsEl = root.querySelector(".js-cron-picker-breadcrumbs");
	const filterInput = root.querySelector(".js-cron-picker-filter");
	const statusEl = root.querySelector(".js-cron-picker-status");
	const listEl = root.querySelector(".js-cron-picker-list");

	const homePath = root.dataset.home || "";
	const targetUser = root.dataset.user || "";
	const apiUrl = root.dataset.apiUrl || "/api/cron/files";

	let currentPath = homePath;
	let parentPath = "";
	let currentItems = [];
	let activeFetchController = null;

	function quoteArgIfNeeded(value) {
		const trimmed = value.trim();
		if (!trimmed) {
			return "";
		}
		if (/[\s"'$`\\;&|<>()!*?[\]{}]/.test(trimmed)) {
			return `"${trimmed.replace(/(["\\$`])/g, "\\$1")}"`;
		}
		return trimmed;
	}

	function highlightInput(input) {
		if (!input) {
			return;
		}
		input.classList.add("highlighted");
		input.addEventListener(
			"transitionend",
			() => {
				input.classList.remove("highlighted");
			},
			{ once: true },
		);
	}

	function isUrlType(type) {
		return type === "curl" || type === "wget";
	}

	function usesPhp(type) {
		return type === "php" || type === "wordpress" || type === "laravel";
	}

	function buildCommandString() {
		const type = typeSelect ? typeSelect.value : "php";
		const phpBin = phpSelect ? phpSelect.value : "/usr/bin/php";
		const rawTarget = targetInput ? targetInput.value.trim() : "";
		const silence = silenceCheckbox ? silenceCheckbox.checked : false;

		if (!rawTarget) {
			return "";
		}

		let cmd = "";
		const safeTarget = quoteArgIfNeeded(rawTarget);

		switch (type) {
			case "php":
				cmd = `${phpBin} ${safeTarget}`;
				break;
			case "bash":
				cmd = `/bin/bash ${safeTarget}`;
				break;
			case "node":
				cmd = `node ${safeTarget}`;
				break;
			case "python":
				cmd = `python3 ${safeTarget}`;
				break;
			case "curl":
				cmd = `curl -s ${safeTarget}`;
				break;
			case "wget":
				cmd = `wget -q -O - ${safeTarget}`;
				break;
			case "wordpress":
				cmd = `${phpBin} ${safeTarget}`;
				break;
			case "laravel":
				cmd = `${phpBin} ${safeTarget} schedule:run`;
				break;
			default:
				cmd = safeTarget;
				break;
		}

		if (silence && cmd) {
			cmd = `${cmd} > /dev/null 2>&1`;
		}

		return cmd;
	}

	function updateBuilderUI() {
		if (!typeSelect) {
			return;
		}
		const type = typeSelect.value;
		const urlMode = isUrlType(type);

		if (phpGroup) {
			phpGroup.hidden = !usesPhp(type);
		}
		if (targetLabel) {
			targetLabel.textContent = urlMode ? "URL a ejecutar" : "Archivo o ruta";
		}
		if (targetInput) {
			if (urlMode) {
				targetInput.placeholder = "https://ejemplo.com/cron.php";
			} else if (type === "wordpress") {
				targetInput.placeholder = `${homePath}/web/ejemplo.com/public_html/wp-cron.php`;
			} else if (type === "laravel") {
				targetInput.placeholder = `${homePath}/web/ejemplo.com/public_html/artisan`;
			} else if (type === "bash") {
				targetInput.placeholder = `${homePath}/scripts/tarea.sh`;
			} else {
				targetInput.placeholder = `${homePath}/web/ejemplo.com/public_html/cron.php`;
			}
		}
		if (builderBrowseBtn) {
			builderBrowseBtn.hidden = urlMode;
		}

		updatePreview();
	}

	function updatePreview() {
		if (!previewEl) {
			return;
		}
		const cmd = buildCommandString();
		previewEl.textContent = cmd || "Selecciona un tipo y un archivo o URL";
	}

	function applyDomainPreset() {
		if (!domainSelect || !targetInput || !typeSelect) {
			return;
		}
		const domain = domainSelect.value;
		if (!domain) {
			return;
		}

		const type = typeSelect.value;
		const pubHtml = `${homePath}/web/${domain}/public_html`;

		if (type === "curl" || type === "wget") {
			targetInput.value = `https://${domain}/`;
		} else if (type === "wordpress") {
			targetInput.value = `${pubHtml}/wp-cron.php`;
		} else if (type === "laravel") {
			targetInput.value = `${pubHtml}/artisan`;
		} else {
			targetInput.value = `${pubHtml}/`;
		}

		updatePreview();
	}

	function applyCommandToMainInput(cmd) {
		if (!cmdInput || !cmd) {
			return;
		}
		cmdInput.value = cmd;
		highlightInput(cmdInput);
	}

	function detectTypeFromFile(item) {
		const lowerName = (item.name || "").toLowerCase();
		const ext = (item.ext || "").toLowerCase();

		if (lowerName === "artisan") {
			return "laravel";
		}
		if (lowerName === "wp-cron.php") {
			return "wordpress";
		}
		if (ext === "php") {
			return "php";
		}
		if (ext === "sh") {
			return "bash";
		}
		if (ext === "js" || ext === "mjs" || ext === "cjs") {
			return "node";
		}
		if (ext === "py") {
			return "python";
		}
		return "custom";
	}

	function formatSize(bytes) {
		if (!Number.isFinite(bytes) || bytes < 0) {
			return "";
		}
		if (bytes < 1024) {
			return `${bytes} B`;
		}
		if (bytes < 1024 * 1024) {
			return `${(bytes / 1024).toFixed(1)} KB`;
		}
		if (bytes < 1024 * 1024 * 1024) {
			return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
		}
		return `${(bytes / (1024 * 1024 * 1024)).toFixed(1)} GB`;
	}

	function getFileIconClass(item) {
		if (item.type === "dir") {
			return "bi bi-folder-fill icon-orange";
		}
		switch ((item.ext || "").toLowerCase()) {
			case "php":
				return "bi bi-filetype-php icon-purple";
			case "sh":
				return "bi bi-terminal icon-green";
			case "js":
			case "mjs":
			case "cjs":
				return "bi bi-filetype-js icon-yellow";
			case "py":
				return "bi bi-filetype-py icon-lightblue";
			default:
				return "bi bi-file-earmark-code icon-teal";
		}
	}

	function showPickerStatus(message, isError = false) {
		if (!statusEl) {
			return;
		}
		statusEl.textContent = message;
		statusEl.classList.toggle("is-error", isError);
		statusEl.hidden = false;
	}

	function hidePickerStatus() {
		if (!statusEl) {
			return;
		}
		statusEl.hidden = true;
		statusEl.textContent = "";
		statusEl.classList.remove("is-error");
	}

	function renderBreadcrumbs(path) {
		if (!breadcrumbsEl) {
			return;
		}
		breadcrumbsEl.textContent = "";

		const normalizedHome = homePath.replace(/\/+$/, "");
		const normalizedPath = (path || normalizedHome).replace(/\/+$/, "");

		const rootBtn = document.createElement("button");
		rootBtn.type = "button";
		rootBtn.className = "cron-picker-crumb";
		rootBtn.textContent = normalizedHome || "/";
		rootBtn.addEventListener("click", () => loadDirectory(normalizedHome));
		breadcrumbsEl.appendChild(rootBtn);

		if (normalizedPath.startsWith(`${normalizedHome}/`)) {
			const rel = normalizedPath.slice(normalizedHome.length + 1);
			const parts = rel.split("/").filter(Boolean);
			let acc = normalizedHome;

			parts.forEach((part, index) => {
				const sep = document.createElement("span");
				sep.className = "cron-picker-crumb-sep";
				sep.textContent = "/";
				breadcrumbsEl.appendChild(sep);

				acc = `${acc}/${part}`;
				const target = acc;
				const btn = document.createElement("button");
				btn.type = "button";
				btn.className = "cron-picker-crumb";
				if (index === parts.length - 1) {
					btn.classList.add("is-current");
				}
				btn.textContent = part;
				btn.addEventListener("click", () => loadDirectory(target));
				breadcrumbsEl.appendChild(btn);
			});
		}
	}

	function selectFileItem(item) {
		if (!item || !item.path) {
			return;
		}

		const detectedType = detectTypeFromFile(item);
		if (typeSelect) {
			if (builderPanel && !builderPanel.hidden && !isUrlType(typeSelect.value) && detectedType === "custom") {
				// Keep user's explicit interpreter choice when picking an extensionless file
			} else {
				typeSelect.value = detectedType;
			}
		}
		if (targetInput) {
			targetInput.value = item.path;
		}

		updateBuilderUI();
		const built = buildCommandString();
		applyCommandToMainInput(built);

		if (dialog && dialog.open) {
			dialog.close();
		}
	}

	function renderItems() {
		if (!listEl) {
			return;
		}
		listEl.textContent = "";

		const query = filterInput ? filterInput.value.trim().toLowerCase() : "";
		const filtered = query
			? currentItems.filter((item) => (item.name || "").toLowerCase().includes(query))
			: currentItems;

		if (filtered.length === 0) {
			showPickerStatus(query ? "No hay archivos que coincidan con el filtro." : "Esta carpeta esta vacia.");
			return;
		}

		hidePickerStatus();

		filtered.forEach((item) => {
			const row = document.createElement("button");
			row.type = "button";
			row.className = `cron-picker-item ${item.type === "dir" ? "is-dir" : "is-file"}`;
			row.setAttribute("role", "option");

			const mainCol = document.createElement("span");
			mainCol.className = "cron-picker-item-main";

			const icon = document.createElement("i");
			icon.className = getFileIconClass(item);
			mainCol.appendChild(icon);

			const nameSpan = document.createElement("span");
			nameSpan.className = "cron-picker-item-name";
			nameSpan.textContent = item.name;
			mainCol.appendChild(nameSpan);

			const metaCol = document.createElement("span");
			metaCol.className = "cron-picker-item-meta";
			metaCol.textContent = item.type === "dir" ? "Carpeta" : formatSize(item.size);

			row.appendChild(mainCol);
			row.appendChild(metaCol);

			row.addEventListener("click", () => {
				if (item.type === "dir") {
					loadDirectory(item.path);
				} else {
					selectFileItem(item);
				}
			});

			listEl.appendChild(row);
		});
	}

	async function loadDirectory(path) {
		if (!dialog) {
			return;
		}
		if (activeFetchController) {
			activeFetchController.abort();
		}
		activeFetchController = new AbortController();

		if (listEl) {
			listEl.textContent = "";
		}
		showPickerStatus("Cargando archivos...");

		const params = new URLSearchParams();
		if (path) {
			params.set("path", path);
		}
		if (targetUser) {
			params.set("user", targetUser);
		}

		try {
			const response = await fetch(`${apiUrl}?${params.toString()}`, {
				credentials: "same-origin",
				headers: { Accept: "application/json" },
				signal: activeFetchController.signal,
			});
			const data = await response.json();

			if (!response.ok || data.status !== "success") {
				currentItems = [];
				showPickerStatus(data.message || "No se pudo cargar el directorio.", true);
				return;
			}

			currentPath = data.current_path || homePath;
			parentPath = data.parent_path || "";
			currentItems = Array.isArray(data.items) ? data.items : [];

			if (upButton) {
				upButton.disabled = !parentPath;
			}
			if (filterInput) {
				filterInput.value = "";
			}

			renderBreadcrumbs(currentPath);
			renderItems();
		} catch (error) {
			if (error && error.name === "AbortError") {
				return;
			}
			currentItems = [];
			showPickerStatus("Error de conexion al listar los archivos.", true);
		}
	}

	function openPicker() {
		if (!dialog) {
			return;
		}
		let startPath = currentPath || homePath;
		if (domainSelect && domainSelect.value) {
			startPath = `${homePath}/web/${domainSelect.value}/public_html`;
		}
		if (typeof dialog.showModal === "function") {
			dialog.showModal();
		} else {
			dialog.setAttribute("open", "");
		}
		loadDirectory(startPath);
	}

	if (toggleBuilderBtn && builderPanel) {
		toggleBuilderBtn.addEventListener("click", () => {
			const willShow = builderPanel.hidden;
			builderPanel.hidden = !willShow;
			toggleBuilderBtn.setAttribute("aria-expanded", String(willShow));
			if (willShow) {
				updateBuilderUI();
			}
		});
	}

	if (typeSelect) {
		typeSelect.addEventListener("change", () => {
			updateBuilderUI();
			if (domainSelect && domainSelect.value) {
				applyDomainPreset();
			}
		});
	}

	if (phpSelect) {
		phpSelect.addEventListener("change", updatePreview);
	}

	if (domainSelect) {
		domainSelect.addEventListener("change", applyDomainPreset);
	}

	if (targetInput) {
		targetInput.addEventListener("input", updatePreview);
	}

	if (silenceCheckbox) {
		silenceCheckbox.addEventListener("change", updatePreview);
	}

	if (applyBtn) {
		applyBtn.addEventListener("click", () => {
			const cmd = buildCommandString();
			if (!cmd) {
				if (targetInput) {
					targetInput.focus();
				}
				return;
			}
			applyCommandToMainInput(cmd);
		});
	}

	openPickerButtons.forEach((btn) => {
		btn.addEventListener("click", openPicker);
	});

	closeButtons.forEach((btn) => {
		btn.addEventListener("click", () => {
			if (dialog && dialog.open) {
				dialog.close();
			}
		});
	});

	if (dialog) {
		dialog.addEventListener("click", (event) => {
			if (event.target === dialog) {
				dialog.close();
			}
		});
	}

	shortcutButtons.forEach((btn) => {
		btn.addEventListener("click", () => {
			const path = btn.dataset.path;
			if (path) {
				loadDirectory(path);
			}
		});
	});

	if (upButton) {
		upButton.addEventListener("click", () => {
			if (parentPath) {
				loadDirectory(parentPath);
			}
		});
	}

	if (filterInput) {
		filterInput.addEventListener("input", renderItems);
	}

	updateBuilderUI();
}
