<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/user/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
			<a href="/add/package/" class="button button-secondary js-button-create">
				<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir Plan") ?>
			</a>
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
					<li data-entity="sort-name">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'name') { echo 'active'; } ?>"><?= tohtml( "Nombre") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
				</ul>
				<form x-data x-bind="BulkEdit" action="/bulk/package/" method="post">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
					<select class="form-select" name="action">
						<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
						<option value="delete"><?= tohtml( "Borrar") ?></option>
					</select>
					<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
						<i class="bi bi-arrow-right"></i>
					</button>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Planes") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>">
			</div>
			<div class="units-table-cell"><?= tohtml( "Plan") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center">
				<i class="bi bi-terminal" title="<?= tohtml( "Consola") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Consola") ?></span>
			</div>
			<div class="units-table-cell u-text-center">
				<i class="bi bi-hdd" title="<?= tohtml( "Cuota") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Cuota") ?></span>
			</div>
			<div class="units-table-cell u-text-center">
				<i class="bi bi-arrow-left-right" title="<?= tohtml( "Ancho de banda") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Ancho de banda") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-globe-americas" title="<?= tohtml( "Dominios Web") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Dominios Web") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-link-45deg" title="<?= tohtml( "Alias Web") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Alias Web") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-journal-bookmark" title="<?= tohtml( "Zonas DNS") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Zonas DNS") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-globe" title="<?= tohtml( "Registros DNS") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Registros DNS") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-envelope-paper" title="<?= tohtml( "Dominios de Correo") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Dominios de Correo") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-inbox" title="<?= tohtml( "Cuentas de Correo") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Cuentas de Correo") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-database" title="<?= tohtml( "Bases de datos") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Bases de datos") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-clock" title="<?= tohtml( "Trabajos Cron") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Trabajos Cron") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-file-earmark-zip" title="<?= tohtml( "Respaldos") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Respaldos") ?></span>
			</div>
		</div>

		<!-- Begin package list item loop -->
		<?php
			foreach ($data as $key => $value) {
				++$i;
			?>
			<div class="units-table-row js-unit"
				data-sort-date="<?= tohtml(strtotime($data[$key]["DATE"] . " " . $data[$key]["TIME"])) ?>"
				data-sort-name="<?= tohtml($key) ?>"
				data-sort-bandwidth="<?= tohtml($data[$key]["BANDWIDTH"]) ?>"
				data-sort-disk="<?= tohtml($data[$key]["DISK_QUOTA"]) ?>">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="package[]" value="<?= tohtml($key) ?>">
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
					</div>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Plan") ?>:</span>
					<?php if ($key == "system") { ?>
						<?= tohtml($key) ?>
					<?php } else { ?>
						<a href="/edit/package/?<?= tohtml(http_build_query(["package" => $key, "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Editar Plan") ?>: <?= tohtml($key) ?>">
							<?= tohtml($key) ?>
						</a>
					<?php } ?>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<?php if ($key != "system") { ?>
							<li class="units-table-row-action shortcut-enter" data-key-action="href">
								<a
									class="units-table-row-action-link"
									href="/edit/package/?<?= tohtml(http_build_query(["package" => $key, "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml( "Editar Plan") ?>"
								>
									<i class="bi bi-pencil icon-orange"></i>
									<span class="u-hide-desktop"><?= tohtml( "Editar Plan") ?></span>
								</a>
							</li>
						<?php } ?>
						<li class="units-table-row-action" data-key-action="href">
							<a
								class="units-table-row-action-link"
								href="/copy/package/?<?= tohtml(http_build_query(["package" => $key, "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml( "Duplicar") ?>"
							>
								<i class="bi bi-copy icon-teal"></i>
								<span class="u-hide-desktop"><?= tohtml( "Duplicar") ?></span>
							</a>
						</li>
						<?php if ($key != "system") { ?>
							<li class="units-table-row-action shortcut-delete" data-key-action="js">
								<a
									class="units-table-row-action-link data-controls js-confirm-action"
									href="/delete/package/?<?= tohtml(http_build_query(["package" => $key, "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml( "Borrar") ?>"
									data-confirm-title="<?= tohtml( "Borrar") ?>"
									data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar el plan %s?", $key)) ?>"
								>
									<i class="bi bi-trash3 icon-red"></i>
									<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
								</a>
							</li>
						<?php } ?>
					</ul>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Consola") ?>:</span>
					<?php if ($data[$key]["SHELL"] == "nologin") { ?>
						<i class="bi bi-dash-circle icon-large" title="<?= tohtml( "Acceso SSH") ?>: <?= tohtml($data[$key]["SHELL"]) ?>"> </i>
					<?php } else { ?>
						<i class="bi bi-check-circle icon-green icon-large"></i>
					<?php } ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Cuota") ?>:</span>
					<span title="<?= tohtml( "Cuota") ?>: <?= tohtml(humanize_usage_size($data[$key]["DISK_QUOTA"])) ?> <?= tohtml(humanize_usage_measure($data[$key]["DISK_QUOTA"])) ?>">
						<?php if (preg_match("/[a-z]/i", $data[$key]["DISK_QUOTA"])): ?>
							<span class="u-text-bold">
								&infin;
							</span>
						<?php else: ?>
							<span class="u-text-bold">
								<?= tohtml(humanize_usage_size($data[$key]["DISK_QUOTA"])) ?>
							</span>
							<span class="u-text-small">
								<?= tohtml(humanize_usage_measure($data[$key]["DISK_QUOTA"])) ?>
							</span>
						<?php endif; ?>
					</span>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Ancho de banda") ?>:</span>
					<span title="<?= tohtml( "Ancho de banda") ?>: <?= tohtml(humanize_usage_size($data[$key]["BANDWIDTH"])) ?> <?= tohtml(humanize_usage_measure($data[$key]["BANDWIDTH"])) ?>">
						<?php if ($data[$key]["BANDWIDTH"] == "unlimited") { ?>
							<span class="u-text-bold">
								&infin;
							</span>
						<?php } else { ?>
							<span class="u-text-bold">
								<?= tohtml(humanize_usage_size($data[$key]["BANDWIDTH"])) ?>
							</span>
							<span class="u-text-small">
								<?= tohtml(humanize_usage_measure($data[$key]["BANDWIDTH"])) ?>
							</span>
						<?php } ?>
					</span>
				</div>
				<div class="units-table-cell compact u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Dominios Web") ?>:</span>
					<span class="units-table-badge" title="<?= tohtml( "Dominios Web") ?>: <?= tohtml($data[$key]["WEB_DOMAINS"]) ?>">
						<?php if ($data[$key]["WEB_DOMAINS"] == "unlimited") { ?>
							&infin;
						<?php } else { ?>
							<?= tohtml($data[$key]["WEB_DOMAINS"]) ?>
						<?php } ?>
					</span>
				</div>
				<div class="units-table-cell compact u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Alias Web") ?>:</span>
					<span class="units-table-badge" title="<?= tohtml( "Alias Web") ?>: <?= tohtml($data[$key]["WEB_ALIASES"]) ?>">
						<?php if ($data[$key]["WEB_ALIASES"] == "unlimited") { ?>
							&infin;
						<?php } else { ?>
							<?= tohtml($data[$key]["WEB_ALIASES"]) ?>
						<?php } ?>
					</span>
				</div>
				<div class="units-table-cell compact u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Zonas DNS") ?>:</span>
					<span class="units-table-badge" title="<?= tohtml( "Zonas DNS") ?>: <?= tohtml($data[$key]["DNS_DOMAINS"]) ?>">
						<?php if ($data[$key]["DNS_DOMAINS"] == "unlimited") { ?>
							&infin;
						<?php } else { ?>
							<?= tohtml($data[$key]["DNS_DOMAINS"]) ?>
						<?php } ?>
					</span>
				</div>
				<div class="units-table-cell compact u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Registros DNS") ?>:</span>
					<span class="units-table-badge" title="<?= tohtml( "Registros DNS") ?>: <?= tohtml($data[$key]["DNS_RECORDS"]) ?>">
						<?php if ($data[$key]["DNS_RECORDS"] == "unlimited") { ?>
							&infin;
						<?php } else { ?>
							<?= tohtml($data[$key]["DNS_RECORDS"]) ?>
						<?php } ?>
					</span>
				</div>
				<div class="units-table-cell compact u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Dominios de Correo") ?>:</span>
					<span class="units-table-badge" title="<?= tohtml( "Dominios de Correo") ?>: <?= tohtml($data[$key]["MAIL_DOMAINS"]) ?>">
						<?php if ($data[$key]["MAIL_DOMAINS"] == "unlimited") { ?>
							&infin;
						<?php } else { ?>
							<?= tohtml($data[$key]["MAIL_DOMAINS"]) ?>
						<?php } ?>
					</span>
				</div>
				<div class="units-table-cell compact u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Cuentas de Correo") ?>:</span>
					<span class="units-table-badge" title="<?= tohtml( "Cuentas de Correo") ?>: <?= tohtml($data[$key]["MAIL_ACCOUNTS"]) ?>">
						<?php if ($data[$key]["MAIL_ACCOUNTS"] == "unlimited") { ?>
							&infin;
						<?php } else { ?>
							<?= tohtml($data[$key]["MAIL_ACCOUNTS"]) ?>
						<?php } ?>
					</span>
				</div>
				<div class="units-table-cell compact u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Bases de datos") ?>:</span>
					<span class="units-table-badge" title="<?= tohtml( "Bases de datos") ?>: <?= tohtml($data[$key]["DATABASES"]) ?>">
						<?php if ($data[$key]["DATABASES"] == "unlimited") { ?>
							&infin;
						<?php } else { ?>
							<?= tohtml($data[$key]["DATABASES"]) ?>
						<?php } ?>
					</span>
				</div>
				<div class="units-table-cell compact u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Trabajos Cron") ?>:</span>
					<span class="units-table-badge" title="<?= tohtml( "Trabajos Cron") ?>: <?= tohtml($data[$key]["CRON_JOBS"]) ?>">
						<?php if ($data[$key]["CRON_JOBS"] == "unlimited") { ?>
							&infin;
						<?php } else { ?>
							<?= tohtml($data[$key]["CRON_JOBS"]) ?>
						<?php } ?>
					</span>
				</div>
				<div class="units-table-cell compact u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Respaldos") ?>:</span>
					<span class="units-table-badge" title="<?= tohtml( "Respaldos") ?>: <?= tohtml($data[$key]["BACKUPS"]) ?>">
						<?php if ($data[$key]["BACKUPS"] == "unlimited") { ?>
							&infin;
						<?php } else { ?>
							<?= tohtml($data[$key]["BACKUPS"]) ?>
						<?php } ?>
					</span>
				</div>
			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d plan" : "%d planes"), $i); ?>
		</p>
	</div>

</div>
