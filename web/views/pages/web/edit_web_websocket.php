<?php
$ws_user_query =
	!empty($user_plain) && isset($_SESSION["user"]) && $user_plain !== $_SESSION["user"]
		? ["user" => $user_plain]
		: (!empty($_GET["user"])
			? ["user" => $_GET["user"]]
			: []);
$ws_scheme = !empty($v_has_ssl) ? "wss" : "ws";
$ws_endpoints = is_array($v_endpoints ?? null) ? $v_endpoints : [];
?>
<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/edit/web/?<?= tohtml(http_build_query(["domain" => $v_domain, "token" => $_SESSION["token"]] + $ws_user_query)) ?>">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml("Atrás") ?>
			</a>
			<a class="button button-secondary" href="<?= tohtml(!empty($v_has_ssl) ? "https://" : "http://") ?><?= tohtml($v_domain) ?>" target="_blank" rel="noopener noreferrer">
				<i class="bi bi-box-arrow-up-right icon-lightblue"></i><?= tohtml("Abrir sitio") ?>
			</a>
			<a class="button button-secondary" href="/edit/git/?<?= tohtml(http_build_query(["domain" => $v_domain, "token" => $_SESSION["token"]] + $ws_user_query)) ?>">
				<i class="bi bi-github icon-git"></i><?= tohtml("Git / GitHub") ?>
			</a>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">
	<div
		class="form-container-wide js-ws-manager"
		data-domain="<?= tohtml($v_domain) ?>"
		data-user="<?= tohtml($ws_user_query["user"] ?? "") ?>"
		data-token="<?= tohtml($_SESSION["token"]) ?>"
		data-scheme="<?= tohtml($ws_scheme) ?>"
		data-default-workdir="<?= tohtml($v_default_work_dir ?? "") ?>"
	>
		<div class="git-header-bar">
			<h1 class="git-header-title">
				<i class="bi bi-broadcast icon-purple"></i><?= tohtml("WebSockets") ?> — <?= tohtml($v_domain) ?>
			</h1>
			<div class="git-status-pills">
				<span class="git-pill <?= !empty($v_has_ssl) ? "git-pill--success" : "git-pill--neutral" ?>">
					<i class="bi <?= !empty($v_has_ssl) ? "bi-lock-fill icon-green" : "bi-unlock" ?>"></i>
					<?= tohtml(!empty($v_has_ssl) ? "SSL activo (wss://)" : "Sin SSL (ws://)") ?>
				</span>
				<span class="git-pill git-pill--neutral">
					<?= tohtml(sprintf("%d endpoint(s)", count($ws_endpoints))) ?>
				</span>
			</div>
		</div>

		<?php show_alert_message($_SESSION); ?>

		<div class="ws-workspace-grid">
			<!-- Left column: Add WebSocket form -->
			<div class="ws-card">
				<div class="ws-card-header">
					<h2 class="ws-card-title">
						<i class="bi bi-plus-circle icon-green"></i><?= tohtml("Nuevo WebSocket") ?>
					</h2>
				</div>

				<div class="ws-presets u-mb15">
					<span class="ws-presets-label"><?= tohtml("Plantillas rapidas") ?>:</span>
					<div class="sub-quick-actions u-mt5">
						<button type="button" class="sub-quick-btn js-ws-preset" data-path="/socket.io/" data-port="3000" data-cmd="node server.js">Socket.IO</button>
						<button type="button" class="sub-quick-btn js-ws-preset" data-path="/app" data-port="8080" data-cmd="php artisan reverb:start --host=127.0.0.1 --port=8080">Laravel Reverb</button>
						<button type="button" class="sub-quick-btn js-ws-preset" data-path="/ws" data-port="8080" data-cmd="node server.js">Node.js / WS</button>
						<button type="button" class="sub-quick-btn js-ws-preset" data-path="/ws" data-port="8090" data-cmd="php ws-server.php">PHP Ratchet</button>
						<button type="button" class="sub-quick-btn js-ws-preset" data-path="/ws" data-port="8000" data-cmd="python3 ws_server.py">Python</button>
					</div>
				</div>

				<form method="post" action="/edit/websocket/?<?= tohtml(http_build_query(["domain" => $v_domain] + $ws_user_query)) ?>">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
					<input type="hidden" name="add_ws" value="1">

					<div class="ws-form-grid">
						<div class="u-mb10">
							<label for="v_ws_path" class="form-label"><?= tohtml("Ruta publica") ?></label>
							<input type="text" class="form-control js-ws-path-input" name="v_ws_path" id="v_ws_path" value="/ws" placeholder="/ws" required>
							<small class="hint"><?= tohtml("URL final: " . $ws_scheme . "://" . $v_domain) ?><span class="js-ws-path-preview">/ws</span></small>
						</div>

						<div class="u-mb10">
							<label for="v_target_port" class="form-label"><?= tohtml("Puerto local") ?></label>
							<input type="number" class="form-control js-ws-port-input" name="v_target_port" id="v_target_port" value="8080" min="1024" max="65535" required>
							<small class="hint"><?= tohtml("Backend: 127.0.0.1:<puerto>") ?></small>
						</div>
					</div>

					<div class="ws-form-grid">
						<div class="u-mb10">
							<label for="v_target_path" class="form-label"><?= tohtml("Ruta backend (opcional)") ?></label>
							<input type="text" class="form-control" name="v_target_path" id="v_target_path" value="" placeholder="<?= tohtml("Vacio para conservar ruta") ?>">
						</div>

						<div class="u-mb10">
							<label for="v_read_timeout" class="form-label"><?= tohtml("Timeout (segundos)") ?></label>
							<input type="number" class="form-control" name="v_read_timeout" id="v_read_timeout" value="86400" min="60" max="86400">
						</div>
					</div>

					<div class="ws-managed-box u-mt10 u-mb15">
						<div class="form-check">
							<input class="form-check-input js-ws-token-toggle" type="checkbox" name="v_require_token" id="v_require_token" value="yes">
							<label for="v_require_token">
								<?= tohtml("Proteger con Token de acceso (tipo API)") ?>
							</label>
						</div>
						<p class="hint u-mt5 u-mb0">
							<?= tohtml("Exige ?token=..., cabecera X-WS-Token o Authorization: Bearer para permitir la conexion.") ?>
						</p>

						<div class="js-ws-token-fields u-mt10" hidden>
							<label for="v_auth_token" class="form-label"><?= tohtml("Token secreto (vacio para generar automaticamente)") ?></label>
							<div class="ws-tester-row">
								<input
									type="text"
									class="form-control js-ws-token-input"
									name="v_auth_token"
									id="v_auth_token"
									value=""
									placeholder="<?= tohtml("Se generara automaticamente si se deja vacio") ?>"
								>
								<button type="button" class="button button-secondary ws-btn-sm js-ws-generate-token">
									<i class="bi bi-arrow-repeat icon-green u-mr5"></i><?= tohtml("Generar") ?>
								</button>
							</div>
						</div>

						<div class="u-mt10">
							<label for="v_allowed_origins" class="form-label"><?= tohtml("Dominios permitidos / Origin (opcional)") ?></label>
							<input
								type="text"
								class="form-control"
								name="v_allowed_origins"
								id="v_allowed_origins"
								value=""
								placeholder="<?= tohtml("https://" . $v_domain . ", app.ejemplo.com") ?>"
							>
							<small class="hint"><?= tohtml("Separados por coma. Bloquea conexiones desde otras webs (header Origin).") ?></small>
						</div>

						<div class="ws-form-grid u-mt10">
							<div>
								<label for="v_allowed_ips" class="form-label"><?= tohtml("IPs permitidas (opcional)") ?></label>
								<input
									type="text"
									class="form-control"
									name="v_allowed_ips"
									id="v_allowed_ips"
									value=""
									placeholder="1.2.3.4, 10.0.0.0/24"
								>
								<small class="hint"><?= tohtml("Separadas por coma. Vacio = cualquier IP.") ?></small>
							</div>
							<div>
								<label for="v_max_conns" class="form-label"><?= tohtml("Limite conexiones / IP") ?></label>
								<input
									type="number"
									class="form-control"
									name="v_max_conns"
									id="v_max_conns"
									value="0"
									min="0"
									max="10000"
								>
								<small class="hint"><?= tohtml("0 = sin limite simultaneo.") ?></small>
							</div>
						</div>
					</div>

					<div class="ws-managed-box u-mt10 u-mb15">
						<div class="form-check">
							<input class="form-check-input js-ws-managed-toggle" type="checkbox" name="v_managed_service" id="v_managed_service" value="yes">
							<label for="v_managed_service">
								<?= tohtml("Administrar servidor en segundo plano (systemd)") ?>
							</label>
						</div>
						<p class="hint u-mt5 u-mb0">
							<?= tohtml("Crea automaticamente un servicio bajo tu usuario con reinicio automatico y visor de logs.") ?>
						</p>

						<div class="ws-managed-fields js-ws-managed-fields u-mt10" hidden>
							<div class="u-mb10">
								<label for="v_work_dir" class="form-label"><?= tohtml("Directorio de trabajo") ?></label>
								<input
									type="text"
									class="form-control js-ws-workdir-input"
									name="v_work_dir"
									id="v_work_dir"
									value="<?= tohtml($v_default_work_dir ?? "") ?>"
									placeholder="<?= tohtml($v_default_work_dir ?? "") ?>"
								>
							</div>
							<div class="u-mb0">
								<label for="v_start_cmd" class="form-label"><?= tohtml("Comando de inicio") ?></label>
								<input
									type="text"
									class="form-control js-ws-cmd-input"
									name="v_start_cmd"
									id="v_start_cmd"
									value=""
									placeholder="node server.js"
								>
							</div>
						</div>
					</div>

					<button type="submit" class="button u-width-full">
						<i class="bi bi-broadcast icon-green u-mr5"></i><?= tohtml("Crear WebSocket") ?>
					</button>
				</form>
			</div>

			<!-- Right column: Active endpoints & Live Tester -->
			<div class="ws-column-right">
				<div class="ws-card u-mb20">
					<div class="ws-card-header">
						<h2 class="ws-card-title">
							<i class="bi bi-diagram-3 icon-lightblue"></i><?= tohtml("Endpoints configurados") ?>
						</h2>
					</div>

					<?php if (empty($ws_endpoints)) { ?>
						<div class="ws-empty">
							<i class="bi bi-broadcast"></i>
							<p><?= tohtml("Aun no hay endpoints WebSocket configurados para este dominio.") ?></p>
						</div>
					<?php } else { ?>
						<div class="ws-endpoint-list">
							<?php foreach ($ws_endpoints as $ep) {
								$ep_id = (string) ($ep["ID"] ?? "");
								$ep_path = (string) ($ep["WS_PATH"] ?? "/ws");
								$ep_host = (string) ($ep["TARGET_HOST"] ?? "127.0.0.1");
								$ep_port = (string) ($ep["TARGET_PORT"] ?? "");
								$ep_tpath = (string) ($ep["TARGET_PATH"] ?? "");
								$ep_managed = ($ep["MANAGED_SERVICE"] ?? "no") === "yes";
								$ep_port_up = ($ep["PORT_STATUS"] ?? "closed") === "listening";
								$ep_svc_status = (string) ($ep["SERVICE_STATUS"] ?? "unmanaged");
								$ep_allowed_ips = trim((string) ($ep["ALLOWED_IPS"] ?? ""));
								$ep_allowed_origins = trim((string) ($ep["ALLOWED_ORIGINS"] ?? ""));
								$ep_max_conns = (int) ($ep["MAX_CONNS"] ?? 0);
								$ep_token = trim((string) ($ep["AUTH_TOKEN"] ?? ""));
								$ep_url = $ws_scheme . "://" . $v_domain . $ep_path;
								$ep_test_url = $ep_token !== "" ? $ep_url . "?token=" . urlencode($ep_token) : $ep_url;
							?>
								<div class="ws-endpoint-item">
									<div class="ws-endpoint-top">
										<div class="ws-endpoint-url-wrap">
											<code class="ws-endpoint-url"><?= tohtml($ep_url) ?></code>
											<button
												type="button"
												class="ws-icon-btn js-ws-copy"
												data-copy="<?= tohtml($ep_test_url) ?>"
												title="<?= tohtml($ep_token !== "" ? "Copiar URL WebSocket con token" : "Copiar URL WebSocket") ?>"
											>
												<i class="bi bi-copy"></i>
											</button>
										</div>
										<div class="ws-endpoint-badges">
											<span class="sub-badge sub-badge-sm <?= $ep_port_up ? "is-active" : "is-warning" ?>">
												<?= tohtml($ep_port_up ? "Puerto activo" : "Puerto cerrado") ?>
											</span>
											<?php if ($ep_managed) { ?>
												<span class="sub-badge sub-badge-sm <?= $ep_svc_status === "active" ? "is-active" : ($ep_svc_status === "failed" ? "is-expired" : "is-unlimited") ?>">
													<?= tohtml("Servicio: " . $ep_svc_status) ?>
												</span>
											<?php } ?>
											<?php if ($ep_token !== "") { ?>
												<span class="sub-badge sub-badge-sm is-active">
													<i class="bi bi-key-fill"></i> <?= tohtml("Token API") ?>
												</span>
											<?php } ?>
											<?php if ($ep_max_conns > 0) { ?>
												<span class="sub-badge sub-badge-sm is-unlimited">
													<?= tohtml("Max " . $ep_max_conns . "/IP") ?>
												</span>
											<?php } ?>
											<?php if ($ep_allowed_ips !== "") { ?>
												<span class="sub-badge sub-badge-sm is-warning" title="<?= tohtml($ep_allowed_ips) ?>">
													<?= tohtml("IPs restringidas") ?>
												</span>
											<?php } ?>
											<?php if ($ep_allowed_origins !== "") { ?>
												<span class="sub-badge sub-badge-sm is-warning" title="<?= tohtml($ep_allowed_origins) ?>">
													<?= tohtml("Origin restringido") ?>
												</span>
											<?php } ?>
										</div>
									</div>

									<div class="ws-endpoint-meta">
										<span><strong>Backend:</strong> <code><?= tohtml($ep_host . ":" . $ep_port . $ep_tpath) ?></code></span>
										<?php if ($ep_managed && !empty($ep["START_CMD"])) { ?>
											<span><strong>Cmd:</strong> <code><?= tohtml($ep["START_CMD"]) ?></code></span>
										<?php } ?>
										<?php if ($ep_allowed_ips !== "") { ?>
											<span><strong>IPs:</strong> <code><?= tohtml($ep_allowed_ips) ?></code></span>
										<?php } ?>
										<?php if ($ep_allowed_origins !== "") { ?>
											<span><strong>Dominios:</strong> <code><?= tohtml($ep_allowed_origins) ?></code></span>
										<?php } ?>
										<?php if ($ep_token !== "") { ?>
											<span>
												<strong>Token:</strong>
												<code><?= tohtml(substr($ep_token, 0, 6) . "..." . substr($ep_token, -4)) ?></code>
												<button
													type="button"
													class="ws-icon-btn js-ws-copy"
													data-copy="<?= tohtml($ep_token) ?>"
													title="<?= tohtml("Copiar token API") ?>"
												>
													<i class="bi bi-copy"></i>
												</button>
											</span>
										<?php } ?>
									</div>

									<div class="ws-endpoint-actions">
										<button
											type="button"
											class="button button-secondary ws-btn-sm js-ws-load-tester"
											data-url="<?= tohtml($ep_test_url) ?>"
										>
											<i class="bi bi-plug icon-lightblue u-mr5"></i><?= tohtml("Probar") ?>
										</button>

										<button
											type="button"
											class="button button-secondary ws-btn-sm js-ws-open-edit"
											data-id="<?= tohtml($ep_id) ?>"
											data-path="<?= tohtml($ep_path) ?>"
											data-port="<?= tohtml($ep_port) ?>"
											data-tpath="<?= tohtml($ep_tpath) ?>"
											data-timeout="<?= tohtml((string) ($ep["READ_TIMEOUT"] ?? "86400")) ?>"
											data-managed="<?= $ep_managed ? "yes" : "no" ?>"
											data-workdir="<?= tohtml((string) ($ep["WORK_DIR"] ?? ($v_default_work_dir ?? ""))) ?>"
											data-cmd="<?= tohtml((string) ($ep["START_CMD"] ?? "")) ?>"
											data-ips="<?= tohtml($ep_allowed_ips) ?>"
											data-origins="<?= tohtml($ep_allowed_origins) ?>"
											data-maxconns="<?= tohtml((string) $ep_max_conns) ?>"
											data-token="<?= tohtml($ep_token) ?>"
										>
											<i class="bi bi-pencil icon-orange u-mr5"></i><?= tohtml("Editar") ?>
										</button>

										<?php if ($ep_token !== "") { ?>
											<a
												href="/edit/websocket/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "rotate_token", "id" => $ep_id, "token" => $_SESSION["token"]] + $ws_user_query)) ?>"
												class="button button-secondary ws-btn-sm js-confirm-action"
												data-confirm-title="<?= tohtml("Rotar token WebSocket") ?>"
												data-confirm-message="<?= tohtml("¿Regenerar el token de acceso? Los clientes con el token anterior dejaran de conectar.") ?>"
											>
												<i class="bi bi-key icon-orange u-mr5"></i><?= tohtml("Rotar token") ?>
											</a>
										<?php } ?>

										<?php if ($ep_managed) { ?>
											<?php if ($ep_svc_status === "active") { ?>
												<a
													href="/edit/websocket/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "restart", "id" => $ep_id, "token" => $_SESSION["token"]] + $ws_user_query)) ?>"
													class="button button-secondary ws-btn-sm"
												>
													<i class="bi bi-arrow-repeat icon-orange u-mr5"></i><?= tohtml("Reiniciar") ?>
												</a>
												<a
													href="/edit/websocket/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "stop", "id" => $ep_id, "token" => $_SESSION["token"]] + $ws_user_query)) ?>"
													class="button button-secondary ws-btn-sm"
												>
													<i class="bi bi-stop-fill icon-yellow u-mr5"></i><?= tohtml("Detener") ?>
												</a>
											<?php } else { ?>
												<a
													href="/edit/websocket/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "start", "id" => $ep_id, "token" => $_SESSION["token"]] + $ws_user_query)) ?>"
													class="button button-secondary ws-btn-sm"
												>
													<i class="bi bi-play-fill icon-green u-mr5"></i><?= tohtml("Iniciar") ?>
												</a>
											<?php } ?>
											<button
												type="button"
												class="button button-secondary ws-btn-sm js-ws-open-log"
												data-id="<?= tohtml($ep_id) ?>"
												data-path="<?= tohtml($ep_path) ?>"
											>
												<i class="bi bi-terminal icon-purple u-mr5"></i><?= tohtml("Logs") ?>
											</button>
										<?php } ?>

										<a
											href="/edit/websocket/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "delete", "id" => $ep_id, "token" => $_SESSION["token"]] + $ws_user_query)) ?>"
											class="button button-secondary ws-btn-sm js-confirm-action"
											data-confirm-title="<?= tohtml("Eliminar WebSocket") ?>"
											data-confirm-message="<?= tohtml(sprintf("¿Seguro que deseas eliminar el WebSocket %s?", $ep_path)) ?>"
										>
											<i class="bi bi-trash3 icon-red u-mr5"></i><?= tohtml("Eliminar") ?>
										</a>
									</div>
								</div>
							<?php } ?>
						</div>
					<?php } ?>
				</div>

				<!-- Live WebSocket Tester -->
				<div class="ws-card">
					<div class="ws-card-header">
						<h2 class="ws-card-title">
							<i class="bi bi-plug icon-teal"></i><?= tohtml("Probador WebSocket en vivo") ?>
						</h2>
						<span class="sub-badge sub-badge-sm is-unlimited js-ws-tester-state"><?= tohtml("Desconectado") ?></span>
					</div>

					<?php
					$first_tester_url = $ws_scheme . "://" . $v_domain . "/ws";
					if (!empty($ws_endpoints[0]["WS_PATH"])) {
						$first_tester_url = $ws_scheme . "://" . $v_domain . $ws_endpoints[0]["WS_PATH"];
						if (!empty($ws_endpoints[0]["AUTH_TOKEN"])) {
							$first_tester_url .= "?token=" . urlencode((string) $ws_endpoints[0]["AUTH_TOKEN"]);
						}
					}
					?>
					<div class="ws-tester-row u-mb10">
						<input
							type="text"
							class="form-control js-ws-tester-url"
							value="<?= tohtml($first_tester_url) ?>"
							placeholder="<?= tohtml($ws_scheme . "://" . $v_domain . "/ws") ?>"
						>
						<button type="button" class="button button-secondary ws-btn-sm js-ws-tester-connect">
							<i class="bi bi-play-fill icon-green u-mr5"></i><?= tohtml("Conectar") ?>
						</button>
						<button type="button" class="button button-secondary ws-btn-sm js-ws-tester-disconnect" disabled>
							<i class="bi bi-stop-fill icon-red u-mr5"></i><?= tohtml("Desconectar") ?>
						</button>
					</div>

					<div class="ws-tester-row u-mb10">
						<input
							type="text"
							class="form-control js-ws-tester-msg"
							placeholder='{"event":"ping"}'
							disabled
						>
						<button type="button" class="button button-secondary ws-btn-sm js-ws-tester-send" disabled>
							<i class="bi bi-send icon-blue u-mr5"></i><?= tohtml("Enviar") ?>
						</button>
						<button type="button" class="button button-secondary ws-btn-sm js-ws-tester-clear">
							<?= tohtml("Limpiar") ?>
						</button>
					</div>

					<pre class="ws-tester-console js-ws-tester-console"><?= tohtml("Listo para probar conexiones WebSocket...") ?></pre>
				</div>
			</div>
		</div>
	</div>
