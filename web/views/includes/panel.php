<div id="token" token="<?= $_SESSION["token"] ?>"></div>

<header class="app-header">

	<div class="top-bar">
		<div class="container top-bar-inner">

			<!-- Logo / Usage Statistics wrapper -->
			<div class="top-bar-left">

				<!-- Logo / Home Button -->
				<a href="/" class="top-bar-logo" title="<?= htmlentities($_SESSION["APP_NAME"]) ?>">
					<img class="theme-logo-dark" src="/images/logo-header-white.svg" alt="<?= htmlentities($_SESSION["APP_NAME"]) ?>" width="54" height="29">
					<img class="theme-logo-light" src="/images/logo-header.svg" alt="<?= htmlentities($_SESSION["APP_NAME"]) ?>" width="54" height="29">
				</a>

				<!-- Usage Statistics -->
				<div class="top-bar-usage">
					<?php if ($_SESSION["look"] !== "") {
     	$user_icon = "bi-binoculars";
     } elseif ($_SESSION["userContext"] === "admin") {
     	$user_icon = "bi-person-badge";
     } else {
     	$user_icon = "bi-person";
     } ?>
					<div class="top-bar-usage-inner">
						<span class="top-bar-usage-item">
							<i class="bi <?= $user_icon ?>" title="<?= "Autenticado como" ?>: <?= htmlspecialchars($panel[$user]["NAME"]) ?>"></i>
							<span class="u-text-bold">
								<?= htmlspecialchars($user) ?>
							</span>
						</span>
						<span class="top-bar-usage-item">
							<i class="bi bi-hdd" title="<?= "Disco" ?>: <?= humanize_usage_size($panel[$user]["U_DISK"]) ?> <?= humanize_usage_measure($panel[$user]["U_DISK"]) ?>"></i>
							<span class="u-text-bold">
								<?= humanize_usage_size($panel[$user]["U_DISK"]) ?>
							</span>
							<?= humanize_usage_measure($panel[$user]["U_DISK"]) ?>
							/
							<span class="u-text-bold">
							<?= humanize_usage_size($panel[$user]["DISK_QUOTA"]) ?>
							</span>
							<?= humanize_usage_measure($panel[$user]["DISK_QUOTA"]) ?>
						</span>
						<span class="top-bar-usage-item">
							<i class="bi bi-arrow-left-right" title="<?= "Ancho de banda" ?>: <?= humanize_usage_size($panel[$user]["U_BANDWIDTH"]) ?> <?= humanize_usage_measure($panel[$user]["U_BANDWIDTH"]) ?>"></i>
							<span class="u-text-bold">
								<?= humanize_usage_size($panel[$user]["U_BANDWIDTH"]) ?>
							</span>
							<?= humanize_usage_measure($panel[$user]["U_BANDWIDTH"]) ?>
							/
							<span class="u-text-bold">
								<?= humanize_usage_size($panel[$user]["BANDWIDTH"]) ?>
							</span>
							<?= humanize_usage_measure($panel[$user]["BANDWIDTH"]) ?>
						</span>
					</div>
				</div>

			</div>

			<!-- Notifications / Menu wrapper -->
			<div class="top-bar-right">

				<!-- One-click Dark / Light Theme Toggle -->
				<button
					type="button"
					class="top-bar-menu-link theme-toggle-btn"
					onclick="window.toggleHestiaTheme && window.toggleHestiaTheme()"
					title="<?= "Cambiar tema (Claro / Oscuro)" ?>"
					aria-label="<?= "Cambiar tema (Claro / Oscuro)" ?>"
				>
					<i class="bi bi-sun-fill theme-icon-sun"></i>
					<i class="bi bi-moon-stars-fill theme-icon-moon"></i>
				</button>

				<!-- Notifications -->
				<?php
    $impersonatingAdmin = $_SESSION["userContext"] === "admin" && ($_SESSION["look"] !== "" && $user == $_SESSION["ROOT_USER"]) && $_SESSION["POLICY_SYSTEM_PROTECTED_ADMIN"] === "yes";
    // Do not show notifications panel when impersonating 'admin' user
    if (!$impersonatingAdmin) { ?>
					<div x-data="notifications" class="top-bar-notifications">
						<button
							x-on:click="toggle()"
							x-bind:class="open && 'active'"
							class="top-bar-menu-link"
							type="button"
							title="<?= "Notificaciones" ?>"
						>
							<i
								x-bind:class="{
									'animate__animated animate__swing icon-orange': (!initialized && <?= $panel[$user]["NOTIFICATIONS"] == "yes" ? "true" : "false" ?>) || notifications.length != 0,
									'bi bi-bell': true
								}"
							></i>
							<span class="u-hidden"><?= "Notificaciones" ?></span>
						</button>
						<div
							x-cloak
							x-show="open"
							x-on:click.outside="open = false"
							class="top-bar-notifications-panel"
						>
							<template x-if="!initialized">
								<div class="top-bar-notifications-empty">
									<i class="bi bi-arrow-repeat bi-spin icon-dim"></i>
									<p><?= "Cargando..." ?></p>
								</div>
							</template>
							<template x-if="initialized && notifications.length == 0">
								<div class="top-bar-notifications-empty">
									<i class="bi bi-bell-slash icon-dim"></i>
									<p><?= "Sin notificaciones" ?></p>
								</div>
							</template>
							<template x-if="initialized && notifications.length > 0">
								<ul>
									<template x-for="notification in notifications" :key="notification.ID">
										<li
											x-bind:id="`notification-${notification.ID}`"
											x-bind:class="notification.ACK && 'unseen'"
											class="top-bar-notification-item"
											x-data="{ open: true }"
											x-show="open"
											x-collapse
										>
											<div class="top-bar-notification-inner">
												<div class="top-bar-notification-header">
													<p x-text="notification.TOPIC" class="top-bar-notification-title"></p>
													<button
														x-on:click="open = false; setTimeout(() => remove(notification.ID), 300);"
														type="button"
														class="top-bar-notification-delete"
														title="<?= "Borrar notificación" ?>"
													>
														<i class="bi bi-x-lg"></i>
														<span class="u-hidden-visually"><?= "Borrar notificación" ?></span>
													</button>
												</div>
												<div class="top-bar-notification-content" x-html="notification.NOTICE"></div>
												<p class="top-bar-notification-timestamp">
													<time
														:datetime="`${notification.TIMESTAMP_ISO}`"
														x-bind:title="`${notification.TIMESTAMP_TITLE}`"
														x-text="`${notification.TIMESTAMP_TEXT}`"
													></time>
												</p>
											</div>
										</li>
									</template>
								</ul>
							</template>
							<template x-if="initialized && notifications.length > 2">
								<button
									x-on:click="removeAll()"
									type="button"
									class="top-bar-notifications-delete-all"
								>
									<i class="bi bi-check-lg"></i>
									<?= "Borrar todas las notificaciones" ?>
								</button>
							</template>
						</div>
					</div>
				<?php }
    ?>

				<!-- Menu -->
				<nav x-data="{ open: false }" class="top-bar-menu">

					<button
						type="button"
						class="top-bar-menu-link u-hide-tablet"
						x-on:click="open = !open">
						<i class="bi bi-list"></i>
						<span class="u-hidden" x-text="open ? '<?= "Cerrar menú" ?>' : '<?= "Abrir menú" ?>'">
							<?= "Abrir menú" ?>
						</span>
					</button>

					<div x-cloak x-show="open" x-on:click.outside="open = false" class="top-bar-menu-panel">
						<ul class="top-bar-menu-list">

							<!-- File Manager -->
							<?php if (isset($_SESSION["FILE_MANAGER"]) && !empty($_SESSION["FILE_MANAGER"]) && $_SESSION["FILE_MANAGER"] == "true") { ?>
								<?php if ($_SESSION["userContext"] === "admin" && $_SESSION["look"] === $_SESSION["ROOT_USER"] && $_SESSION["POLICY_SYSTEM_PROTECTED_ADMIN"] == "yes") { ?>
									<!-- Hide file manager when impersonating admin-->
								<?php } else { ?>
									<li class="top-bar-menu-item">
										<a title="<?= "Gestor de archivos" ?>" class="top-bar-menu-link <?php if ($TAB == "FM") {
	echo "active";
} ?>" href="/fm/">
											<i class="bi bi-folder2-open"></i>
											<span class="top-bar-menu-link-label u-hide-desktop"><?= "Gestor de archivos" ?></span>
										</a>
									</li>
								<?php } ?>
							<?php } ?>

							<!-- Web Terminal -->
							<?php if (isset($_SESSION["WEB_TERMINAL"]) && !empty($_SESSION["WEB_TERMINAL"]) && $_SESSION["WEB_TERMINAL"] == "true") { ?>
								<?php if ($_SESSION["userContext"] === "admin" && $_SESSION["look"] === $_SESSION["ROOT_USER"] && $_SESSION["POLICY_SYSTEM_PROTECTED_ADMIN"] == "yes") { ?>
									<!-- Hide web terminal when impersonating admin -->
								<?php } elseif ($_SESSION["login_shell"] != "nologin") { ?>
									<li class="top-bar-menu-item">
										<a title="<?= "Terminal web" ?>" class="top-bar-menu-link <?php if ($TAB == "TERMINAL") {
	echo "active";
} ?>" href="/list/terminal/">
											<i class="bi bi-terminal"></i>
											<span class="top-bar-menu-link-label u-hide-desktop"><?= "Terminal web" ?></span>
										</a>
									</li>
								<?php } ?>
							<?php } ?>

							<!-- Server Settings -->
							<?php if (($_SESSION["userContext"] === "admin" && $_SESSION["POLICY_SYSTEM_HIDE_SERVICES"] !== "yes") || $_SESSION["user"] === $_SESSION['ROOT_USER']) { ?>
								<?php if ($_SESSION["userContext"] === "admin" && $_SESSION["look"] !== "") { ?>
									<!-- Hide 'Server Settings' button when impersonating 'admin' or other users -->
								<?php } else { ?>
									<li class="top-bar-menu-item">
										<a title="<?= "Configuración del servidor" ?>" class="top-bar-menu-link <?php if (in_array($TAB, ["SERVER", "IP", "RRD", "FIREWALL"])) {
	echo "active";
} ?>" href="/list/server/">
											<i class="bi bi-gear"></i>
											<span class="top-bar-menu-link-label u-hide-desktop"><?= "Configuración del servidor" ?></span>
										</a>
									</li>
								<?php } ?>
							<?php } ?>

							<!-- Edit User -->
							<?php if ($_SESSION["userContext"] === "admin" && ($_SESSION["look"] !== "" && $user == $_SESSION["ROOT_USER"]) && $_SESSION["POLICY_SYSTEM_PROTECTED_ADMIN"] === "yes") { ?>
								<!-- Hide 'edit user' entry point from other administrators for default 'admin' account-->
								<li class="top-bar-menu-item">
									<a title="<?= "Historiales" ?>" class="top-bar-menu-link <?php if ($TAB == "LOG") {
	echo "active";
} ?>" href="/list/log/">
										<i class="bi bi-clock-rotate-left"></i>
										<span class="top-bar-menu-link-label u-hide-desktop"><?= "Historiales" ?></span>
									</a>
								</li>
							<?php } else { ?>
								<?php if ($panel[$user]["SUSPENDED"] === "no") { ?>
									<li class="top-bar-menu-item">
										<a title="<?= htmlspecialchars($user) ?> (<?= htmlspecialchars($panel[$user]["NAME"]) ?>)" class="top-bar-menu-link" href="/edit/user/?user=<?= $user ?>&token=<?= $_SESSION["token"] ?>">
											<i class="bi bi-person-circle"></i>
											<span class="top-bar-menu-link-label u-hide-desktop"><?= htmlspecialchars($user) ?> (<?= htmlspecialchars($panel[$user]["NAME"]) ?>)</span>
										</a>
									</li>
								<?php } ?>
							<?php } ?>

							<!-- Statistics -->
							<li class="top-bar-menu-item">
								<a title="<?= "Estadísticas" ?>" class="top-bar-menu-link <?php if ($TAB == "STATS") {
	echo "active";
} ?>" href="/list/stats/">
									<i class="bi bi-graph-up-arrow"></i>
									<span class="top-bar-menu-link-label u-hide-desktop"><?= "Estadísticas" ?></span>
								</a>
							</li>
							<?php if ($_SESSION["HIDE_DOCS"] !== "yes") { ?>
								<!-- Help / Documentation -->
								<li class="top-bar-menu-item">
									<a title="<?= "Ayuda" ?>" class="top-bar-menu-link" href="<?= !empty($_SESSION["DOCS_URL"]) ? htmlentities($_SESSION["DOCS_URL"]) : "https://github.com/pirulug/hestiacp" ?>" target="_blank" rel="noopener">
										<i class="bi bi-question-circle"></i>
										<span class="top-bar-menu-link-label u-hide-desktop"><?= "Ayuda" ?></span>
									</a>
								</li>
							<?php } ?>
							<!-- Logout -->
							<?php if (isset($_SESSION["look"]) && !empty($_SESSION["look"])) { ?>
								<li class="top-bar-menu-item">
									<a title="<?= "Salir" ?> (<?= $user ?>)" class="top-bar-menu-link top-bar-menu-link-logout" href="/logout/?token=<?= $_SESSION["token"] ?>">
										<i class="bi bi-arrow-up-circle"></i>
										<span class="top-bar-menu-link-label u-hide-desktop"><?= "Salir" ?> (<?= $user ?>)</span>
									</a>
								</li>
							<?php } else { ?>
								<li class="top-bar-menu-item">
									<a title="<?= "Salir" ?>" class="top-bar-menu-link top-bar-menu-link-logout" href="/logout/?token=<?= $_SESSION["token"] ?>">
										<i class="bi bi-box-arrow-right"></i>
										<span class="top-bar-menu-link-label u-hide-desktop"><?= "Salir" ?></span>
									</a>
								</li>
							<?php } ?>

						</ul>
					</div>
				</nav>

			</div>

		</div>
	</div>

	<nav x-data="{ open: false }" class="main-menu">
		<div class="container">
			<button x-on:click="open = !open" type="button" class="main-menu-toggle">
				<i class="bi bi-list"></i>
				<span
					x-text="open ? '<?= "Contraer el menú principal" ?>' : '<?= "Expandir el menú principal" ?>'"
					class="main-menu-toggle-label"
				>
					<?= "Expandir el menú principal" ?>
				</span>
			</button>
			<ul x-cloak x-show="open" class="main-menu-list">

				<!-- Users tab -->
				<?php if ($_SESSION["userContext"] == "admin" && $_SESSION["look"] === "") { ?>
					<?php if ($_SESSION["user"] !== $_SESSION["ROOT_USER"] && $_SESSION["POLICY_SYSTEM_HIDE_ADMIN"] === "yes") {
     	$user_count = $panel[$user]["U_USERS"] - 1;
     } else {
     	$user_count = $panel[$user]["U_USERS"];
     } ?>
					<li class="main-menu-item">
						<a class="main-menu-item-link <?php if (in_array($TAB, ["USER", "LOG"])) {
      	echo "active";
      } ?>" href="/list/user/" title="<?= "Usuarios" ?>: <?= $user_count ?>&#13;<?= "Suspendido" ?>: <?= $panel[$user]["SUSPENDED_USERS"] ?>">
							<p class="main-menu-item-label"><?= "USUARIO" ?><i class="bi bi-people"></i></p>
							<ul class="main-menu-stats">
								<li>
									<?= "Usuarios" ?>: <?= htmlspecialchars($user_count) ?>
								</li>
								<li>
									<?= "Suspendido" ?>: <?= $panel[$user]["SUSPENDED_USERS"] ?>
								</li>
							</ul>
						</a>
					</li>
				<?php } ?>

				<!-- Web tab -->
				<?php if (isset($_SESSION["WEB_SYSTEM"]) && !empty($_SESSION["WEB_SYSTEM"])) { ?>
					<?php if ($panel[$user]["WEB_DOMAINS"] != "0") { ?>
						<li class="main-menu-item">
							<a class="main-menu-item-link <?php if ($TAB == "WEB") {
       	echo "active";
       } ?>" href="/list/web/" title="<?= "Dominios" ?>: <?= $panel[$user]["U_WEB_DOMAINS"] ?>&#13;<?= "Alias" ?>: <?= $panel[$user]["U_WEB_ALIASES"] ?>&#13;<?= "Límite" ?>: <?= $panel[
	$user
]["WEB_DOMAINS"] == "unlimited"
	? "∞"
	: $panel[$user]["WEB_DOMAINS"] ?>&#13;<?= "Suspendido" ?>: <?= $panel[$user]["SUSPENDED_WEB"] ?>">
								<p class="main-menu-item-label"><?= "WEB" ?><i class="bi bi-globe-americas"></i></p>
								<ul class="main-menu-stats">
									<li>
										<?= "Dominios" ?>: <?= $panel[$user]["U_WEB_DOMAINS"] ?> / <?= $panel[$user]["WEB_DOMAINS"] == "unlimited" ? "<span class=\"u-text-bold\">∞</span>" : $panel[$user]["WEB_DOMAINS"] ?> (<?= $panel[
 	$user
 ]["SUSPENDED_WEB"] ?>)
									</li>
									<li>
										<?= "Alias" ?>: <?= $panel[$user]["U_WEB_ALIASES"] ?> / <?= $panel[$user]["WEB_ALIASES"] == "unlimited" || $panel[$user]["WEB_DOMAINS"] == "unlimited"
 	? "<span class=\"u-text-bold\">∞</span>"
 	: $panel[$user]["WEB_ALIASES"] * $panel[$user]["WEB_DOMAINS"] ?>
									</li>
								</ul>
							</a>
						</li>
					<?php } ?>
				<?php } ?>

				<!-- DNS tab -->
				<?php if (isset($_SESSION["DNS_SYSTEM"]) && !empty($_SESSION["DNS_SYSTEM"])) { ?>
					<?php if ($panel[$user]["DNS_DOMAINS"] != "0") { ?>
						<li class="main-menu-item">
							<a class="main-menu-item-link <?php if ($TAB == "DNS") {
       	echo "active";
       } ?>" href="/list/dns/" title="<?= "Dominios" ?>: <?= $panel[$user]["U_DNS_DOMAINS"] ?>&#13;<?= "Límite" ?>: <?= $panel[$user]["DNS_DOMAINS"] == "unlimited"
	? "∞"
	: $panel[$user]["DNS_DOMAINS"] ?>&#13;<?= "Suspendido" ?>: <?= $panel[$user]["SUSPENDED_DNS"] ?>">
								<p class="main-menu-item-label"><?= "DNS" ?><i class="bi bi-journal-bookmark"></i></p>
								<ul class="main-menu-stats">
									<li>
										<?= "Zonas" ?>: <?= $panel[$user]["U_DNS_DOMAINS"] ?> / <?= $panel[$user]["DNS_DOMAINS"] == "unlimited" ? "<span class=\"u-text-bold\">∞</span>" : $panel[$user]["DNS_DOMAINS"] ?> (<?= $panel[
 	$user
 ]["SUSPENDED_DNS"] ?>)
									</li>
									<li>
										<?= "Registros" ?>: <?= $panel[$user]["U_DNS_RECORDS"] ?> / <?= $panel[$user]["DNS_RECORDS"] == "unlimited" || $panel[$user]["DNS_DOMAINS"] == "unlimited"
 	? "<span class=\"u-text-bold\">∞</span>"
 	: $panel[$user]["DNS_RECORDS"] * $panel[$user]["DNS_DOMAINS"] ?>
									</li>
								</ul>
							</a>
						</li>
					<?php } ?>
				<?php } ?>

				<!-- Mail tab -->
				<?php if (isset($_SESSION["MAIL_SYSTEM"]) && !empty($_SESSION["MAIL_SYSTEM"])) { ?>
					<?php if ($panel[$user]["MAIL_DOMAINS"] != "0") { ?>
						<li class="main-menu-item">
							<a class="main-menu-item-link <?php if ($TAB == "MAIL") {
       	echo "active";
       } ?>" href="/list/mail/" title="<?= "Dominios" ?>: <?= $panel[$user]["U_MAIL_DOMAINS"] ?>&#13;<?= "Límite" ?>: <?= $panel[$user]["MAIL_DOMAINS"] == "unlimited"
	? "∞"
	: $panel[$user]["MAIL_DOMAINS"] ?>&#13;<?= "Suspendido" ?>: <?= $panel[$user]["SUSPENDED_MAIL"] ?>">
								<p class="main-menu-item-label"><?= "CORREO" ?><i class="bi bi-envelope-paper"></i></p>
								<ul class="main-menu-stats">
									<li>
										<?= "Dominios" ?>: <?= $panel[$user]["U_MAIL_DOMAINS"] ?> / <?= $panel[$user]["MAIL_DOMAINS"] == "unlimited" ? "<span class=\"u-text-bold\">∞</span>" : $panel[$user]["MAIL_DOMAINS"] ?> (<?= $panel[
 	$user
 ]["SUSPENDED_MAIL"] ?>)
									</li>
									<li>
										<?= "Cuentas" ?>: <?= $panel[$user]["U_MAIL_ACCOUNTS"] ?> / <?= $panel[$user]["MAIL_ACCOUNTS"] == "unlimited" || $panel[$user]["MAIL_DOMAINS"] == "unlimited"
 	? "<span class=\"u-text-bold\">∞</span>"
 	: $panel[$user]["MAIL_ACCOUNTS"] * $panel[$user]["MAIL_DOMAINS"] ?>
									</li>
								</ul>
							</a>
						</li>
					<?php } ?>
				<?php } ?>

				<!-- Databases tab -->
				<?php if (isset($_SESSION["DB_SYSTEM"]) && !empty($_SESSION["DB_SYSTEM"])) { ?>
					<?php if ($panel[$user]["DATABASES"] != "0") { ?>
						<li class="main-menu-item">
							<a class="main-menu-item-link <?php if ($TAB == "DB") {
       	echo "active";
       } ?>" href="/list/db/" title="<?= "Bases de datos" ?>: <?= $panel[$user]["U_DATABASES"] ?>&#13;<?= "Límite" ?>: <?= $panel[$user]["DATABASES"] == "unlimited"
	? "∞"
	: $panel[$user]["DATABASES"] ?>&#13;<?= "Suspendido" ?>: <?= $panel[$user]["SUSPENDED_DB"] ?>">
								<p class="main-menu-item-label"><?= "BBDD" ?><i class="bi bi-database"></i></p>
								<ul class="main-menu-stats">
									<li>
										<?= "Bases de datos" ?>: <?= $panel[$user]["U_DATABASES"] ?> / <?= $panel[$user]["DATABASES"] == "unlimited" ? "<span class=\"u-text-bold\">∞</span>" : $panel[$user]["DATABASES"] ?> (<?= $panel[$user][
 	"SUSPENDED_DB"
 ] ?>)
									</li>
								</ul>
							</a>
						</li>
					<?php } ?>
				<?php } ?>

				<!-- Cron tab -->
				<?php if (isset($_SESSION["CRON_SYSTEM"]) && !empty($_SESSION["CRON_SYSTEM"])) { ?>
					<?php if ($panel[$user]["CRON_JOBS"] != "0") { ?>
						<li class="main-menu-item">
							<a class="main-menu-item-link <?php if ($TAB == "CRON") {
       	echo "active";
       } ?>" href="/list/cron/" title="<?= "Trabajos" ?>: <?= $panel[$user]["U_WEB_DOMAINS"] ?>&#13;<?= "Límite" ?>: <?= $panel[$user]["CRON_JOBS"] == "unlimited"
	? "∞"
	: $panel[$user]["CRON_JOBS"] ?>&#13;<?= "Suspendido" ?>: <?= $panel[$user]["SUSPENDED_CRON"] ?>">
								<p class="main-menu-item-label"><?= "CRON" ?><i class="bi bi-clock"></i></p>
								<ul class="main-menu-stats">
									<li>
										<?= "Trabajos" ?>: <?= $panel[$user]["U_CRON_JOBS"] ?> / <?= $panel[$user]["CRON_JOBS"] == "unlimited" ? "<span class=\"u-text-bold\">∞</span>" : $panel[$user]["CRON_JOBS"] ?> (<?= $panel[$user][
 	"SUSPENDED_CRON"
 ] ?>)
									</li>
								</ul>
							</a>
						</li>
					<?php } ?>
				<?php } ?>

				<!-- Backups tab -->
				<?php if (isset($_SESSION["BACKUP_SYSTEM"]) && !empty($_SESSION["BACKUP_SYSTEM"])) { ?>
					<?php if ($panel[$user]["BACKUPS"] != "0" || $panel[$user]["U_BACKUPS"] != "0" || $panel[$user]["BACKUPS_INCREMENTAL"] == "yes") { ?>
						<li class="main-menu-item">
							<a class="main-menu-item-link <?php if ($TAB == "BACKUP") {
       	echo "active";
       } ?>" href="/list/backup/" title="<?= "Respaldos" ?>: <?= $panel[$user]["U_BACKUPS"] ?>&#13;<?= "Límite" ?>: <?= $panel[$user]["BACKUPS"] == "unlimited" ? "∞" : $panel[$user]["BACKUPS"] ?>">
								<p class="main-menu-item-label"><?= "RESPALDOS" ?><i class="bi bi-file-earmark-zip"></i></p>
								<ul class="main-menu-stats">
									<li>
										<?= "Respaldos" ?>: <?= $panel[$user]["U_BACKUPS"] ?> / <?= $panel[$user]["BACKUPS"] == "unlimited" ? "<span class=\"u-text-bold\">∞</span>" : $panel[$user]["BACKUPS"] ?>
									</li>
								</ul>
							</a>
						</li>
					<?php } ?>
				<?php } ?>

				<!-- GitHub App tab (Vercel/Dokploy style deploys) -->
				<?php $gh_nav_account = $_SESSION["GITHUB_CONNECTED"][$user] ?? ""; ?>
				<li class="main-menu-item">
					<a class="main-menu-item-link <?php if ($TAB == "GITHUB") {
      	echo "active";
      } ?>" href="/list/github/" title="<?= "GitHub App" ?>">
						<p class="main-menu-item-label"><?= "GitHub" ?><i class="bi bi-github"></i></p>
						<ul class="main-menu-stats">
							<?php if (!empty($gh_nav_account)) { ?>
								<li>
									<?= "cuenta" ?>: <span class="u-text-bold"><?= tohtml($gh_nav_account) ?></span>
								</li>
							<?php } else { ?>
								<li>
									<?= "estado" ?>: <span class="u-text-bold"><?= isset($_SESSION["GITHUB_APP"]) && $_SESSION["GITHUB_APP"] === "yes" ? "conectar" : "configurar" ?></span>
								</li>
							<?php } ?>
						</ul>
					</a>
				</li>

			</ul>
		</div>
	</nav>

</header>

<main class="app-content">
