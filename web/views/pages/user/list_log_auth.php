<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a href="/list/log/" class="button button-secondary button-back js-button-back">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
		</div>
		<div class="toolbar-buttons">
			<a href="javascript:location.reload();" class="button button-secondary"><i class="bi bi-arrow-clockwise icon-green"></i><?= tohtml( "Refrescar") ?></a>
			<?php if ($_SESSION["userContext"] === "admin" && $_SESSION["look"] === $_SESSION["ROOT_USER"] && $_SESSION["POLICY_SYSTEM_PROTECTED_ADMIN"] === "yes") { ?>
				<!-- Hide delete buttons-->
			<?php } else { ?>
				<?php if ($_SESSION["userContext"] === "admin" || ($_SESSION["userContext"] === "user" && $_SESSION["POLICY_USER_DELETE_LOGS"] !== "no")) { ?>
					<a
						class="button button-secondary button-danger data-controls js-confirm-action"
						href="/delete/log/auth/?<?= tohtml(http_build_query(["token" => $_SESSION["token"]])) ?>"
						data-confirm-title="<?= tohtml( "Borrar") ?>"
						data-confirm-message="<?= tohtml( "¿Estás seguro de borrar los historiales?") ?>"
					>
						<i class="bi bi-x-circle icon-red"></i><?= tohtml( "Borrar") ?>
					</a>
				<?php } ?>
			<?php } ?>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Registro de Autenticación") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell"><?= tohtml( "Estado") ?></div>
			<div class="units-table-cell"><?= tohtml( "Fecha") ?></div>
			<div class="units-table-cell"><?= tohtml( "Hora") ?></div>
			<div class="units-table-cell"><?= tohtml( "Dirección IP") ?></div>
			<div class="units-table-cell"><?= tohtml( "Navegador") ?></div>
		</div>

		<!-- Begin log history entry loop -->
		<?php
			foreach ($data as $key => $value) {
				++$i;

				if ($data[$key]['ACTION'] == 'login') {
					if ($data[$key]['ACTIVE'] === 'yes') {
						$action_icon = 'bi-box-arrow-in-right icon-maroon';
					} else {
						$action_icon = ' bi-box-arrow-in-right icon-dim';
					}
				}
				if ($data[$key]['STATUS'] == 'success')	{
					$status_icon = 'bi-check-circle icon-green';
					$status_title = 'Éxito';
				} else {
					$status_icon = 'bi-dash-circle icon-red';
					$status_title = 'Falló';
				}
			?>
			<div class="units-table-row js-unit">
				<div class="units-table-cell u-text-center-desktop">
					<i class="bi <?= tohtml($status_icon) ?> u-mr5" title="<?= tohtml($status_title) ?>"></i>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Fecha") ?>:</span>
					<time class="u-text-no-wrap" datetime="<?= tohtml($data[$key]["DATE"]) ?>">
						<?= tohtml(translate_date($data[$key]["DATE"])) ?>
					</time>
				</div>
				<div class="units-table-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Hora") ?>:</span>
					<time datetime="<?= tohtml($data[$key]["TIME"]) ?>">
						<?= tohtml($data[$key]["TIME"]) ?>
					</time>
				</div>
				<div class="units-table-cell">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Dirección IP") ?>:</span>
					<?= tohtml($data[$key]["IP"]) ?>
				</div>
				<div class="units-table-cell">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Navegador") ?>:</span>
					<?= tohtml($data[$key]["USER_AGENT"]) ?>
				</div>
			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d registro histórico" : "%d registros históricos"), $i); ?>
		</p>
	</div>

</div>
