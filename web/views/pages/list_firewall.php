<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/server/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml("Atrás") ?>
			</a>
			<a href="/add/firewall/" class="button button-secondary js-button-create">
				<i class="bi bi-plus-circle icon-green"></i><?= tohtml("Añadir Regla") ?>
			</a>
			<?php if (!empty($_SESSION["FIREWALL_EXTENSION"])): ?>
				<a class="button button-secondary" href="/list/firewall/banlist/">
					<i class="bi bi-eye icon-red"></i><?= tohtml("Direcciones IP baneadas") ?>
				</a>
			<?php endif; ?>
			<a class="button button-secondary" href="/list/firewall/ipset/">
				<i class="bi bi-list-ul icon-blue"></i><?= tohtml("Listas de IPs IPset") ?>
			</a>
		</div>
		<div class="toolbar-right">
			<div class="toolbar-sorting">
				<button class="toolbar-sorting-toggle js-toggle-sorting-menu" type="button" title="<?= tohtml("Ordenar elementos") ?>">
					<?= tohtml("Ordenar por") ?>:
					<span class="u-text-bold">
						<?= tohtml("Acción") ?> <i class="bi bi-sort-alpha-up"></i>
					</span>
				</button>
				<ul class="toolbar-sorting-menu js-sorting-menu u-hidden">
					<li data-entity="sort-action">
						<span class="name"><?= tohtml("Acción") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up active"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-protocol">
						<span class="name"><?= tohtml("Protocolo") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-port">
						<span class="name"><?= tohtml("Puerto") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-ip" data-sort-as-int="1">
						<span class="name"><?= tohtml("Dirección IP") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-comment">
						<span class="name"><?= tohtml("Comentario") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
				</ul>
				<form x-data x-bind="BulkEdit" action="/bulk/firewall/" method="post">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
					<select class="form-select" name="action">
						<option value=""><?= tohtml("Aplicar a lo seleccionado") ?></option>
						<option value="delete"><?= tohtml("Borrar") ?></option>
					</select>
					<button type="submit" class="toolbar-input-submit" title="<?= tohtml("Aplicar a lo seleccionado") ?>">
						<i class="bi bi-arrow-right"></i>
					</button>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml("Reglas del Firewall") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml("Seleccionar todo") ?>">
			</div>
			<div class="units-table-cell"><?= tohtml("Pos") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell"><?= tohtml("Acción") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell"><?= tohtml("Comentario") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml("Protocolo") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml("Puerto") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml("Dirección IP") ?></div>
		</div>

		<!-- Begin firewall chain/action list item loop -->
		<?php foreach ($data as $key => $value) {

  	++$i;
  	if ($i === 1) {
  		$move_up_enabled = false;
  		$move_down_enabled = true;
  	} elseif ($i == count($data)) {
  		$move_up_enabled = true;
  		$move_down_enabled = false;
  	} else {
  		$move_up_enabled = true;
  		$move_down_enabled = true;
  	}
  	if ($data[$key]["SUSPENDED"] == "yes") {
  		$status = "suspended";
  		$spnd_action = "unsuspend";
  		$spnd_action_title = "Quitar suspensión";
  		$spnd_icon = "bi-play-fill";
  		$spnd_icon_class = "icon-green";
  		$spnd_confirmation = "¿Estás seguro de quitar la suspensión a la regla #%s?";
  	} else {
  		$status = "active";
  		$spnd_action = "suspend";
  		$spnd_action_title = "Suspender";
  		$spnd_icon = "bi-pause-fill";
  		$spnd_icon_class = "icon-yellow";
  		$spnd_confirmation = "¿Estás seguro de suspender la regla #%s?";
  	}
  	?>
			<div class="units-table-row <?php if ($status == "suspended") {
   	echo "disabled";
   } ?> js-unit"
				data-sort-action="<?= tohtml($data[$key]["ACTION"]) ?>"
				data-sort-protocol="<?= tohtml($data[$key]["PROTOCOL"]) ?>"
				data-sort-port="<?= tohtml($data[$key]["PORT"]) ?>"
				data-sort-ip="<?= tohtml(str_replace(".", "", $data[$key]["IP"])) ?>"
				data-sort-comment="<?= tohtml($data[$key]["COMMENT"]) ?>">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml("Seleccionar") ?>" name="rule[]" value="<?= tohtml($key) ?>">
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml("Seleccionar") ?></label>
					</div>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml("Posición") ?>:</span>
					<a href="/edit/firewall/?<?= tohtml(http_build_query(["rule" => $key, "token" => $_SESSION["token"]])) ?>" title="<?= tohtml("Editar Regla del Cortafuegos") ?>">
						<?php $rule = $key; ?>
						<?= tohtml($rule) ?>
					</a>
				</div>
				<div class="units-table-cell" style="padding-left: 0;padding-right: 0;">
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-up" data-key-action="js">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								style="<?= tohtml($move_up_enabled ? "display:block!important" : "display:none!important") ?>"
								href="/move/firewall/?<?= tohtml(http_build_query(["rule" => $key, "direction" => "up", "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml("Mover Regla de Cortafuegos hacia Arriba") ?>"
								data-confirm-title="<?= tohtml("Mover hacia arriba") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Está seguro de querer mover la regla #%s hacia arriba?", $key)) ?>">
								<i class="bi bi-arrow-up icon-blue"></i>
								<span class="u-hide-desktop"><?= tohtml("Mover Regla de Cortafuegos hacia Arriba") ?></span>
							</a>
						</li>
						<li class="units-table-row-action shortcut-down" data-key-action="js">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								style="<?= tohtml($move_down_enabled ? "display:block!important" : "display:none!important") ?>"
								href="/move/firewall/?<?= tohtml(http_build_query(["rule" => $key, "direction" => "down", "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml("Mover Regla de Cortafuegos hacia Abajo") ?>"
								data-confirm-title="<?= tohtml("Mover hacia abajo") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Está seguro de querer mover la regla #%s hacia abajo?", $key)) ?>">
								<i class="bi bi-arrow-down icon-blue"></i>
								<span class="u-hide-desktop"><?= tohtml("Mover Regla de Cortafuegos hacia Abajo") ?></span>
							</a>
						</li>
					</ul>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml("Acción") ?>:</span>
					<a href="/edit/firewall/?<?= tohtml(http_build_query(["rule" => $key, "token" => $_SESSION["token"]])) ?>" title="<?= tohtml("Editar Regla del Cortafuegos") ?>">
						<?php
      $suspended = $data[$key]["SUSPENDED"] == "no";
      $action = $data[$key]["ACTION"];
      $iconClass = $action == "DROP" ? "bi-dash-circle" : "bi-check-circle";
      $colorClass = $action == "DROP" ? "icon-red" : "icon-green";
      ?>
						<i class="bi <?= tohtml($iconClass) ?> u-mr5 <?= tohtml($suspended ? $colorClass : "") ?>"></i> <?= tohtml($action) ?>
					</a>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a
								class="units-table-row-action-link"
								href="/edit/firewall/?<?= tohtml(http_build_query(["rule" => $key, "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml("Editar Regla del Cortafuegos") ?>"
							>
								<i class="bi bi-pencil icon-orange"></i>
								<span class="u-hide-desktop"><?= tohtml("Editar Regla del Cortafuegos") ?></span>
							</a>
						</li>
						<li class="units-table-row-action shortcut-s" data-key-action="js">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/<?= tohtml($spnd_action) ?>/firewall/?<?= tohtml(http_build_query(["rule" => $key, "token" => $_SESSION["token"]])) ?>"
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
								href="/delete/firewall/?<?= tohtml(http_build_query(["rule" => $key, "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml("Borrar") ?>"
								data-confirm-title="<?= tohtml("Borrar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar la regla #%s?", $key)) ?>"
							>
								<i class="bi bi-trash3 icon-red"></i>
								<span class="u-hide-desktop"><?= tohtml("Borrar") ?></span>
							</a>
						</li>
					</ul>
				</div>
				<div class="units-table-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml("Comentario") ?>:</span>
					<?php if (!empty($data[$key]["COMMENT"])) {
     	echo tohtml($data[$key]["COMMENT"]);
     } ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml("Protocolo") ?>:</span>
					<?= tohtml(_($data[$key]["PROTOCOL"])) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml("Puerto") ?>:</span>
					<?= tohtml($data[$key]["PORT"]) ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml("Dirección IP") ?>:</span>
					<?= tohtml($data[$key]["IP"]) ?>
				</div>
			</div>
		<?php
  } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d regla de cortafuegos" : "%d reglas de conrtafuegos"), $i); ?>
		</p>
	</div>

</div>
