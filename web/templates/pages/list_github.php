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
						<li class="server-summary-item" style="min-width: 240px; flex: 2 1 280px;">
							<span class="server-summary-list-label"><?= tohtml(_("URL de Webhook Global")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($panel_origin . "/api/webhook/github/") ?></span>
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
					</ul>
				</div>
			</div>

			<div class="form-container-wide">
				<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;" class="u-mb15">
					<div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
						<h2 style="margin: 0;"><i class="bi bi-folder-symlink u-mr10"></i><?= tohtml(_("Tus repositorios de GitHub")) ?></h2>
						<div class="gh-filter-pills">
							<button type="button" class="gh-filter-pill is-active" data-filter="all" onclick="setGhFilter('all', this)"><?= tohtml(_("Todos")) ?></button>
							<button type="button" class="gh-filter-pill" data-filter="private" onclick="setGhFilter('private', this)"><?= tohtml(_("Privados")) ?></button>
							<button type="button" class="gh-filter-pill" data-filter="public" onclick="setGhFilter('public', this)"><?= tohtml(_("Públicos")) ?></button>
						</div>
					</div>
					<input type="text" id="gh_repo_search" class="form-control" style="max-width: 320px;" placeholder="<?= tohtml(_("Buscar repositorio...")) ?>" oninput="filterGhRepos()">
				</div>
				<div id="gh_repos_container">
					<p><?= tohtml(_("Cargando repositorios desde GitHub...")) ?></p>
				</div>
				<div id="gh_repos_pagination" style="display: none; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-top: 18px; padding-top: 14px; border-top: 1px solid rgba(128, 128, 128, 0.2);">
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
				const ghCsrfToken = <?= json_encode($_SESSION["token"]) ?>;
				const ghPageSize = 18;
				let ghAllRepos = [];
				let ghFilteredRepos = [];
				let ghCurrentFilter = "all";
				let ghCurrentPage = 1;

				async function loadGhRepos() {
					const box = document.getElementById("gh_repos_container");
					try {
						const res = await fetch("/api/github/repos.php");
						const data = await res.json();
						if (!res.ok || data.status !== "success") {
							box.innerHTML = "<p>" + (data.message || "Error al cargar los repositorios") + "</p>";
							return;
						}
						ghAllRepos = data.repositories || [];
						filterGhRepos();
					} catch (e) {
						box.innerHTML = "<p>Error de red al cargar los repositorios de GitHub.</p>";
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
					const q = (document.getElementById("gh_repo_search").value || "").toLowerCase();
					ghFilteredRepos = ghAllRepos.filter(r => {
						if (ghCurrentFilter === "private" && !r.private) return false;
						if (ghCurrentFilter === "public" && r.private) return false;
						return r.full_name.toLowerCase().includes(q);
					});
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
						box.innerHTML = "<p>No se encontraron repositorios con ese filtro. Haz clic en 'Administrar repositorios en GitHub' para otorgar acceso.</p>";
						if (pagBar) pagBar.style.display = "none";
						return;
					}
					const totalPages = Math.max(1, Math.ceil(ghFilteredRepos.length / ghPageSize));
					if (ghCurrentPage > totalPages) ghCurrentPage = totalPages;
					const start = (ghCurrentPage - 1) * ghPageSize;
					const pageItems = ghFilteredRepos.slice(start, start + ghPageSize);

					let html = "<div class=\"gh-repos-grid\">";
					pageItems.forEach((r, idx) => {
						const safeName = r.full_name.replace(/</g, "&lt;");
						const safeBranch = (r.default_branch || "main").replace(/</g, "&lt;");
						const badge = r.private
							? "<span class=\"badge\" style=\"background:#f59e0b;color:#fff;padding:2px 8px;border-radius:999px;font-size:11px;\">Privado</span>"
							: "<span class=\"badge\" style=\"background:#22c55e;color:#fff;padding:2px 8px;border-radius:999px;font-size:11px;\">Público</span>";
						const pushed = r.pushed_at ? new Date(r.pushed_at).toLocaleDateString() : "";

						html += "<div class=\"gh-repo-card\">";
						html += "<div>";
						html += "<div style=\"display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:6px;\">";
						html += "<strong style=\"word-break:break-word;font-size:14px;\"><i class=\"bi bi-git icon-orange u-mr5\"></i>" + safeName + "</strong> " + badge;
						html += "</div>";
						html += "<div style=\"font-size:12px;opacity:0.75;display:flex;gap:12px;flex-wrap:wrap;\">";
						html += "<span>Rama: <code>" + safeBranch + "</code></span>";
						if (pushed) html += "<span>Actualizado: " + pushed + "</span>";
						html += "</div>";
						html += "</div>";

						html += "<div style=\"display:flex;gap:8px;align-items:center;flex-wrap:wrap;padding-top:10px;border-top:1px solid rgba(128,128,128,0.18);\">";
						if (ghDomains.length > 0) {
							html += "<select id=\"gh_domain_sel_" + idx + "\" class=\"form-select\" style=\"flex:1;min-width:140px;font-size:12px;padding:4px 8px;\">";
							ghDomains.forEach(d => {
								html += "<option value=\"" + d.replace(/"/g, "&quot;") + "\">" + d.replace(/</g, "&lt;") + "</option>";
							});
							html += "</select>";
							html += "<button type=\"button\" class=\"button button-secondary\" style=\"font-size:12px;padding:4px 10px;\" onclick=\"deployGhRepo(" + idx + ", " + JSON.stringify(r.full_name).replace(/"/g, "&quot;") + ", " + JSON.stringify(r.default_branch || "main").replace(/"/g, "&quot;") + ")\"><i class=\"bi bi-rocket-takeoff icon-green u-mr5\"></i>Desplegar</button>";
						}
						html += "<a href=\"" + r.html_url + "\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"button button-secondary\" style=\"font-size:12px;padding:4px 9px;\" title=\"Ver en GitHub\"><i class=\"bi bi-box-arrow-up-right icon-lightblue\"></i></a>";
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

				loadGhRepos();
			</script>
		<?php else: ?>
			<div class="form-container">
				<h2 class="u-mb10"><i class="bi bi-github u-mr10"></i><?= tohtml(_("Conecta tu cuenta de GitHub")) ?></h2>
				<p class="u-mb20"><?= tohtml(_("Inicia sesión en GitHub y selecciona los repositorios que deseas desplegar en tus dominios web con webhooks automáticos y sin llaves SSH manuales.")) ?></p>
				<a href="<?= tohtml($github_connect_url) ?>" class="button">
					<i class="bi bi-github icon-green"></i><?= tohtml(_("Conectar cuenta de GitHub")) ?>
				</a>
			</div>
		<?php endif; ?>
	<?php elseif (!$is_github_admin): ?>
		<div class="form-container">
			<h2 class="u-mb10"><i class="bi bi-github u-mr10"></i><?= tohtml(_("Conecta tu propia cuenta de GitHub")) ?></h2>
			<p class="u-mb20"><?= tohtml(_("Conecta tu cuenta personal de GitHub en un solo clic. GitHub creará una aplicación privada en tu cuenta con acceso de solo lectura a los repositorios que elijas y webhooks automáticos en cada push.")) ?></p>
			<form method="post" action="https://github.com/settings/apps/new?state=<?= urlencode($user_manifest_state) ?>">
				<input type="hidden" name="manifest" value="<?= tohtml($user_github_manifest_json) ?>">
				<button type="submit" class="button">
					<i class="bi bi-github icon-green"></i><?= tohtml(_("Conectar mi GitHub (Configuración en 1 clic)")) ?>
				</button>
			</form>
		</div>
	<?php endif; ?>

</div>
