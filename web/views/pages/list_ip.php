<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/edit/server/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
			<a href="/add/ip/" class="button button-secondary js-button-create">
				<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir dirección IP") ?>
			</a>
		</div>
		<div class="toolbar-right">
			<div class="toolbar-sorting">
				<button class="toolbar-sorting-toggle js-toggle-sorting-menu" type="button" title="<?= tohtml( "Ordenar elementos") ?>">
					<?= tohtml( "Ordenar por") ?>:
					<span class="u-text-bold">
						<?= tohtml( "Fecha") ?> <i class="bi bi-sort-alpha-down"></i>
					</span>
				</button>
				<ul class="toolbar-sorting-menu js-sorting-menu u-hidden">
					<li data-entity="sort-date" data-sort-as-int="1">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'date') { echo 'active'; } ?>"><?= tohtml( "Fecha") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-ip">
						<span class="name"><?= tohtml( "Dirección IP") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-netmask">
						<span class="name"><?= tohtml( "Máscara de Red") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-interface">
						<span class="name"><?= tohtml( "Interfaz") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-domains" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Dominios") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-owner">
						<span class="name"><?= tohtml( "Dueño") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
				</ul>
				<form x-data x-bind="BulkEdit" action="/bulk/ip/" method="post">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
					<select class="form-select" name="action">
						<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
						<option value="reread IP"><?= tohtml( "Actualizar direcciones IP") ?></option>
						<option value="delete"><?= tohtml( "Borrar") ?></option>
					</select>
					<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
						<i class="bi bi-arrow-right"></i>
					</button>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Direcciones IP") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>">
			</div>
			<div class="units-table-cell"><?= tohtml( "Dirección IP") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Máscara de Red") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Interfaz") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Estado") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Dominios") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Dueño") ?></div>
		</div>

		<!-- Begin IP address list item loop -->
		<?php
			foreach ($data as $key => $value) {
				++$i;
			?>
			<div class="units-table-row js-unit"
				data-sort-ip="<?= tohtml(str_replace(".", "", $key)) ?>"
				data-sort-date="<?= tohtml(strtotime($data[$key]["DATE"] . " " . $data[$key]["TIME"])) ?>"
				data-sort-netmask="<?= tohtml(str_replace(".", "", $data[$key]["NETMASK"])) ?>"
				data-sort-interface="<?= tohtml($data[$key]["INTERFACE"]) ?>"
				data-sort-domains="<?= tohtml($data[$key]["U_WEB_DOMAINS"]) ?>"
				data-sort-owner="<?= tohtml($data[$key]["OWNER"]) ?>">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="ip[]" value="<?= tohtml($key) ?>">
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
					</div>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Dirección IP") ?>:</span>
					<a href="/edit/ip/?<?= tohtml(http_build_query(["ip" => $key, "token" => $_SESSION['token']])) ?>" title="<?= tohtml( "Editar dirección IP") ?>">
						<?= tohtml($key) ?> <?php if (!empty($data[$key]['NAT'])) echo ' → ' . $data[$key]['NAT'] . ''; ?>
					</a>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a
								class="units-table-row-action-link"
								href="/edit/ip/?<?= tohtml(http_build_query(["ip" => $key, "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml( "Editar dirección IP") ?>"
							>
								<i class="bi bi-pencil icon-orange"></i>
								<span class="u-hide-desktop"><?= tohtml( "Editar dirección IP") ?></span>
							</a>
						</li>
						<li class="units-table-row-action shortcut-delete" data-key-action="js">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/delete/ip/?<?= tohtml(http_build_query(["ip" => $key, "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml( "Borrar") ?>"
								data-confirm-title="<?= tohtml( "Borrar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar la dirección IP %s?", $key)) ?>"
							>
								<i class="bi bi-trash3 icon-red"></i>
								<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
							</a>
						</li>
					</ul>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Máscara de Red") ?>:</span>
					<?= tohtml($data[$key]["NETMASK"]) ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Interfaz") ?>:</span>
					<?= tohtml($data[$key]["INTERFACE"]) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Estado") ?>:</span>
					<?= tohtml( _($data[$key]["STATUS"])) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Dominios") ?>:</span>
					<?= tohtml($data[$key]["U_WEB_DOMAINS"]) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Dueño") ?>:</span>
					<?= tohtml($data[$key]["OWNER"]) ?>
				</div>
			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d dirección IP" : "%d direcciones IP"), $i); ?>
		</p>
	</div>

</div>