</div>

<dialog class="panel-modal ws-log-modal js-ws-log-modal" aria-labelledby="ws-log-modal-title">
	<div class="panel-modal-header">
		<h2 id="ws-log-modal-title" class="panel-modal-title">
			<i class="bi bi-terminal icon-purple"></i><span class="js-ws-log-title"><?= tohtml("Logs del servicio WebSocket") ?></span>
		</h2>
		<button type="button" class="panel-modal-close js-ws-log-close" title="<?= tohtml("Cerrar") ?>" aria-label="<?= tohtml("Cerrar") ?>">
			<i class="bi bi-x-lg"></i>
		</button>
	</div>
	<div class="panel-modal-body">
		<pre class="ws-log-output js-ws-log-output"><?= tohtml("Cargando logs...") ?></pre>
	</div>
	<div class="panel-modal-footer">
		<button type="button" class="button button-secondary js-ws-log-refresh">
			<i class="bi bi-arrow-clockwise icon-blue u-mr5"></i><?= tohtml("Actualizar") ?>
		</button>
		<button type="button" class="button button-secondary js-ws-log-close">
			<?= tohtml("Cerrar") ?>
		</button>
	</div>
</dialog>

<dialog class="panel-modal ws-edit-modal js-ws-edit-modal" aria-labelledby="ws-edit-modal-title">
	<form method="post" action="/edit/websocket/?<?= tohtml(http_build_query(["domain" => $v_domain] + $ws_user_query)) ?>">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="edit_ws" value="1">
		<input type="hidden" name="v_ws_id" value="" class="js-ws-edit-id">

		<div class="panel-modal-header">
			<h2 id="ws-edit-modal-title" class="panel-modal-title">
				<i class="bi bi-pencil icon-orange"></i><?= tohtml("Editar endpoint WebSocket") ?>
			</h2>
			<button type="button" class="panel-modal-close js-ws-edit-close" title="<?= tohtml("Cerrar") ?>" aria-label="<?= tohtml("Cerrar") ?>">
				<i class="bi bi-x-lg"></i>
			</button>
		</div>

		<div class="panel-modal-body">
			<div class="ws-form-grid">
				<div class="u-mb10">
					<label for="ws_edit_path" class="form-label"><?= tohtml("Ruta publica") ?></label>
					<input type="text" class="form-control js-ws-edit-path" name="v_ws_path" id="ws_edit_path" required>
				</div>
				<div class="u-mb10">
					<label for="ws_edit_port" class="form-label"><?= tohtml("Puerto local") ?></label>
					<input type="number" class="form-control js-ws-edit-port" name="v_target_port" id="ws_edit_port" min="1024" max="65535" required>
				</div>
			</div>

			<div class="ws-form-grid">
				<div class="u-mb10">
					<label for="ws_edit_tpath" class="form-label"><?= tohtml("Ruta backend (opcional)") ?></label>
					<input type="text" class="form-control js-ws-edit-tpath" name="v_target_path" id="ws_edit_tpath">
				</div>
				<div class="u-mb10">
					<label for="ws_edit_timeout" class="form-label"><?= tohtml("Timeout (segundos)") ?></label>
					<input type="number" class="form-control js-ws-edit-timeout" name="v_read_timeout" id="ws_edit_timeout" min="60" max="86400">
				</div>
			</div>

			<div class="ws-managed-box u-mt10 u-mb10">
				<div class="form-check">
					<input class="form-check-input js-ws-edit-token-toggle" type="checkbox" name="v_require_token" id="ws_edit_require_token" value="yes">
					<label for="ws_edit_require_token"><?= tohtml("Proteger con Token / Hash de acceso") ?></label>
				</div>
				<div class="js-ws-edit-token-fields u-mt10" hidden>
					<label for="ws_edit_token" class="form-label"><?= tohtml("Token / Hash secreto") ?></label>
					<div class="ws-tester-row">
						<input type="text" class="form-control js-ws-edit-token" name="v_auth_token" id="ws_edit_token" placeholder="<?= tohtml("Vacio para generar automaticamente") ?>">
						<button type="button" class="button button-secondary ws-btn-sm js-ws-edit-gen-token">
							<i class="bi bi-arrow-repeat icon-green u-mr5"></i><?= tohtml("Generar") ?>
						</button>
					</div>
				</div>

				<div class="u-mt10">
					<label for="ws_edit_origins" class="form-label"><?= tohtml("Dominios permitidos / Origin (separados por coma)") ?></label>
					<input type="text" class="form-control js-ws-edit-origins" name="v_allowed_origins" id="ws_edit_origins" placeholder="<?= tohtml("https://" . $v_domain . ", app.ejemplo.com") ?>">
				</div>

				<div class="ws-form-grid u-mt10">
					<div>
						<label for="ws_edit_ips" class="form-label"><?= tohtml("IPs permitidas (separadas por coma)") ?></label>
						<input type="text" class="form-control js-ws-edit-ips" name="v_allowed_ips" id="ws_edit_ips" placeholder="1.2.3.4, 10.0.0.0/24">
					</div>
					<div>
						<label for="ws_edit_maxconns" class="form-label"><?= tohtml("Limite conexiones / IP") ?></label>
						<input type="number" class="form-control js-ws-edit-maxconns" name="v_max_conns" id="ws_edit_maxconns" min="0" max="10000" value="0">
					</div>
				</div>
			</div>

			<div class="ws-managed-box">
				<div class="form-check">
					<input class="form-check-input js-ws-edit-managed-toggle" type="checkbox" name="v_managed_service" id="ws_edit_managed" value="yes">
					<label for="ws_edit_managed"><?= tohtml("Administrar servidor en segundo plano (systemd)") ?></label>
				</div>
				<div class="js-ws-edit-managed-fields u-mt10" hidden>
					<div class="u-mb10">
						<label for="ws_edit_workdir" class="form-label"><?= tohtml("Directorio de trabajo") ?></label>
						<input type="text" class="form-control js-ws-edit-workdir" name="v_work_dir" id="ws_edit_workdir">
					</div>
					<div class="u-mb0">
						<label for="ws_edit_cmd" class="form-label"><?= tohtml("Comando de inicio") ?></label>
						<input type="text" class="form-control js-ws-edit-cmd" name="v_start_cmd" id="ws_edit_cmd" placeholder="php cli/websocket.php">
					</div>
				</div>
			</div>
		</div>

		<div class="panel-modal-footer">
			<button type="button" class="button button-secondary js-ws-edit-close">
				<?= tohtml("Cancelar") ?>
			</button>
			<button type="submit" class="button">
				<i class="bi bi-floppy icon-purple u-mr5"></i><?= tohtml("Guardar cambios") ?>
			</button>
		</div>
	</form>
</dialog>
