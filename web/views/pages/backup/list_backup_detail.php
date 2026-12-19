<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
			<div class="toolbar-buttons">
				<a class="button button-secondary button-back js-button-back" href="/list/backup/">
					<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
				</a>
				<?php if ($read_only !== true) { ?>
					<a href="/schedule/restore/?<?= tohtml(http_build_query(array("token" => $_SESSION["token"], "backup" => $_GET["backup"]))) ?>" class="button button-secondary">
						<i class="bi bi-arrow-counterclockwise icon-green"></i><?= tohtml( "Restaurar Todos") ?>
					</a>
				<?php } ?>
			</div>
			<div class="toolbar-right">
				<?php if ($read_only !== true) { ?>
					<form x-data x-bind="BulkEdit" action="/bulk/restore/" method="post">
						<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
						<input type="hidden" name="backup" value="<?= tohtml($_GET["backup"]) ?>">
						<select class="form-select" name="action">
							<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
							<option value="restore"><?= tohtml( "Restaurar") ?></option>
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

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Detalles de la Copia de Seguridad") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>" <?= tohtml($display_mode) ?>>
			</div>
			<div class="units-table-cell"><?= tohtml( "Tipo") ?></div>
			<div class="units-table-cell"><?= tohtml( "Detalles") ?></div>
			<div class="units-table-cell"><?= tohtml( "Restaurar") ?></div>
		</div>

			<!-- List web domains -->
			<?php
				$item_count = 0;
				$backup = $_GET['backup'];
				$web_index = 0;
				$web = explode(',',$data[$backup]['WEB']);
				foreach ($web as $key) {
					if (!empty($key)) {
						++$web_index;
						++$item_count;
				?>
				<div class="units-table-row js-unit">
					<div class="units-table-cell">
						<div>
							<input id="check-web<?= tohtml($web_index) ?>" class="js-unit-checkbox" type="checkbox" name="web[]" value="<?= tohtml($key) ?>">
							<label for="check-web<?= tohtml($web_index) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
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
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/schedule/restore/?<?= tohtml(http_build_query(array("backup" => $backup, "type" => "web", "object" => $key, "token" => $_SESSION["token"]))) ?>"
								title="<?= tohtml( "Restaurar") ?>"
								data-confirm-title="<?= tohtml( "Restaurar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Está seguro de que desea restaurar %s?", $key)) ?>"
							>
								<i class="bi bi-arrow-counterclockwise icon-green"></i>
								<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		<?php }} ?>

		<!-- List mail domains -->
			<?php
				$mail_index = 0;
				$mail = explode(',',$data[$backup]['MAIL']);
				foreach ($mail as $key) {
					if (!empty($key)) {
						++$mail_index;
						++$item_count;
				?>
				<div class="units-table-row js-unit">
					<div class="units-table-cell">
						<div>
							<input id="check-mail<?= tohtml($mail_index) ?>" class="js-unit-checkbox" type="checkbox" name="mail[]" value="<?= tohtml($key) ?>">
							<label for="check-mail<?= tohtml($mail_index) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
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
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/schedule/restore/?<?= tohtml(http_build_query(array("backup" => $backup, "type" => "mail", "object" => $key, "token" => $_SESSION["token"]))) ?>"
								title="<?= tohtml( "Restaurar") ?>"
								data-confirm-title="<?= tohtml( "Restaurar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Está seguro de que desea restaurar %s?", $key)) ?>"
							>
								<i class="bi bi-arrow-counterclockwise icon-green"></i>
								<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		<?php }} ?>

		<!-- List DNS zones -->
			<?php
				$dns_index = 0;
				$dns = explode(',',$data[$backup]['DNS']);
				foreach ($dns as $key) {
					if (!empty($key)) {
						++$dns_index;
						++$item_count;
				?>
				<div class="units-table-row js-unit">
					<div class="units-table-cell">
						<div>
							<input id="check-dns<?= tohtml($dns_index) ?>" class="js-unit-checkbox" type="checkbox" name="dns[]" value="<?= tohtml($key) ?>">
							<label for="check-dns<?= tohtml($dns_index) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
						</div>
					</div>
				<div class="units-table-cell units-table-heading-cell">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
					<i class="bi bi-journal-bookmark u-mr5"></i><?= tohtml( "Zona DNS") ?>
				</div>
				<div class="units-table-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Detalles") ?>:</span>
					<?= tohtml($key) ?>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/schedule/restore/?<?= tohtml(http_build_query(array("backup" => $backup, "type" => "dns", "object" => $key, "token" => $_SESSION["token"]))) ?>"
								title="<?= tohtml( "Restaurar") ?>"
								data-confirm-title="<?= tohtml( "Restaurar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Está seguro de que desea restaurar %s?", $key)) ?>"
							>
								<i class="bi bi-arrow-counterclockwise icon-green"></i>
								<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		<?php }} ?>

		<!-- List Databases -->
			<?php
				$db_index = 0;
				$db = explode(',',$data[$backup]['DB']);
				foreach ($db as $key) {
					if (!empty($key)) {
						++$db_index;
						++$item_count;
				?>
				<div class="units-table-row js-unit">
					<div class="units-table-cell">
						<div>
							<input id="check-db<?= tohtml($db_index) ?>" class="js-unit-checkbox" type="checkbox" name="db[]" value="<?= tohtml($key) ?>">
							<label for="check-db<?= tohtml($db_index) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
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
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/schedule/restore/?<?= tohtml(http_build_query(array("backup" => $backup, "type" => "db", "object" => $key, "token" => $_SESSION["token"]))) ?>"
								title="<?= tohtml( "Restaurar") ?>"
								data-confirm-title="<?= tohtml( "Restaurar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Está seguro de que desea restaurar %s?", $key)) ?>"
							>
								<i class="bi bi-arrow-counterclockwise icon-green"></i>
								<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		<?php }} ?>

			<!-- List Cron Jobs -->
			<?php
				$cron_index = 0;
				if (!empty($data[$backup]["CRON"])) {
					++$cron_index;
					++$item_count;
			?>
				<div class="units-table-row js-unit">
					<div class="units-table-cell">
						<div>
							<input id="check-cron<?= tohtml($cron_index) ?>" class="js-unit-checkbox" type="checkbox" name="cron" value="yes">
							<label for="check-cron<?= tohtml($cron_index) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
						</div>
					</div>
				<div class="units-table-cell units-table-heading-cell">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
					<i class="bi bi-clock u-mr5"></i><?= tohtml( "Trabajos Cron") ?>
				</div>
				<div class="units-table-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Detalles") ?>:</span>
					<?= tohtml( "Trabajos") ?>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-enter" data-key-action="href">
								<a
									class="units-table-row-action-link data-controls js-confirm-action"
									href="/schedule/restore/?<?= tohtml(http_build_query(array("backup" => $backup, "type" => "cron", "object" => "records", "token" => $_SESSION["token"]))) ?>"
									title="<?= tohtml( "Restaurar") ?>"
									data-confirm-title="<?= tohtml( "Restaurar") ?>"
									data-confirm-message="<?= tohtml( "¿Está seguro de querer restaurar los trabajos de Cron?") ?>"
								>
									<i class="bi bi-arrow-counterclockwise icon-green"></i>
									<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
			<?php } ?>

		<!-- List user directories -->
			<?php
				$udir_index = 0;
				$udir = explode(',',$data[$backup]['UDIR']);
				foreach ($udir as $key) {
					if (!empty($key)) {
						++$udir_index;
						++$item_count;
				?>
				<div class="units-table-row js-unit">
					<div class="units-table-cell">
						<div>
							<input id="check-udir<?= tohtml($udir_index) ?>" class="js-unit-checkbox" type="checkbox" name="udir[]" value="<?= tohtml($key) ?>">
							<label for="check-udir<?= tohtml($udir_index) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
						</div>
					</div>
				<div class="units-table-cell units-table-heading-cell">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Tipo") ?>:</span>
					<i class="bi bi-folder2-open u-mr5"></i><?= tohtml( "Directorio de usuario") ?>
				</div>
				<div class="units-table-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Detalles") ?>:</span>
					<?= tohtml($key) ?>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/schedule/restore/?<?= tohtml(http_build_query(array("backup" => $backup, "type" => "udir", "object" => $key, "token" => $_SESSION["token"]))) ?>"
								title="<?= tohtml( "Restaurar") ?>"
								data-confirm-title="<?= tohtml( "Restaurar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Está seguro de que desea restaurar %s?", $key)) ?>"
							>
								<i class="bi bi-arrow-counterclockwise icon-green"></i>
								<span class="u-hide-desktop"><?= tohtml( "Restaurar") ?></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
		<?php }} ?>
	</div>

	<div class="units-table-footer">
		<p>
				<?php printf(((($item_count) == 1) ? "%d elemento" : "%d elementos"), $item_count); ?>
			</p>
		</div>

</div>
