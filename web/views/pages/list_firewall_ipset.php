<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/firewall/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
			<a href="/add/firewall/ipset/" class="button button-secondary js-button-create">
				<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir lista de IPs") ?>
			</a>
		</div>
		<div class="toolbar-right">
			<form x-data x-bind="BulkEdit" action="/bulk/firewall/ipset/" method="post">
				<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
				<select class="form-select" name="action">
					<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
					<option value="delete"><?= tohtml( "Borrar") ?></option>
				</select>
				<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
					<i class="bi bi-arrow-right"></i>
				</button>
			</form>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Listas de IPs IPset") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>">
			</div>
			<div class="units-table-cell"><?= tohtml( "Nombre de Lista IP") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Auto Actualizar") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Versión IP") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Fecha") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Hora") ?></div>
		</div>

		<!-- Begin firewall IP address list item loop -->
		<?php
			foreach ($data as $key => $value) {
				++$i;
				$listname = $key;
			?>
			<div class="units-table-row js-unit">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="setname[]" value="<?= tohtml($listname) ?>">
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
					</div>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Nombre de Lista IP") ?>:</span>
					<?= tohtml($listname) ?>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-delete" data-key-action="js">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/delete/firewall/ipset/?<?= tohtml(http_build_query(["listname" => $listname, "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml( "Borrar") ?>"
								data-confirm-title="<?= tohtml( "Borrar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar la lista IP %s?", $key)) ?>"
							>
								<i class="bi bi-trash3 icon-red"></i>
								<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
							</a>
						</li>
					</ul>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Auto Actualizar") ?>:</span>
					<?php if ($data[$key]["AUTOUPDATE"] == "no") { ?>
						<i class="bi bi-x-circle icon-red" title="<?= tohtml( "Desactivado") ?>"></i>
					<?php } else { ?>
						<i class="bi bi-check-circle icon-green" title="<?= tohtml( "Activado") ?>"></i>
					<?php } ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Versión IP") ?>:</span>
					<?= tohtml( _($data[$key]["IP_VERSION"])) ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Fecha") ?>:</span>
					<time datetime="<?= tohtml( _($data[$key]["DATE"])) ?>"><?= tohtml( _($data[$key]["DATE"])) ?></time>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Hora") ?>:</span>
					<?= tohtml($data[$key]["TIME"]) ?>
				</div>
			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php
				if ( $i == 0) {
					echo 'Actualmente no hay listas IP definidas.';
				} else {
					printf(((($i) == 1) ? "%d lista IP" : "%d listas IP"),$i);
				}
			?>
		</p>
	</div>

</div>
