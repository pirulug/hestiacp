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
						<i class="bi bi-box-arrow-up-right icon-lightblue"></i><?= tohtml(_("Abrir Gogs")) ?>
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
				<a href="/list/git-server/?action=delete&token=<?= $_SESSION["token"] ?>" class="button button-secondary" onclick="return confirm('<?= tohtml(_("¿Detener y desactivar Gogs? Los repositorios en /var/lib/gogs y la base de datos se conservarán.")) ?>');">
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
				<h1 class="server-summary-title"><?= tohtml(_("Servidor Git Autohosteado (Gogs)")) ?></h1>
				<ul class="server-summary-list" style="flex-wrap: wrap; gap: 12px 20px; justify-content: flex-start;">
					<li class="server-summary-item" style="min-width: 100px; flex: 1 1 110px;">
						<span class="server-summary-list-label"><?= tohtml(_("Estado")) ?></span>
						<span class="server-summary-list-value u-text-bold">
							<?php if (($git_server["STATUS"] ?? "") === "running"): ?>
								<span class="status status-active"><?= tohtml(_("Activo")) ?></span>
							<?php else: ?>
								<span class="status status-suspended"><?= tohtml(_("Detenido")) ?></span>
							<?php endif; ?>
						</span>
					</li>
					<li class="server-summary-item" style="min-width: 90px; flex: 1 1 100px;">
						<span class="server-summary-list-label"><?= tohtml(_("Versión")) ?></span>
						<span class="server-summary-list-value"><?= tohtml($git_server["VERSION"] ?? "desconocida") ?></span>
					</li>
					<li class="server-summary-item" style="min-width: 90px; flex: 0 1 100px;">
						<span class="server-summary-list-label"><?= tohtml(_("Usuarios")) ?></span>
						<span class="server-summary-list-value"><?= count($git_users) ?></span>
					</li>
					<li class="server-summary-item" style="min-width: 90px; flex: 0 1 100px;">
						<span class="server-summary-list-label"><?= tohtml(_("Repositorios")) ?></span>
						<span class="server-summary-list-value"><?= tohtml($git_server["REPOS"] ?? "0") ?></span>
					</li>
					<li class="server-summary-item" style="min-width: 80px; flex: 0 1 95px;">
						<span class="server-summary-list-label"><?= tohtml(_("Disco")) ?></span>
						<span class="server-summary-list-value"><?= tohtml($git_server["DISK_USAGE"] ?? "0M") ?></span>
					</li>
					<li class="server-summary-item" style="min-width: 220px; flex: 2 1 260px;">
						<span class="server-summary-list-label"><?= tohtml(_("URL Pública")) ?></span>
						<span class="server-summary-list-value"><?= tohtml($git_server["ROOT_URL"] ?? "") ?></span>
					</li>
				</ul>
			</div>
		</div>

		<!-- Gogs Users Table -->
		<div class="form-container-wide u-mb20">
			<div class="git-card">
				<h2 class="u-mb15" style="margin-top: 0;"><i class="bi bi-people icon-blue u-mr10"></i><?= tohtml(_("Usuarios de Gogs")) ?> (<?= count($git_users) ?>)</h2>
				<?php if (empty($git_users)): ?>
					<p style="opacity: 0.8; margin: 0;"><?= tohtml(_("Aún no hay usuarios creados en Gogs. Agrega tu primer usuario administrador en el formulario inferior.")) ?></p>
				<?php else: ?>
					<div class="units-table" style="margin: 0;">
						<div class="units-table-header">
							<div class="units-table-cell"><?= tohtml(_("Usuario")) ?></div>
							<div class="units-table-cell"></div>
							<div class="units-table-cell"><?= tohtml(_("Correo")) ?></div>
							<div class="units-table-cell"><?= tohtml(_("Estado")) ?></div>
							<div class="units-table-cell"><?= tohtml(_("Repositorios")) ?></div>
						</div>
						<?php foreach ($git_users as $gu):
							$g_name = $gu["USERNAME"] ?? "";
							$is_paused = ($gu["SUSPENDED"] ?? "no") === "yes";
							$is_adm = ($gu["IS_ADMIN"] ?? "no") === "yes";
							$max_r = (int) ($gu["MAX_REPOS"] ?? -1);
							$limit_label = $max_r < 0 ? "&infin;" : tohtml((string) $max_r);
						?>
							<div class="units-table-row <?= $is_paused ? "disabled" : "" ?>">
								<div class="units-table-cell units-table-heading-cell u-text-bold">
									<?= tohtml($g_name) ?>
									<?php if ($is_adm): ?>
										<span class="badge" style="background: #2f81f7; color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 999px; margin-left: 6px;">Admin</span>
									<?php endif; ?>
								</div>
								<div class="units-table-cell">
									<ul class="units-table-row-actions">
										<?php if (!$is_paused): ?>
											<li class="units-table-row-action">
												<a
													class="units-table-row-action-link"
													href="/list/git-server/?action=suspend_user&git_user=<?= urlencode($g_name) ?>&token=<?= tohtml($_SESSION["token"]) ?>"
													title="<?= tohtml(_("Poner en pausa")) ?>"
													onclick="return confirm('<?= tohtml(sprintf(_("¿Poner en pausa al usuario %s en Gogs?"), $g_name)) ?>');"
												>
													<i class="bi bi-pause-fill icon-yellow"></i>
													<span class="u-hide-desktop"><?= tohtml(_("Poner en pausa")) ?></span>
												</a>
											</li>
										<?php else: ?>
											<li class="units-table-row-action">
												<a
													class="units-table-row-action-link"
													href="/list/git-server/?action=unsuspend_user&git_user=<?= urlencode($g_name) ?>&token=<?= tohtml($_SESSION["token"]) ?>"
													title="<?= tohtml(_("Reactivar")) ?>"
												>
													<i class="bi bi-play-fill icon-green"></i>
													<span class="u-hide-desktop"><?= tohtml(_("Reactivar")) ?></span>
												</a>
											</li>
										<?php endif; ?>
										<li class="units-table-row-action">
											<a
												class="units-table-row-action-link"
												href="/list/git-server/?action=delete_user&git_user=<?= urlencode($g_name) ?>&token=<?= tohtml($_SESSION["token"]) ?>"
												title="<?= tohtml(_("Eliminar")) ?>"
												onclick="return confirm('<?= tohtml(sprintf(_("¿Eliminar permanentemente al usuario %s y todos sus repositorios de Gogs?"), $g_name)) ?>');"
											>
												<i class="bi bi-trash3 icon-red"></i>
												<span class="u-hide-desktop"><?= tohtml(_("Eliminar")) ?></span>
											</a>
										</li>
									</ul>
								</div>
								<div class="units-table-cell"><?= tohtml($gu["EMAIL"] ?? "") ?></div>
								<div class="units-table-cell">
									<?php if ($is_paused): ?>
										<span class="status status-suspended"><?= tohtml(_("En pausa")) ?></span>
									<?php else: ?>
										<span class="status status-active"><?= tohtml(_("Activo")) ?></span>
									<?php endif; ?>
								</div>
								<div class="units-table-cell">
									<code><?= tohtml((string) ($gu["REPOS"] ?? 0)) ?> / <?= $limit_label ?></code>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="form-container-wide">
			<div class="git-workspace-grid">
				<!-- Left: Add New Gogs User -->
				<div class="git-card">
					<form method="post" action="/list/git-server/">
						<input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
						<input type="hidden" name="action" value="add_user">
						<h2 class="u-mb10" style="margin-top: 0;"><i class="bi bi-person-plus icon-green u-mr10"></i><?= tohtml(_("Agregar nuevo usuario a Gogs")) ?></h2>
						<p class="u-mb15" style="font-size: 13px;"><?= tohtml(_("El registro público en Gogs está desactivado. Crea aquí cuentas para ti o tus colaboradores con límite opcional de repositorios.")) ?></p>
						<div class="u-mb15" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
							<div>
								<label for="v_git_user" class="form-label"><?= tohtml(_("Usuario")) ?></label>
								<input type="text" class="form-control" name="git_username" id="v_git_user" placeholder="admin" required>
							</div>
							<div>
								<label for="v_git_max" class="form-label"><?= tohtml(_("Límite de repositorios")) ?> <span class="optional">(-1 = ilimitado)</span></label>
								<input type="number" class="form-control" name="git_max_repos" id="v_git_max" value="-1" min="-1">
							</div>
						</div>
						<div class="u-mb15">
							<label for="v_git_email" class="form-label"><?= tohtml(_("Correo electrónico")) ?></label>
							<input type="email" class="form-control" name="git_email" id="v_git_email" placeholder="usuario@piruhost.xyz" required>
						</div>
						<div class="u-mb15">
							<label for="v_git_pass" class="form-label"><?= tohtml(_("Contraseña")) ?> <span class="optional">(<?= tohtml(_("mínimo 6 caracteres")) ?>)</span></label>
							<input type="password" class="form-control" name="git_password" id="v_git_pass" minlength="6" required>
						</div>
						<div class="form-check u-mb20">
							<input class="form-check-input" type="checkbox" name="git_is_admin" id="v_git_is_admin" value="yes">
							<label for="v_git_is_admin"><?= tohtml(_("Otorgar permisos de Administrador en Gogs")) ?></label>
						</div>
						<button type="submit" class="button">
							<i class="bi bi-person-plus icon-green"></i><?= tohtml(_("Crear usuario")) ?>
						</button>
					</form>
				</div>

				<!-- Right: Subdomain + SSL -->
				<div class="git-card">
					<form method="post" action="/list/git-server/">
						<input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
						<input type="hidden" name="action" value="set_subdomain">
						<h2 class="u-mb10" style="margin-top: 0;"><i class="bi bi-globe icon-blue u-mr10"></i><?= tohtml(_("Subdominio dedicado (Proxy Nginx + SSL)")) ?></h2>
						<p class="u-mb15" style="font-size: 13px;"><?= tohtml(_("Opcional: asigna un subdominio propio (ej. git.piruhost.xyz) con certificado Let's Encrypt automático, o mantén el acceso en https://hcp.piruhost.xyz/git/.")) ?></p>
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
								<i class="bi bi-arrow-counterclockwise icon-orange"></i><?= tohtml(_("Volver a /git/ del servidor")) ?>
							</button>
						</form>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php else: ?>
		<div class="form-container-wide">
			<div class="git-card" style="max-width: 720px;">
				<form method="post" action="/list/git-server/">
					<input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
					<input type="hidden" name="action" value="install">
					<h1 class="u-mb10" style="margin-top: 0;"><i class="bi bi-git icon-git u-mr10"></i><?= tohtml(_("Instalar Servidor Git Autohosteado (Gogs)")) ?></h1>
					<p class="u-mb20"><?= tohtml(_("Despliega Gogs, el servidor Git más ligero en Go (~20-40 MB RAM), respaldado por MariaDB, con gestión de usuarios desde el panel y webhooks nativos de HestiaCP.")) ?></p>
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
						<label for="v_root_url" class="form-label"><?= tohtml(_("URL por defecto (puerto 443 como phpMyAdmin)")) ?></label>
						<input type="url" class="form-control" name="root_url" id="v_root_url" value="<?= tohtml($default_root_url) ?>" required>
					</div>
					<button type="submit" class="button">
						<i class="bi bi-download icon-green"></i><?= tohtml(_("Instalar Gogs")) ?>
					</button>
				</form>
			</div>
		</div>
	<?php endif; ?>

</div>
