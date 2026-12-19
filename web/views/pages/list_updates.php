<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/server/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
			<?php
				if ($autoupdate == 'Enabled') {
					$btn_url = '/delete/cron/autoupdate/?token='.$_SESSION['token'].'';
					$btn_icon = 'bi-toggle-on icon-green';
					$btn_label = 'Deshabilitar Actualizaciones Automáticas';
				} else {
					$btn_url = '/add/cron/autoupdate/?token='.$_SESSION['token'].'';
					$btn_icon = 'bi-toggle-off icon-red';
					$btn_label = 'Habilitar Actualizaciones Automáticas';
				}
			?>
			<a class="button button-secondary" href="<?= tohtml($btn_url) ?>">
				<i class="bi <?= tohtml($btn_icon) ?>"></i><?= tohtml($btn_label) ?>
			</a>
			<a
				class="button button-secondary data-controls js-confirm-action"
				href="/update/git/?<?= tohtml(http_build_query(["token" => $_SESSION["token"], "fork" => "pirulug", "branch" => "main"])) ?>"
				data-confirm-title="<?= tohtml( "Update from GitHub") ?>"
				data-confirm-message="<?= tohtml( "Are you sure you want to download and install updates from GitHub (pirulug/hestiacp - main)?") ?>"
			>
				<i class="bi bi-github"></i><?= tohtml( "Update from GitHub") ?>
			</a>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<?php show_alert_message($_SESSION); ?>

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Actualizaciones") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell"><?= tohtml( "Nombre del Plan") ?></div>
			<div class="units-table-cell"><?= tohtml( "Descripción") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Versión") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Estado") ?></div>
		</div>

		<!-- Begin update list item loop -->
		<?php
			foreach ($data as $key => $value) {
				++$i;

				if ($data[$key]['UPDATED'] == 'yes') {
					$status = 'active';
					$upd_status = 'updated';
				} else {
					$status = 'suspended';
					$upd_status = 'outdated';
				}
			?>
			<div class="units-table-row <?php if ($status == 'suspended') echo 'disabled'; ?> js-unit">
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Nombre de Planes") ?>:</span>
					<?= tohtml($key) ?>
				</div>
				<div class="units-table-cell">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Descripción") ?>:</span>
					<?= tohtml( _($data[$key]["DESCR"])) ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Versión") ?>:</span>
					<?= tohtml($data[$key]["VERSION"]) ?> (<?= tohtml($data[$key]["ARCH"]) ?>)
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Estado") ?>:</span>
					<?php if ($data[$key]['UPDATED'] == 'no'): ?>
						<i class="bi bi-exclamation-triangle icon-orange" title="<?= tohtml( "Actualización disponible") ?>"></i>
					<?php elseif ($data[$key]['UPDATED'] == 'yes'): ?>
						<i class="bi bi-check-circle icon-green" title="<?= tohtml( "El paquete está actualizado") ?>"></i>
					<?php endif; ?>
				</div>
			</div>
		<?php } ?>
	</div>

</div>
