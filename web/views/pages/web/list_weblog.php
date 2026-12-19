<!doctype html>
<html lang="en">

	<head>
		<!-- Load necessary CSS and JavaScript from source -->
		<?php require $_SERVER["HESTIA"] . "/web/views/includes/title.php"; ?>
		<?php require $_SERVER["HESTIA"] . "/web/views/includes/css.php"; ?>
		<?php require $_SERVER["HESTIA"] . "/web/views/includes/js.php"; ?>
	</head>

	<body class="page-weblog">

		<div class="app">

			<header class="app-header">
				<div class="top-bar">
					<div class="container top-bar-inner">
						<div class="top-bar-left">
							<?php $logo_header = !empty($_SESSION['LOGO_HEADER']) ? $_SESSION['LOGO_HEADER'] : "/images/logo-header.svg"; ?>
							<a href="/" class="top-bar-logo" title="<?= tohtml($_SESSION['APP_NAME']) ?>">
								<img src="<?= tohtml($logo_header) ?>" alt="<?= tohtml($_SESSION['APP_NAME']) ?>" width="54" height="29">
							</a>
						</div>
						<div class="top-bar-right">
							<nav x-data="{ open: false }" class="top-bar-menu">
								<button
								type="button"
								class="top-bar-menu-link u-hide-tablet"
								x-on:click="open = !open">
								<i class="bi bi-list"></i>
								<span class="u-hidden" x-text="open ? <?= tohtml(json_encode("Cerrar menú", JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR)) ?> : <?= tohtml(json_encode("Abrir menú", JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR)) ?>">
									<?= tohtml( "Abrir menú") ?>
								</span>
							</button>
							<div x-cloak x-show="open" x-on:click.outside="open = false" class="top-bar-menu-panel">
								<ul class="top-bar-menu-list">
									<li class="top-bar-menu-item">
										<a class="top-bar-menu-link" href="/list/web/" title="<?= tohtml( "Atrás") ?>">
											<i class="bi bi-arrow-left-circle"></i>
											<span class="top-bar-menu-link-label"><?= tohtml( "Atrás") ?></span>
										</a>
									</li>
									<li class="top-bar-menu-item">
										<a class="top-bar-menu-link <?php if ($_GET['type'] == 'access') echo 'active' ?>" href="/list/web-log/?<?= tohtml(http_build_query(["domain" => $_GET['domain'], "type" => 'access', "token" => $_SESSION['token']])) ?>" title="<?= tohtml( "Ver registros") ?>">
											<i class="bi bi-eye"></i>
											<span class="top-bar-menu-link-label"><?= tohtml( "Ver registros") ?></span>
										</a>
									</li>
									<li class="top-bar-menu-item">
										<a class="top-bar-menu-link <?php if ($_GET['type'] == 'access') echo 'active' ?>" href="/download/web-log/?<?= tohtml(http_build_query(["domain" => $_GET['domain'], "type" => 'access', "token" => $_SESSION['token']])) ?>" title="<?= tohtml( "Descargar") ?>">
											<i class="bi bi-download"></i>
											<span class="u-hidden"><?= tohtml( "Descargar") ?></span>
										</a>
									</li>
									<li class="top-bar-menu-item">
										<a class="top-bar-menu-link <?php if ($_GET['type'] == 'error') echo 'active' ?>" href="/list/web-log/?<?= tohtml(http_build_query(["domain" => $_GET['domain'], "type" => 'error', "token" => $_SESSION['token']])) ?>" title="<?= tohtml( "Historial de errores") ?>">
											<i class="bi bi-exclamation-circle"></i>
											<span class="top-bar-menu-link-label"><?= tohtml( "Historial de errores") ?></span>
										</a>
									</li>
									<li class="top-bar-menu-item">
										<a class="top-bar-menu-link <?php if ($_GET['type'] == 'error') echo 'active' ?>" href="/download/web-log/?<?= tohtml(http_build_query(["domain" => $_GET['domain'], "type" => 'error', "token" => $_SESSION['token']])) ?>" title="<?= tohtml( "Descargar") ?>">
											<i class="bi bi-download"></i>
											<span class="u-hidden"><?= tohtml( "Descargar") ?></span>
										</a>
									</li>
									<li class="top-bar-menu-item">
										<a class="top-bar-menu-link" href="javascript:location.reload();" title="<?= tohtml( "Refrescar") ?>">
											<i class="bi bi-arrow-clockwise"></i>
											<span class="u-hidden"><?= tohtml( "Refrescar") ?></span>
										</a>
									</li>
									<li class="top-bar-menu-item">
										<a class="top-bar-menu-link" href="/list/user/" title="<?= tohtml($user) ?>">
											<i class="bi bi-person-circle"></i>
											<span class="u-hidden"><?= tohtml($user) ?></span>
										</a>
									</li>
									<li class="top-bar-menu-item">
										<a class="top-bar-menu-link top-bar-menu-link-logout" href="/logout/?<?= tohtml(http_build_query(["token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Salir") ?>">
											<i class="bi bi-box-arrow-right"></i>
											<span class="u-hidden"><?= tohtml( "Salir") ?></span>
										</a>
									</li>
								</ul>
							</div>
						</nav>
					</div>
				</div>
			</div>
		</header>

		<main class="app-content">

			<div class="logs-container">

				<p class="u-text-center u-mb20">
					<?= tohtml(sprintf("Últimas 70 líneas de %s.%s.log", $_GET["domain"], $type)) ?>
				</p>
				<pre class="console-output">
