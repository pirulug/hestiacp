<?php
$git_user_query =
	!empty($user_plain) && isset($_SESSION["user"]) && $user_plain !== $_SESSION["user"]
		? ["user" => $user_plain]
		: (!empty($_GET["user"])
			? ["user" => $_GET["user"]]
			: []);
?>
<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/edit/web/?<?= tohtml(http_build_query(["domain" => $v_domain, "token" => $_SESSION["token"]] + $git_user_query)) ?>">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml(_("Back")) ?>
			</a>
			<a class="button button-secondary" href="https://<?= tohtml($v_domain) ?>" target="_blank" rel="noopener noreferrer">
				<i class="bi bi-box-arrow-up-right icon-lightblue"></i><?= tohtml(_("Abrir sitio")) ?>
			</a>
		</div>
		<div class="toolbar-buttons">
			<?php if ($v_configured) { ?>
				<button type="button" class="button button-secondary" onclick="openDeployModal()">
					<i class="bi bi-arrow-repeat icon-green"></i><?= tohtml(_("Desplegar ahora")) ?>
				</button>
				<a
					href="/edit/git/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "delete", "token" => $_SESSION["token"]] + $git_user_query)) ?>"
					class="button button-secondary data-controls js-confirm-action"
					data-confirm-title="<?= tohtml(_("Desconectar Git")) ?>"
					data-confirm-message="<?= tohtml(_("¿Seguro que deseas desconectar el repositorio Git de este dominio?")) ?>"
				>
					<i class="bi bi-slash-circle icon-red"></i><?= tohtml(_("Desconectar Git")) ?>
				</a>
			<?php } ?>
			<button type="submit" class="button" form="main-form">
				<i class="bi bi-floppy icon-purple"></i><?= tohtml(_("Guardar y conectar")) ?>
			</button>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">
	<form
		id="main-form"
		name="v_edit_git"
		method="post"
		class="js-enable-inputs-on-submit"
	>
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="save" value="save">

		<div class="form-container-wide">
			<div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;" class="u-mb20">
				<h1 style="margin: 0; display: flex; align-items: center; gap: 10px;">
					<i class="bi bi-github"></i><?= tohtml(_("Integración Git / GitHub")) ?> — <?= tohtml($v_domain) ?>
				</h1>
				<?php if ($v_configured) {
					$status_badge_color = "#22c55e";
					$status_label = _("Éxito");
					if ($v_last_deploy_status === "failed") {
						$status_badge_color = "#ef4444";
						$status_label = _("Error");
					} elseif ($v_last_deploy_status === "running") {
						$status_badge_color = "#f59e0b";
						$status_label = _("En progreso");
					}
				?>
					<div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
						<span id="git_deploy_status_badge" class="badge" style="font-size: 12px; background: <?= $status_badge_color ?>; color: #fff; padding: 4px 10px; border-radius: 999px;">
							<?= tohtml($status_label) ?><?= (!empty($v_last_deploy_duration) && $v_last_deploy_status !== "running") ? " (" . tohtml($v_last_deploy_duration) . "s)" : "" ?>
						</span>
						<span class="badge" style="font-size: 12px; background: #2f81f7; color: #fff; padding: 4px 10px; border-radius: 999px;">
							<i class="bi bi-git u-mr5"></i><?= tohtml($v_branch) ?>
						</span>
					</div>
				<?php } ?>
			</div>

			<?php show_alert_message($_SESSION); ?>

			<div class="git-workspace-grid">
				<!-- Left Column: Configuration & Build Pipeline -->
				<div style="display: flex; flex-direction: column; gap: 18px; min-width: 0;">

					<?php if (!empty($v_github_user["CONNECTED"]) && $v_github_user["CONNECTED"] === "yes") { ?>
						<!-- Selector de Repositorios de GitHub App -->
						<div class="git-card-accent">
							<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;" class="u-mb10">
								<h4 style="margin: 0;"><i class="bi bi-github u-mr5"></i><?= tohtml(_("Importar desde GitHub")) ?> (<?= tohtml($v_github_user["ACCOUNT_LOGIN"] ?? "Conectado") ?>)</h4>
								<a href="https://github.com/settings/installations/<?= tohtml($v_github_user["INSTALLATION_ID"] ?? "") ?>" target="_blank" rel="noopener noreferrer" style="font-size: 12px;"><?= tohtml(_("Administrar repositorios")) ?></a>
							</div>
							<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 12px;">
								<div>
									<label for="gh_picker_search" class="form-label" style="font-size: 12px;"><?= tohtml(_("Buscar y seleccionar repositorio")) ?></label>
									<input type="text" id="gh_picker_search" class="form-control u-mb5" placeholder="<?= tohtml(_("Escribe para filtrar repositorios...")) ?>" oninput="filterGitHubRepoPicker(this.value)" style="font-size: 12px; padding: 5px 10px;">
									<select id="gh_picker_repo" class="form-select" onchange="onGitHubRepoSelected(this.value)">
										<option value=""><?= tohtml(_("Cargando repositorios...")) ?></option>
									</select>
								</div>
								<div>
									<label for="gh_picker_branch" class="form-label" style="font-size: 12px;"><?= tohtml(_("Seleccionar rama")) ?></label>
									<select id="gh_picker_branch" class="form-select" onchange="onGitHubBranchSelected(this.value)">
										<option value=""><?= tohtml(_("Selecciona primero un repositorio")) ?></option>
									</select>
								</div>
							</div>
						</div>
						<script>
							(function() {
								const ghOwnerParam = <?= json_encode(!empty($owner_name) ? $owner_name : "") ?>;
								const currentRepoUrl = <?= json_encode($v_repo) ?>;
								const currentBranchVal = <?= json_encode($v_branch) ?>;
								const repoSelect = document.getElementById("gh_picker_repo");
								const branchSelect = document.getElementById("gh_picker_branch");
								const repoMap = {};
								let allReposList = [];

								function renderRepoOptions(list, query) {
									const q = (query || "").trim().toLowerCase();
									const filtered = q ? list.filter(r => r.full_name.toLowerCase().includes(q)) : list;
									const placeholder = q
										? "-- " + filtered.length + " coincidencia" + (filtered.length === 1 ? "" : "s") + " --"
										: "-- Elige un repositorio de GitHub (" + list.length + ") --";
									let opts = "<option value=\"\">" + placeholder + "</option>";
									let matchedFull = "";
									filtered.forEach(r => {
										const vis = r.private ? " [Privado]" : " [Público]";
										const isMatch = !q && currentRepoUrl && currentRepoUrl.toLowerCase().includes(r.full_name.toLowerCase());
										if (isMatch) matchedFull = r.full_name;
										opts += "<option value=\"" + r.full_name.replace(/"/g, "&quot;") + "\"" + (isMatch ? " selected" : "") + ">" + r.full_name.replace(/</g, "&lt;") + vis + "</option>";
									});
									repoSelect.innerHTML = opts;
									return matchedFull;
								}

								window.filterGitHubRepoPicker = function(query) {
									renderRepoOptions(allReposList, query);
								};

								fetch("/api/github/repos.php" + (ghOwnerParam ? "?user=" + encodeURIComponent(ghOwnerParam) : ""))
									.then(r => r.json())
									.then(data => {
										if (data.status !== "success" || !Array.isArray(data.repositories)) {
											repoSelect.innerHTML = "<option value=\"\">No se pudieron cargar los repositorios de GitHub</option>";
											return;
										}
										allReposList = data.repositories;
										allReposList.forEach(r => { repoMap[r.full_name] = r; });
										const matchedFull = renderRepoOptions(allReposList, "");
										if (matchedFull) {
											loadBranchesForRepo(matchedFull, currentBranchVal || repoMap[matchedFull].default_branch);
										}
									})
									.catch(() => {
										repoSelect.innerHTML = "<option value=\"\">Error al cargar los repositorios de GitHub</option>";
									});

								function loadBranchesForRepo(fullName, preferBranch) {
									branchSelect.innerHTML = "<option value=\"\">Cargando ramas...</option>";
									const q = "?repo=" + encodeURIComponent(fullName) + (ghOwnerParam ? "&user=" + encodeURIComponent(ghOwnerParam) : "");
									fetch("/api/github/branches.php" + q)
										.then(res => res.json())
										.then(data => {
											if (data.status !== "success" || !Array.isArray(data.branches)) {
												branchSelect.innerHTML = "<option value=\"" + (preferBranch || "main") + "\">" + (preferBranch || "main") + "</option>";
												return;
											}
											let bOpts = "";
											data.branches.forEach(b => {
												const sel = b === preferBranch ? " selected" : "";
												bOpts += "<option value=\"" + b.replace(/"/g, "&quot;") + "\"" + sel + ">" + b.replace(/</g, "&lt;") + "</option>";
											});
											branchSelect.innerHTML = bOpts;
										});
								}

								window.onGitHubRepoSelected = function(fullName) {
									if (!fullName || !repoMap[fullName]) return;
									const r = repoMap[fullName];
									document.getElementById("v_repo").value = r.clone_url;
									document.getElementById("v_branch").value = r.default_branch || "main";
									const authSel = document.getElementById("v_auth_type");
									if (authSel) {
										authSel.value = "github_app";
										if (typeof toggleAuthFields === "function") toggleAuthFields("github_app");
									}
									loadBranchesForRepo(fullName, r.default_branch || "main");
								};

								window.onGitHubBranchSelected = function(branch) {
									if (branch) {
										document.getElementById("v_branch").value = branch;
									}
								};
							})();
						</script>
					<?php } elseif (!empty($v_github_connect_url)) { ?>
						<div class="git-card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
							<span style="font-size: 13px;"><i class="bi bi-github u-mr5"></i><?= tohtml(_("Conecta tu cuenta de GitHub para elegir repositorios y ramas con webhooks automáticos en 1 clic.")) ?></span>
							<a href="<?= tohtml($v_github_connect_url) ?>" class="button button-secondary" style="font-size: 12px; padding: 5px 12px;">
								<i class="bi bi-github icon-green u-mr5"></i><?= tohtml(_("Conectar GitHub")) ?>
							</a>
						</div>
					<?php } ?>

					<!-- Repository Details Card -->
					<div class="git-card">
						<h3 class="u-mb15" style="margin-top: 0;"><i class="bi bi-sliders icon-blue u-mr10"></i><?= tohtml(_("Configuración del Repositorio")) ?></h3>

						<div class="u-mb15">
							<label for="v_repo" class="form-label">
								<?= tohtml(_("URL del Repositorio")) ?> <span class="optional">(HTTPS o SSH)</span>
							</label>
							<input
								type="text"
								class="form-control"
								name="v_repo"
								id="v_repo"
								value="<?= tohtml($v_repo) ?>"
								placeholder="https://github.com/usuario/repositorio.git o git@github.com:usuario/repositorio.git"
								required
							>
						</div>

						<div class="u-mb15" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
							<div>
								<label for="v_branch" class="form-label"><?= tohtml(_("Rama (Branch)")) ?></label>
								<input
									type="text"
									class="form-control"
									name="v_branch"
									id="v_branch"
									value="<?= tohtml($v_branch) ?>"
									placeholder="main"
									required
								>
							</div>
							<div>
								<label for="v_deploy_dir" class="form-label"><?= tohtml(_("Directorio de despliegue")) ?></label>
								<input
									type="text"
									class="form-control"
									name="v_deploy_dir"
									id="v_deploy_dir"
									value="<?= tohtml($v_deploy_dir) ?>"
									placeholder="public_html"
									required
								>
							</div>
						</div>

						<div class="u-mb15">
							<label for="v_auth_type" class="form-label"><?= tohtml(_("Tipo de acceso / Autenticación")) ?></label>
							<select class="form-select" name="v_auth_type" id="v_auth_type" onchange="toggleAuthFields(this.value)">
								<option value="none" <?= $v_auth_type === "none" ? "selected" : "" ?>><?= tohtml(_("Público (HTTPS sin credenciales)")) ?></option>
								<option value="github_app" <?= $v_auth_type === "github_app" ? "selected" : "" ?>><?= tohtml(_("GitHub App (Token efímero + Webhook automático)")) ?></option>
								<option value="ssh" <?= $v_auth_type === "ssh" ? "selected" : "" ?>><?= tohtml(_("Privado con Llave SSH (Deploy Key)")) ?></option>
								<option value="token" <?= $v_auth_type === "token" ? "selected" : "" ?>><?= tohtml(_("Privado con Token (Personal Access Token / PAT)")) ?></option>
							</select>
						</div>

						<!-- SSH Deploy Key Section -->
						<div id="ssh_key_section" class="u-mb15" style="<?= $v_auth_type === "ssh" ? "" : "display: none;" ?>">
							<div class="git-card-accent">
								<h4 class="u-mb10"><i class="bi bi-key icon-blue u-mr10"></i><?= tohtml(_("Llave SSH (Deploy Key)")) ?></h4>
								<p class="u-mb10" style="font-size: 13px;">
									<?= tohtml(_("Copia esta clave pública y agrégala en GitHub:")) ?><br>
									<strong>GitHub -> Tu Repositorio -> Settings -> Deploy keys -> Add deploy key</strong>
								</p>
								<div style="position: relative;">
									<textarea
										id="deploy_key_text"
										class="form-control"
										rows="3"
										readonly
										style="font-family: monospace; font-size: 12px;"
									><?= tohtml($v_deploy_key) ?></textarea>
									<button
										type="button"
										class="button button-secondary"
										style="position: absolute; right: 10px; bottom: 10px;"
										onclick="copyDeployKey()"
									>
										<i class="bi bi-copy u-mr5"></i><span id="copy_btn_text"><?= tohtml(_("Copiar Clave")) ?></span>
									</button>
								</div>
								<div class="u-mt10">
									<a href="/edit/git/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "generate_key", "token" => $_SESSION["token"]] + $git_user_query)) ?>" class="button button-secondary" style="font-size: 12px;">
										<i class="bi bi-arrow-repeat u-mr5"></i><?= tohtml(_("Regenerar nueva llave SSH")) ?>
									</a>
								</div>
							</div>
						</div>

						<!-- Token Section -->
						<div id="token_section" class="u-mb15" style="<?= $v_auth_type === "token" ? "" : "display: none;" ?>">
							<label for="v_auth_token" class="form-label"><?= tohtml(_("GitHub Personal Access Token (PAT)")) ?></label>
							<input
								type="password"
								class="form-control"
								name="v_auth_token"
								id="v_auth_token"
								placeholder="ghp_xxxxxxxxxxxxxxxxxxxx"
							>
							<small class="form-text text-muted"><?= tohtml(_("Token de acceso de GitHub con permiso de lectura ('repo' o 'read:packages').")) ?></small>
						</div>

						<!-- Auto deploy & Zero-Downtime toggles -->
						<div class="form-check u-mb10">
							<input
								type="checkbox"
								class="form-check-input"
								name="v_auto_deploy"
								id="v_auto_deploy"
								<?= $v_auto_deploy ? "checked" : "" ?>
							>
							<label for="v_auto_deploy" class="form-check-label">
								<?= tohtml(_("Permitir despliegue automático al recibir Webhook")) ?>
							</label>
						</div>

						<div class="form-check">
							<input
								type="checkbox"
								class="form-check-input"
								name="v_zero_downtime"
								id="v_zero_downtime"
								<?= $v_zero_downtime ? "checked" : "" ?>
							>
							<label for="v_zero_downtime" class="form-check-label">
								<?= tohtml(_("Activar despliegue Zero-Downtime (releases + symlink atómico y rollback)")) ?>
							</label>
						</div>
					</div>

					<!-- Build Pipeline Card -->
					<div class="git-card">
						<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 6px;">
							<label for="v_post_deploy" class="form-label" style="margin-bottom: 0; font-weight: 600;">
								<i class="bi bi-terminal icon-green u-mr5"></i><?= tohtml(_("Comandos de Construcción (Build Pipeline)")) ?>
							</label>
							<div style="display: flex; gap: 6px; flex-wrap: wrap;">
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 4px 8px;" onclick="applyLaravelPreset('full')">
									<i class="bi bi-box u-mr5" style="color: #f55247;"></i><?= tohtml(_("Laravel Full")) ?>
								</button>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 4px 8px;" onclick="applyLaravelPreset('api')">
									<i class="bi bi-box u-mr5" style="color: #f55247;"></i><?= tohtml(_("Laravel API")) ?>
								</button>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 4px 8px;" onclick="applyLaravelPreset('node')">
									<i class="bi bi-filetype-js icon-yellow u-mr5"></i><?= tohtml(_("Node / PNPM")) ?>
								</button>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 4px 8px;" onclick="applyLaravelPreset('symfony')">
									<i class="bi bi-box icon-purple u-mr5"></i><?= tohtml(_("Symfony")) ?>
								</button>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 4px 8px;" onclick="applyLaravelPreset('composer')">
									<i class="bi bi-terminal icon-blue u-mr5"></i><?= tohtml(_("Composer")) ?>
								</button>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 4px 8px;" onclick="applyLaravelPreset('clear')">
									<i class="bi bi-eraser u-mr5"></i><?= tohtml(_("Limpiar")) ?>
								</button>
							</div>
						</div>
						<textarea
							class="form-control"
							name="v_post_deploy"
							id="v_post_deploy"
							rows="6"
							style="font-family: monospace; font-size: 12px; line-height: 1.5; tab-size: 4;"
							placeholder="composer install --no-dev --prefer-dist --optimize-autoloader&#10;pnpm install --frozen-lockfile && pnpm run build&#10;php artisan storage:link&#10;php artisan optimize:clear&#10;php artisan config:cache"
						><?= tohtml($v_post_deploy) ?></textarea>
						<small class="form-text text-muted">
							<?= tohtml(_("Comandos ejecutados automáticamente con permisos del usuario en el directorio del proyecto tras cada pull o webhook.")) ?>
						</small>
					</div>
				</div>

				<!-- Right Column: Status, Rollback, Live Logs & Webhook -->
				<div style="display: flex; flex-direction: column; gap: 18px; min-width: 0;">

					<?php if ($v_configured) { ?>
						<!-- Connected Status & Rollback Card -->
						<div class="git-card">
							<h3 class="u-mb10" style="margin-top: 0; display: flex; align-items: center; gap: 8px;">
								<i class="bi bi-check-circle icon-green"></i><?= tohtml(_("Repositorio Conectado")) ?>
							</h3>
							<div style="font-size: 13px; line-height: 1.7; word-break: break-word;">
								<div><strong><?= tohtml(_("Repositorio")) ?>:</strong> <code><?= tohtml($v_repo) ?></code></div>
								<div><strong><?= tohtml(_("Último commit")) ?>:</strong> <code><?= tohtml($v_last_commit) ?></code> — <?= tohtml($v_last_commit_msg) ?></div>
								<div><strong><?= tohtml(_("Autor y fecha")) ?>:</strong> <?= tohtml($v_last_commit_author) ?> (<?= tohtml($v_last_commit_date) ?>)</div>
								<?php if ($v_zero_downtime && !empty($v_current_release)) { ?>
									<div><strong><?= tohtml(_("Release activa")) ?>:</strong> <code><?= tohtml($v_current_release) ?></code></div>
								<?php } ?>
							</div>
							<?php if ($v_zero_downtime && count($v_releases) > 1) { ?>
								<div class="u-mt15" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid rgba(128, 128, 128, 0.2);">
									<label for="rollback_release_select" style="font-size: 12px; font-weight: 600; margin: 0;"><?= tohtml(_("Rollback")) ?>:</label>
									<select id="rollback_release_select" class="form-select" style="max-width: 240px; font-size: 12px; padding: 4px 8px;">
										<?php foreach ($v_releases as $rel) { ?>
											<?php if ($rel === $v_current_release) continue; ?>
											<option value="<?= tohtml($rel) ?>"><?= tohtml($rel) ?></option>
										<?php } ?>
									</select>
									<button type="button" class="button button-secondary" style="font-size: 12px; padding: 4px 10px;" onclick="executeRollback()">
										<i class="bi bi-clock-history icon-orange u-mr5"></i><?= tohtml(_("Restaurar Release")) ?>
									</button>
								</div>
							<?php } ?>
						</div>
					<?php } ?>

					<!-- Unified Live Terminal Logs (Build Log / Webhook Log Tabs) -->
					<div class="git-terminal-box">
						<div class="git-terminal-header">
							<div class="git-terminal-tabs">
								<button type="button" id="tab_btn_build" class="git-terminal-tab is-active" onclick="switchLogTab('build')">
									<i class="bi bi-terminal icon-green u-mr5"></i><?= tohtml(_("Build Log")) ?>
								</button>
								<button type="button" id="tab_btn_webhook" class="git-terminal-tab" onclick="switchLogTab('webhook')">
									<i class="bi bi-github icon-lightblue u-mr5"></i><?= tohtml(_("Webhook Log")) ?>
								</button>
							</div>
							<div style="display: flex; gap: 6px; align-items: center;">
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 3px 8px;" onclick="copyActiveLog(this)">
									<i class="bi bi-copy u-mr5"></i><?= tohtml(_("Copiar")) ?>
								</button>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 3px 8px;" onclick="refreshGitLogs(this)">
									<i class="bi bi-arrow-clockwise icon-blue u-mr5"></i><?= tohtml(_("Refrescar")) ?>
								</button>
							</div>
						</div>
						<pre id="build_log_content" class="git-terminal-pre"><?= !empty($v_build_log) ? tohtml($v_build_log) : tohtml(_("Aún no hay registros de construcción para este dominio.")) ?></pre>
						<pre id="github_log_content" class="git-terminal-pre" style="display: none; color: #c9d1d9;"><?= !empty($v_github_log) ? tohtml($v_github_log) : tohtml(_("Aún no se han recibido eventos de webhook para este dominio.")) ?></pre>
					</div>

					<?php if ($v_configured && !empty($v_webhook_secret)) { ?>
						<!-- Webhook Integration Card -->
						<div class="git-card">
							<h4 class="u-mb10" style="margin-top: 0;"><i class="bi bi-lightning icon-orange u-mr10"></i><?= tohtml(_("Despliegue Automático (Webhooks)")) ?></h4>
							<?php if ($v_auth_type === "github_app") { ?>
								<p style="font-size: 13px; margin: 0;">
									<i class="bi bi-check-circle icon-green u-mr5"></i>
									<?= tohtml(_("El webhook es administrado automáticamente por tu GitHub App. Cada push a la rama configurada desplegará este dominio sin configuración manual.")) ?>
								</p>
							<?php } else { ?>
								<p class="u-mb10" style="font-size: 13px;">
									<?= tohtml(_("Configura este Webhook en GitHub/GitLab para desplegar al hacer push:")) ?><br>
									<strong>Settings -> Webhooks -> Add webhook</strong>
								</p>
								<div class="u-mb10">
									<label class="form-label" style="font-size: 12px;"><?= tohtml(_("Payload URL (recomendada):")) ?></label>
									<div style="display: flex; gap: 8px;">
										<input type="text" class="form-control" id="webhook_url_input" value="<?= tohtml($v_webhook_url_clean) ?>" readonly style="font-family: monospace; font-size: 12px;">
										<button type="button" class="button button-secondary" id="copy_webhook_btn" onclick="copyWebhookUrl()">
											<i class="bi bi-copy u-mr5"></i><span id="copy_webhook_text"><?= tohtml(_("Copiar")) ?></span>
										</button>
									</div>
								</div>
								<div class="u-mb10" style="font-size: 12px;">
									<strong>Content type:</strong> <code>application/json</code>
								</div>
								<div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 12px;">
									<div>
										<strong>Secret:</strong> <code><?= tohtml($v_webhook_secret) ?></code>
									</div>
									<a
										href="/edit/git/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "rotate_secret", "token" => $_SESSION["token"]] + $git_user_query)) ?>"
										class="button button-secondary js-confirm-action"
										style="font-size: 11px; padding: 3px 8px;"
										data-confirm-title="<?= tohtml(_("Rotar Secreto del Webhook")) ?>"
										data-confirm-message="<?= tohtml(_("¿Regenerar el secreto del webhook? Deberás actualizarlo en GitHub/GitLab.")) ?>"
									>
										<i class="bi bi-key icon-orange u-mr5"></i><?= tohtml(_("Rotar Secreto")) ?>
									</a>
								</div>
								<details class="u-mt10" style="font-size: 12px; opacity: 0.85;">
									<summary style="cursor: pointer;"><?= tohtml(_("URL alternativa con secreto en Query String")) ?></summary>
									<div class="u-mt5">
										<code style="word-break: break-all;"><?= tohtml($v_webhook_url) ?></code>
									</div>
								</details>
							<?php } ?>
						</div>
					<?php } ?>

				</div>
			</div>
		</div>
	</form>
</div>

<?php if ($v_configured) { ?>
	<!-- Deploy Modal Dialog -->
	<dialog id="deploy_dialog" class="modal" style="max-width: 520px; padding: 0;">
		<div style="padding: 16px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: space-between;">
			<h2 class="modal-title" style="margin: 0; padding: 0; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
				<i class="bi bi-arrow-repeat icon-green"></i><?= tohtml(_("Confirmar Despliegue / Git Pull")) ?>
			</h2>
			<button type="button" onclick="closeDeployModal()" style="background: none; border: none; color: inherit; cursor: pointer; font-size: 16px; opacity: 0.7; padding: 0;">
				<i class="bi bi-x-lg"></i>
			</button>
		</div>
		<div class="modal-message" style="padding: 18px 20px; text-align: left; line-height: 1.5; font-size: 13px;">
			<p class="u-mb10">
				<?= tohtml(_("¿Cómo deseas realizar el despliegue para")) ?> <strong><?= tohtml($v_domain) ?></strong>?
			</p>
			<div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 6px; padding: 12px; margin-bottom: 12px;">
				<div style="font-weight: 600; margin-bottom: 4px; color: #4ade80; display: flex; align-items: center; gap: 6px;">
					<i class="bi bi-terminal"></i><?= tohtml(_("Comandos de Construcción (Build Pipeline)")) ?>
				</div>
				<?php if (!empty($v_post_deploy)) { ?>
					<div style="font-size: 11px; opacity: 0.85; font-family: monospace; white-space: pre-wrap; max-height: 90px; overflow-y: auto; background: rgba(0, 0, 0, 0.25); padding: 8px; border-radius: 4px; margin-top: 6px;"><?= tohtml($v_post_deploy) ?></div>
				<?php } else { ?>
					<div style="font-size: 11px; opacity: 0.7; font-style: italic; margin-top: 4px;">
						<?= tohtml(_("No hay comandos de construcción configurados en el pipeline.")) ?>
					</div>
				<?php } ?>
			</div>
			<p style="font-size: 12px; opacity: 0.85; margin: 0;">
				<?= tohtml(_("Puedes ejecutar los comandos del Build Pipeline (Composer, PNPM, Artisan, etc.) o realizar únicamente la actualización de archivos desde Git.")) ?>
			</p>
		</div>
		<div class="modal-options" style="padding: 12px 20px; display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px;">
			<button type="button" class="button button-secondary" onclick="closeDeployModal()">
				<?= tohtml(_("Cancelar")) ?>
			</button>
			<button type="button" class="button button-secondary" onclick="executeDeploy(false)">
				<i class="bi bi-download icon-blue u-mr5"></i><?= tohtml(_("Solo Pull (Omitir Pipeline)")) ?>
			</button>
			<button type="button" class="button" onclick="executeDeploy(true)">
				<i class="bi bi-play-fill icon-green u-mr5"></i><?= tohtml(_("Pull + Ejecutar Pipeline")) ?>
			</button>
		</div>
	</dialog>
<?php } ?>

<script>
var _activeLogTab = "build";

function switchLogTab(tab) {
	_activeLogTab = tab;
	var buildPre = document.getElementById("build_log_content");
	var whPre = document.getElementById("github_log_content");
	var btnBuild = document.getElementById("tab_btn_build");
	var btnWh = document.getElementById("tab_btn_webhook");
	if (tab === "webhook") {
		buildPre.style.display = "none";
		whPre.style.display = "block";
		btnBuild.classList.remove("is-active");
		btnWh.classList.add("is-active");
		whPre.scrollTop = whPre.scrollHeight;
	} else {
		buildPre.style.display = "block";
		whPre.style.display = "none";
		btnBuild.classList.add("is-active");
		btnWh.classList.remove("is-active");
		buildPre.scrollTop = buildPre.scrollHeight;
	}
}

function copyActiveLog(btn) {
	var el = document.getElementById(_activeLogTab === "webhook" ? "github_log_content" : "build_log_content");
	if (!el) return;
	navigator.clipboard.writeText(el.textContent || "");
	var orig = btn.innerHTML;
	btn.innerHTML = "<i class=\"bi bi-check-lg icon-green u-mr5\"></i>Copiado";
	setTimeout(function() { btn.innerHTML = orig; }, 1800);
}

function openDeployModal() {
	var dialog = document.getElementById("deploy_dialog");
	if (dialog) dialog.showModal();
}

function closeDeployModal() {
	var dialog = document.getElementById("deploy_dialog");
	if (dialog) dialog.close();
}

function executeDeploy(runBuild) {
	closeDeployModal();
	var spinner = document.querySelector(".js-spinner");
	if (spinner) spinner.classList.add("is-active");
	var baseUrl = "/edit/git/?<?= http_build_query(["domain" => $v_domain, "action" => "pull", "token" => $_SESSION["token"]] + $git_user_query) ?>";
	window.location.href = baseUrl + "&build=" + (runBuild ? "yes" : "no");
}

document.addEventListener("DOMContentLoaded", function() {
	var dialog = document.getElementById("deploy_dialog");
	if (dialog) {
		dialog.addEventListener("click", function(event) {
			if (event.target === dialog) dialog.close();
		});
	}
});

function toggleAuthFields(val) {
	var sshSection = document.getElementById("ssh_key_section");
	var tokenSection = document.getElementById("token_section");
	if (val === "ssh") {
		sshSection.style.display = "block";
		tokenSection.style.display = "none";
	} else if (val === "token") {
		sshSection.style.display = "none";
		tokenSection.style.display = "block";
	} else {
		sshSection.style.display = "none";
		tokenSection.style.display = "none";
	}
}

function copyDeployKey() {
	var copyText = document.getElementById("deploy_key_text");
	copyText.select();
	copyText.setSelectionRange(0, 99999);
	navigator.clipboard.writeText(copyText.value);
	var btnText = document.getElementById("copy_btn_text");
	btnText.innerText = "Copiado!";
	setTimeout(function() { btnText.innerText = "Copiar Clave"; }, 2000);
}

function copyWebhookUrl() {
	var copyUrl = document.getElementById("webhook_url_input");
	copyUrl.select();
	copyUrl.setSelectionRange(0, 99999);
	navigator.clipboard.writeText(copyUrl.value);
	var btnText = document.getElementById("copy_webhook_text");
	if (btnText) {
		btnText.innerText = "Copiado!";
		setTimeout(function() { btnText.innerText = "Copiar"; }, 2000);
	}
}

function executeRollback() {
	var sel = document.getElementById("rollback_release_select");
	if (!sel || !sel.value) return;
	if (!confirm("¿Restaurar la release " + sel.value + "?")) return;
	var baseUrl = "/edit/git/?<?= http_build_query(["domain" => $v_domain, "action" => "rollback", "token" => $_SESSION["token"]] + $git_user_query) ?>";
	window.location.href = baseUrl + "&release=" + encodeURIComponent(sel.value);
}

var _gitLogPollTimer = null;

function updateDeployStatusBadge(status, duration) {
	var badge = document.getElementById("git_deploy_status_badge");
	if (!badge) return;
	if (status === "failed") {
		badge.style.background = "#ef4444";
		badge.textContent = "Error" + (duration ? " (" + duration + "s)" : "");
	} else if (status === "running") {
		badge.style.background = "#f59e0b";
		badge.textContent = "En progreso";
	} else {
		badge.style.background = "#22c55e";
		badge.textContent = "Éxito" + (duration ? " (" + duration + "s)" : "");
	}
}

function refreshGitLogs(btn) {
	var fetchUrl = "/edit/git/?<?= http_build_query(["domain" => $v_domain, "action" => "fetch_logs", "token" => $_SESSION["token"]] + $git_user_query) ?>";
	if (btn) btn.disabled = true;
	fetch(fetchUrl, { credentials: "same-origin" })
		.then(function (res) {
			if (!res.ok) throw new Error("HTTP " + res.status);
			return res.json();
		})
		.then(function (data) {
			var ghEl = document.getElementById("github_log_content");
			var buildEl = document.getElementById("build_log_content");
			if (ghEl && typeof data.github_log === "string" && data.github_log.length) {
				ghEl.textContent = data.github_log;
				ghEl.scrollTop = ghEl.scrollHeight;
			}
			if (buildEl && typeof data.build_log === "string" && data.build_log.length) {
				buildEl.textContent = data.build_log;
				buildEl.scrollTop = buildEl.scrollHeight;
			}
			if (data.deploy_status) {
				updateDeployStatusBadge(data.deploy_status, data.deploy_duration);
				if (data.deploy_status !== "running" && _gitLogPollTimer) {
					clearInterval(_gitLogPollTimer);
					_gitLogPollTimer = null;
				}
			}
		})
		.catch(function (err) {
			console.error("Failed to refresh Git logs:", err);
		})
		.finally(function () {
			if (btn) btn.disabled = false;
		});
}

document.addEventListener("DOMContentLoaded", function () {
	var ghEl = document.getElementById("github_log_content");
	var buildEl = document.getElementById("build_log_content");
	if (ghEl) ghEl.scrollTop = ghEl.scrollHeight;
	if (buildEl) buildEl.scrollTop = buildEl.scrollHeight;
	if (<?= json_encode($v_last_deploy_status === "running") ?>) {
		_gitLogPollTimer = setInterval(function () {
			refreshGitLogs();
		}, 2500);
	}
});

function applyLaravelPreset(type) {
	var textarea = document.getElementById("v_post_deploy");
	if (type === "full") {
		textarea.value = "# 1. Dependencias PHP con Composer\ncomposer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --ignore-platform-req=php\n\n# 2. Compilar assets de frontend con PNPM\nif [ -f package.json ]; then\n    pnpm approve-builds --all 2>/dev/null || true\n    pnpm install\n    pnpm rebuild 2>/dev/null || true\n    pnpm run build\nfi\n\n# 3. Enlace simbolico y optimizacion de Laravel\nphp artisan storage:link\nphp artisan optimize:clear\nphp artisan config:cache\nphp artisan route:cache\nphp artisan view:cache";
	} else if (type === "api") {
		textarea.value = "# 1. Dependencias PHP con Composer\ncomposer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --ignore-platform-req=php\n\n# 2. Enlace simbolico y optimizacion de Laravel\nphp artisan storage:link\nphp artisan optimize:clear\nphp artisan config:cache\nphp artisan route:cache";
	} else if (type === "node") {
		textarea.value = "# Instalar dependencias y compilar con PNPM\npnpm install --frozen-lockfile\npnpm run build";
	} else if (type === "symfony") {
		textarea.value = "# Dependencias y cache de Symfony en produccion\ncomposer install --no-dev --prefer-dist --optimize-autoloader --no-interaction\nphp bin/console cache:clear --env=prod\nphp bin/console cache:warmup --env=prod";
	} else if (type === "composer") {
		textarea.value = "# Instalar dependencias PHP con Composer\ncomposer install --no-dev --prefer-dist --optimize-autoloader --no-interaction";
	} else if (type === "clear") {
		textarea.value = "";
	}
}
</script>
