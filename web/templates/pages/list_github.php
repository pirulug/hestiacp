<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/web/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml(_("Back")) ?>
			</a>
			<?php if (!empty($github_user["CONNECTED"]) && $github_user["CONNECTED"] === "yes"): ?>
				<a href="https://github.com/settings/installations/<?= tohtml($github_user["INSTALLATION_ID"] ?? "") ?>" target="_blank" rel="noopener noreferrer" class="button button-secondary">
					<i class="bi bi-sliders icon-orange"></i><?= tohtml(_("Manage Repositories on GitHub")) ?>
				</a>
				<a href="/list/github/?action=disconnect&all=<?= ($github_user["APP_SCOPE"] ?? "") === "user" ? "yes" : "no" ?>&token=<?= $_SESSION["token"] ?>" class="button button-secondary" onclick="return confirm('<?= tohtml(_("Disconnect your GitHub account from HestiaCP?")) ?>');">
					<i class="bi bi-plug icon-red"></i><?= tohtml(_("Disconnect GitHub")) ?>
				</a>
			<?php elseif (!empty($github_connect_url)): ?>
				<a href="<?= tohtml($github_connect_url) ?>" class="button button-secondary">
					<i class="bi bi-github icon-green"></i><?= tohtml(_("Connect GitHub Account")) ?>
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
				<h1 class="server-summary-title"><?= tohtml(_("GitHub App Integration (Admin)")) ?></h1>
				<?php if (($github_app["configured"] ?? "no") === "yes"): ?>
					<ul class="server-summary-list" style="flex-wrap: wrap; gap: 12px 20px; justify-content: flex-start;">
						<li class="server-summary-item" style="min-width: 110px; flex: 1 1 120px;">
							<span class="server-summary-list-label"><?= tohtml(_("Status")) ?></span>
							<span class="server-summary-list-value u-text-bold">
								<span class="status status-active"><?= tohtml(_("Configured")) ?></span>
							</span>
						</li>
						<li class="server-summary-item" style="min-width: 110px; flex: 1 1 130px;">
							<span class="server-summary-list-label"><?= tohtml(_("App Slug")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($github_app["APP_SLUG"] ?? "") ?></span>
						</li>
						<li class="server-summary-item" style="min-width: 90px; flex: 0 1 110px;">
							<span class="server-summary-list-label"><?= tohtml(_("App ID")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($github_app["APP_ID"] ?? "") ?></span>
						</li>
						<li class="server-summary-item" style="min-width: 240px; flex: 2 1 280px;">
							<span class="server-summary-list-label"><?= tohtml(_("Global Webhook URL")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($panel_origin . "/api/webhook/github/") ?></span>
						</li>
					</ul>
					<div class="u-mt15">
						<a href="/list/github/?action=delete_app&token=<?= $_SESSION["token"] ?>" class="button button-secondary" onclick="return confirm('<?= tohtml(_("Remove the system GitHub App configuration from this server?")) ?>');">
							<i class="bi bi-trash icon-red"></i><?= tohtml(_("Delete GitHub App Config")) ?>
						</a>
					</div>
				<?php else: ?>
					<p class="u-mb15"><?= tohtml(_("Create a GitHub App in one click (like Dokploy and Vercel). GitHub will automatically configure read-only repository permissions, the global webhook, and return credentials directly to HestiaCP.")) ?></p>
					<form method="post" action="https://github.com/settings/apps/new?state=<?= urlencode($manifest_state) ?>">
						<input type="hidden" name="manifest" value="<?= tohtml($github_manifest_json) ?>">
						<button type="submit" class="button">
							<i class="bi bi-github icon-green"></i><?= tohtml(_("Create GitHub App (1-Click Setup)")) ?>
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
					<h2 class="server-summary-title"><?= tohtml(_("Connected GitHub Account")) ?>: <?= tohtml($github_user["ACCOUNT_LOGIN"] ?? "GitHub") ?></h2>
					<ul class="server-summary-list" style="flex-wrap: wrap; gap: 12px 20px; justify-content: flex-start;">
						<li class="server-summary-item" style="min-width: 140px; flex: 1 1 160px;">
							<span class="server-summary-list-label"><?= tohtml(_("Installation ID")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($github_user["INSTALLATION_ID"] ?? "") ?></span>
						</li>
						<li class="server-summary-item" style="min-width: 140px; flex: 1 1 160px;">
							<span class="server-summary-list-label"><?= tohtml(_("Connected Since")) ?></span>
							<span class="server-summary-list-value"><?= tohtml($github_user["DATE"] ?? "") ?></span>
						</li>
					</ul>
				</div>
			</div>

			<div class="form-container">
				<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;" class="u-mb15">
					<h2 style="margin: 0;"><i class="bi bi-folder-symlink u-mr10"></i><?= tohtml(_("Your GitHub Repositories")) ?></h2>
					<input type="text" id="gh_repo_search" class="form-control" style="max-width: 300px;" placeholder="<?= tohtml(_("Filter repositories...")) ?>" oninput="filterGhRepos()">
				</div>
				<div id="gh_repos_container">
					<p><?= tohtml(_("Loading repositories from GitHub...")) ?></p>
				</div>
			</div>

			<script>
				const ghDomains = <?= json_encode(array_keys($user_domains)) ?>;
				const ghCsrfToken = <?= json_encode($_SESSION["token"]) ?>;
				let ghAllRepos = [];

				async function loadGhRepos() {
					const box = document.getElementById("gh_repos_container");
					try {
						const res = await fetch("/api/github/repos.php");
						const data = await res.json();
						if (!res.ok || data.status !== "success") {
							box.innerHTML = "<p>" + (data.message || "Error loading repositories") + "</p>";
							return;
						}
						ghAllRepos = data.repositories || [];
						renderGhRepos(ghAllRepos);
					} catch (e) {
						box.innerHTML = "<p>Network error loading GitHub repositories.</p>";
					}
				}

				function filterGhRepos() {
					const q = (document.getElementById("gh_repo_search").value || "").toLowerCase();
					renderGhRepos(ghAllRepos.filter(r => r.full_name.toLowerCase().includes(q)));
				}

				function renderGhRepos(repos) {
					const box = document.getElementById("gh_repos_container");
					if (!repos.length) {
						box.innerHTML = "<p>No repositories found. Click 'Manage Repositories on GitHub' to grant access.</p>";
						return;
					}
					let html = "<div style=\"display: grid; gap: 10px;\">";
					repos.forEach(r => {
						const badge = r.private ? "<span class=\"badge\" style=\"background:#f59e0b;color:#fff;padding:2px 6px;border-radius:4px;font-size:11px;\">Private</span>" : "<span class=\"badge\" style=\"background:#22c55e;color:#fff;padding:2px 6px;border-radius:4px;font-size:11px;\">Public</span>";
						let deployLink = "";
						if (ghDomains.length > 0) {
							deployLink = "<a class=\"button button-secondary\" style=\"font-size:12px;padding:4px 10px;\" href=\"/edit/git/?domain=" + encodeURIComponent(ghDomains[0]) + "&token=" + encodeURIComponent(ghCsrfToken) + "\"><i class=\"bi bi-rocket-takeoff icon-green u-mr5\"></i>Deploy to Web</a>";
						}
						html += "<div style=\"display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:12px;border:1px solid rgba(128,128,128,0.25);border-radius:6px;\">";
						html += "<div><strong>" + r.full_name.replace(/</g, "&lt;") + "</strong> " + badge + "<div style=\"font-size:12px;opacity:0.75;\">Default branch: <code>" + (r.default_branch || "main") + "</code></div></div>";
						html += "<div style=\"display:flex;gap:8px;align-items:center;\"><a href=\"" + r.html_url + "\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"button button-secondary\" style=\"font-size:12px;padding:4px 10px;\"><i class=\"bi bi-box-arrow-up-right icon-lightblue\"></i></a>" + deployLink + "</div>";
						html += "</div>";
					});
					html += "</div>";
					box.innerHTML = html;
				}

				loadGhRepos();
			</script>
		<?php else: ?>
			<div class="form-container">
				<h2 class="u-mb10"><i class="bi bi-github u-mr10"></i><?= tohtml(_("Connect Your GitHub Account")) ?></h2>
				<p class="u-mb20"><?= tohtml(_("Sign in to GitHub and select the repositories you want to deploy on your web domains with automatic webhooks and zero manual SSH keys.")) ?></p>
				<a href="<?= tohtml($github_connect_url) ?>" class="button">
					<i class="bi bi-github icon-green"></i><?= tohtml(_("Connect GitHub Account")) ?>
				</a>
			</div>
		<?php endif; ?>
	<?php elseif (!$is_github_admin): ?>
		<div class="form-container">
			<h2 class="u-mb10"><i class="bi bi-github u-mr10"></i><?= tohtml(_("Connect Your Own GitHub Account")) ?></h2>
			<p class="u-mb20"><?= tohtml(_("Connect your personal GitHub account in one click. GitHub will create a private app on your account with read-only access to the repositories you choose and automatic push webhooks.")) ?></p>
			<form method="post" action="https://github.com/settings/apps/new?state=<?= urlencode($user_manifest_state) ?>">
				<input type="hidden" name="manifest" value="<?= tohtml($user_github_manifest_json) ?>">
				<button type="submit" class="button">
					<i class="bi bi-github icon-green"></i><?= tohtml(_("Connect My GitHub (1-Click Setup)")) ?>
				</button>
			</form>
		</div>
	<?php endif; ?>

</div>
