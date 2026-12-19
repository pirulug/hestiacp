<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<?php if ($read_only !== true) { ?>
				<a href="/add/dns/" class="button button-secondary js-button-create">
					<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir Dominio DNS") ?>
				</a>
			<?php } ?>
		</div>
		<div class="toolbar-right">
			<div class="toolbar-sorting">
				<button class="toolbar-sorting-toggle js-toggle-sorting-menu" type="button" title="<?= tohtml( "Ordenar elementos") ?>">
					<?= tohtml( "Ordenar por") ?>:
					<span class="u-text-bold">
						<?php if ($_SESSION['userSortOrder'] === 'name') { $label = 'Nombre'; } else { $label = 'Fecha'; } ?>
						<?= tohtml($label) ?> <i class="bi bi-sort-alpha-down"></i>
					</span>
				</button>
				<ul class="toolbar-sorting-menu js-sorting-menu u-hidden">
					<li data-entity="sort-date" data-sort-as-int="1">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'date') { echo 'active'; } ?>"><?= tohtml( "Fecha") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-expire" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Expira") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-ip">
						<span class="name"><?= tohtml( "Dirección IP") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-name">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'name') { echo 'active'; } ?>"><?= tohtml( "Nombre") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-records">
						<span class="name"><?= tohtml( "Registros") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
				</ul>
				<?php if ($read_only !== true) { ?>
					<form x-data x-bind="BulkEdit" action="/bulk/dns/" method="post">
						<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
						<select class="form-select" name="action">
							<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
							<?php if ($_SESSION["userContext"] === "admin") { ?>
								<option value="rebuild"><?= tohtml( "Reconstruir") ?></option>
							<?php } ?>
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

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Registros DNS") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>" <?= tohtml($display_mode) ?>>
			</div>
			<div class="units-table-cell"><?= tohtml( "Nombre") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Registros") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Plantilla") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "TTL") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "SOA") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "DNSSEC") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Fecha de Expiración") ?></div>
		</div>

		<!-- Begin DNS zone list item loop -->
		<?php
			foreach ($data as $key => $value) {
				++$i;
				if ($data[$key]['SUSPENDED'] == 'yes') {
					$status = 'suspended';
					$spnd_action = 'unsuspend';
					$spnd_action_title = 'Quitar suspensión';
					$spnd_icon = 'bi-play-fill';
					$spnd_icon_class = 'icon-green';
					$spnd_confirmation = '¿Estás seguro de quitar la suspensión del dominio %s?';
					if ($data[$key]['DNSSEC'] !== 'yes') {
						$dnssec_icon = 'bi-x-circle';
						$dnssec_title = 'Desactivado';
					} else {
						$dnssec_icon = 'bi-check-circle';
						$dnssec_title = 'Activado';
					}
				} else {
					$status = 'active';
					$spnd_action = 'suspend';
					$spnd_action_title = 'Suspender';
					$spnd_icon = 'bi-pause-fill';
					$spnd_icon_class = 'icon-yellow';
					$spnd_confirmation = '¿Estás seguro de suspender el dominio %s?';
					if ($data[$key]['DNSSEC'] !== 'yes') {
						$dnssec_icon = 'bi-x-circle icon-red';
						$dnssec_title = 'Desactivado';
					} else {
						$dnssec_icon = 'bi-check-circle icon-green';
						$dnssec_title = 'Activado';
					}
				}
			?>
			<div class="units-table-row <?php if ($status == 'suspended') echo 'disabled'; ?> js-unit"
				data-sort-ip="<?= tohtml(str_replace('.', '', $data[$key]['IP'])) ?>"
				data-sort-date="<?= tohtml(strtotime($data[$key]['DATE'].' '.$data[$key]['TIME'])) ?>"
				data-sort-name="<?= tohtml($key) ?>"
				data-sort-expire="<?= tohtml(strtotime($data[$key]['EXP'])) ?>"
				data-sort-records="<?= tohtml((int)$data[$key]['RECORDS']) ?>">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="domain[]" value="<?= tohtml($key) ?>" <?= tohtml($display_mode) ?>>
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
					</div>
				</div>
					<div class="units-table-cell units-table-heading-cell u-text-bold">
						<span class="u-hide-desktop"><?= tohtml( "Nombre") ?>:</span>
						<a href="/list/dns/?<?= tohtml(http_build_query(array("domain" => $key, "token" => $_SESSION["token"]))) ?>" title="<?= tohtml( "Registros DNS") ?>: <?= tohtml($key) ?>">
							<?= tohtml($key) ?>
						</a>
						<?= empty($data[$key]["SRC"]) ? "" : '<br>⇢ <span class="u-text-small">' . tohtml($data[$key]["SRC"]) . "</span>" ?>
					</div>
				<div class="units-table-cell">
					<?php if (!$read_only) { ?>
						<ul class="units-table-row-actions">
							<?php if ($data[$key]["SUSPENDED"] == "no") { ?>
								<li class="units-table-row-action shortcut-n" data-key-action="href">
									<a
										class="units-table-row-action-link"
											href="/add/dns/?<?= tohtml(http_build_query(array("domain" => $key, "token" => $_SESSION["token"]))) ?>"
										title="<?= tohtml( "Añadir Registro DNS") ?>"
									>
										<i class="bi bi-plus-circle icon-green"></i>
										<span class="u-hide-desktop"><?= tohtml( "Añadir Registro DNS") ?></span>
									</a>
								</li>
								<li class="units-table-row-action shortcut-enter" data-key-action="href">
									<a
										class="units-table-row-action-link"
											href="/edit/dns/?<?= tohtml(http_build_query(array("domain" => $key, "token" => $_SESSION["token"]))) ?>"
										title="<?= tohtml( "Editar Dominio DNS") ?>"
									>
										<i class="bi bi-pencil icon-orange"></i>
										<span class="u-hide-desktop"><?= tohtml( "Editar Dominio DNS") ?></span>
									</a>
								</li>
								<?php if ($data[$key]["DNSSEC"] == "yes") { ?>
									<li class="units-table-row-action shortcut-enter" data-key-action="href">
										<a
											class="units-table-row-action-link"
												href="/list/dns/?<?= tohtml(http_build_query(array("domain" => $key, "action" => "dnssec", "token" => $_SESSION["token"]))) ?>"
											title="<?= tohtml( "Ver clave pública DNSSEC") ?>"
										>
											<i class="bi bi-key icon-orange"></i>
											<span class="u-hide-desktop"><?= tohtml( "Ver clave pública DNSSEC") ?></span>
										</a>
									</li>
								<?php } ?>
							<?php } ?>
							<li class="units-table-row-action shortcut-l" data-key-action="href">
								<a
									class="units-table-row-action-link"
									href="/list/dns/?<?= tohtml(http_build_query(array("domain" => $key, "token" => $_SESSION["token"]))) ?>"
									title="<?= tohtml( "Registros DNS") ?>"
								>
									<i class="bi bi-list-ul icon-lightblue"></i>
									<span class="u-hide-desktop"><?= tohtml( "Registros DNS") ?></span>
								</a>
							</li>
							<li class="units-table-row-action shortcut-s" data-key-action="js">
								<a
									class="units-table-row-action-link data-controls js-confirm-action"
									href="/<?= tohtml($spnd_action) ?>/dns/?<?= tohtml(http_build_query(array("domain" => $key, "token" => $_SESSION["token"]))) ?>"
									title="<?= tohtml($spnd_action_title) ?>"
									data-confirm-title="<?= tohtml($spnd_action_title) ?>"
									data-confirm-message="<?= tohtml(sprintf($spnd_confirmation, $key)) ?>"
								>
									<i class="bi <?= tohtml($spnd_icon) ?> <?= tohtml($spnd_icon_class) ?>"></i>
									<span class="u-hide-desktop"><?= tohtml($spnd_action_title) ?></span>
								</a>
							</li>
							<li class="units-table-row-action shortcut-delete" data-key-action="js">
								<a
									class="units-table-row-action-link data-controls js-confirm-action"
									href="/delete/dns/?<?= tohtml(http_build_query(array("domain" => $key, "token" => $_SESSION["token"]))) ?>"
									title="<?= tohtml( "Borrar") ?>"
									data-confirm-title="<?= tohtml( "Borrar") ?>"
									data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar el dominio %s?", $key)) ?>"
								>
									<i class="bi bi-trash3 icon-red"></i>
									<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
								</a>
							</li>
						</ul>
					<?php } ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Registros") ?>:</span>
					<?php if ($data[$key]['RECORDS']) {
						echo '<span>'.$data[$key]['RECORDS'].'</span>';
					} else {
						echo '<span>0</span>';
					} ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Plantilla") ?>:</span>
					<span class="u-text-bold">
						<?= tohtml($data[$key]["TPL"]) ?>
					</span>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "TTL") ?>:</span>
					<?= tohtml($data[$key]["TTL"]) ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "SOA") ?>:</span>
					<?= tohtml($data[$key]["SOA"]) ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "DNSSEC") ?>:</span>
					<i class="bi <?= tohtml($dnssec_icon) ?>" title="<?= tohtml($dnssec_title) ?>"></i>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Fecha de Expiración") ?>:</span>
					<time class="u-text-bold" datetime="<?= tohtml($data[$key]["EXP"]) ?>">
						<?= tohtml($data[$key]["EXP"]) ?>
					</time>
				</div>
			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d zona DNS" : "%d zonas DNS"), $i); ?>
		</p>
	</div>

</div>
