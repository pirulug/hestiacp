// Interactive WebSocket manager, presets, live browser tester, and systemd log viewer
export default function handleWebSocketManager() {
	const root = document.querySelector(".js-ws-manager");
	if (!root) {
		return;
	}

	const domain = root.dataset.domain || "";
	const userParam = root.dataset.user || "";
	const token = root.dataset.token || "";

	const pathInput = root.querySelector(".js-ws-path-input");
	const pathPreview = root.querySelector(".js-ws-path-preview");
	const portInput = root.querySelector(".js-ws-port-input");
	const cmdInput = root.querySelector(".js-ws-cmd-input");
	const managedToggle = root.querySelector(".js-ws-managed-toggle");
	const managedFields = root.querySelector(".js-ws-managed-fields");
	const tokenToggle = root.querySelector(".js-ws-token-toggle");
	const tokenFields = root.querySelector(".js-ws-token-fields");
	const tokenInput = root.querySelector(".js-ws-token-input");
	const generateTokenBtn = root.querySelector(".js-ws-generate-token");
	const presetButtons = root.querySelectorAll(".js-ws-preset");
	const copyButtons = root.querySelectorAll(".js-ws-copy");
	const loadTesterButtons = root.querySelectorAll(".js-ws-load-tester");

	// Tester elements
	const testerState = root.querySelector(".js-ws-tester-state");
	const testerUrl = root.querySelector(".js-ws-tester-url");
	const testerConnectBtn = root.querySelector(".js-ws-tester-connect");
	const testerDisconnectBtn = root.querySelector(".js-ws-tester-disconnect");
	const testerMsgInput = root.querySelector(".js-ws-tester-msg");
	const testerSendBtn = root.querySelector(".js-ws-tester-send");
	const testerClearBtn = root.querySelector(".js-ws-tester-clear");
	const testerConsole = root.querySelector(".js-ws-tester-console");

	// Log modal elements
	const logModal = document.querySelector(".js-ws-log-modal");
	const logTitle = logModal ? logModal.querySelector(".js-ws-log-title") : null;
	const logOutput = logModal ? logModal.querySelector(".js-ws-log-output") : null;
	const logRefreshBtn = logModal ? logModal.querySelector(".js-ws-log-refresh") : null;
	const logCloseBtns = logModal ? logModal.querySelectorAll(".js-ws-log-close") : [];
	const openLogButtons = root.querySelectorAll(".js-ws-open-log");

	let activeSocket = null;
	let activeLogId = "";

	document.addEventListener(
		"pjax:before-swap",
		() => {
			if (activeSocket) {
				try {
					activeSocket.close(1000, "Navegacion PJAX");
				} catch (_) {}
				activeSocket = null;
			}
		},
		{ once: true },
	);

	function updatePathPreview() {
		if (!pathInput || !pathPreview) {
			return;
		}
		let val = pathInput.value.trim() || "/ws";
		if (!val.startsWith("/")) {
			val = `/${val}`;
		}
		pathPreview.textContent = val;
	}

	if (pathInput) {
		pathInput.addEventListener("input", updatePathPreview);
		updatePathPreview();
	}

	if (managedToggle && managedFields) {
		const syncManaged = () => {
			managedFields.hidden = !managedToggle.checked;
			if (cmdInput) {
				cmdInput.required = managedToggle.checked;
			}
		};
		managedToggle.addEventListener("change", syncManaged);
		syncManaged();
	}

	if (tokenToggle && tokenFields) {
		const syncToken = () => {
			tokenFields.hidden = !tokenToggle.checked;
		};
		tokenToggle.addEventListener("change", syncToken);
		syncToken();
	}

	if (generateTokenBtn && tokenInput) {
		generateTokenBtn.addEventListener("click", () => {
			const bytes = new Uint8Array(24);
			window.crypto.getRandomValues(bytes);
			tokenInput.value = Array.from(bytes, (b) => b.toString(16).padStart(2, "0")).join("");
		});
	}

	presetButtons.forEach((btn) => {
		btn.addEventListener("click", () => {
			presetButtons.forEach((b) => b.classList.remove("is-selected"));
			btn.classList.add("is-selected");
			if (pathInput && btn.dataset.path) {
				pathInput.value = btn.dataset.path;
				updatePathPreview();
			}
			if (portInput && btn.dataset.port) {
				portInput.value = btn.dataset.port;
			}
			if (cmdInput && btn.dataset.cmd) {
				cmdInput.value = btn.dataset.cmd;
			}
		});
	});

	copyButtons.forEach((btn) => {
		btn.addEventListener("click", () => {
			const text = btn.dataset.copy || "";
			if (!text) {
				return;
			}
			navigator.clipboard.writeText(text).catch(() => {});
			const icon = btn.querySelector("i");
			if (icon) {
				const prev = icon.className;
				icon.className = "bi bi-check-lg icon-green";
				setTimeout(() => {
					icon.className = prev;
				}, 1500);
			}
		});
	});

	// Live WebSocket Tester
	function appendConsole(prefix, message) {
		if (!testerConsole) {
			return;
		}
		const now = new Date();
		const ts = now.toTimeString().slice(0, 8);
		const line = `[${ts}] ${prefix}: ${message}`;
		if (testerConsole.textContent === "Listo para probar conexiones WebSocket...") {
			testerConsole.textContent = line;
		} else {
			testerConsole.textContent += `\n${line}`;
		}
		testerConsole.scrollTop = testerConsole.scrollHeight;
	}

	function setTesterConnected(connected, label, badgeClass) {
		if (testerState) {
			testerState.textContent = label;
			testerState.className = `sub-badge sub-badge-sm ${badgeClass} js-ws-tester-state`;
		}
		if (testerConnectBtn) {
			testerConnectBtn.disabled = connected;
		}
		if (testerDisconnectBtn) {
			testerDisconnectBtn.disabled = !connected;
		}
		if (testerMsgInput) {
			testerMsgInput.disabled = !connected;
		}
		if (testerSendBtn) {
			testerSendBtn.disabled = !connected;
		}
	}

	function connectTester() {
		if (!testerUrl) {
			return;
		}
		const url = testerUrl.value.trim();
		if (!url || (!url.startsWith("ws://") && !url.startsWith("wss://"))) {
			appendConsole("ERROR", "La URL debe comenzar con ws:// o wss://");
			return;
		}
		if (activeSocket) {
			activeSocket.close();
		}

		setTesterConnected(false, "Conectando...", "is-warning");
		appendConsole("INFO", `Conectando a ${url}`);

		try {
			const ws = new WebSocket(url);
			activeSocket = ws;

			ws.addEventListener("open", () => {
				setTesterConnected(true, "Conectado", "is-active");
				appendConsole("OPEN", "Conexion establecida correctamente.");
			});

			ws.addEventListener("message", (event) => {
				appendConsole("RECV", String(event.data));
			});

			ws.addEventListener("error", () => {
				appendConsole("ERROR", "Error en la conexion WebSocket (verifica que el backend este escuchando).");
			});

			ws.addEventListener("close", (event) => {
				setTesterConnected(false, "Desconectado", "is-unlimited");
				appendConsole("CLOSE", `Conexion cerrada (codigo ${event.code}).`);
				if (activeSocket === ws) {
					activeSocket = null;
				}
			});
		} catch (err) {
			setTesterConnected(false, "Error", "is-expired");
			appendConsole("ERROR", err && err.message ? err.message : "No se pudo iniciar WebSocket.");
		}
	}

	function sendTesterMessage() {
		if (!activeSocket || activeSocket.readyState !== WebSocket.OPEN || !testerMsgInput) {
			return;
		}
		const payload = testerMsgInput.value;
		if (!payload) {
			return;
		}
		activeSocket.send(payload);
		appendConsole("SEND", payload);
		testerMsgInput.value = "";
	}

	if (testerConnectBtn) {
		testerConnectBtn.addEventListener("click", connectTester);
	}

	if (testerDisconnectBtn) {
		testerDisconnectBtn.addEventListener("click", () => {
			if (activeSocket) {
				activeSocket.close(1000, "Desconectado por el usuario");
			}
		});
	}

	if (testerSendBtn) {
		testerSendBtn.addEventListener("click", sendTesterMessage);
	}

	if (testerMsgInput) {
		testerMsgInput.addEventListener("keydown", (event) => {
			if (event.key === "Enter") {
				event.preventDefault();
				sendTesterMessage();
			}
		});
	}

	if (testerClearBtn && testerConsole) {
		testerClearBtn.addEventListener("click", () => {
			testerConsole.textContent = "Listo para probar conexiones WebSocket...";
		});
	}

	loadTesterButtons.forEach((btn) => {
		btn.addEventListener("click", () => {
			const url = btn.dataset.url || "";
			if (testerUrl && url) {
				testerUrl.value = url;
				connectTester();
				testerUrl.scrollIntoView({ behavior: "smooth", block: "center" });
			}
		});
	});

	// Service logs modal
	async function fetchServiceLog(wsId) {
		if (!logOutput || !wsId) {
			return;
		}
		logOutput.textContent = "Cargando logs...";
		const params = new URLSearchParams({
			domain,
			action: "fetch_logs",
			id: wsId,
			token,
		});
		if (userParam) {
			params.set("user", userParam);
		}
		try {
			const res = await fetch(`/edit/websocket/?${params.toString()}`, {
				credentials: "same-origin",
				headers: { Accept: "application/json" },
			});
			const data = await res.json();
			if (data && data.status === "ok") {
				logOutput.textContent = data.log || "No hay registros disponibles.";
				logOutput.scrollTop = logOutput.scrollHeight;
			} else {
				logOutput.textContent = (data && data.message) || "No se pudieron cargar los logs.";
			}
		} catch (_) {
			logOutput.textContent = "Error al consultar los logs del servicio.";
		}
	}

	openLogButtons.forEach((btn) => {
		btn.addEventListener("click", () => {
			if (!logModal) {
				return;
			}
			activeLogId = btn.dataset.id || "";
			const wsPath = btn.dataset.path || "";
			if (logTitle) {
				logTitle.textContent = `Logs WebSocket (${wsPath})`;
			}
			if (typeof logModal.showModal === "function") {
				logModal.showModal();
			} else {
				logModal.setAttribute("open", "");
			}
			fetchServiceLog(activeLogId);
		});
	});

	if (logRefreshBtn) {
		logRefreshBtn.addEventListener("click", () => {
			if (activeLogId) {
				fetchServiceLog(activeLogId);
			}
		});
	}

	logCloseBtns.forEach((btn) => {
		btn.addEventListener("click", () => {
			if (logModal && logModal.open) {
				logModal.close();
			}
		});
	});

	if (logModal) {
		logModal.addEventListener("click", (event) => {
			if (event.target === logModal) {
				logModal.close();
			}
		});
	}

	// Edit endpoint modal
	const editModal = document.querySelector(".js-ws-edit-modal");
	if (editModal) {
		const openEditBtns = root.querySelectorAll(".js-ws-open-edit");
		const closeEditBtns = editModal.querySelectorAll(".js-ws-edit-close");
		const editId = editModal.querySelector(".js-ws-edit-id");
		const editPath = editModal.querySelector(".js-ws-edit-path");
		const editPort = editModal.querySelector(".js-ws-edit-port");
		const editTpath = editModal.querySelector(".js-ws-edit-tpath");
		const editTimeout = editModal.querySelector(".js-ws-edit-timeout");
		const editTokenToggle = editModal.querySelector(".js-ws-edit-token-toggle");
		const editTokenFields = editModal.querySelector(".js-ws-edit-token-fields");
		const editToken = editModal.querySelector(".js-ws-edit-token");
		const editGenToken = editModal.querySelector(".js-ws-edit-gen-token");
		const editOrigins = editModal.querySelector(".js-ws-edit-origins");
		const editIps = editModal.querySelector(".js-ws-edit-ips");
		const editMaxConns = editModal.querySelector(".js-ws-edit-maxconns");
		const editManagedToggle = editModal.querySelector(".js-ws-edit-managed-toggle");
		const editManagedFields = editModal.querySelector(".js-ws-edit-managed-fields");
		const editWorkdir = editModal.querySelector(".js-ws-edit-workdir");
		const editCmd = editModal.querySelector(".js-ws-edit-cmd");

		const syncEditToken = () => {
			if (editTokenFields && editTokenToggle) {
				editTokenFields.hidden = !editTokenToggle.checked;
			}
		};

		const syncEditManaged = () => {
			if (editManagedFields && editManagedToggle) {
				editManagedFields.hidden = !editManagedToggle.checked;
				if (editCmd) {
					editCmd.required = editManagedToggle.checked;
				}
			}
		};

		if (editTokenToggle) {
			editTokenToggle.addEventListener("change", syncEditToken);
		}
		if (editManagedToggle) {
			editManagedToggle.addEventListener("change", syncEditManaged);
		}
		if (editGenToken && editToken) {
			editGenToken.addEventListener("click", () => {
				const bytes = new Uint8Array(24);
				window.crypto.getRandomValues(bytes);
				editToken.value = Array.from(bytes, (b) => b.toString(16).padStart(2, "0")).join("");
			});
		}

		openEditBtns.forEach((btn) => {
			btn.addEventListener("click", () => {
				const d = btn.dataset;
				if (editId) editId.value = d.id || "";
				if (editPath) editPath.value = d.path || "/ws";
				if (editPort) editPort.value = d.port || "8080";
				if (editTpath) editTpath.value = d.tpath || "";
				if (editTimeout) editTimeout.value = d.timeout || "86400";
				if (editOrigins) editOrigins.value = d.origins || "";
				if (editIps) editIps.value = d.ips || "";
				if (editMaxConns) editMaxConns.value = d.maxconns || "0";

				const hasToken = Boolean(d.token);
				if (editTokenToggle) editTokenToggle.checked = hasToken;
				if (editToken) editToken.value = d.token || "";
				syncEditToken();

				const isManaged = d.managed === "yes";
				if (editManagedToggle) editManagedToggle.checked = isManaged;
				if (editWorkdir) editWorkdir.value = d.workdir || root.dataset.defaultWorkdir || "";
				if (editCmd) editCmd.value = d.cmd || "";
				syncEditManaged();

				if (typeof editModal.showModal === "function") {
					editModal.showModal();
				} else {
					editModal.setAttribute("open", "");
				}
			});
		});

		closeEditBtns.forEach((btn) => {
			btn.addEventListener("click", () => {
				if (editModal.open) {
					editModal.close();
				}
			});
		});

		editModal.addEventListener("click", (event) => {
			if (event.target === editModal) {
				editModal.close();
			}
		});
	}
}
