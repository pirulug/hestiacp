<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<?php if ($_SESSION["userContext"] === "admin") { ?>
				<a href="/list/user/" class="button button-secondary button-back js-button-back">
					<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
				</a>
			<?php } elseif ($_SESSION["userContext"] === "admin" && htmlentities($_GET["user"]) === "system") { ?>
				<a href="/list/server/" class="button button-secondary button-back js-button-back">
					<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
				</a>
			<?php } else { ?>
					<a href="/edit/user/?<?= tohtml(http_build_query(["token" => $_SESSION["token"]])) ?>" class="button button-secondary button-back js-button-back">
						<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
					</a>
			<?php } ?>
			<?php if ($_SESSION['DEMO_MODE'] != "yes") { ?>
				<a href="/list/log/auth/" class="button button-secondary button-back js-button-back" title="<?= tohtml( "Historial de acceso") ?>">
					<i class="bi bi-binoculars icon-green"></i><?= tohtml( "Historial de acceso") ?>
				</a>
			<?php } ?>
		</div>
		<div class="toolbar-buttons">
			<a href="javascript:location.reload();" class="button button-secondary"><i class="bi bi-arrow-clockwise icon-green"></i><?= tohtml( "Refrescar") ?></a>
			<?php if ($_SESSION["userContext"] === "admin" && $_SESSION["look"] === $_SESSION["ROOT_USER"] && $_SESSION["POLICY_SYSTEM_PROTECTED_ADMIN"] === "yes") { ?>
				<!-- Hide delete buttons-->
			<?php } else { ?>
				<?php if ($_SESSION["userContext"] === "admin" || ($_SESSION["userContext"] === "user" && $_SESSION["POLICY_USER_DELETE_LOGS"] !== "no")) { ?>
					<a
						class="button button-secondary button-danger data-controls js-confirm-action"
						href="/delete/log/?<?= tohtml(http_build_query(["token" => $_SESSION["token"]])) ?>"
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

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Historiales") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell"></div>
			<div class="units-table-cell"><?= tohtml( "Fecha") ?></div>
			<div class="units-table-cell"><?= tohtml( "Hora") ?></div>
			<div class="units-table-cell"><?= tohtml( "Categoría") ?></div>
			<div class="units-table-cell"><?= tohtml( "Mensaje") ?></div>
		</div>

		<!-- Begin log history entry loop -->
		<?php
			foreach ($data as $key => $value) {
				++$i;

				if ($data[$key]['LEVEL'] === 'Info') {
					$level_icon = 'bi-info-circle icon-blue';
					$level_title = 'Información';
				}
				if ($data[$key]['LEVEL'] === 'Warning') {
					$level_icon = 'bi-exclamation-triangle icon-orange';
					$level_title = 'Advertencia';
				}
				if ($data[$key]['LEVEL'] === 'Error') {
					$level_icon = 'bi-x-circle icon-red';
					$level_title = 'Error';
				}
			?>
			<div class="units-table-row js-unit">
				<div class="units-table-cell u-text-center-desktop">
					<i class="bi <?= tohtml($level_icon) ?>" title="<?= tohtml($level_title) ?>"></i>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Fecha") ?>:</span>
					<time datetime="<?= tohtml($data[$key]["DATE"]) ?>" class="u-text-no-wrap">
						<?= tohtml(translate_date($data[$key]["DATE"])) ?>
					</time>
				</div>
				<div class="units-table-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Hora") ?>:</span>
					<time datetime="<?= tohtml($data[$key]["TIME"]) ?>">
						<?= tohtml($data[$key]["TIME"]) ?>
					</time>
				</div>
				<div class="units-table-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Categoría") ?>:</span>
					<span class="u-text-no-wrap">
						<?= tohtml($data[$key]["CATEGORY"]) ?>
					</span>
				</div>
				<div class="units-table-cell">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Mensaje") ?>:</span>
					<?= tohtml($data[$key]["MESSAGE"]) ?>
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
