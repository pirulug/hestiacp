<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a href="/add/user/" class="button button-secondary js-button-create">
				<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir Usuario") ?>
			</a>
			<a href="/list/package/" class="button button-secondary">
				<i class="bi bi-box2 icon-orange"></i><?= tohtml( "Planes") ?>
			</a>
		</div>
		<div class="toolbar-right">
			<div class="toolbar-sorting">
				<button class="toolbar-sorting-toggle js-toggle-sorting-menu" type="button" title="<?= tohtml( "Ordenar elementos") ?>">
					<?= tohtml( "Ordenar por") ?>:
					<span class="u-text-bold">
						<?php if ($_SESSION['userSortOrder'] === 'name') { $label = 'Nombre'; } else { $label = 'Fecha'; } ?>
						<?= tohtml($label) ?> <i class = "bi bi-sort-alpha-down"></i>
					</span>
				</button>
				<ul class="toolbar-sorting-menu js-sorting-menu u-hidden">
					<li data-entity="sort-bandwidth" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Ancho de banda") ?> <i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
					<li data-entity="sort-date" data-sort-as-int="1">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'date') { echo 'active'; } ?>"><?= tohtml( "Fecha") ?>
							<i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
					<li data-entity="sort-disk" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Disco") ?> <i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
					<li data-entity="sort-package">
						<span class="name"><?= tohtml( "Plan") ?> <i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
					<li data-entity="sort-name">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'name') { echo 'active'; } ?>"><?= tohtml( "Nombre") ?>
							<i class="bi bi-sort-alpha-down"></i>
						</span>
						<span class="up">
							<i class="bi bi-sort-alpha-up"></i>
						</span>
					</li>
				</ul>
				<form x-data x-bind="BulkEdit" action="/bulk/user/" method="post">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
					<select class="form-select" name="action">
						<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
						<option value="rebuild"><?= tohtml( "Reconstruir Todo") ?></option>
						<option value="rebuild user"><?= tohtml( "Reconstruir Perfil de Usuario") ?></option>
						<option value="rebuild web"><?= tohtml( "Reconstruir Dominios Web") ?></option>
						<option value="rebuild dns"><?= tohtml( "Reconstruir Zonas DNS") ?></option>
						<option value="rebuild mail"><?= tohtml( "Reconstruir Dominios de Correo") ?></option>
						<option value="rebuild db"><?= tohtml( "Reconstruir Base de Datos") ?></option>
						<option value="rebuild cron"><?= tohtml( "Reconstruir trabajos Cron") ?></option>
						<option value="update counters"><?= tohtml( "Actualizar contadores de uso") ?></option>
						<option value="suspend"><?= tohtml( "Suspender") ?></option>
						<option value="unsuspend"><?= tohtml( "Quitar suspensión") ?></option>
						<option value="delete"><?= tohtml( "Borrar") ?></option>
					</select>
					<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
						<i class="bi bi-arrow-right"></i>
					</button>
				</form>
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

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Usuarios") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>">
			</div>
			<div class="units-table-cell"><?= tohtml( "Nombre") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Plan") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "IPs") ?></div>
			<div class="units-table-cell u-text-center">
				<i class="bi bi-hdd" title="<?= tohtml( "Disco") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Disco") ?></span>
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
				<i class="bi bi-journal-bookmark" title="<?= tohtml( "Zonas DNS") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Zonas DNS") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-envelope-paper" title="<?= tohtml( "Dominios de Correo") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Dominios de Correo") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-database" title="<?= tohtml( "Bases de datos") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Bases de datos") ?></span>
			</div>
			<div class="units-table-cell compact u-text-center">
				<i class="bi bi-file-earmark-zip" title="<?= tohtml( "Respaldos") ?>"></i>
				<span class="u-hidden-visually"><?= tohtml( "Respaldos") ?></span>
			</div>
		</div>

		<!-- Begin user list item loop -->
		<?php
		foreach ($data as $key => $value) {
			++$i;
			if ($data[$key]['SUSPENDED'] == 'yes') {
				$status            = 'suspended';
				$spnd_action       = 'unsuspend';
				$spnd_action_title = 'Quitar suspensión';
				$spnd_icon         = 'bi-play-fill';
				$spnd_icon_class   = 'icon-green';
				$spnd_confirmation = '¿Estás seguro de quitar la suspensión al usuario %s?';
			} else {
				$status            = 'active';
				$spnd_action       = 'suspend';
				$spnd_action_title = 'Suspender';
				$spnd_icon         = 'bi-pause-fill';
				$spnd_icon_class   = 'icon-yellow';
				$spnd_confirmation = '¿Estás seguro de suspender al usuario %s?';
			}
			?>
			<div class="units-table-row <?php if ($status == 'suspended') echo 'disabled'; ?> js-unit <?php if (($_SESSION['POLICY_SYSTEM_HIDE_ADMIN'] === 'yes') && ($_SESSION['user'] !== $_SESSION['ROOT_USER']) && ($key === $_SESSION['ROOT_USER'])) { echo 'u-hidden'; } ?>"
			data-sort-date="<?= tohtml(strtotime($data[$key]['DATE'].' '.$data[$key]['TIME'])) ?>"
			data-sort-name="<?= tohtml(strtolower($key)) ?>"
			data-sort-package="<?= tohtml(strtolower($data[$key]['PACKAGE'])) ?>"
			data-sort-bandwidth="<?= tohtml($data[$key]["U_BANDWIDTH"]) ?>"
			data-sort-disk="<?= tohtml($data[$key]["U_DISK"]) ?>">
			<div class="units-table-cell">
				<div>
					<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="user[]" value="<?= tohtml($key) ?>">
					<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
				</div>
			</div>
			<div class="units-table-cell units-table-heading-cell">
				<span class="u-hide-desktop u-text-bold"><?= tohtml( "Nombre") ?>:</span>
				<?php if ($key == $user_plain) { ?>
					<a href="/edit/user/?<?= tohtml(http_build_query(["token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Editar Usuario") ?>">
						<span class="u-text-bold">
							<?= tohtml($key) ?>
						</span>
						(<?= tohtml($data[$key]["NAME"]) ?>)
					</a>
					<?php } else { ?>
					<a href="/login/?<?= tohtml(http_build_query(["loginas" => $key, "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Entrar como") ?> <?= tohtml($key) ?>">
						<span class="u-text-bold">
							<?= tohtml($key) ?>
						</span>
						(<?= tohtml($data[$key]["NAME"]) ?>)
					</a>
					<?php } ?>
				<p class="u-max-width200 u-text-truncate">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Correo electrónico") ?>:</span>
					<span title="<?= tohtml($data[$key]["CONTACT"]) ?>"><?= tohtml($data[$key]["CONTACT"]) ?></span>
				</p>
			</div>
			<div class="units-table-cell">
				<ul class="units-table-row-actions">
					<?php if ($key == $user_plain) { ?>
						<li class="units-table-row-action">
							<i class="bi bi-person-check" title="<?= tohtml($key) ?> (<?= tohtml($data[$key]["NAME"]) ?>)"></i>
							<span class="u-hide-desktop"><?= tohtml($key) ?> (<?= tohtml($data[$key]["NAME"]) ?>)</span>
						</li>
						<?php } else { ?>
						<li class="units-table-row-action">
							<a
							class="units-table-row-action-link"
							href="/login/?<?= tohtml(http_build_query(["loginas" => $key, "token" => $_SESSION["token"]])) ?>"
							title="<?= tohtml( "Entrar como") ?> <?= tohtml($key) ?>"
							>
							<i class="bi bi-box-arrow-in-right icon-green"></i>
							<span class="u-hide-desktop"><?= tohtml( "Entrar como") ?> <?= tohtml($key) ?></span>
						</a>
					</li>
					<?php } ?>
				<?php if (!($_SESSION["userContext"] === "admin" && $key == $_SESSION['ROOT_USER'] && $_SESSION["user"] != $_SESSION['ROOT_USER'])) { ?>
					<?php if ($key == $user_plain) { ?>
						<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a
							class="units-table-row-action-link"
							href="/edit/user/?<?= tohtml(http_build_query(["token" => $_SESSION["token"]])) ?>"
							title="<?= tohtml( "Editar Usuario") ?>"
							>
							<i class="bi bi-pencil icon-orange"></i>
							<span class="u-hide-desktop"><?= tohtml( "Editar Usuario") ?></span>
						</a>
					</li>
					<?php } else { ?>
					<li class="units-table-row-action shortcut-enter" data-key-action="href">
						<a
						class="units-table-row-action-link"
						href="/login/?<?= tohtml(http_build_query(["loginas" => $key, "token" => $_SESSION["token"], "edit_link" => "/edit/user/"])) ?>"
						title="<?= tohtml( "Editar Usuario") ?>"
						>
						<i class="bi bi-pencil icon-orange"></i>
						<span class="u-hide-desktop"><?= tohtml( "Editar Usuario") ?></span>
					</a>
				</li>
				<?php } ?>
			<?php } ?>
		<?php if (!($key == $_SESSION['ROOT_USER'] || $key == $user_plain)) { ?>
			<li class="units-table-row-action shortcut-s" data-key-action="js">
				<a
				class="units-table-row-action-link data-controls js-confirm-action"
				href="/<?= tohtml($spnd_action) ?>/user/?<?= tohtml(http_build_query(["user" => $key, "token" => $_SESSION["token"]])) ?>"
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
			href="/delete/user/?<?= tohtml(http_build_query(["user" => $key, "token" => $_SESSION["token"]])) ?>"
			title="<?= tohtml( "Borrar") ?>"
			data-confirm-title="<?= tohtml( "Borrar") ?>"
			data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar el usuario %s?", $key)) ?>"
			>
			<i class="bi bi-trash3 icon-red"></i>
			<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
		</a>
		</li>
		<?php } ?>
	</ul>
	</div>
	<div class="units-table-cell u-text-bold u-text-center-desktop">
		<span class="u-hide-desktop"><?= tohtml( "Plan") ?>:</span>
		<?php if ($data[$key]["PACKAGE"] === "system") { ?>
			<?= tohtml($data[$key]["PACKAGE"]) ?>
			<?php } else { ?>
			<a href="/edit/package/?<?= tohtml(http_build_query(["package" => $data[$key]["PACKAGE"], "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Editar Plan") ?>">
				<?= tohtml($data[$key]["PACKAGE"]) ?>
			</a>
			<?php } ?>
	</div>
	<div class="units-table-cell u-text-center-desktop">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "IPs") ?>:</span>
		<?= tohtml($data[$key]["IP_OWNED"]) ?>
	</div>
	<div class="units-table-cell u-text-center-desktop u-text-no-wrap">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Disco") ?>:</span>
		<span class="u-text-bold">
			<?= tohtml(humanize_usage_size($data[$key]["U_DISK"], 1)) ?>
		</span>
		<span class="u-text-small">
			<?= tohtml(humanize_usage_measure($data[$key]["U_DISK"])) ?>
		</span> /
		<span class="u-text-bold">
			<?= tohtml(humanize_usage_size($data[$key]["DISK_QUOTA"], 1)) ?>
		</span>
		<span class="u-text-small">
			<?= tohtml(humanize_usage_measure($data[$key]["DISK_QUOTA"])) ?>
		</span>
	</div>
	<div class="units-table-cell u-text-center-desktop u-text-no-wrap">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Ancho de banda") ?>:</span>
		<span class="u-text-bold">
			<?= tohtml(humanize_usage_size($data[$key]["U_BANDWIDTH"], 1)) ?>
		</span>
		<span class="u-text-small">
			<?= tohtml(humanize_usage_measure($data[$key]["U_BANDWIDTH"])) ?>
		</span> /
		<span class="u-text-bold">
			<?= tohtml(humanize_usage_size($data[$key]["BANDWIDTH"], 1)) ?>
		</span>
		<span class="u-text-small">
			<?= tohtml(humanize_usage_measure($data[$key]["BANDWIDTH"])) ?>
		</span>
	</div>
	<div class="units-table-cell compact u-text-center-desktop">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Dominios Web") ?>:</span>
		<span class="units-table-badge">
			<?= tohtml($data[$key]["U_WEB_DOMAINS"]) ?>
		</span>
	</div>
	<div class="units-table-cell compact u-text-center-desktop">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Zonas DNS") ?>:</span>
		<span class="units-table-badge">
			<?= tohtml($data[$key]["U_DNS_DOMAINS"]) ?>
		</span>
	</div>
	<div class="units-table-cell compact u-text-center-desktop">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Dominios de Correo") ?>:</span>
		<span class="units-table-badge">
			<?= tohtml($data[$key]["U_MAIL_DOMAINS"]) ?>
		</span>
	</div>
	<div class="units-table-cell compact u-text-center-desktop">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Bases de datos") ?>:</span>
		<span class="units-table-badge">
			<?= tohtml($data[$key]["U_DATABASES"]) ?>
		</span>
	</div>
	<div class="units-table-cell compact u-text-center-desktop">
		<span class="u-hide-desktop u-text-bold"><?= tohtml( "Respaldos") ?>:</span>
		<span class="units-table-badge">
			<?= tohtml($data[$key]["U_BACKUPS"]) ?>
		</span>
	</div>
	</div>
	<?php } ?>
</div>

<div class="units-table-footer">
	<p>
		<?php printf(((($i) == 1) ? "%d cuenta de usuario" : "%d cuentas de usuario"), $i); ?>
	</p>
</div>

</div>
