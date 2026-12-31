<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<?php if ($read_only !== true) { ?>
				<a href="/add/web/" class="button button-secondary js-button-create">
					<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir Dominio Web") ?>
				</a>
				<?php } ?>
		</div>
		<div class="toolbar-right">
			<div class="toolbar-sorting">
				<button class="toolbar-sorting-toggle js-toggle-sorting-menu" type="button" title="<?= tohtml( "Ordenar elementos") ?>">
					<?= tohtml( "Ordenar por") ?>:
					<span class="u-text-bold">
						<?php if ($_SESSION['userSortOrder'] === 'name') { $label = 'Nombre'; } else { $label = 'Fecha'; } ?>
						<?= tohtml($label) ?> <i class = "bi bi-sort-alpha-down"></i>
					</span>
				</button>
				<ul class="toolbar-sorting-menu js-sorting-menu u-hidden">
					<li data-entity="sort-bandwidth" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Ancho de banda") ?> <i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
					<li data-entity="sort-date" data-sort-as-int="1">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'date') { echo 'active'; } ?>"><?= tohtml( "Fecha") ?>
							<i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
					<li data-entity="sort-disk" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Disco") ?> <i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
					<li data-entity="sort-name">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'name') { echo 'active'; } ?>"><?= tohtml( "Nombre") ?>
							<i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
					<li data-entity="sort-ip" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Dirección IP") ?> <i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
				</ul>
				<?php if ($read_only !== true) { ?>
					<form x-data x-bind="BulkEdit" action="/bulk/web/" method="post">
						<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
						<select class="form-select" name="action">
							<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
							<?php if ($_SESSION["userContext"] === "admin") { ?>
								<option value="rebuild"><?= tohtml( "Reconstruir") ?></option>
								<?php } ?>
							<option value="suspend"><?= tohtml( "Suspender") ?></option>
							<option value="unsuspend"><?= tohtml( "Quitar suspensión") ?></option>
							<?php if ($_SESSION["PROXY_SYSTEM"] == "nginx" || $_SESSION["WEB_SYSTEM"] == "nginx") { ?>
								<option value="purge"><?= tohtml( "Purgar Caché de Nginx") ?></option>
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
					<input type="search" class="form-control js-search-input" name="q" value="<?= tohtml($_GET['q'] ?? '') ?>" title="<?= tohtml( "Buscar") ?>">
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

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Dominios Web") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>"<?= $display_mode === "disabled" ? " disabled" : "" ?>>
			</div>
			<div class="units-table-cell"><?= tohtml( "Nombre") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Dirección IP") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Disco") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Ancho de banda") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "SSL") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Estadísticas") ?></div>
		</div>

		<!-- Begin web domain list item loop -->
		<?php
		foreach ($data as $key => $value) {
			++$i;
			if ($data[$key]['SUSPENDED'] == 'yes') {
				$status            = 'suspended';
				$spnd_action       = 'unsuspend';
				$spnd_action_title = 'Quitar suspensión';
				$spnd_icon         = 'bi-play-fill';
				$spnd_icon_class   = 'icon-green';
				$spnd_confirmation = '¿Estás seguro de quitar la suspensión del dominio %s?';
			} else {
				$status            = 'active';
				$spnd_action       = 'suspend';
				$spnd_action_title = 'Suspender';
				$spnd_icon         = 'bi-pause-fill';
				$spnd_icon_class   = 'icon-yellow';
				$spnd_confirmation = '¿Estás seguro de suspender el dominio %s?';
			}
			if (!empty($data[$key]['SSL_HOME'])) {
				if ($data[$key]['SSL_HOME'] == 'same') {
					$ssl_home = 'public_html';
				} else {
					$ssl_home = 'public_shtml';
				}
			} else {
				$ssl_home = '';
			}
			$web_stats = 'no';
			if (!empty($data[$key]['STATS'])) {
				$web_stats = $data[$key]['STATS'];
			}
			$ftp_user = 'no';
			if (!empty($data[$key]['FTP_USER'])) {
				$ftp_user = $data[$key]['FTP_USER'];
			}
			if (strlen($ftp_user) > 24 ) {
				$ftp_user = str_replace(':', ', ', $ftp_user);
				$ftp_user = substr($ftp_user, 0, 24);
				$ftp_user = trim($ftp_user, ":");
				$ftp_user = str_replace(':', ', ', $ftp_user);
				$ftp_user = $ftp_user.", ...";
			} else {
				$ftp_user = str_replace(':', ', ', $ftp_user);
			}

			$backend_support = 'no';
			if (!empty($data[$key]['BACKEND'])) {
				$backend_support = 'yes';
			}

			$proxy_support = 'no';
			if (!empty($data[$key]['PROXY'])) {
				$proxy_support = 'yes';
			}
			if (strlen($data[$key]['PROXY_EXT']) > 24 ) {
				$proxy_ext_title = str_replace(',', ', ', $data[$key]['PROXY_EXT']);
				$proxy_ext       = substr($data[$key]['PROXY_EXT'], 0, 24);
				$proxy_ext       = trim($proxy_ext, ",");
				$proxy_ext       = str_replace(',', ', ', $proxy_ext);
				$proxy_ext       = $proxy_ext.", ...";
			} else {
				$proxy_ext_title = '';
				$proxy_ext       = str_replace(',', ', ', $data[$key]['PROXY_EXT']);
			}
			if ($data[$key]['SUSPENDED'] === 'yes') {
				if ($data[$key]['SSL'] == 'no') {
					$icon_ssl  = 'bi-x-circle';
					$title_ssl = 'Desactivado';
				}
				if ($data[$key]['SSL'] == 'yes') {
					$icon_ssl  = 'bi-check-circle';
					$title_ssl = 'Activado';
				}
				if ($web_stats == 'no') {
					$icon_webstats  = 'bi-x-circle';
					$title_webstats = 'Desactivado';
				} else {
					$icon_webstats  = 'bi-check-circle';
					$title_webstats = 'Activado';
				}
			} else {
				if ($data[$key]['SSL'] == 'no') {
					$icon_ssl  = 'bi-x-circle icon-red';
					$title_ssl = 'Desactivado';
				}
				if ($data[$key]['SSL'] == 'yes') {
					$icon_ssl  = 'bi-check-circle icon-green';
					$title_ssl = 'Activado';
				}
				if ($web_stats == 'no') {
					$icon_webstats  = 'bi-x-circle icon-red';
					$title_webstats = 'Desactivado';
				} else {
					$icon_webstats  = 'bi-check-circle icon-green';
					$title_webstats = 'Activado';
				}
			}
			$has_ssl       = filter_var($data[$key]['SSL'], FILTER_VALIDATE_BOOL);
			$vstats_scheme = $has_ssl ? 'https' : 'http';
			?>
			<div class="units-table-row <?php if ($data[$key]['SUSPENDED'] == 'yes') echo 'disabled'; ?> js-unit"
			data-sort-ip="<?= tohtml(str_replace(".", "", $data[$key]["IP"])) ?>"
			data-sort-date="<?= tohtml(strtotime($data[$key]["DATE"] . " " . $data[$key]["TIME"])) ?>"
			data-sort-name="<?= tohtml($key) ?>"
			data-sort-bandwidth="<?= tohtml($data[$key]["U_BANDWIDTH"]) ?>"
			data-sort-disk="<?= tohtml($data[$key]["U_DISK"]) ?>">
			<div class="units-table-cell">
				<div>
					<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="domain[]" value="<?= tohtml($key) ?>"<?= $display_mode === "disabled" ? " disabled" : "" ?>>
					<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
				</div>
			</div>
			<div class="units-table-cell units-table-heading-cell u-text-bold">
				<span class="u-hide-desktop"><?= tohtml( "Nombre") ?>:</span>
				<?php if ($read_only === true) { ?>
					<?= tohtml($key) ?>
					<?php } else {
					$aliases   = explode(',', $data[$key]['ALIAS']);
					$alias_new = array();
					foreach($aliases as $alias){
						if ($alias != 'www.'.$key) {
							$alias_new[] = trim($alias);
						}
					}
					?>
					<a href="/edit/web/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION['token']])) ?>" title="<?= tohtml( "Editar Dominio") ?>: <?= tohtml($key) ?>">
						<?= tohtml($key) ?>
						<?php
						if (!empty($alias_new) && !empty($data[$key]['ALIAS'])) {
							$aliases = implode(', ', $alias_new);
							echo "<p class='hint u-max-width300 u-text-truncate'>(" . tohtml($aliases) . ")</p>";
						}
						?>
					</a>
					<?php } ?>
			</div>
			<div class="units-table-cell">
				<ul class="units-table-row-actions">
					<?php if (!empty($data[$key]["STATS"])) { ?>
						<li class="units-table-row-action shortcut-w" data-key-action="href">
							<a
							class="units-table-row-action-link"
							href="<?= tohtml($vstats_scheme) ?>://<?= tohtml($key) ?>/vstats/"
							target="_blank"
							rel="noopener"
							title="<?= tohtml( "Estadísticas") ?>"
							>
							<i class="bi bi-bar-chart icon-maroon"></i>
							<span class="u-hide-desktop"><?= tohtml( "Estadísticas") ?></span>
						</a>
					</li>
					<?php } ?>
				<li class="units-table-row-action" data-key-action="href">
					<a
					class="units-table-row-action-link"
					href="http://<?= tohtml($key) ?>/"
					target="_blank"
					rel="noopener"
					title="<?= tohtml( "Visitar") ?>"
					>
					<i class="bi bi-box-arrow-up-right icon-lightblue"></i>
					<span class="u-hide-desktop"><?= tohtml( "Visitar") ?></span>
				</a>
			</li>
			<?php if ($read_only !== true) { ?>
				<?php if ($data[$key]["SUSPENDED"] == "no") { ?>
					<li class="units-table-row-action shortcut-enter" data-key-action="href">
						<a
						class="units-table-row-action-link"
						href="/edit/web/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]])) ?>"
						title="<?= tohtml( "Editar Dominio") ?>"
						>
						<i class="bi bi-pencil icon-orange"></i>
						<span class="u-hide-desktop"><?= tohtml( "Editar Dominio") ?></span>
					</a>
				</li>
				<li class="units-table-row-action" data-key-action="href">
					<a
					class="units-table-row-action-link"
					href="/download/site/?<?= tohtml(http_build_query(["site" => $key, "token" => $_SESSION["token"]])) ?>"
					title="<?= tohtml( "Descargar Sitio") ?>"
					>
					<i class="bi bi-download icon-teal"></i>
					<span class="u-hide-desktop"><?= tohtml( "Descargar Sitio") ?></span>
				</a>
			</li>
			<li class="units-table-row-action" data-key-action="href">
				<a
				class="units-table-row-action-link"
				href="/edit/git/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]] + (!empty($user_plain) && isset($_SESSION["user"]) && $user_plain !== $_SESSION["user"] ? ["user" => $user_plain] : (!empty($_GET["user"]) ? ["user" => $_GET["user"]] : [])))) ?>"
				title="<?= tohtml( "Git / GitHub") ?>"
				>
				<i class="bi bi-github icon-git"></i>
				<span class="u-hide-desktop"><?= tohtml( "Git / GitHub") ?></span>
			</a>
			</li>
			<li class="units-table-row-action" data-key-action="href">
				<a
				class="units-table-row-action-link"
				href="/edit/websocket/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]] + (!empty($user_plain) && isset($_SESSION["user"]) && $user_plain !== $_SESSION["user"] ? ["user" => $user_plain] : (!empty($_GET["user"]) ? ["user" => $_GET["user"]] : [])))) ?>"
				title="<?= tohtml("WebSockets") ?>"
				>
				<i class="bi bi-broadcast icon-purple"></i>
				<span class="u-hide-desktop"><?= tohtml("WebSockets") ?></span>
			</a>
			</li>
			<?php if (($_SESSION["userContext"] ?? "") === "admin" && count($available_users ?? []) > 1) { ?>
			<li class="units-table-row-action">
				<button
					type="button"
					class="units-table-row-action-link u-unstyled-button js-open-owner-modal"
					data-domain="<?= tohtml($key) ?>"
					data-owner="<?= tohtml($user_plain) ?>"
					title="<?= tohtml("Cambiar propietario") ?>"
				>
					<i class="bi bi-person-gear icon-teal"></i>
					<span class="u-hide-desktop"><?= tohtml("Cambiar propietario") ?></span>
				</button>
			</li>
			<?php } ?>
			<?php } ?>
		<li class="units-table-row-action shortcut-l" data-key-action="href">
			<a
			class="units-table-row-action-link"
			href="/list/web-log/?<?= tohtml(http_build_query(["domain" => $key, "type" => "access"])) ?>#"
			title="<?= tohtml( "Ver registros") ?>"
			>
			<i class="bi bi-binoculars icon-purple"></i>
			<span class="u-hide-desktop"><?= tohtml( "Ver registros") ?></span>
		</a>
		</li>
		<li class="units-table-row-action shortcut-s" data-key-action="js">
			<a
			class="units-table-row-action-link data-controls js-confirm-action"
			href="/<?= tohtml($spnd_action) ?>/web/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]])) ?>"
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
			href="/delete/web/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]])) ?>"
			title="<?= tohtml( "Borrar") ?>"
			data-confirm-title="<?= tohtml( "Borrar") ?>"
			data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar el dominio %s?", $key)) ?>"
			>
			<i class="bi bi-trash3 icon-red"></i>
			<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
		</a>
		</li>
		<?php } ?>
	</ul>
	</div>
	<div class="units-table-cell u-text-center-desktop">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Dirección IP") ?>:</span>
		<?= tohtml(empty($ips[$data[$key]["IP"]]["NAT"]) ? $data[$key]["IP"] : "{$ips[$data[$key]["IP"]]["NAT"]}") ?>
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
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Ancho de banda") ?>:</span>
		<span class="u-text-bold">
			<?= tohtml(humanize_usage_size($data[$key]["U_BANDWIDTH"])) ?>
		</span>
		<span class="u-text-small">
			<?= tohtml(humanize_usage_measure($data[$key]["U_BANDWIDTH"])) ?>
		</span>
	</div>
	<div class="units-table-cell u-text-center-desktop">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "SSL") ?>:</span>
		<i class="bi <?= tohtml($icon_ssl) ?>" title="<?= tohtml($title_ssl) ?>"></i>
	</div>
	<div class="units-table-cell u-text-center-desktop">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Estadísticas") ?>:</span>
		<i class="bi <?= tohtml($icon_webstats) ?>" title="<?= tohtml($title_webstats) ?>"></i>
	</div>
	</div>
	<?php } ?>
</div>

<div class="units-table-footer">
	<p>
		<?php printf(((($i) == 1) ? "%d dominio web" : "%d dominios web"), $i); ?>
	</p>
</div>

</div>
<?php include __DIR__ . "/_change_owner_modal.php"; ?>
