<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a href="/edit/user/?<?= tohtml(http_build_query(["token" => $_SESSION["token"]])) ?>" class="button button-secondary button-back js-button-back">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
			<a href="/add/access-key/" class="button button-secondary js-button-create">
				<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir Clave de Acceso") ?>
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
					<li data-entity="sort-key">
						<span class="name"><?= tohtml( "Clave de acceso") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-comment">
						<span class="name"><?= tohtml( "Comentario") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
				</ul>
				<form x-data x-bind="BulkEdit" action="/bulk/access-key/" method="post">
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
</div>
<!-- End toolbar -->

<div class="container">

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Claves de Acceso") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>">
			</div>
			<div class="units-table-cell"><?= tohtml( "Clave de acceso") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Comentario") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Fecha") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Hora") ?></div>
		</div>

		<?php
			foreach ($data as $key => $value) {
				++$i;
				$key_user = !empty($value['USER']) ? $value['USER'] : $_SESSION["ROOT_USER"];
				$key_comment = !empty($value['COMMENT']) ? $value['COMMENT'] : '-';
				//$key_permissions = !empty($value['PERMISSIONS']) ? $value['PERMISSIONS'] : '-';
				//$key_permissions = implode(' ', $key_permissions);
				$key_date = !empty($value['DATE']) ? $value['DATE'] : '-';
				$key_time = !empty($value['TIME']) ? $value['TIME'] : '-';
			?>
			<div class="units-table-row js-unit"
				data-sort-key="<?= tohtml(strtolower($key)) ?>"
				data-sort-comment="<?= tohtml(strtolower($key_comment)) ?>"
				data-sort-date="<?= tohtml(strtotime($data[$key]["DATE"] . " " . $data[$key]["TIME"])) ?>">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="key[]" value="<?= tohtml($key) ?>">
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
					</div>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Clave de acceso") ?>:</span>
					<a href="/list/access-key/?<?= tohtml(http_build_query(["key" => $key, "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Clave de acceso") ?>: <?= tohtml($key) ?>">
						<?= tohtml($key) ?>
					</a>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-delete" data-key-action="js">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/delete/access-key/?<?= tohtml(http_build_query(["key" => $key, "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml( "Borrar") ?>"
								data-confirm-title="<?= tohtml( "Borrar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar la clave de acceso %s?", $key)) ?>"
							>
								<i class="bi bi-trash3 icon-red"></i>
								<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
							</a>
						</li>
					</ul>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Comentario") ?>:</span>
					<?= tohtml( _($key_comment)) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Fecha") ?>:</span>
					<time datetime="<?= tohtml($key_date) ?>"><?= tohtml($key_date) ?></time>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Hora") ?>:</span>
					<?= tohtml($key_time) ?>
				</div>
			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d clave de acceso" : "%d claves de acceso"), $i); ?>
		</p>
	</div>

</div>
