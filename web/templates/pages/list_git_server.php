<?php
$default_scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
$raw_host = $_SERVER["HTTP_HOST"] ?? gethostname();
$default_hostname = preg_replace("/:[0-9]+$/", "", $raw_host);
$default_root_url = $default_scheme . "://" . $default_hostname . "/git/";
?>
<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/server/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml(_("Back")) ?>
			</a>
			<?php if (!empty($git_server)): ?>
				<?php if (!empty($git_server["ROOT_URL"])): ?>
					<a href="<?= tohtml($git_server["ROOT_URL"]) ?>" target="_blank" rel="noopener noreferrer" class="button button-secondary">
						<i class="bi bi-box-arrow-up-right icon-lightblue"></i><?= tohtml(_("Abrir Forgejo")) ?>
					</a>
				<?php endif; ?>
				<?php if (($git_server["STATUS"] ?? "") === "running"): ?>
					<a href="/list/git-server/?action=restart&token=<?= $_SESSION["token"] ?>" class="button button-secondary">
						<i class="bi bi-arrow-clockwise icon-orange"></i><?= tohtml(_("Reiniciar")) ?>
					</a>
					<a href="/list/git-server/?action=stop&token=<?= $_SESSION["token"] ?>" class="button button-secondary">
						<i class="bi bi-pause-circle icon-yellow"></i><?= tohtml(_("Detener")) ?>
					</a>
				<?php else: ?>
					<a href="/list/git-server/?action=start&token=<?= $_SESSION["token"] ?>" class="button button-secondary">
						<i class="bi bi-play-circle icon-green"></i><?= tohtml(_("Iniciar")) ?>
					</a>
				<?php endif; ?>
				<a href="/list/git-server/?action=delete&token=<?= $_SESSION["token"] ?>" class="button button-secondary" onclick="return confirm('<?= tohtml(_("¿Detener y desactivar Forgejo? Los repositorios en /var/lib/forgejo y la base de datos se conservarán.")) ?>');">
					<i class="bi bi-trash icon-red"></i><?= tohtml(_("Desinstalar")) ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<?php show_alert_message($_SESSION); ?>

	<?php if (!empty($git_server)): ?>
		<div class="server-summary u-mb20">
			<div class="server-summary-icon">
				<i class="bi bi-git"></i>
			</div>
			<div class="server-summary-content" style="min-width: 0;">
				<h1 class="server-summary-title"><?= tohtml(_("Servidor Git Autohosteado (Forgejo)")) ?></h1>
				<ul class="server-summary-list" style="flex-wrap: wrap; gap: 12px 20px; justify-content: flex-start;">
					<li class="server-summary-item" style="min-width: 110px; flex: 1 1 120px;">
						<span class="server-summary-list-label"><?= tohtml(_("Estado")) ?></span>
						<span class="server-summary-list-value u-text-bold">
							<?php if (($git_server["STATUS"] ?? "") === "running"): ?>
								<span class="status status-active"><?= tohtml(_("Activo")) ?></span>
							<?php else: ?>
								<span class="status status-suspended"><?= tohtml(_("Detenido")) ?></span>
							<?php endif; ?>
						</span>
					</li>
					<li class="server-summary-item" style="min-width: 100px; flex: 1 1 110px;">
						<span class="server-summary-list-label"><?= tohtml(_("Versión")) ?></span>
						<span class="server-summary-list-value"><?= tohtml($git_server["VERSION"] ?? "desconocida") ?></span>
					</li>
					<li class="server-summary-item" style="min-width: 120px; flex: 1 1 140px;">
						<span class="server-summary-list-label"><?= tohtml(_("Puerto interno")) ?></span>
						<span class="server-summary-list-value">127.0.0.1:<?= tohtml($git_server["PORT"] ?? "3000") ?></span>
					</li>
					<li class="server-summary-item" style="min-width: 90px; flex: 0 1 110px;">
						<span class="server-summary-list-label"><?= tohtml(_("Repositorios")) ?></span>
						<span class="server-summary-list-value"><?= tohtml($git_server["REPOS"] ?? "0") ?></span>
					</li>
					<li class="server-summary-item" style="min-width: 90px; flex: 0 1 110px;">
						<span class="server-summary-list-label"><?= tohtml(_("Disco")) ?></span>
						<span class="server-summary-list-value"><?= tohtml($git_server["DISK_USAGE"] ?? "0M") ?></span>
					</li>
					<li class="server-summary-item" style="min-width: 140px; flex: 1 1 160px;">
						<span class="server-summary-list-label"><?= tohtml(_("Subdominio")) ?></span>
						<span class="server-summary-list-value">
							<?php if (!empty($git_server["DOMAIN"])): ?>
								<?= tohtml($git_server["DOMAIN"]) ?> (SSL: <?= ($git_server["SSL"] ?? "no") === "yes" ? tohtml(_("Sí")) : tohtml(_("No")) ?>)
							<?php else: ?>
								<?= tohtml(_("Subruta /git/")) ?>
							<?php endif; ?>
						</span>
					</li>
					<li class="server-summary-item" style="min-width: 220px; flex: 2 1 260px;">
						<span class="server-summary-list-label"><?= tohtml(_("URL Pública")) ?></span>
						<span class="server-summary-list-value"><?= tohtml($git_server["ROOT_URL"] ?? "") ?></span>
					</li>
				</ul>
			</div>
		</div>

		<div class="form-container-wide">
			<div class="git-workspace-grid">
				<!-- Left: Subdomain + SSL -->
				<div class="git-card">
					<form method="post" action="/list/git-server/">
						<input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
						<input type="hidden" name="action" value="set_subdomain">
						<h2 class="u-mb10" style="margin-top: 0;"><i class="bi bi-globe icon-blue u-mr10"></i><?= tohtml(_("Subdominio dedicado (Proxy Nginx + SSL)")) ?></h2>
						<p class="u-mb15" style="font-size: 13px;"><?= tohtml(_("Asigna un subdominio propio (ej. git.tudominio.com) igual que Webmail. HestiaCP configurará automáticamente el proxy Nginx, el certificado SSL de Let's Encrypt y la URL pública de Forgejo.")) ?></p>
						<div class="u-mb15">
							<label for="v_subdomain" class="form-label"><?= tohtml(_("Subdominio")) ?></label>
							<input type="text" class="form-control" name="subdomain" id="v_subdomain" placeholder="git.piruhost.xyz" value="<?= tohtml($git_server["DOMAIN"] ?? "") ?>" required>
						</div>
						<div class="form-check u-mb20">
							<input class="form-check-input" type="checkbox" name="enable_ssl" id="v_enable_ssl" value="yes" <?= ($git_server["SSL"] ?? "yes") === "yes" ? "checked" : "" ?>>
							<label for="v_enable_ssl"><?= tohtml(_("Activar SSL con Let's Encrypt (Forzar HTTPS)")) ?></label>
						</div>
						<button type="submit" class="button">
							<i class="bi bi-globe icon-green"></i><?= tohtml(_("Configurar subdominio")) ?>
						</button>
					</form>

					<?php if (!empty($git_server["DOMAIN"])): ?>
						<form method="post" action="/list/git-server/" class="u-mt15" style="padding-top: 14px; border-top: 1px solid rgba(128, 128, 128, 0.2);">
							<input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
							<input type="hidden" name="action" value="set_subdomain">
							<input type="hidden" name="subdomain" value="none">
							<button type="submit" class="button button-secondary">
								<i class="bi bi-arrow-counterclockwise icon-orange"></i><?= tohtml(_("Volver a subruta del panel (/git/)")) ?>
							</button>
						</form>
					<?php endif; ?>
				</div>

				<!-- Right: Admin Account Setup -->
				<div class="git-card">
					<form method="post" action="/list/git-server/">
						<input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
						<input type="hidden" name="action" value="create_admin">
						<h2 class="u-mb10" style="margin-top: 0;"><i class="bi bi-person-gear icon-orange u-mr10"></i><?= tohtml(_("Cuenta Administradora de Forgejo")) ?></h2>
						<p class="u-mb15" style="font-size: 13px;"><?= tohtml(_("Crea el usuario administrador inicial para iniciar sesión en Forgejo (o actualiza su contraseña si ya existe). El registro público está desactivado por seguridad.")) ?></p>
						<div class="u-mb15">
							<label for="v_admin_user" class="form-label"><?= tohtml(_("Usuario")) ?></label>
							<input type="text" class="form-control" name="admin_username" id="v_admin_user" value="admin" required>
						</div>
						<div class="u-mb15">
							<label for="v_admin_email" class="form-label"><?= tohtml(_("Correo electrónico")) ?></label>
							<input type="email" class="form-control" name="admin_email" id="v_admin_email" placeholder="admin@piruhost.xyz" required>
						</div>
						<div class="u-mb20">
							<label for="v_admin_pass" class="form-label"><?= tohtml(_("Contraseña")) ?> <span class="optional">(<?= tohtml(_("mínimo 8 caracteres")) ?>)</span></label>
							<input type="password" class="form-control" name="admin_password" id="v_admin_pass" minlength="8" required>
						</div>
						<button type="submit" class="button">
							<i class="bi bi-key icon-green"></i><?= tohtml(_("Guardar cuenta administradora")) ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	<?php else: ?>
		<div class="form-container-wide">
			<div class="git-card" style="max-width: 720px;">
				<form method="post" action="/list/git-server/">
					<input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
					<input type="hidden" name="action" value="install">
					<h1 class="u-mb10" style="margin-top: 0;"><i class="bi bi-git icon-git u-mr10"></i><?= tohtml(_("Instalar Servidor Git Autohosteado (Forgejo)")) ?></h1>
					<p class="u-mb20"><?= tohtml(_("Despliega una alternativa ligera a GitHub respaldada por MariaDB (~60-120 MB RAM), con repositorios privados, Pull Requests, Issues y webhooks nativos de HestiaCP.")) ?></p>
					<div class="u-mb15">
						<label for="v_port" class="form-label"><?= tohtml(_("Puerto HTTP interno (127.0.0.1)")) ?></label>
						<input type="number" class="form-control" name="port" id="v_port" value="3000" min="1024" max="65535" required>
					</div>
					<div class="u-mb15">
						<label for="v_subdomain" class="form-label">
							<?= tohtml(_("Subdominio personalizado")) ?> <span class="optional">(<?= tohtml(_("opcional, ej. git.piruhost.xyz")) ?>)</span>
						</label>
						<input type="text" class="form-control" name="subdomain" id="v_subdomain" placeholder="git.piruhost.xyz">
					</div>
					<div class="form-check u-mb15">
						<input class="form-check-input" type="checkbox" name="enable_ssl" id="v_enable_ssl_install" value="yes" checked>
						<label for="v_enable_ssl_install"><?= tohtml(_("Activar SSL con Let's Encrypt para el subdominio")) ?></label>
					</div>
					<div class="u-mb20">
						<label for="v_root_url" class="form-label"><?= tohtml(_("URL alternativa en subruta del panel")) ?></label>
						<input type="url" class="form-control" name="root_url" id="v_root_url" value="<?= tohtml($default_root_url) ?>" required>
					</div>
					<button type="submit" class="button">
						<i class="bi bi-download icon-green"></i><?= tohtml(_("Instalar Forgejo")) ?>
					</button>
				</form>
			</div>
		</div>
	<?php endif; ?>

</div>
