<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/web/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml(_("Back")) ?>
			</a>
			<?php if (!empty($github_user["CONNECTED"]) && $github_user["CONNECTED"] === "yes"): ?>
				<a href="https://github.com/settings/installations/<?= tohtml($github_user["INSTALLATION_ID"] ?? "") ?>" target="_blank" rel="noopener noreferrer" class="button button-secondary">
					<i class="bi bi-sliders icon-orange"></i><?= tohtml(_("Administrar repositorios en GitHub")) ?>
				</a>
				<a href="/list/github/?action=disconnect&all=<?= ($github_user["APP_SCOPE"] ?? "") === "user" ? "yes" : "no" ?>&token=<?= $_SESSION["token"] ?>" class="button button-secondary" onclick="return confirm('<?= tohtml(_("¿Deseas desconectar tu cuenta de GitHub de HestiaCP?")) ?>');">
					<i class="bi bi-plug icon-red"></i><?= tohtml(_("Desconectar GitHub")) ?>
				</a>
			<?php elseif (!empty($github_connect_url)): ?>
				<a href="<?= tohtml($github_connect_url) ?>" class="button button-secondary">
					<i class="bi bi-github icon-green"></i><?= tohtml(_("Conectar cuenta de GitHub")) ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<?php show_alert_message($_SESSION); ?>

	<?php if ($is_github_admin): ?>
		<div class="server-summary u-mb20">
			<div class="server-summary-icon">
				<i class="bi bi-github"></i>
			</div>
			<div class="server-summary-content" style="min-width: 0;">
				<h1 class="server-summary-title"><?= tohtml(_("Integración GitHub App (Administrador)")) ?></h1>
				<?php if (($github_app["configured"] ?? "no") === "yes"): ?>
					<ul class="server-summary-list" style="flex-wrap: wrap; gap: 12px 20px; justify-content: flex-start;">
						<li class="server-summary-item" style="min-width: 110px; flex: 1 1 120px;">
							<span class="server-summary-list-label"><?= tohtml(_("Estado")) ?></span>
							<span class="server-summary-list-value u-text-bold">
								<span class="status status-active"><?= tohtml(_("Configurada")) ?></span>
							</span>
						</li>
						<li class="server-summary-item" style="min-width: 110px; flex: 1 1 130px;">
							<span class="server-summary-list-label"><?= tohtml(_("Slug de la App")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($github_app["APP_SLUG"] ?? "") ?></span>
						</li>
						<li class="server-summary-item" style="min-width: 90px; flex: 0 1 110px;">
							<span class="server-summary-list-label"><?= tohtml(_("ID de la App")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($github_app["APP_ID"] ?? "") ?></span>
						</li>
						<li class="server-summary-item" style="min-width: 240px; flex: 2 1 300px;">
							<span class="server-summary-list-label"><?= tohtml(_("URL de Webhook Global")) ?></span>
							<span class="server-summary-list-value" style="display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap;">
								<code id="gh_global_webhook_url"><?= tohtml($panel_origin . "/api/webhook/github/") ?></code>
								<button type="button" class="button button-secondary" style="font-size: 11px; padding: 2px 8px;" onclick="copyGlobalWebhookUrl(this)">
									<i class="bi bi-copy u-mr5"></i><span><?= tohtml(_("Copiar")) ?></span>
								</button>
							</span>
						</li>
					</ul>
					<div class="u-mt15">
						<a href="/list/github/?action=delete_app&token=<?= $_SESSION["token"] ?>" class="button button-secondary" onclick="return confirm('<?= tohtml(_("¿Deseas eliminar la configuración global de la GitHub App en este servidor?")) ?>');">
							<i class="bi bi-trash icon-red"></i><?= tohtml(_("Eliminar configuración de GitHub App")) ?>
						</a>
					</div>
				<?php else: ?>
					<p class="u-mb15"><?= tohtml(_("Crea una GitHub App en un clic (como Dokploy y Vercel). GitHub configurará automáticamente los permisos de solo lectura, el webhook global y devolverá las credenciales a HestiaCP.")) ?></p>
					<form method="post" action="https://github.com/settings/apps/new?state=<?= urlencode($manifest_state) ?>">
						<input type="hidden" name="manifest" value="<?= tohtml($github_manifest_json) ?>">
						<button type="submit" class="button">
							<i class="bi bi-github icon-green"></i><?= tohtml(_("Crear GitHub App (Configuración en 1 clic)")) ?>
						</button>
					</form>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if (($github_user["APP_CONFIGURED"] ?? "no") === "yes"): ?>
		<?php if (($github_user["CONNECTED"] ?? "no") === "yes"): ?>
			<div class="server-summary u-mb20">
				<div class="server-summary-icon">
					<i class="bi bi-check-circle icon-green"></i>
				</div>
				<div class="server-summary-content" style="min-width: 0;">
					<h2 class="server-summary-title"><?= tohtml(_("Cuenta de GitHub conectada")) ?>: <?= tohtml($github_user["ACCOUNT_LOGIN"] ?? "GitHub") ?></h2>
					<ul class="server-summary-list" style="flex-wrap: wrap; gap: 12px 20px; justify-content: flex-start;">
						<li class="server-summary-item" style="min-width: 140px; flex: 1 1 160px;">
							<span class="server-summary-list-label"><?= tohtml(_("ID de Instalación")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($github_user["INSTALLATION_ID"] ?? "") ?></span>
						</li>
						<li class="server-summary-item" style="min-width: 140px; flex: 1 1 160px;">
							<span class="server-summary-list-label"><?= tohtml(_("Conectada desde")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($github_user["DATE"] ?? "") ?></span>
						</li>
						<li class="server-summary-item" style="min-width: 140px; flex: 1 1 160px;">
							<span class="server-summary-list-label"><?= tohtml(_("Dominios vinculados")) ?></span>
							<span class="server-summary-list-value"><?= count($github_repo_domains ?? []) ?></span>
						</li>
					</ul>
				</div>
			</div>

			<div class="form-container-wide">
				<div class="gh-repos-toolbar">
					<div class="gh-toolbar-left">
						<h2 style="margin: 0; display: flex; align-items: center; gap: 8px;">
							<i class="bi bi-folder-symlink icon-blue"></i><?= tohtml(_("Tus repositorios de GitHub")) ?>
						</h2>
						<div class="gh-filter-pills">
							<button type="button" class="gh-filter-pill is-active" data-filter="all" onclick="setGhFilter('all', this)">
								<?= tohtml(_("Todos")) ?> <span class="gh-filter-count" id="gh_count_all"></span>
							</button>
							<button type="button" class="gh-filter-pill" data-filter="private" onclick="setGhFilter('private', this)">
								<?= tohtml(_("Privados")) ?> <span class="gh-filter-count" id="gh_count_private"></span>
							</button>
							<button type="button" class="gh-filter-pill" data-filter="public" onclick="setGhFilter('public', this)">
								<?= tohtml(_("Públicos")) ?> <span class="gh-filter-count" id="gh_count_public"></span>
							</button>
							<button type="button" class="gh-filter-pill" data-filter="linked" onclick="setGhFilter('linked', this)">
								<?= tohtml(_("Vinculados")) ?> <span class="gh-filter-count" id="gh_count_linked"></span>
							</button>
						</div>
					</div>
					<div class="gh-toolbar-right">
						<input
							type="search"
							id="gh_repo_search"
							class="form-control"
							style="max-width: 260px; font-size: 13px;"
							placeholder="<?= tohtml(_("Buscar repositorio...")) ?>"
							oninput="filterGhRepos()"
						>
						<select id="gh_repo_sort" class="form-select" style="width: auto; font-size: 12px; padding: 6px 10px;" onchange="filterGhRepos()">
							<option value="pushed"><?= tohtml(_("Más recientes")) ?></option>
							<option value="name"><?= tohtml(_("Nombre A-Z")) ?></option>
						</select>
						<button type="button" id="gh_refresh_btn" class="button button-secondary" style="font-size: 12px; padding: 6px 12px;" onclick="loadGhRepos(true)" title="<?= tohtml(_("Sincronizar ahora desde GitHub")) ?>">
							<i id="gh_refresh_icon" class="bi bi-arrow-clockwise icon-blue u-mr5"></i><?= tohtml(_("Sincronizar")) ?>
						</button>
					</div>
				</div>

				<div id="gh_sync_meta" style="font-size: 12px; opacity: 0.7; margin-bottom: 12px; display: none;"></div>

				<div id="gh_repos_container">
					<div class="gh-repos-grid">
						<?php for ($s = 0; $s < 6; $s++): ?>
							<div class="gh-skeleton-card">
								<div style="display: flex; justify-content: space-between; gap: 10px;">
									<div class="gh-skeleton-line" style="width: 62%; height: 15px;"></div>
									<div class="gh-skeleton-line" style="width: 58px; height: 18px; border-radius: 999px;"></div>
								</div>
								<div class="gh-skeleton-line" style="width: 45%;"></div>
								<div style="display: flex; gap: 8px; padding-top: 8px;">
									<div class="gh-skeleton-line" style="flex: 1; height: 28px;"></div>
									<div class="gh-skeleton-line" style="width: 90px; height: 28px;"></div>
								</div>
							</div>
						<?php endfor; ?>
					</div>
				</div>

				<div id="gh_repos_pagination" class="gh-pagination-bar">
					<span id="gh_page_info" style="font-size: 13px; opacity: 0.8;"></span>
					<div style="display: flex; gap: 8px; align-items: center;">
						<button type="button" id="gh_prev_btn" class="button button-secondary" style="font-size: 12px; padding: 5px 12px;" onclick="changeGhPage(-1)">
							<i class="bi bi-chevron-left u-mr5"></i><?= tohtml(_("Anterior")) ?>
						</button>
						<button type="button" id="gh_next_btn" class="button button-secondary" style="font-size: 12px; padding: 5px 12px;" onclick="changeGhPage(1)">
							<?= tohtml(_("Siguiente")) ?><i class="bi bi-chevron-right u-ml5"></i>
						</button>
					</div>
				</div>
			</div>

			<script>
				const ghDomains = <?= json_encode(array_keys($user_domains)) ?>;
				const ghLinkedMap = <?= json_encode($github_repo_domains ?? new stdClass()) ?>;
				const ghCsrfToken = <?= json_encode($_SESSION["token"]) ?>;
				const ghCacheKey = "hst_gh_repos_" + <?= json_encode($user_plain) ?>;
				const ghPageSize = 18;
				let ghAllRepos = [];
				let ghFilteredRepos = [];
				let ghCurrentFilter = "all";
				let ghCurrentPage = 1;

				function escapeHtml(str) {
					return String(str || "")
						.replace(/&/g, "&amp;")
						.replace(/</g, "&lt;")
						.replace(/>/g, "&gt;")
						.replace(/"/g, "&quot;");
				}

				function formatRelativeDate(isoStr) {
					if (!isoStr) return "";
					const ts = Date.parse(isoStr);
					if (Number.isNaN(ts)) return "";
					const diffSec = Math.max(0, Math.floor((Date.now() - ts) / 1000));
					if (diffSec < 60) return "Hace instantes";
					const diffMin = Math.floor(diffSec / 60);
					if (diffMin < 60) return "Hace " + diffMin + " min";
					const diffHr = Math.floor(diffMin / 60);
					if (diffHr < 24) return "Hace " + diffHr + " h";
					const diffDay = Math.floor(diffHr / 24);
					if (diffDay < 30) return "Hace " + diffDay + (diffDay === 1 ? " día" : " días");
					return new Date(ts).toLocaleDateString();
				}

				function getLinkedDomains(fullName) {
					const key = String(fullName || "").toLowerCase();
					return Array.isArray(ghLinkedMap[key]) ? ghLinkedMap[key] : [];
				}

				function updateFilterCounts() {
					let priv = 0;
					let pub = 0;
					let linked = 0;
					ghAllRepos.forEach(r => {
						if (r.private) priv++;
						else pub++;
						if (getLinkedDomains(r.full_name).length > 0) linked++;
					});
					const setTxt = (id, val) => {
						const el = document.getElementById(id);
						if (el) el.textContent = "(" + val + ")";
					};
					setTxt("gh_count_all", ghAllRepos.length);
					setTxt("gh_count_private", priv);
					setTxt("gh_count_public", pub);
					setTxt("gh_count_linked", linked);
				}

				function setSyncMeta(cached, cachedAt) {
					const el = document.getElementById("gh_sync_meta");
					if (!el) return;
					const ts = cachedAt ? new Date(cachedAt * 1000).toLocaleTimeString() : new Date().toLocaleTimeString();
					el.style.display = "block";
					el.textContent = (cached ? "Caché local rápida" : "Sincronizado con GitHub") + " — " + ts;
				}

				function renderSkeletons() {
					const box = document.getElementById("gh_repos_container");
					if (!box) return;
					let html = "<div class=\"gh-repos-grid\">";
					for (let i = 0; i < 6; i++) {
						html += "<div class=\"gh-skeleton-card\">";
						html += "<div style=\"display:flex;justify-content:space-between;gap:10px;\"><div class=\"gh-skeleton-line\" style=\"width:62%;height:15px;\"></div><div class=\"gh-skeleton-line\" style=\"width:58px;height:18px;border-radius:999px;\"></div></div>";
						html += "<div class=\"gh-skeleton-line\" style=\"width:45%;\"></div>";
						html += "<div style=\"display:flex;gap:8px;padding-top:8px;\"><div class=\"gh-skeleton-line\" style=\"flex:1;height:28px;\"></div><div class=\"gh-skeleton-line\" style=\"width:90px;height:28px;\"></div></div>";
						html += "</div>";
					}
					html += "</div>";
					box.innerHTML = html;
				}

				async function loadGhRepos(forceRefresh) {
					const box = document.getElementById("gh_repos_container");
					const refreshBtn = document.getElementById("gh_refresh_btn");
					const refreshIcon = document.getElementById("gh_refresh_icon");

					// Stale-while-revalidate from sessionStorage for instant UI
					if (!forceRefresh) {
						try {
							const raw = sessionStorage.getItem(ghCacheKey);
							if (raw) {
								const cachedObj = JSON.parse(raw);
								if (Array.isArray(cachedObj.repositories) && cachedObj.repositories.length > 0) {
									ghAllRepos = cachedObj.repositories;
									updateFilterCounts();
									filterGhRepos();
									setSyncMeta(true, cachedObj.cached_at || Math.floor(Date.now() / 1000));
								}
							}
						} catch (_) {}
					} else {
						renderSkeletons();
					}

					if (refreshBtn) refreshBtn.disabled = true;
					if (refreshIcon) refreshIcon.classList.add("git-spin");

					try {
						const url = "/api/github/repos.php" + (forceRefresh ? "?refresh=1" : "");
						const res = await fetch(url, { credentials: "same-origin" });
						const data = await res.json();
						if (!res.ok || data.status !== "success") {
							if (!ghAllRepos.length) {
								box.innerHTML = "<div class=\"gh-empty-state\"><i class=\"bi bi-exclamation-triangle icon-orange\" style=\"font-size:28px;\"></i><p class=\"u-mt10\">" + escapeHtml(data.message || "Error al cargar los repositorios") + "</p></div>";
							}
							return;
						}
						ghAllRepos = data.repositories || [];
						try {
							sessionStorage.setItem(ghCacheKey, JSON.stringify({
								repositories: ghAllRepos,
								cached_at: data.cached_at || Math.floor(Date.now() / 1000),
							}));
						} catch (_) {}
						updateFilterCounts();
						filterGhRepos();
						setSyncMeta(Boolean(data.cached), data.cached_at);
					} catch (e) {
						if (!ghAllRepos.length) {
							box.innerHTML = "<div class=\"gh-empty-state\"><i class=\"bi bi-wifi-off icon-red\" style=\"font-size:28px;\"></i><p class=\"u-mt10\">Error de red al cargar los repositorios de GitHub.</p></div>";
						}
					} finally {
						if (refreshBtn) refreshBtn.disabled = false;
						if (refreshIcon) refreshIcon.classList.remove("git-spin");
					}
				}

				function setGhFilter(filter, btn) {
					ghCurrentFilter = filter;
					ghCurrentPage = 1;
					document.querySelectorAll(".gh-filter-pill").forEach(p => p.classList.remove("is-active"));
					if (btn) btn.classList.add("is-active");
					filterGhRepos();
				}

				function filterGhRepos() {
					const q = (document.getElementById("gh_repo_search").value || "").trim().toLowerCase();
					const sortBy = (document.getElementById("gh_repo_sort")?.value) || "pushed";

					ghFilteredRepos = ghAllRepos.filter(r => {
						if (ghCurrentFilter === "private" && !r.private) return false;
						if (ghCurrentFilter === "public" && r.private) return false;
						if (ghCurrentFilter === "linked" && getLinkedDomains(r.full_name).length === 0) return false;
						return !q || r.full_name.toLowerCase().includes(q);
					});

					if (sortBy === "name") {
						ghFilteredRepos.sort((a, b) => a.full_name.localeCompare(b.full_name));
					} else {
						ghFilteredRepos.sort((a, b) => String(b.pushed_at || "").localeCompare(String(a.pushed_at || "")));
					}

					ghCurrentPage = 1;
					renderGhRepos();
				}

				function changeGhPage(delta) {
					const totalPages = Math.max(1, Math.ceil(ghFilteredRepos.length / ghPageSize));
					const next = ghCurrentPage + delta;
					if (next < 1 || next > totalPages) return;
					ghCurrentPage = next;
					renderGhRepos();
					const box = document.getElementById("gh_repos_container");
					if (box) box.scrollIntoView({ behavior: "smooth", block: "start" });
				}

				function deployGhRepo(idx, fullName, defaultBranch) {
					const sel = document.getElementById("gh_domain_sel_" + idx);
					const domain = sel ? sel.value : (ghDomains[0] || "");
					if (!domain) return;
					const url = "/edit/git/?domain=" + encodeURIComponent(domain) +
						"&prefill_repo=" + encodeURIComponent(fullName) +
						"&prefill_branch=" + encodeURIComponent(defaultBranch || "main") +
						"&token=" + encodeURIComponent(ghCsrfToken);
					window.location.href = url;
				}

				function renderGhRepos() {
					const box = document.getElementById("gh_repos_container");
					const pagBar = document.getElementById("gh_repos_pagination");
					if (!ghFilteredRepos.length) {
						box.innerHTML = "<div class=\"gh-empty-state\"><i class=\"bi bi-folder-x\" style=\"font-size:28px;opacity:0.6;\"></i><p class=\"u-mt10 u-mb10\">No se encontraron repositorios con el filtro actual.</p><p style=\"font-size:12px;opacity:0.75;margin:0;\">Prueba otra búsqueda o haz clic en \"Administrar repositorios en GitHub\" para otorgar acceso.</p></div>";
						if (pagBar) pagBar.style.display = "none";
						return;
					}
					const totalPages = Math.max(1, Math.ceil(ghFilteredRepos.length / ghPageSize));
					if (ghCurrentPage > totalPages) ghCurrentPage = totalPages;
					const start = (ghCurrentPage - 1) * ghPageSize;
					const pageItems = ghFilteredRepos.slice(start, start + ghPageSize);

					let html = "<div class=\"gh-repos-grid\">";
					pageItems.forEach((r, idx) => {
						const parts = String(r.full_name || "").split("/");
						const ownerHtml = parts.length > 1 ? "<span class=\"gh-repo-owner\">" + escapeHtml(parts[0]) + "/</span>" + escapeHtml(parts.slice(1).join("/")) : escapeHtml(r.full_name);
						const safeBranch = escapeHtml(r.default_branch || "main");
						const badge = r.private
							? "<span class=\"gh-badge gh-badge--private\"><i class=\"bi bi-lock-fill\"></i>Privado</span>"
							: "<span class=\"gh-badge gh-badge--public\"><i class=\"bi bi-globe2\"></i>Público</span>";
						const pushed = formatRelativeDate(r.pushed_at);
						const linkedDomains = getLinkedDomains(r.full_name);
						const isLinked = linkedDomains.length > 0;

						html += "<div class=\"gh-repo-card" + (isLinked ? " is-linked" : "") + "\">";
						html += "<div>";
						html += "<div class=\"gh-repo-head\">";
						html += "<div class=\"gh-repo-name\"><i class=\"bi bi-git icon-git u-mr5\"></i>" + ownerHtml + "</div>" + badge;
						html += "</div>";
						html += "<div class=\"gh-repo-meta\">";
						html += "<span><i class=\"bi bi-diagram-2 u-mr5\"></i><code>" + safeBranch + "</code></span>";
						if (pushed) html += "<span title=\"" + escapeHtml(r.pushed_at) + "\"><i class=\"bi bi-clock u-mr5\"></i>" + escapeHtml(pushed) + "</span>";
						html += "</div>";

						if (isLinked) {
							html += "<div class=\"gh-repo-linked-bar u-mt10\">";
							html += "<span><i class=\"bi bi-check-circle-fill icon-green u-mr5\"></i><strong>" + escapeHtml(linkedDomains[0]) + "</strong>" + (linkedDomains.length > 1 ? " +" + (linkedDomains.length - 1) : "") + "</span>";
							html += "<a href=\"/edit/git/?domain=" + encodeURIComponent(linkedDomains[0]) + "\" style=\"font-weight:600;text-decoration:none;\">Gestionar <i class=\"bi bi-arrow-right\"></i></a>";
							html += "</div>";
						}
						html += "</div>";

						html += "<div class=\"gh-repo-actions\">";
						if (ghDomains.length > 0) {
							html += "<select id=\"gh_domain_sel_" + idx + "\" class=\"form-select\" style=\"flex:1;min-width:140px;font-size:12px;padding:4px 8px;\">";
							ghDomains.forEach(d => {
								html += "<option value=\"" + escapeHtml(d) + "\">" + escapeHtml(d) + "</option>";
							});
							html += "</select>";
							html += "<button type=\"button\" class=\"button button-secondary\" style=\"font-size:12px;padding:5px 11px;\" onclick=\"deployGhRepo(" + idx + ", " + JSON.stringify(r.full_name).replace(/"/g, "&quot;") + ", " + JSON.stringify(r.default_branch || "main").replace(/"/g, "&quot;") + ")\"><i class=\"bi bi-rocket-takeoff icon-green u-mr5\"></i>Desplegar</button>";
						} else {
							html += "<a href=\"/add/web/\" class=\"button button-secondary\" style=\"font-size:12px;padding:5px 11px;flex:1;text-align:center;\"><i class=\"bi bi-plus-circle icon-green u-mr5\"></i>Crear dominio web</a>";
						}
						html += "<a href=\"" + escapeHtml(r.html_url) + "\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"button button-secondary\" style=\"font-size:12px;padding:5px 9px;\" title=\"Ver en GitHub\"><i class=\"bi bi-box-arrow-up-right icon-lightblue\"></i></a>";
						html += "</div>";
						html += "</div>";
					});
					html += "</div>";
					box.innerHTML = html;

					if (pagBar) {
						pagBar.style.display = "flex";
						document.getElementById("gh_page_info").textContent =
							"Mostrando " + (start + 1) + "-" + (start + pageItems.length) + " de " + ghFilteredRepos.length + " repositorios (Página " + ghCurrentPage + " de " + totalPages + ")";
						document.getElementById("gh_prev_btn").disabled = ghCurrentPage <= 1;
						document.getElementById("gh_next_btn").disabled = ghCurrentPage >= totalPages;
					}
				}

				loadGhRepos(false);
			</script>
		<?php else: ?>
			<div class="git-card" style="max-width: 640px;">
				<h2 class="git-card-title u-mb10"><i class="bi bi-github"></i><?= tohtml(_("Conecta tu cuenta de GitHub")) ?></h2>
				<p class="u-mb20" style="font-size: 13.5px; opacity: 0.85; line-height: 1.55;"><?= tohtml(_("Inicia sesión en GitHub y selecciona los repositorios que deseas desplegar en tus dominios web con webhooks automáticos y sin llaves SSH manuales.")) ?></p>
				<a href="<?= tohtml($github_connect_url) ?>" class="button">
					<i class="bi bi-github icon-green"></i><?= tohtml(_("Conectar cuenta de GitHub")) ?>
				</a>
			</div>
		<?php endif; ?>
	<?php elseif (!$is_github_admin): ?>
		<div class="git-card" style="max-width: 640px;">
			<h2 class="git-card-title u-mb10"><i class="bi bi-github"></i><?= tohtml(_("Conecta tu propia cuenta de GitHub")) ?></h2>
			<p class="u-mb20" style="font-size: 13.5px; opacity: 0.85; line-height: 1.55;"><?= tohtml(_("Conecta tu cuenta personal de GitHub en un solo clic. GitHub creará una aplicación privada en tu cuenta con acceso de solo lectura a los repositorios que elijas y webhooks automáticos en cada push.")) ?></p>
			<form method="post" action="https://github.com/settings/apps/new?state=<?= urlencode($user_manifest_state) ?>">
				<input type="hidden" name="manifest" value="<?= tohtml($user_github_manifest_json) ?>">
				<button type="submit" class="button">
					<i class="bi bi-github icon-green"></i><?= tohtml(_("Conectar mi GitHub (Configuración en 1 clic)")) ?>
				</button>
			</form>
		</div>
	<?php endif; ?>

</div>

<script>
function copyGlobalWebhookUrl(btn) {
	var el = document.getElementById("gh_global_webhook_url");
	if (!el) return;
	navigator.clipboard.writeText(el.textContent || "");
	var span = btn.querySelector("span");
	if (span) {
		var orig = span.textContent;
		span.textContent = "Copiado";
		setTimeout(function() { span.textContent = orig; }, 1800);
	}
}
</script>
