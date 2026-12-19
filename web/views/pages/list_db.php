<?php
[$http_host, $port] = explode(":", $_SERVER["HTTP_HOST"] . ":");
$db_myadmin_link = "//" . $http_host . "/phpmyadmin/";
$db_pgadmin_link = "//" . $http_host . "/phppgadmin/";

if (!empty($_SESSION["DB_PMA_ALIAS"])) {
	$db_myadmin_link = "//" . $http_host . "/" . $_SESSION["DB_PMA_ALIAS"] . "/";
}
if (!empty($_SESSION["DB_PGA_ALIAS"])) {
	$db_pgadmin_link = "//" . $http_host . "/" . $_SESSION["DB_PGA_ALIAS"] . "/";
}
?>

<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<?php if ($read_only !== true) { ?>
				<a href="/add/db/" class="button button-secondary js-button-create">
					<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir Base de Datos") ?>
				</a>
				<?php if ($_SESSION["DB_SYSTEM"] === "mysql" || $_SESSION["DB_SYSTEM"] === "mysql,pgsql" || $_SESSION["DB_SYSTEM"] === "pgsql,mysql") { ?>
					<a class="button button-secondary <?= tohtml(ipUsed() ? "button-suspended" : "") ?>" href="<?= tohtml($db_myadmin_link) ?>" target="_blank">
						<i class="bi bi-database icon-orange"></i>phpMyAdmin
					</a>
				<?php } ?>
				<?php if ($_SESSION["DB_SYSTEM"] === "pgsql" || $_SESSION["DB_SYSTEM"] === "mysql,pgsql" || $_SESSION["DB_SYSTEM"] === "pgsql,mysql") { ?>
					<a class="button button-secondary <?= tohtml(ipUsed() ? "button-suspended" : "") ?>" href="<?= tohtml($db_pgadmin_link) ?>" target="_blank">
						<i class="bi bi-database icon-orange"></i>phpPgAdmin
					</a>
				<?php } ?>
				<?php if (ipUsed()) { ?>
					<a target="_blank" href="https://hestiacp.com/docs/server-administration/databases.html#why-i-can-t-use-http-ip-phpmyadmin">
						<i class="bi bi-question-circle"></i>
					</a>
				<?php } ?>
			<?php } ?>
		</div>
		<div class="toolbar-right">
			<div class="toolbar-sorting">
				<button class="toolbar-sorting-toggle js-toggle-sorting-menu" type="button" title="<?= tohtml( "Ordenar elementos") ?>">
					<?= tohtml( "Ordenar por") ?>:
					<span class="u-text-bold">
						<?php if ($_SESSION['userSortOrder'] === 'name') { $label = 'Nombre'; } else { $label = 'Fecha'; } ?>
						<?= tohtml($label) ?> <i class="bi bi-sort-alpha-down"></i>
					</span>
				</button>
				<ul class="toolbar-sorting-menu js-sorting-menu u-hidden">
					<li data-entity="sort-charset">
						<span class="name"><?= tohtml( "Juego de caracteres") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-date" data-sort-as-int="1">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'date') { echo 'active'; } ?>"><?= tohtml( "Fecha") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-disk" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Disco") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-name">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'name') { echo 'active'; } ?>"><?= tohtml( "Nombre") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-server">
						<span class="name"><?= tohtml( "Servidor") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-user">
						<span class="name"><?= tohtml( "Nombre de Usuario") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
				</ul>
				<?php if ($read_only !== true) { ?>
					<form x-data x-bind="BulkEdit" action="/bulk/db/" method="post">
						<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
						<select class="form-select" name="action">
							<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
							<?php if ($_SESSION["userContext"] === "admin") { ?>
								<option value="rebuild"><?= tohtml( "Reconstruir Todo") ?></option>
								<option value="suspend"><?= tohtml( "Suspender a todos") ?></option>
								<option value="unsuspend"><?= tohtml( "Quitar suspensión a todos") ?></option>
							<?php } ?>
							<option value="delete"><?= tohtml( "Borrar") ?></option>
						</select>
						<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
							<i class="bi bi-arrow-right"></i>
						</button>
					</form>
				<?php } ?>
			</div>
			<div class="toolbar-search">
				<form action="/search/" method="get">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
					<input type="search" class="form-control js-search-input" name="q" value="<?= tohtml($_POST['q'] ?? '') ?>" title="<?= tohtml( "Buscar") ?>">
					<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Buscar") ?>">
						<i class="bi bi-search"></i>
					</button>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Bases de datos") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>" <?= tohtml($display_mode) ?>>
			</div>
			<div class="units-table-cell"><?= tohtml( "Nombre") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Disco") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Tipo") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Nombre de Usuario") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Nombre del servidor") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Juego de caracteres") ?></div>
		</div>

		<!-- Begin database list item loop -->
		<?php
			list($http_host, $port) = explode(':', $_SERVER["HTTP_HOST"].":");
			foreach ($data as $key => $value) {
				++$i;
				if ($data[$key]['SUSPENDED'] == 'yes') {
					$status = 'suspended';
					$spnd_action = 'unsuspend';
					$spnd_action_title = 'Quitar suspensión';
					$spnd_icon = 'bi-play-fill';
					$spnd_icon_class = 'icon-green';
					$spnd_confirmation = '¿Estás seguro de quitar la suspensión a la base de datos %s?' ;
				} else {
					$status = 'active';
					$spnd_action = 'suspend';
					$spnd_action_title = 'Suspender';
					$spnd_icon = 'bi-pause-fill';
					$spnd_icon_class = 'icon-yellow';
					$spnd_confirmation = '¿Estás seguro de suspender la base de datos %s?' ;
				}
				if ($data[$key]['HOST'] != 'localhost' ) $http_host = $data[$key]['HOST'];
				if ($data[$key]['TYPE'] == 'mysql') $db_admin = "phpMyAdmin";
				if ($data[$key]['TYPE'] == 'mysql') $db_admin_link = "https://".$http_host."/phpmyadmin/";
				if (($data[$key]['TYPE'] == 'mysql') && (!empty($_SESSION['DB_PMA_ALIAS']))) $db_admin_link = $_SESSION['DB_PMA_ALIAS'];
				if ($data[$key]['TYPE'] == 'pgsql') $db_admin = "phpPgAdmin";
				if ($data[$key]['TYPE'] == 'pgsql') $db_admin_link = "https://".$http_host."/phppgadmin/";
				if (($data[$key]['TYPE'] == 'pgsql') && (!empty($_SESSION['DB_PGA_ALIAS']))) $db_admin_link = $_SESSION['DB_PGA_ALIAS'];
			?>
			<div class="units-table-row <?php if ($data[$key]['SUSPENDED'] == 'yes') echo 'disabled'; ?> js-unit"
				data-sort-date="<?= tohtml(strtotime($data[$key]['DATE'].' '.$data[$key]['TIME'])) ?>"
				data-sort-name="<?= tohtml($key) ?>"
				data-sort-disk="<?= tohtml($data[$key]["U_DISK"]) ?>"
				data-sort-user="<?= tohtml($data[$key]["DBUSER"]) ?>"
				data-sort-server="<?= tohtml($data[$key]["HOST"]) ?>"
				data-sort-charset="<?= tohtml($data[$key]["CHARSET"]) ?>">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="database[]" value="<?= tohtml($key) ?>" <?= tohtml($display_mode) ?>>
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
					</div>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Nombre") ?>:</span>
					<?php if ($read_only === true || $data[$key]["SUSPENDED"] == "yes") { ?>
						<?= tohtml($key) ?>
					<?php } else { ?>
						<a href="/edit/db/?<?= tohtml(http_build_query(["database" => $key, "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Editar Bases de Datos") ?>: <?= tohtml($key) ?>">
							<?= tohtml($key) ?>
						</a>
					<?php } ?>
				</div>
				<div class="units-table-cell">
					<?php if (!$read_only) { ?>
						<ul class="units-table-row-actions">
							<?php if ($data[$key]["SUSPENDED"] == "no") { ?>
								<li class="units-table-row-action shortcut-enter" data-key-action="href">
									<a
										class="units-table-row-action-link"
											href="/edit/db/?<?= tohtml(http_build_query(["database" => $key, "token" => $_SESSION["token"]])) ?>"
										title="<?= tohtml( "Editar Bases de Datos") ?>"
									>
										<i class="bi bi-pencil icon-orange"></i>
										<span class="u-hide-desktop"><?= tohtml( "Editar Bases de Datos") ?></span>
									</a>
								</li>
							<?php } ?>
								<?php if ($data[$key]['TYPE'] == 'mysql' && isset($_SESSION['PHPMYADMIN_KEY']) && $_SESSION['PHPMYADMIN_KEY'] != '' && !ipUsed()) { $time = time(); ?>
									<?php
										// Keyed signature over every field in the link, host included.
										// Must stay in sync with verify_token() in hestia-sso.php.
										// Not bcrypt: it ignores input past 72 bytes, which allowed
										// offline token forgery (see hestia-sso.php).
										$hestia_sso_token = hash_hmac(
											'sha256',
											implode("\0", [
												$key,
												$user_plain,
												$_SESSION['user_combined_ip'],
												(string) $time,
												$data[$key]['HOST'],
											]),
											$_SESSION['PHPMYADMIN_KEY'],
										);
										$hestia_sso_url = $db_myadmin_link . "hestia-sso.php?" . http_build_query([
											"host" => $data[$key]["HOST"],
											"database" => $key,
											"user" => $user_plain,
											"exp" => $time,
											"hestia_token" => $hestia_sso_token,
										]);
									?>
									<li class="units-table-row-action shortcut-enter" data-key-action="href">
										<a
											class="units-table-row-action-link"
											href="<?= tohtml($hestia_sso_url) ?>"
											title="phpMyAdmin" target="_blank"
										>
										<i class="bi bi-box-arrow-in-right icon-orange"></i>
										<span class="u-hide-desktop">phpMyAdmin</span>
									</a>
								</li>
							<?php } ?>
							<li class="units-table-row-action shortcut-enter" data-key-action="href">
								<a
									class="units-table-row-action-link"
									href="/download/database/?<?= tohtml(http_build_query(["database" => $key, "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml( "Descargar Base de Datos") ?>"
								>
									<i class="bi bi-download icon-orange"></i>
									<span class="u-hide-desktop"><?= tohtml( "Descargar Base de Datos") ?></span>
								</a>
							</li>
							<li class="units-table-row-action shortcut-s" data-key-action="js">
								<a
									class="units-table-row-action-link data-controls js-confirm-action"
									href="/<?= tohtml($spnd_action) ?>/db/?<?= tohtml(http_build_query(["database" => $key, "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml($spnd_action_title) ?>"
									data-confirm-title="<?= tohtml($spnd_action_title) ?>"
									data-confirm-message="<?= tohtml(sprintf($spnd_confirmation, $key)) ?>"
								>
									<i class="bi <?= tohtml($spnd_icon) ?> <?= tohtml($spnd_icon_class) ?>"></i>
									<span class="u-hide-desktop"><?= tohtml($spnd_action_title) ?></span>
								</a>
							</li>
							<li class="units-table-row-action shortcut-delete" data-key-action="js">
								<a
									class="units-table-row-action-link data-controls js-confirm-action"
									href="/delete/db/?<?= tohtml(http_build_query(["database" => $key, "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml( "Borrar") ?>"
									data-confirm-title="<?= tohtml( "Borrar") ?>"
									data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar la base de datos %s?", $key)) ?>"
								>
									<i class="bi bi-trash3 icon-red"></i>
									<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
								</a>
							</li>
						</ul>
					<?php } ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Disco") ?>:</span>
					<span class="u-text-bold">
						<?= tohtml(humanize_usage_size($data[$key]["U_DISK"])) ?>
					</span>
					<span class="u-text-small">
						<?= tohtml(humanize_usage_measure($data[$key]["U_DISK"])) ?>
					</span>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
					<?= tohtml($data[$key]["TYPE"]) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Nombre de Usuario") ?>:</span>
					<?= tohtml($data[$key]["DBUSER"]) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Nombre del servidor") ?>:</span>
					<?= tohtml($data[$key]["HOST"]) ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Juego de caracteres") ?>:</span>
					<?= tohtml($data[$key]["CHARSET"]) ?>
				</div>
			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d base de datos" : "%d bases de datos"), $i); ?>
		</p>
	</div>

</div>
