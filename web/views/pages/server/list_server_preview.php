<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a href="/edit/server/" class="button button-secondary button-back js-button-back">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Previsualizar características") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell"></div>
			<div class="units-table-cell"><?= tohtml( "Categoría") ?></div>
			<div class="units-table-cell"><?= tohtml( "Nombre") ?></div>
			<div class="units-table-cell"><?= tohtml( "Estado") ?></div>
		</div>

		<div class="units-table-row js-unit">
			<div class="units-table-cell u-text-center-desktop">
				<i class="bi bi-gear icon-blue"></i>
			</div>
			<div class="units-table-cell units-table-heading-cell u-text-bold">
				<span class="u-hide-desktop"><?= tohtml( "Categoría") ?>:</span>
				<?= tohtml( "Sistema") ?>
			</div>
			<div class="units-table-cell u-text-bold">
				<span class="u-hide-desktop"><?= tohtml( "Nombre") ?>:</span>
				<?= tohtml( "Política") ?>: <?= tohtml( "Permitir a los usuarios suspendidos acceder en modo sólo lectura") ?>
			</div>
			<div class="units-table-cell">
				<span class="u-hide-desktop u-text-bold"><?= tohtml( "Estado") ?>:</span>
				<?= tohtml( "Parcialmente implementado") ?>
			</div>
		</div>
	</div>

</div>
