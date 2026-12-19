<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/backup/incremental/"><i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?></a>
			<?php if ($read_only !== true) { ?>
			<a href="/schedule/restore/incremental/?<?= tohtml(http_build_query(array("token" => $_SESSION["token"], "snapshot" => $_GET["snapshot"]))) ?>" class="button button-secondary"><i class="bi bi-arrow-counterclockwise icon-green"></i><?= tohtml( "Restaurar Todos") ?></a>
			<?php } ?>
		</div>
		<div class="toolbar-right">
			<?php if ($read_only !== true) { ?>
				<form x-data x-bind="BulkEdit" action="/bulk/restore/incremental/" method="post">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
					<input type="hidden" name="snapshot" value="<?= tohtml($_GET["snapshot"]) ?>">
					<select class="form-select" name="action">
						<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
						<option value="restore"><?= tohtml( "Restaurar instantánea") ?></option>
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

<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Detalles de la Copia de Seguridad") ?></h1>

<div class="units-table js-units-container">
	<div class="units-table-header">
		<div class="units-table-cell">
			<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>">
		</div>
		<div class="units-table-cell"><?= tohtml( "Tipo") ?></div>
		<div class="units-table-cell"><?= tohtml( "Detalles") ?></div>
		<div class="units-table-cell"><?= tohtml( "Restaurar") ?></div>
	</div>
	<?php
		$web = explode(',',$data['snapshot']['WEB']);
		foreach ($web as $key) {
			if (!empty($key)) {
				++$i;
		?>
		<div class="units-table-row js-unit">
			<div class="units-table-cell">
				<div class="clearfix l-unit__stat-col--left super-compact">
					<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" name="web[]" value="<?= tohtml($key) ?>">
					<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
				</div>
			</div>
			<div class="units-table-cell units-table-heading-cell">
				<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
				<i class="bi bi-globe-americas u-mr5"></i><?= tohtml( "Dominio Web") ?>
			</div>
			<div class="units-table-cell u-text-bold">
				<span class="u-hide-desktop"><?= tohtml( "Detalles") ?>:</span>
					<?= tohtml($key) ?>
			</div>
			<div class="units-table-cell">
				<ul class="units-table-row-actions">
					<li class="units-table-row-action shortcut-enter" data-key-action="href">
						<a href="/schedule/restore/incremental/?<?= tohtml(http_build_query(array("snapshot" => $_GET["snapshot"], "type" => "web", "object" => $key, "token" => $_SESSION["token"]))) ?>" title="<?= tohtml( "Restaurar") ?>">
						<i class="bi bi-arrow-counterclockwise icon-green"></i>
						<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
						</a>
					</li>
				</ul>
			</div>
		</div>
		<?php }} ?>

		<?php
		$mail = explode(',',$data['snapshot']['MAIL']);
		foreach ($mail as $key) {
			if (!empty($key)) {
				++$i;
		?>
		<div class="units-table-row js-unit">
			<div class="units-table-cell">
				<div class="clearfix l-unit__stat-col--left super-compact">
					<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" name="mail[]" value="<?= tohtml($key) ?>">
					<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
				</div>
			</div>
			<div class="units-table-cell units-table-heading-cell">
				<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
				<i class="bi bi-envelope-paper u-mr5"></i><?= tohtml( "Dominio de Correo") ?>
			</div>
			<div class="units-table-cell u-text-bold">
				<span class="u-hide-desktop"><?= tohtml( "Detalles") ?>:</span>
					<?= tohtml($key) ?>
			</div>
			<div class="units-table-cell">
				<ul class="units-table-row-actions">
					<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a href="/schedule/restore/incremental/?<?= tohtml(http_build_query(array("snapshot" => $_GET["snapshot"], "type" => "mail", "object" => $key, "token" => $_SESSION["token"]))) ?>" title="<?= tohtml( "Restaurar") ?>">
						<i class="bi bi-arrow-counterclockwise icon-green"></i>
						<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
						</a>
					</li>
				</ul>
			</div>
		</div>
		<?php }} ?>

		<?php
		$dns = explode(',',$data['snapshot']['DNS']);
		foreach ($dns as $key) {
			if (!empty($key)) {
				++$i;
		?>
		<div class="units-table-row js-unit">
			<div class="units-table-cell">
				<div class="clearfix l-unit__stat-col--left super-compact">
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" name="dns[]" value="<?= tohtml($key) ?>">
					<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
				</div>
			</div>
			<div class="units-table-cell units-table-heading-cell">
				<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
				<i class="bi bi-journal-bookmark u-mr5"></i><?= tohtml( "Dominio DNS") ?>
			</div>
			<div class="units-table-cell u-text-bold">
				<span class="u-hide-desktop"><?= tohtml( "Detalles") ?>:</span>
					<?= tohtml($key) ?>
			</div>
			<div class="units-table-cell">
				<ul class="units-table-row-actions">
					<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a href="/schedule/restore/incremental/?<?= tohtml(http_build_query(array("snapshot" => $_GET["snapshot"], "type" => "dns", "object" => $key, "token" => $_SESSION["token"]))) ?>" title="<?= tohtml( "Restaurar") ?>">
						<i class="bi bi-arrow-counterclockwise icon-green"></i>
						<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
						</a>
					</li>
				</ul>
			</div>
		</div>
		<?php }} ?>

		<?php
		$db = explode(',',$data['snapshot']['DB']);
		foreach ($db as $key) {
			if (!empty($key)) {
				++$i;
		?>
		<div class="units-table-row js-unit">
			<div class="units-table-cell">
				<div class="clearfix l-unit__stat-col--left super-compact">
					<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" name="db[]" value="<?= tohtml($key) ?>">
					<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
				</div>
			</div>
			<div class="units-table-cell units-table-heading-cell">
				<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
				<i class="bi bi-database u-mr5"></i><?= tohtml( "Base de Datos") ?>
			</div>
			<div class="units-table-cell u-text-bold">
				<span class="u-hide-desktop"><?= tohtml( "Detalles") ?>:</span>
					<?= tohtml($key) ?>
			</div>
			<div class="units-table-cell">
				<ul class="units-table-row-actions">
					<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a href="/schedule/restore/incremental/?<?= tohtml(http_build_query(array("snapshot" => $_GET["snapshot"], "type" => "db", "object" => $key, "token" => $_SESSION["token"]))) ?>" title="<?= tohtml( "Restaurar") ?>">
						<i class="bi bi-arrow-counterclockwise icon-green"></i>
						<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
						</a>
					</li>
				</ul>
			</div>
		</div>
		<?php }} ?>

	<?php
	$cron = explode(',',$data['snapshot']['CRON']);
	foreach ($cron as $key) {
		if (!empty($key)) {
			++$i;
	?>
	<div class="units-table-row js-unit">
		<div class="units-table-cell">
			<div class="clearfix l-unit__stat-col--left super-compact">
				<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" name="cron[]" value="<?= tohtml($key) ?>">
				<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
			</div>
		</div>
		<div class="units-table-cell units-table-heading-cell">
			<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
			<i class="bi bi-clock u-mr5"></i><?= tohtml( "Tareas Programadas") ?>
		</div>
		<div class="units-table-cell u-text-bold">
			<span class="u-hide-desktop"><?= tohtml( "Detalles") ?>:</span>
				<?= tohtml($key) ?>
		</div>
		<div class="units-table-cell">
			<ul class="units-table-row-actions">
				<li class="units-table-row-action shortcut-enter" data-key-action="href">
					<a href="/schedule/restore/incremental/?<?= tohtml(http_build_query(array("snapshot" => $_GET["snapshot"], "type" => "cron", "object" => $key, "token" => $_SESSION["token"]))) ?>" title="<?= tohtml( "Restaurar") ?>">
					<i class="bi bi-arrow-counterclockwise icon-green"></i>
					<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
					</a>
				</li>
			</ul>
		</div>
	</div>
	<?php }} ?>
</div>

<footer class="app-footer">
	<div class="container app-footer-inner">
		<p>
			<?php printf(((($i) == 1) ? "%d elemento" : "%d elementos"), $i); ?>
		</p>
	</div>
</footer>
