<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
		<?php if ($read_only !== true) { ?>
			<a href="/schedule/backup/incremental/?<?= tohtml(http_build_query(["token" => $_SESSION["token"]])) ?>" class="button button-secondary js-button-create">
				<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Crear Instantánea") ?>
			</a>
		<?php } ?>
		</div>
		<div class="toolbar-right">
			<?php if ($read_only !== true) { ?>
				<form x-data x-bind="BulkEdit" action="/bulk/backup/incremental/" method="post">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
					<select class="form-select" name="action">
						<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
						<option value="delete"><?= tohtml( "Borrar") ?></option>
					</select>
					<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
						<i class="bi bi-arrow-right"></i>
					</button>
				</form>
			<?php } ?>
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

<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Instantáneas") ?></h1>

<div class="units-table js-units-container">
	<div class="units-table-header">
		<div class="units-table-cell">
			<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>" <?= tohtml($display_mode) ?>>
		</div>
		<div class="units-table-cell"><?= tohtml( "Instantánea") ?></div>
		<div class="units-table-cell"></div>
		<div class="units-table-cell u-text-center"><?= tohtml( "Fecha") ?></div>
		<div class="units-table-cell u-text-center"><?= tohtml( "Tipo") ?></div>
		<div class="units-table-cell u-text-center"><?= tohtml( "Nombre del servidor") ?></div>
	</div>
	<!-- Begin user backup list item loop -->
	<?php
		$i =0;
		foreach ($data as $key => $value) {
			$i++;
	?>
		<div class="units-table-row js-unit">
			<div class="units-table-cell">
				<div>
					<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="backup[]" value="<?= tohtml($value['short_id']) ?>" <?= tohtml($display_mode) ?>>					<span class="u-hide-desktop"><label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label></span>
				</div>
			</div>
			<div class="units-table-cell units-table-heading-cell u-text-bold">
				<b>
					<?php if ($read_only === true) { ?>
							<span class="u-hide-desktop"><?= tohtml( "Instantánea") ?>:</span>
							<?= tohtml($value['short_id']) ?>
					<?php } else { ?>
						<span class="u-hide-desktop"><?= tohtml( "Instantánea") ?>:</span>
						<a href="/list/backup/incremental/?<?= tohtml(http_build_query(["snapshot" => $value['short_id'], "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Restaurar") ?>"><?= tohtml($value['short_id']) ?></a>
					<?php } ?>
				</b>
			</div>
			<div class="units-table-cell">
				<?php if (!$read_only) { ?>
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a href="/list/backup/incremental/?<?= tohtml(http_build_query(["snapshot" => $value['short_id'], "browse" => 'yes', "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Explorar") ?>"><i class="bi bi-folder2-open icon-lightblue icon-dim"></i></a>
						</li>
						<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a href="/list/backup/incremental/?<?= tohtml(http_build_query(["snapshot" => $value['short_id'], "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Restaurar") ?>"><i class="bi bi-arrow-counterclockwise icon-green icon-dim"></i></a>
						</li>
					</ul>
				<?php } ?>
			</div>
			<div class="units-table-cell">
				<span class="u-hide-desktop u-text-bold"><?= tohtml( "Fecha") ?>:</span>
				<span class="u-text-bold">
					<?= tohtml(convert_datetime($value['time'])) ?>
				</span>
			</div>
			<div class="units-table-cell">
				<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
				<span class="u-text-bold">
					Restic
				</span>
			</div>
				<div class="units-table-cell">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Nombre del servidor") ?>:</span>
					<span class="u-text-bold">
						<?= tohtml($value['hostname']) ?>
					</span>
				</div>
		</div>
	<?php
	}
	 ?>
</div>

<footer class="app-footer">
	<div class="container app-footer-inner">
		<p>
			<?php printf((((count($data) == 1) ? "%d instantánea" : "%d instantáneas")), count($data)); ?>
		</p>
	</div>
</footer>
