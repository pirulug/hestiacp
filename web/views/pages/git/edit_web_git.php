<?php
$git_user_query =
	!empty($user_plain) && isset($_SESSION["user"]) && $user_plain !== $_SESSION["user"]
		? ["user" => $user_plain]
		: (!empty($_GET["user"])
			? ["user" => $_GET["user"]]
			: []);

$repo_web_url = "";
if (!empty($v_repo) && preg_match('#^(?:https?://github\.com/|git@github\.com:)([a-zA-Z0-9._-]+/[a-zA-Z0-9._-]+?)(?:\.git)?$#i', $v_repo, $m)) {
	$repo_web_url = "https://github.com/" . $m[1];
}
?>
<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/edit/web/?<?= tohtml(http_build_query(["domain" => $v_domain, "token" => $_SESSION["token"]] + $git_user_query)) ?>">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml("Atrás") ?>
			</a>
			<a class="button button-secondary" href="https://<?= tohtml($v_domain) ?>" target="_blank" rel="noopener noreferrer">
				<i class="bi bi-box-arrow-up-right icon-lightblue"></i><?= tohtml("Abrir sitio") ?>
			</a>
			<a class="button button-secondary" href="/list/github/">
				<i class="bi bi-github icon-git"></i><?= tohtml("Repositorios GitHub") ?>
			</a>
		</div>
		<div class="toolbar-buttons">
			<?php if ($v_configured) { ?>
				<button type="button" class="button button-secondary" onclick="openDeployModal()">
					<i class="bi bi-arrow-repeat icon-green"></i><?= tohtml("Desplegar ahora") ?>
				</button>
				<a
					href="/edit/git/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "delete", "token" => $_SESSION["token"]] + $git_user_query)) ?>"
					class="button button-secondary data-controls js-confirm-action"
					data-confirm-title="<?= tohtml("Desconectar Git") ?>"
					data-confirm-message="<?= tohtml("¿Seguro que deseas desconectar el repositorio Git de este dominio?") ?>"
				>
					<i class="bi bi-slash-circle icon-red"></i><?= tohtml("Desconectar Git") ?>
				</a>
			<?php } ?>
			<button type="submit" class="button" form="main-form">
				<i class="bi bi-floppy icon-purple"></i><?= tohtml("Guardar y conectar") ?>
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
			<div class="git-header-bar">
				<h1 class="git-header-title">
					<i class="bi bi-github"></i><?= tohtml("Integración Git / GitHub") ?> — <?= tohtml($v_domain) ?>
				</h1>
				<?php if ($v_configured) {
					$status_pill_class = "git-pill--success";
					$status_label = "Éxito";
					if ($v_last_deploy_status === "failed") {
						$status_pill_class = "git-pill--failed";
						$status_label = "Error";
					} elseif ($v_last_deploy_status === "running") {
						$status_pill_class = "git-pill--running";
						$status_label = "En progreso";
					}
				?>
					<div class="git-status-pills">
						<span id="git_deploy_status_badge" class="git-pill <?= $status_pill_class ?>">
							<?php if ($v_last_deploy_status === "running") { ?>
								<span class="git-pulse-dot"></span>
							<?php } ?>
							<span id="git_deploy_status_text"><?= tohtml($status_label) ?><?= (!empty($v_last_deploy_duration) && $v_last_deploy_status !== "running") ? " (" . tohtml($v_last_deploy_duration) . "s)" : "" ?></span>
						</span>
						<span class="git-pill git-pill--branch">
							<i class="bi bi-git"></i><?= tohtml($v_branch) ?>
						</span>
						<?php if ($v_zero_downtime) { ?>
							<span class="git-pill git-pill--neutral" title="<?= tohtml("Despliegue atómico con releases y rollback") ?>">
								<i class="bi bi-shield-check icon-green"></i>Zero-Downtime
							</span>
						<?php } ?>
					</div>
				<?php } ?>
			</div>

			<?php show_alert_message($_SESSION); ?>

			<div class="git-workspace-grid">
				<!-- Left Column: Configuration & Build Pipeline -->
				<div class="git-column">

					<?php if (!empty($v_github_user["CONNECTED"]) && $v_github_user["CONNECTED"] === "yes") { ?>
						<!-- Selector de Repositorios de GitHub App -->
						<div class="git-card-accent">
							<div class="git-card-header" style="margin-bottom: 10px;">
								<h4 class="git-card-title" style="font-size: 0.95rem;">
									<i class="bi bi-github"></i><?= tohtml("Importar desde GitHub") ?>
									<span class="git-pill git-pill--neutral" style="font-size: 11px; padding: 2px 8px;"><?= tohtml($v_github_user["ACCOUNT_LOGIN"] ?? "Conectado") ?></span>
								</h4>
								<div style="display: flex; align-items: center; gap: 10px;">
									<button type="button" id="gh_picker_refresh_btn" class="button button-secondary" style="font-size: 11px; padding: 3px 9px;" onclick="refreshGitHubPicker(this)">
										<i id="gh_picker_refresh_icon" class="bi bi-cloud-download icon-blue u-mr5"></i><span id="gh_picker_refresh_label">Cargar repositorios</span>
									</button>
									<a href="https://github.com/settings/installations/<?= tohtml($v_github_user["INSTALLATION_ID"] ?? "") ?>" target="_blank" rel="noopener noreferrer" style="font-size: 12px;"><?= tohtml("Administrar") ?></a>
								</div>
							</div>
							<div class="git-picker-grid">
								<div>
									<label for="gh_picker_search" class="form-label" style="font-size: 12px;"><?= tohtml("Buscar y seleccionar repositorio") ?></label>
									<input type="search" id="gh_picker_search" class="form-control u-mb5" placeholder="<?= tohtml("Escribe para filtrar repositorios...") ?>" oninput="filterGitHubRepoPicker(this.value)" style="font-size: 12px; padding: 6px 10px;">
									<select id="gh_picker_repo" class="form-select" onchange="onGitHubRepoSelected(this.value)">
										<option value="">-- Haz clic en "Cargar repositorios" para consultar GitHub --</option>
									</select>
								</div>
								<div>
									<label for="gh_picker_branch" class="form-label" style="font-size: 12px;"><?= tohtml("Seleccionar rama") ?></label>
									<select id="gh_picker_branch" class="form-select" onchange="onGitHubBranchSelected(this.value)">
										<option value=""><?= tohtml("Selecciona primero un repositorio") ?></option>
									</select>
									<small id="gh_picker_hint" class="form-text text-muted" style="display: block; margin-top: 6px; font-size: 11px;"></small>
								</div>
							</div>
						</div>
						<script>
							(function() {
								const ghOwnerParam = <?= json_encode(!empty($owner_name) ? $owner_name : "") ?>;
								const ghPickerCacheKey = "hst_gh_repos_" + (ghOwnerParam || "self");
								const currentRepoUrl = <?= json_encode($v_repo) ?>;
								const currentBranchVal = <?= json_encode($v_branch) ?>;
								const repoSelect = document.getElementById("gh_picker_repo");
								const branchSelect = document.getElementById("gh_picker_branch");
								const pickerHint = document.getElementById("gh_picker_hint");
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

								function hydrateRepos(repos) {
									allReposList = repos;
									allReposList.forEach(r => { repoMap[r.full_name] = r; });
									renderRepoOptions(allReposList, document.getElementById("gh_picker_search")?.value || "");
									const lbl = document.getElementById("gh_picker_refresh_label");
									const icon = document.getElementById("gh_picker_refresh_icon");
									if (lbl) lbl.textContent = "Sincronizar";
									if (icon) icon.className = "bi bi-arrow-clockwise icon-blue u-mr5";
								}

								function fetchRepos(forceRefresh) {
									const btn = document.getElementById("gh_picker_refresh_btn");
									const icon = document.getElementById("gh_picker_refresh_icon");
									if (btn) btn.disabled = true;
									if (icon) icon.classList.add("git-spin");
									if (!allReposList.length) {
										repoSelect.innerHTML = "<option value=\"\">Cargando repositorios desde GitHub...</option>";
									}

									const params = [];
									if (ghOwnerParam) params.push("user=" + encodeURIComponent(ghOwnerParam));
									if (forceRefresh) params.push("refresh=1");
									const queryStr = params.length ? "?" + params.join("&") : "";

									fetch("/api/github/repos.php" + queryStr, { credentials: "same-origin" })
										.then(r => r.json())
										.then(data => {
											if (data.status !== "success" || !Array.isArray(data.repositories)) {
												if (!allReposList.length) {
													repoSelect.innerHTML = "<option value=\"\">No se pudieron cargar los repositorios de GitHub</option>";
												}
												return;
											}
											try {
												sessionStorage.setItem(ghPickerCacheKey, JSON.stringify({
													repositories: data.repositories,
													cached_at: data.cached_at || Math.floor(Date.now() / 1000),
												}));
											} catch (_) {}
											hydrateRepos(data.repositories);
										})
										.catch(() => {
											if (!allReposList.length) {
												repoSelect.innerHTML = "<option value=\"\">Error al cargar los repositorios de GitHub</option>";
											}
										})
										.finally(() => {
											if (btn) btn.disabled = false;
											if (icon) icon.classList.remove("git-spin");
										});
								}

								window.refreshGitHubPicker = function() {
									fetchRepos(allReposList.length > 0);
								};

								try {
									const raw = sessionStorage.getItem(ghPickerCacheKey);
									if (raw) {
										const cached = JSON.parse(raw);
										if (Array.isArray(cached.repositories) && cached.repositories.length) {
											hydrateRepos(cached.repositories);
										}
									}
								} catch (_) {}

								function loadBranchesForRepo(fullName, preferBranch, forceRefresh) {
									branchSelect.innerHTML = "<option value=\"\">Cargando ramas...</option>";
									let q = "?repo=" + encodeURIComponent(fullName);
									if (ghOwnerParam) q += "&user=" + encodeURIComponent(ghOwnerParam);
									if (forceRefresh) q += "&refresh=1";
									fetch("/api/github/branches.php" + q, { credentials: "same-origin" })
										.then(res => res.json())
										.then(data => {
											if (data.status !== "success" || !Array.isArray(data.branches) || !data.branches.length) {
												branchSelect.innerHTML = "<option value=\"" + (preferBranch || "main") + "\">" + (preferBranch || "main") + "</option>";
												return;
											}
											let bOpts = "";
											data.branches.forEach(b => {
												const sel = b === preferBranch ? " selected" : "";
												bOpts += "<option value=\"" + b.replace(/"/g, "&quot;") + "\"" + sel + ">" + b.replace(/</g, "&lt;") + "</option>";
											});
											branchSelect.innerHTML = bOpts;
										})
										.catch(() => {
											branchSelect.innerHTML = "<option value=\"" + (preferBranch || "main") + "\">" + (preferBranch || "main") + "</option>";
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
									if (pickerHint) {
										pickerHint.textContent = "Autenticación configurada automáticamente como GitHub App.";
									}
									loadBranchesForRepo(fullName, r.default_branch || "main", false);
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
							<span style="font-size: 13px;"><i class="bi bi-github u-mr5"></i><?= tohtml("Conecta tu cuenta de GitHub para elegir repositorios y ramas con webhooks automáticos en 1 clic.") ?></span>
							<a href="<?= tohtml($v_github_connect_url) ?>" class="button button-secondary" style="font-size: 12px; padding: 5px 12px;">
								<i class="bi bi-github icon-green u-mr5"></i><?= tohtml("Conectar GitHub") ?>
							</a>
						</div>
					<?php } ?>

					<!-- Repository Details Card -->
					<div class="git-card">
						<div class="git-card-header">
							<h3 class="git-card-title">
								<i class="bi bi-sliders icon-blue"></i><?= tohtml("Configuración del Repositorio") ?>
							</h3>
						</div>

						<div class="u-mb15">
							<label for="v_repo" class="form-label">
								<?= tohtml("URL del Repositorio") ?> <span class="optional">(HTTPS o SSH)</span>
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

						<div class="git-form-grid-2 u-mb15">
							<div>
								<label for="v_branch" class="form-label"><?= tohtml("Rama (Branch)") ?></label>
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
								<label for="v_deploy_dir" class="form-label"><?= tohtml("Directorio de despliegue") ?></label>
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
							<label for="v_auth_type" class="form-label"><?= tohtml("Tipo de acceso / Autenticación") ?></label>
							<select class="form-select" name="v_auth_type" id="v_auth_type" onchange="toggleAuthFields(this.value)">
								<option value="none" <?= $v_auth_type === "none" ? "selected" : "" ?>><?= tohtml("Público (HTTPS sin credenciales)") ?></option>
								<option value="github_app" <?= $v_auth_type === "github_app" ? "selected" : "" ?>><?= tohtml("GitHub App (Token efímero + Webhook automático)") ?></option>
								<option value="ssh" <?= $v_auth_type === "ssh" ? "selected" : "" ?>><?= tohtml("Privado con Llave SSH (Deploy Key)") ?></option>
								<option value="token" <?= $v_auth_type === "token" ? "selected" : "" ?>><?= tohtml("Privado con Token (Personal Access Token / PAT)") ?></option>
							</select>
						</div>

						<!-- SSH Deploy Key Section -->
						<div id="ssh_key_section" class="u-mb15" style="<?= $v_auth_type === "ssh" ? "" : "display: none;" ?>">
							<div class="git-card-accent">
								<h4 class="git-card-title u-mb10" style="font-size: 0.92rem;">
									<i class="bi bi-key icon-blue"></i><?= tohtml("Llave SSH (Deploy Key)") ?>
								</h4>
								<p class="u-mb10" style="font-size: 12.5px;">
									<?= tohtml("Copia esta clave pública y agrégala en GitHub:") ?><br>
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
										style="position: absolute; right: 10px; bottom: 10px; font-size: 12px;"
										onclick="copyDeployKey()"
									>
										<i class="bi bi-copy u-mr5"></i><span id="copy_btn_text"><?= tohtml("Copiar Clave") ?></span>
									</button>
								</div>
								<div class="u-mt10">
									<a href="/edit/git/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "generate_key", "token" => $_SESSION["token"]] + $git_user_query)) ?>" class="button button-secondary" style="font-size: 12px;">
										<i class="bi bi-arrow-repeat u-mr5"></i><?= tohtml("Regenerar nueva llave SSH") ?>
									</a>
								</div>
							</div>
						</div>

						<!-- Token Section -->
						<div id="token_section" class="u-mb15" style="<?= $v_auth_type === "token" ? "" : "display: none;" ?>">
							<label for="v_auth_token" class="form-label"><?= tohtml("GitHub Personal Access Token (PAT)") ?></label>
							<input
								type="password"
								class="form-control"
								name="v_auth_token"
								id="v_auth_token"
								placeholder="ghp_xxxxxxxxxxxxxxxxxxxx"
							>
							<small class="form-text text-muted"><?= tohtml("Token de acceso de GitHub con permiso de lectura ('repo' o 'read:packages').") ?></small>
						</div>

						<!-- Auto deploy & Zero-Downtime toggles -->
						<div class="git-toggle-list">
							<label class="git-toggle-card" for="v_auto_deploy">
								<input
									type="checkbox"
									class="form-check-input"
									name="v_auto_deploy"
									id="v_auto_deploy"
									<?= $v_auto_deploy ? "checked" : "" ?>
								>
								<span>
									<span class="git-toggle-title"><?= tohtml("Despliegue automático por Webhook") ?></span>
									<span class="git-toggle-desc"><?= tohtml("Actualiza y compila este dominio automáticamente en cada push a la rama configurada.") ?></span>
								</span>
							</label>

							<label class="git-toggle-card" for="v_zero_downtime">
								<input
									type="checkbox"
									class="form-check-input"
									name="v_zero_downtime"
									id="v_zero_downtime"
									<?= $v_zero_downtime ? "checked" : "" ?>
								>
								<span>
									<span class="git-toggle-title"><?= tohtml("Despliegue Zero-Downtime") ?></span>
									<span class="git-toggle-desc"><?= tohtml("Construye en una carpeta de release independiente, cambia el symlink de forma atómica y habilita rollback rápido.") ?></span>
								</span>
							</label>
						</div>
					</div>

					<!-- Build Pipeline Card -->
					<div class="git-card">
						<div class="git-card-header" style="margin-bottom: 10px;">
							<label for="v_post_deploy" class="git-card-title" style="cursor: pointer;">
								<i class="bi bi-terminal icon-green"></i><?= tohtml("Comandos de Construcción (Build Pipeline)") ?>
							</label>
							<div class="git-presets-bar">
								<button type="button" class="button button-secondary git-preset-btn" onclick="applyLaravelPreset('full', this)">
									<i class="bi bi-box u-mr5" style="color: #f55247;"></i><?= tohtml("Laravel Full") ?>
								</button>
								<button type="button" class="button button-secondary git-preset-btn" onclick="applyLaravelPreset('api', this)">
									<i class="bi bi-box u-mr5" style="color: #f55247;"></i><?= tohtml("Laravel API") ?>
								</button>
								<button type="button" class="button button-secondary git-preset-btn" onclick="applyLaravelPreset('node', this)">
									<i class="bi bi-filetype-js icon-yellow u-mr5"></i><?= tohtml("Node / PNPM") ?>
								</button>
								<button type="button" class="button button-secondary git-preset-btn" onclick="applyLaravelPreset('symfony', this)">
									<i class="bi bi-box icon-purple u-mr5"></i><?= tohtml("Symfony") ?>
								</button>
								<button type="button" class="button button-secondary git-preset-btn" onclick="applyLaravelPreset('composer', this)">
									<i class="bi bi-terminal icon-blue u-mr5"></i><?= tohtml("Composer") ?>
								</button>
								<button type="button" class="button button-secondary git-preset-btn" onclick="applyLaravelPreset('clear', this)">
									<i class="bi bi-eraser u-mr5"></i><?= tohtml("Limpiar") ?>
								</button>
							</div>
						</div>
						<textarea
							class="form-control"
							name="v_post_deploy"
							id="v_post_deploy"
							rows="6"
							style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 12px; line-height: 1.5; tab-size: 4;"
							placeholder="composer install --no-dev --prefer-dist --optimize-autoloader&#10;pnpm install --frozen-lockfile && pnpm run build&#10;php artisan storage:link&#10;php artisan optimize:clear&#10;php artisan config:cache"
						><?= tohtml($v_post_deploy) ?></textarea>
						<small class="form-text text-muted">
							<?= tohtml("Comandos ejecutados automáticamente con permisos del usuario en el directorio del proyecto tras cada pull o webhook.") ?>
						</small>
					</div>
				</div>

				<!-- Right Column: Status, Rollback, Live Logs & Webhook -->
				<div class="git-column">

					<?php if ($v_configured) { ?>
						<!-- Connected Status & Rollback Card -->
						<div class="git-card">
							<div class="git-card-header" style="margin-bottom: 12px;">
								<h3 class="git-card-title">
									<i class="bi bi-check-circle icon-green"></i><?= tohtml("Estado del Despliegue") ?>
								</h3>
								<?php if (!empty($repo_web_url)) { ?>
									<a href="<?= tohtml($repo_web_url) ?>" target="_blank" rel="noopener noreferrer" class="button button-secondary" style="font-size: 11px; padding: 3px 9px;">
										<i class="bi bi-box-arrow-up-right icon-lightblue u-mr5"></i><?= tohtml("Ver en GitHub") ?>
									</a>
								<?php } ?>
							</div>
							<div class="git-meta-grid">
								<div class="git-meta-item is-full">
									<span class="git-meta-label"><?= tohtml("Repositorio") ?></span>
									<div class="git-meta-value"><code><?= tohtml($v_repo) ?></code></div>
								</div>
								<div class="git-meta-item is-full">
									<span class="git-meta-label"><?= tohtml("Último commit") ?></span>
									<div class="git-meta-value">
										<code id="git_meta_commit"><?= tohtml($v_last_commit ?: "-") ?></code>
										<span id="git_meta_commit_msg"><?= !empty($v_last_commit_msg) ? " — " . tohtml($v_last_commit_msg) : "" ?></span>
									</div>
								</div>
								<div class="git-meta-item">
									<span class="git-meta-label"><?= tohtml("Autor") ?></span>
									<div class="git-meta-value" id="git_meta_author"><?= tohtml($v_last_commit_author ?: "-") ?></div>
								</div>
								<div class="git-meta-item">
									<span class="git-meta-label"><?= tohtml("Fecha") ?></span>
									<div class="git-meta-value" id="git_meta_date"><?= tohtml($v_last_commit_date ?: "-") ?></div>
								</div>
								<?php if ($v_zero_downtime && !empty($v_current_release)) { ?>
									<div class="git-meta-item is-full">
										<span class="git-meta-label"><?= tohtml("Release activa") ?></span>
										<div class="git-meta-value"><code id="git_meta_release"><?= tohtml($v_current_release) ?></code></div>
									</div>
								<?php } ?>
							</div>
							<?php if ($v_zero_downtime && count($v_releases) > 1) { ?>
								<div class="u-mt15" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid rgba(128, 128, 128, 0.2);">
									<label for="rollback_release_select" style="font-size: 12px; font-weight: 600; margin: 0;"><?= tohtml("Rollback") ?>:</label>
									<select id="rollback_release_select" class="form-select" style="flex: 1; min-width: 160px; max-width: 240px; font-size: 12px; padding: 4px 8px;">
										<?php foreach ($v_releases as $rel) { ?>
											<?php if ($rel === $v_current_release) continue; ?>
											<option value="<?= tohtml($rel) ?>"><?= tohtml($rel) ?></option>
										<?php } ?>
									</select>
									<button type="button" class="button button-secondary" style="font-size: 12px; padding: 4px 10px;" onclick="executeRollback()">
										<i class="bi bi-clock-history icon-orange u-mr5"></i><?= tohtml("Restaurar Release") ?>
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
									<i class="bi bi-terminal icon-green u-mr5"></i><?= tohtml("Build Log") ?>
								</button>
								<button type="button" id="tab_btn_webhook" class="git-terminal-tab" onclick="switchLogTab('webhook')">
									<i class="bi bi-github icon-lightblue u-mr5"></i><?= tohtml("Webhook Log") ?>
								</button>
							</div>
							<div class="git-terminal-actions">
								<span id="git_log_updated_at" class="git-terminal-meta"></span>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 3px 8px;" onclick="toggleTerminalExpand(this)" title="<?= tohtml("Expandir o contraer terminal") ?>">
									<i class="bi bi-arrows-expand"></i>
								</button>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 3px 8px;" onclick="copyActiveLog(this)">
									<i class="bi bi-copy u-mr5"></i><?= tohtml("Copiar") ?>
								</button>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 3px 8px;" onclick="refreshGitLogs(this)">
									<i id="git_log_refresh_icon" class="bi bi-arrow-clockwise icon-blue u-mr5"></i><?= tohtml("Refrescar") ?>
								</button>
							</div>
						</div>
						<pre id="build_log_content" class="git-terminal-pre"><?= !empty($v_build_log) ? tohtml($v_build_log) : tohtml("Aún no hay registros de construcción para este dominio.") ?></pre>
						<pre id="github_log_content" class="git-terminal-pre" style="display: none; color: #c9d1d9;"><?= !empty($v_github_log) ? tohtml($v_github_log) : tohtml("Aún no se han recibido eventos de webhook para este dominio.") ?></pre>
					</div>

					<?php if ($v_configured && !empty($v_webhook_secret)) { ?>
						<!-- Webhook Integration Card -->
						<div class="git-card">
							<div class="git-card-header" style="margin-bottom: 10px;">
								<h4 class="git-card-title" style="font-size: 0.95rem;">
									<i class="bi bi-lightning icon-orange"></i><?= tohtml("Despliegue Automático (Webhooks)") ?>
								</h4>
							</div>
							<?php if ($v_auth_type === "github_app") { ?>
								<p style="font-size: 13px; margin: 0; line-height: 1.5;">
									<i class="bi bi-check-circle icon-green u-mr5"></i>
									<?= tohtml("El webhook es administrado automáticamente por tu GitHub App. Cada push a la rama configurada desplegará este dominio sin configuración manual.") ?>
								</p>
							<?php } else { ?>
								<p class="u-mb10" style="font-size: 13px;">
									<?= tohtml("Configura este Webhook en GitHub/GitLab para desplegar al hacer push:") ?><br>
									<strong>Settings -> Webhooks -> Add webhook</strong>
								</p>
								<div class="u-mb10">
									<label class="form-label" style="font-size: 12px;"><?= tohtml("Payload URL (recomendada):") ?></label>
									<div class="git-input-group">
										<input type="text" class="form-control" id="webhook_url_input" value="<?= tohtml($v_webhook_url_clean) ?>" readonly style="font-family: monospace; font-size: 12px;">
										<button type="button" class="button button-secondary" id="copy_webhook_btn" onclick="copyTextById('webhook_url_input', 'copy_webhook_text', 'Copiar')">
											<i class="bi bi-copy u-mr5"></i><span id="copy_webhook_text"><?= tohtml("Copiar") ?></span>
										</button>
									</div>
								</div>
								<div class="u-mb10" style="font-size: 12px;">
									<strong>Content type:</strong> <code>application/json</code>
								</div>
								<div class="u-mb10">
									<label class="form-label" style="font-size: 12px;"><?= tohtml("Secret:") ?></label>
									<div class="git-input-group">
										<input type="text" class="form-control" id="webhook_secret_input" value="<?= tohtml($v_webhook_secret) ?>" readonly style="font-family: monospace; font-size: 12px;">
										<button type="button" class="button button-secondary" onclick="copyTextById('webhook_secret_input', 'copy_secret_text', 'Copiar')">
											<i class="bi bi-copy u-mr5"></i><span id="copy_secret_text"><?= tohtml("Copiar") ?></span>
										</button>
										<a
											href="/edit/git/?<?= tohtml(http_build_query(["domain" => $v_domain, "action" => "rotate_secret", "token" => $_SESSION["token"]] + $git_user_query)) ?>"
											class="button button-secondary js-confirm-action"
											style="font-size: 12px; white-space: nowrap;"
											data-confirm-title="<?= tohtml("Rotar Secreto del Webhook") ?>"
											data-confirm-message="<?= tohtml("¿Regenerar el secreto del webhook? Deberás actualizarlo en GitHub/GitLab.") ?>"
										>
											<i class="bi bi-key icon-orange u-mr5"></i><?= tohtml("Rotar") ?>
										</a>
									</div>
								</div>
								<details class="u-mt10" style="font-size: 12px; opacity: 0.85;">
									<summary style="cursor: pointer;"><?= tohtml("URL alternativa con secreto en Query String") ?></summary>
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
	<dialog id="deploy_dialog" class="modal" style="max-width: 560px; padding: 0; margin: auto;">
		<div style="padding: 16px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: space-between;">
			<h2 class="modal-title" style="margin: 0; padding: 0; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
				<i class="bi bi-arrow-repeat icon-green"></i><?= tohtml("Confirmar Despliegue / Git Pull") ?>
			</h2>
			<button type="button" onclick="closeDeployModal()" style="background: none; border: none; color: inherit; cursor: pointer; font-size: 16px; opacity: 0.7; padding: 0;">
				<i class="bi bi-x-lg"></i>
			</button>
		</div>
		<div class="modal-message" style="padding: 18px 20px; text-align: left; line-height: 1.5; font-size: 13px;">
			<p class="u-mb10">
				<?= tohtml("¿Cómo deseas realizar el despliegue para") ?> <strong><?= tohtml($v_domain) ?></strong>?
			</p>
			<div class="u-mb15">
				<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px;">
					<label for="deploy_commit_select" class="form-label u-mb0" style="font-size: 12px;">
						<i class="bi bi-git icon-git u-mr5"></i><?= tohtml("Commit a desplegar") ?>
					</label>
					<button type="button" id="deploy_commits_refresh_btn" class="button button-secondary" style="font-size: 11px; padding: 2px 8px; min-width: auto;" onclick="loadDeployCommits(true)">
						<i id="deploy_commits_refresh_icon" class="bi bi-arrow-clockwise icon-blue u-mr5"></i><?= tohtml("Actualizar commits") ?>
					</button>
				</div>
				<select id="deploy_commit_select" class="form-select" style="font-size: 12px;">
					<option value=""><?= tohtml("Ultimo commit de la rama (" . $v_branch . ")") ?></option>
				</select>
				<small id="deploy_commit_status" class="hint" style="display: block; margin-top: 5px; font-size: 11px;">
					<?= tohtml("Por defecto se despliega el commit mas reciente de la rama.") ?>
				</small>
			</div>
			<div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 6px; padding: 12px; margin-bottom: 12px;">
				<div style="font-weight: 600; margin-bottom: 4px; color: #4ade80; display: flex; align-items: center; gap: 6px;">
					<i class="bi bi-terminal"></i><?= tohtml("Comandos de Construcción (Build Pipeline)") ?>
				</div>
				<?php if (!empty($v_post_deploy)) { ?>
					<div style="font-size: 11px; opacity: 0.85; font-family: monospace; white-space: pre-wrap; max-height: 90px; overflow-y: auto; background: rgba(0, 0, 0, 0.25); padding: 8px; border-radius: 4px; margin-top: 6px;"><?= tohtml($v_post_deploy) ?></div>
				<?php } else { ?>
					<div style="font-size: 11px; opacity: 0.7; font-style: italic; margin-top: 4px;">
						<?= tohtml("No hay comandos de construcción configurados en el pipeline.") ?>
					</div>
				<?php } ?>
			</div>
			<p style="font-size: 12px; opacity: 0.85; margin: 0;">
				<?= tohtml("Puedes ejecutar los comandos del Build Pipeline (Composer, PNPM, Artisan, etc.) o realizar únicamente la actualización de archivos desde Git.") ?>
			</p>
		</div>
		<div class="modal-options" style="padding: 12px 20px; display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px;">
			<button type="button" class="button button-secondary" onclick="closeDeployModal()">
				<?= tohtml("Cancelar") ?>
			</button>
			<button type="button" class="button button-secondary" onclick="executeDeploy(false)">
				<i class="bi bi-download icon-blue u-mr5"></i><?= tohtml("Solo Pull (Omitir Pipeline)") ?>
			</button>
			<button type="button" class="button" onclick="executeDeploy(true)">
				<i class="bi bi-play-fill icon-green u-mr5"></i><?= tohtml("Pull + Ejecutar Pipeline") ?>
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

function toggleTerminalExpand(btn) {
	var buildPre = document.getElementById("build_log_content");
	var whPre = document.getElementById("github_log_content");
	var expanded = buildPre.classList.toggle("is-expanded");
	if (whPre) whPre.classList.toggle("is-expanded", expanded);
	var icon = btn.querySelector("i");
	if (icon) {
		icon.className = expanded ? "bi bi-arrows-collapse" : "bi bi-arrows-expand";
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

var _deployCommitsLoaded = false;

function loadDeployCommits(forceRefresh) {
	var select = document.getElementById("deploy_commit_select");
	var statusEl = document.getElementById("deploy_commit_status");
	var btn = document.getElementById("deploy_commits_refresh_btn");
	var icon = document.getElementById("deploy_commits_refresh_icon");
	if (!select) return;

	if (btn) btn.disabled = true;
	if (icon) icon.classList.add("git-spin");
	if (statusEl) {
		statusEl.textContent = forceRefresh ? "Sincronizando commits desde el repositorio remoto..." : "Cargando commits disponibles...";
	}

	var fetchUrl = "/edit/git/?<?= http_build_query(["domain" => $v_domain, "action" => "fetch_commits", "token" => $_SESSION["token"]] + $git_user_query) ?>" + (forceRefresh ? "&refresh=1" : "&refresh=0");

	fetch(fetchUrl, { credentials: "same-origin", headers: { Accept: "application/json" } })
		.then(function(r) { return r.json(); })
		.then(function(data) {
			if (!data || data.status !== "ok" || !Array.isArray(data.commits)) {
				if (statusEl) statusEl.textContent = (data && data.message) ? data.message : "No se pudieron cargar los commits.";
				return;
			}
			_deployCommitsLoaded = true;
			var previousVal = select.value;
			select.textContent = "";

			var defaultOpt = document.createElement("option");
			defaultOpt.value = "";
			defaultOpt.textContent = "Ultimo commit de la rama (<?= addslashes($v_branch) ?>)";
			select.appendChild(defaultOpt);

			data.commits.forEach(function(c) {
				var opt = document.createElement("option");
				opt.value = c.hash;
				var msg = (c.message || "").length > 65 ? c.message.slice(0, 62) + "..." : (c.message || "");
				var currentTag = c.is_current ? " [Actual]" : "";
				opt.textContent = c.short + " - " + msg + " (" + (c.author || "") + ", " + (c.date || "") + ")" + currentTag;
				if (previousVal && previousVal === c.hash) {
					opt.selected = true;
				}
				select.appendChild(opt);
			});

			if (statusEl) {
				statusEl.textContent = data.commits.length > 0
					? "Mostrando los ultimos " + data.commits.length + " commits disponibles."
					: "No se encontraron commits en esta rama.";
			}
		})
		.catch(function() {
			if (statusEl) statusEl.textContent = "Error al consultar los commits del repositorio.";
		})
		.finally(function() {
			if (btn) btn.disabled = false;
			if (icon) icon.classList.remove("git-spin");
		});
}

function openDeployModal() {
	var dialog = document.getElementById("deploy_dialog");
	if (dialog) dialog.showModal();
	if (!_deployCommitsLoaded) {
		loadDeployCommits(true);
	}
}

function closeDeployModal() {
	var dialog = document.getElementById("deploy_dialog");
	if (dialog) dialog.close();
}

function executeDeploy(runBuild) {
	var commitSelect = document.getElementById("deploy_commit_select");
	var selectedCommit = commitSelect ? commitSelect.value.trim() : "";
	closeDeployModal();
	var spinner = document.querySelector(".js-spinner");
	if (spinner) spinner.classList.add("is-active");
	var baseUrl = "/edit/git/?<?= http_build_query(["domain" => $v_domain, "action" => "pull", "token" => $_SESSION["token"]] + $git_user_query) ?>";
	var url = baseUrl + "&build=" + (runBuild ? "yes" : "no");
	if (selectedCommit) {
		url += "&commit=" + encodeURIComponent(selectedCommit);
	}
	window.location.href = url;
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
	copyTextById("deploy_key_text", "copy_btn_text", "Copiar Clave");
}

function copyTextById(inputId, labelId, defaultLabel) {
	var input = document.getElementById(inputId);
	if (!input) return;
	input.select();
	if (input.setSelectionRange) input.setSelectionRange(0, 99999);
	navigator.clipboard.writeText(input.value);
	var btnText = document.getElementById(labelId);
	if (btnText) {
		btnText.innerText = "Copiado";
		setTimeout(function() { btnText.innerText = defaultLabel; }, 2000);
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
	badge.classList.remove("git-pill--success", "git-pill--failed", "git-pill--running");
	if (status === "failed") {
		badge.classList.add("git-pill--failed");
		badge.innerHTML = "<span id=\"git_deploy_status_text\">Error" + (duration ? " (" + duration + "s)" : "") + "</span>";
	} else if (status === "running") {
		badge.classList.add("git-pill--running");
		badge.innerHTML = "<span class=\"git-pulse-dot\"></span><span id=\"git_deploy_status_text\">En progreso</span>";
	} else {
		badge.classList.add("git-pill--success");
		badge.innerHTML = "<span id=\"git_deploy_status_text\">Éxito" + (duration ? " (" + duration + "s)" : "") + "</span>";
	}
}

function refreshGitLogs(btn) {
	var fetchUrl = "/edit/git/?<?= http_build_query(["domain" => $v_domain, "action" => "fetch_logs", "token" => $_SESSION["token"]] + $git_user_query) ?>";
	var refreshIcon = document.getElementById("git_log_refresh_icon");
	if (btn) btn.disabled = true;
	if (refreshIcon) refreshIcon.classList.add("git-spin");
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
			if (data.last_commit) {
				var cEl = document.getElementById("git_meta_commit");
				if (cEl) cEl.textContent = data.last_commit;
			}
			if (data.last_commit_msg) {
				var mEl = document.getElementById("git_meta_commit_msg");
				if (mEl) mEl.textContent = " — " + data.last_commit_msg;
			}
			if (data.last_commit_author) {
				var aEl = document.getElementById("git_meta_author");
				if (aEl) aEl.textContent = data.last_commit_author;
			}
			if (data.last_commit_date) {
				var dEl = document.getElementById("git_meta_date");
				if (dEl) dEl.textContent = data.last_commit_date;
			}
			var updEl = document.getElementById("git_log_updated_at");
			if (updEl && data.updated_at) {
				updEl.innerHTML = (data.deploy_status === "running" ? "<span class=\"git-pulse-dot\" style=\"color:#f59e0b;\"></span>" : "") + data.updated_at;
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
			if (refreshIcon) refreshIcon.classList.remove("git-spin");
		});
}

document.addEventListener("DOMContentLoaded", function () {
	var ghEl = document.getElementById("github_log_content");
	var buildEl = document.getElementById("build_log_content");
	if (ghEl) ghEl.scrollTop = ghEl.scrollHeight;
	if (buildEl) buildEl.scrollTop = buildEl.scrollHeight;
	if (<?= json_encode($v_last_deploy_status === "running") ?>) {
		var pollCount = 0;
		_gitLogPollTimer = setInterval(function () {
			if (document.hidden) return;
			pollCount++;
			if (pollCount > 60) {
				clearInterval(_gitLogPollTimer);
				_gitLogPollTimer = null;
				return;
			}
			refreshGitLogs();
		}, 3000);
	}
});

function applyLaravelPreset(type, btn) {
	var textarea = document.getElementById("v_post_deploy");
	document.querySelectorAll(".git-preset-btn").forEach(function (el) {
		el.classList.remove("is-selected");
	});
	if (btn && type !== "clear") {
		btn.classList.add("is-selected");
	}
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
