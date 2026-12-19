<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
			<div class="toolbar-buttons">
				<a class="button button-secondary button-back js-button-back" href="/list/dns/">
					<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
				</a>
				<?php if ($read_only !== true) { ?>
					<a href="/add/dns/?<?= tohtml(http_build_query(array("domain" => $_GET["domain"]))) ?>" class="button button-secondary js-button-create">
						<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir registro") ?>
					</a>
					<a href="/edit/dns/?<?= tohtml(http_build_query(array("domain" => $_GET["domain"]))) ?>" class="button button-secondary js-button-create">
						<i class="bi bi-pencil icon-blue"></i><?= tohtml( "Editar Dominio DNS") ?>
					</a>
				<?php } ?>
		</div>
		<div class="toolbar-right">
			<div class="toolbar-sorting">
				<button class="toolbar-sorting-toggle js-toggle-sorting-menu" type="button" title="<?= tohtml( "Ordenar elementos") ?>">
					<?= tohtml( "Ordenar por") ?>:
					<span class="u-text-bold">
						<?php if ($_SESSION['userSortOrder'] === 'name') { $label = 'Registro'; } else { $label = 'Fecha'; } ?>
						<?= tohtml($label) ?> <i class="bi bi-sort-alpha-down"></i>
					</span>
				</button>
				<ul class="toolbar-sorting-menu js-sorting-menu u-hidden">
					<li data-entity="sort-date" data-sort-as-int="1">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'date') { echo 'active'; } ?>"><?= tohtml( "Fecha") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-value">
						<span class="name"><?= tohtml( "IP o Valor") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-record">
						<span class="name"><?= tohtml( "Registro") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-ttl" data-sort-as-int="1">
						<span class="name"><?= tohtml( "TTL") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-type">
						<span class="name"><?= tohtml( "Tipo") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
				</ul>
				<?php if ($read_only !== true) { ?>
					<form x-data x-bind="BulkEdit" action="/bulk/dns/" method="post">
						<input type="hidden" name="domain" value="<?= tohtml($_GET["domain"]) ?>">
						<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
						<select class="form-select" name="action">
							<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
							<option value="suspend"><?= tohtml( "Suspender") ?></option>
							<option value="unsuspend"><?= tohtml( "Quitar suspensión") ?></option>
							<option value="delete"><?= tohtml( "Borrar") ?></option>
						</select>
						<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
							<i class="bi bi-arrow-right"></i>
						</button>
					</form>
				<?php } ?>
			</div>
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

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Registros DNS") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>"<?= $display_mode === "disabled" ? " disabled" : "" ?>>
			</div>
			<div class="units-table-cell"><?= tohtml( "Registro") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Tipo") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Prioridad") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "TTL") ?></div>
			<div class="units-table-cell"><?= tohtml( "IP o Valor") ?></div>
		</div>

		<!-- Begin DNS record list item loop -->
			<?php
				foreach ($data as $key => $value) {
					++$i;
					if ($data[$key]['SUSPENDED'] == 'yes') {
						$status = 'suspended';
					} else {
						$status = 'active';
					}
			?>
				<div class="units-table-row <?php if ($status == 'suspended') echo 'disabled'; ?> js-unit"
					data-sort-date="<?= tohtml(strtotime($data[$key]['DATE'].' '.$data[$key]['TIME'])) ?>"
					data-sort-record="<?= tohtml($data[$key]['RECORD']) ?>"
					data-sort-type="<?= tohtml($data[$key]['TYPE']) ?>"
					data-sort-ttl="<?= tohtml($data[$key]['TTL']) ?>"
					data-sort-value="<?= tohtml($data[$key]['VALUE']) ?>">
					<div class="units-table-cell">
						<div>
							<input id="check<?= tohtml($data[$key]["ID"]) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="record[]" value="<?= tohtml($data[$key]["ID"]) ?>"<?= $display_mode === "disabled" ? " disabled" : "" ?>>
							<label for="check<?= tohtml($data[$key]["ID"]) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
						</div>
					</div>
					<div class="units-table-cell units-table-heading-cell u-text-bold">
						<span class="u-hide-desktop"><?= tohtml( "Registro") ?>:</span>
							<?php if (($read_only === true) || ($data[$key]['SUSPENDED'] == 'yes')) { ?>
								<?= tohtml(substr($data[$key]['RECORD'], 0, 40)) ?><?php if (strlen($data[$key]['RECORD']) > 40 ) echo '...'; ?>
							<?php } else { ?>
								<a href="/edit/dns/?<?= tohtml(http_build_query(array("domain" => $_GET['domain'], "record_id" => $data[$key]['ID'], "token" => $_SESSION['token']))) ?>" title="<?= tohtml("Editar registro DNS" . ': '.$data[$key]['RECORD']) ?>">
									<?= tohtml(substr($data[$key]['RECORD'], 0, 40)) ?><?php if (strlen($data[$key]['RECORD']) > 40 ) echo '...'; ?>
								</a>
							<?php } ?>
						</div>
					<div class="units-table-cell">
						<?php if ($read_only !== true) { ?>
						<ul class="units-table-row-actions">
							<?php if ($read_only !== true) { ?>
									<?php if ($data[$key]["SUSPENDED"] == "no") { ?>
										<li class="units-table-row-action shortcut-enter" data-key-action="href">
											<a
												class="units-table-row-action-link"
												href="/edit/dns/?<?= tohtml(http_build_query(array("domain" => $_GET["domain"], "record_id" => $data[$key]["ID"], "token" => $_SESSION["token"]))) ?>"
												title="<?= tohtml( "Editar registro DNS") ?>"
											>
												<i class="bi bi-pencil icon-orange"></i>
												<span class="u-hide-desktop"><?= tohtml( "Editar registro DNS") ?></span>
											</a>
									</li>
								<?php } ?>
								<li class="units-table-row-action shortcut-delete" data-key-action="js">
									<a
										class="units-table-row-action-link data-controls js-confirm-action"
										href="/delete/dns/?<?= tohtml(http_build_query(array("domain" => $_GET["domain"], "record_id" => $data[$key]["ID"], "token" => $_SESSION["token"]))) ?>"
										title="<?= tohtml( "Borrar") ?>"
										data-confirm-title="<?= tohtml( "Borrar") ?>"
										data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar el registro %s?", $key)) ?>"
									>
										<i class="bi bi-trash3 icon-red"></i>
										<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
									</a>
								</li>
							<?php } ?>
						</ul>
					<?php } ?>
					</div>
					<div class="units-table-cell u-text-bold u-text-center-desktop">
						<span class="u-hide-desktop"><?= tohtml( "Tipo") ?>:</span>
						<?= tohtml($data[$key]["TYPE"]) ?>
					</div>
					<div class="units-table-cell u-text-center-desktop">
						<span class="u-hide-desktop u-text-bold"><?= tohtml( "Prioridad") ?>:</span>
						<?= tohtml($data[$key]["PRIORITY"]) ?>
					</div>
					<div class="units-table-cell u-text-center-desktop">
						<span class="u-hide-desktop u-text-bold"><?= tohtml( "TTL") ?>:</span>
						<?php if ($data[$key]['TTL'] == ''){ echo tohtml('Por defecto'); } else { echo tohtml($data[$key]['TTL']);} ?>
					</div>
					<div class="units-table-cell">
						<span class="u-hide-desktop u-text-bold"><?= tohtml( "IP o Valor") ?>:</span>
						<span class="u-text-break">
							<?= tohtml($data[$key]["VALUE"]) ?>
						</span>
					</div>
				</div>
			<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d registro DNS" : "%d registros DNS"), $i); ?>
		</p>
	</div>

</div>
