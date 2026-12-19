<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<?php if ($read_only !== true) { ?>
				<a href="/schedule/backup/?<?= tohtml(http_build_query(["token" => $_SESSION["token"]])) ?>" class="button button-secondary"><i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Crear Respaldo") ?></a>
				<a href="/list/backup/exclusions/" class="button button-secondary"><i class="bi bi-folder-minus icon-orange"></i><?= tohtml( "Exclusiones del Respaldo") ?></a>
			<?php } ?>
			<?php if ($panel[$user_plain]['BACKUPS_INCREMENTAL'] === 'yes') { ?>
				<a href="/list/backup/incremental/" class="button button-secondary"><i class="bi bi-safe icon-blue"></i><?= tohtml( "Copias de seguridad incrementales") ?></a>
			<?php } ?>
		</div>
		<div class="toolbar-right">
			<?php if ($read_only !== true) { ?>
				<form x-data x-bind="BulkEdit" action="/bulk/backup/" method="post">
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

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Respaldos") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>" <?= tohtml($display_mode) ?>>
			</div>
			<div class="units-table-cell"><?= tohtml( "Nombre del archivo") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Fecha") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Tamaño") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Tipo") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Tiempo de ejecución") ?></div>
		</div>

		<!-- Begin user backup list item loop -->
		<?php
			foreach ($data as $key => $value) {
				++$i;
				$web = 'No';
				$dns = 'No';
				$mail = 'No';
				$db = 'No';
				$cron = 'No';
				$udir = 'No';

				if (!empty($data[$key]['WEB'])) $web = 'Sí';
				if (!empty($data[$key]['DNS'])) $dns = 'Sí';
				if (!empty($data[$key]['MAIL'])) $mail = 'Sí';
				if (!empty($data[$key]['DB'])) $db = 'Sí';
				if (!empty($data[$key]['CRON'])) $cron = 'Sí';
				if (!empty($data[$key]['UDIR'])) $udir = 'Sí';
		?>
			<div class="units-table-row js-unit">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="backup[]" value="<?= tohtml($key) ?>" <?= tohtml($display_mode) ?>>
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
					</div>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Nombre del archivo") ?>:</span>
					<?php if ($read_only === true) { ?>
						<?= tohtml($key) ?>
					<?php } else { ?>
						<a href="/list/backup/?<?= tohtml(http_build_query(["backup" => $key, "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Restaurar") ?>">
							<?= tohtml($key) ?>
						</a>
					<?php } ?>
				</div>
				<div class="units-table-cell">
					<?php if (!($_SESSION["userContext"] === "admin" && $_SESSION["look"] === $_SESSION['ROOT_USER'] && $read_only === true)) { ?>
						<ul class="units-table-row-actions">
							<li class="units-table-row-action shortcut-d" data-key-action="href">
								<a
									class="units-table-row-action-link"
									href="/download/backup/?<?= tohtml(http_build_query(["backup" => $key, "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml( "Descargar") ?>"
								>
									<i class="bi bi-file-earmark-arrow-down icon-lightblue"></i>
									<span class="u-hide-desktop"><?= tohtml( "Descargar") ?></span>
								</a>
							</li>
							<?php if ($read_only !== true) { ?>
								<li class="units-table-row-action shortcut-enter" data-key-action="href">
									<a
										class="units-table-row-action-link data-controls"
										href="/list/backup/?<?= tohtml(http_build_query(["backup" => $key, "token" => $_SESSION["token"]])) ?>"
										title="<?= tohtml( "Restaurar") ?>"
									>
										<i class="bi bi-arrow-counterclockwise icon-green"></i>
										<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
									</a>
								</li>
								<li class="units-table-row-action shortcut-delete" data-key-action="js">
									<a
										class="units-table-row-action-link data-controls js-confirm-action"
										href="/delete/backup/?<?= tohtml(http_build_query(["backup" => $key, "token" => $_SESSION["token"]])) ?>"
										title="<?= tohtml( "Borrar") ?>"
										data-confirm-title="<?= tohtml( "Borrar") ?>"
										data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar el respaldo %s?", $key)) ?>"
									>
										<i class="bi bi-trash3 icon-red"></i>
										<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
									</a>
								</li>
							<?php } ?>
						</ul>
					<?php } ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Fecha") ?>:</span>
					<span class="u-text-bold">
						<?= tohtml(translate_date($data[$key]["DATE"])) ?>
					</span>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tamaño") ?>:</span>
					<span class="u-text-bold">
						<?= tohtml(humanize_usage_size($data[$key]["SIZE"])) ?>
					</span>
					<span class="u-text-small">
						<?= tohtml(humanize_usage_measure($data[$key]["SIZE"])) ?>
					</span>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
					<?= tohtml($data[$key]["TYPE"]) ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tiempo de ejecución") ?>:</span>
					<?= tohtml(humanize_time($data[$key]["RUNTIME"])) ?>
				</div>
			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d respaldo" : "%d respaldos"), $i); ?>
		</p>
	</div>

</div>
