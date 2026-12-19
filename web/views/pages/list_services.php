<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a href="/edit/server/" class="button button-secondary">
				<i class="bi bi-gear icon-maroon"></i><?= tohtml( "Configurar") ?>
			</a>
			<a href="/list/rrd/" class="button button-secondary">
				<i class="bi bi-graph-up icon-blue"></i><?= tohtml( "Monitor de Tareas") ?>
			</a>
			<a href="/list/updates/" class="button button-secondary">
				<i class="bi bi-arrow-repeat icon-green"></i><?= tohtml( "Actualizaciones") ?>
			</a>
			<?php if (!empty($_SESSION["FIREWALL_SYSTEM"]) && $_SESSION["FIREWALL_SYSTEM"] == "iptables") { ?>
				<a href="/list/firewall/" class="button button-secondary">
					<i class="bi bi-shield-check icon-red"></i><?= tohtml( "Cortafuegos") ?>
				</a>
			<?php } ?>
			<?php if (!empty($_SESSION["VPN_SYSTEM"]) && $_SESSION["VPN_SYSTEM"] == "wireguard") { ?>
				<a href="/list/vpn/" class="button button-secondary">
					<i class="bi bi-shield-lock icon-blue"></i><?= tohtml( "VPN") ?>
				</a>
			<?php } ?>
			<a href="/list/log/?<?= tohtml(http_build_query(["user" => 'system', "token" => $_SESSION["token"]])) ?>" class="button button-secondary">
				<i class="bi bi-binoculars icon-orange"></i><?= tohtml( "Historiales") ?>
			</a>
			<a
				class="button button-secondary button-danger data-controls js-confirm-action"
				href="/restart/system/?<?= tohtml(http_build_query(["hostname" => $sys["sysinfo"]["HOSTNAME"], "token" => $_SESSION["token"], "system_reset_token" => time()])) ?>"
				data-confirm-title="<?= tohtml( "Reiniciar") ?>"
				data-confirm-message="<?= tohtml( "¿Estás seguro de que quieres reiniciar el servidor?") ?>"
			>
				<i class="bi bi-arrow-counterclockwise icon-red"></i><?= tohtml( "Reiniciar") ?>
			</a>
		</div>
		<div class="toolbar-right">
			<form x-data x-bind="BulkEdit" action="/bulk/service/" method="post">
				<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
				<select class="form-select" name="action">
					<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
					<option value="stop"><?= tohtml( "Detener") ?></option>
					<option value="start"><?= tohtml( "Iniciar") ?></option>
					<option value="restart"><?= tohtml( "Reiniciar") ?></option>
				</select>
				<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
					<i class="bi bi-arrow-right"></i>
				</button>
			</form>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<div class="server-summary">
		<div class="server-summary-icon">
			<i class="bi bi-hdd-network"></i>
		</div>
		<div class="server-summary-content">
			<h1 class="server-summary-title"><?= tohtml($sys["sysinfo"]["HOSTNAME"]) ?></h1>
			<ul class="server-summary-list">
				<li class="server-summary-item">
					<span class="server-summary-list-label">Hestia Control Panel</span>
					<span class="server-summary-list-value">
						<?php if ($sys["sysinfo"]["RELEASE"] == "release") { ?>
							<i class="bi bi-box" title="<?= tohtml( "Lanzamiento de Producción") ?>"></i>
						<?php } else { ?>
							<i class="bi bi-flask icon-red" title="<?= tohtml($sys["sysinfo"]["RELEASE"]) ?>"></i>
						<?php } ?>
						v<?= tohtml($sys["sysinfo"]["HESTIA"]) ?>
					</span>
				</li>
				<li class="server-summary-item">
					<span class="server-summary-list-label"><?= tohtml( "Sistema operativo") ?></span>
					<span class="server-summary-list-value">
						<?= tohtml($sys["sysinfo"]["OS"]) ?> <?= tohtml($sys["sysinfo"]["VERSION"]) ?> (<?= tohtml($sys["sysinfo"]["ARCH"]) ?>)
					</span>
				</li>
				<li class="server-summary-item">
					<span class="server-summary-list-label"><?= tohtml( "Promedio de carga") ?> <span class="hint">(1m / 5m / 15m)</span></span>
					<span class="server-summary-list-value">
						<?= tohtml($sys["sysinfo"]["LOADAVERAGE"]) ?>
					</span>
				</li>
				<li class="server-summary-item">
					<span class="server-summary-list-label"><?= tohtml( "Tiempo Activo") ?></span>
					<span class="server-summary-list-value">
						<?= tohtml(humanize_time($sys["sysinfo"]["UPTIME"])) ?>
					</span>
				</li>
			</ul>
		</div>
	</div>

	<h1 class="u-text-center u-hide-desktop u-pr30 u-mb20 u-pl30"><?= tohtml( "Servicios") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>">
			</div>
			<div class="units-table-cell"><?= tohtml( "Servicio") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell"><?= tohtml( "Descripción") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Tiempo Activo") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "CPU") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Memoria") ?></div>
		</div>

		<!-- Begin services status list item loop -->
		<?php
			foreach ($data as $key => $value) {
			++$i;
				if ($data[$key]['STATE'] == 'running') {
					$status = 'active';
					$action = 'stop';
					$action_text = 'Detener';
					$spnd_icon = 'bi-stop-fill';
					$spnd_icon_class = 'icon-red';
					$state_icon = 'bi-check-circle icon-green';
				} else {
					$status = 'suspended';
					$action = 'start';
					$action_text = 'Iniciar';
					$spnd_icon = 'bi-play-fill';
					$spnd_icon_class = 'icon-green';
					$state_icon = 'bi-dash-circle icon-red';
				}
				if (in_array($key, $phpfpm)){
					$edit_url="php";
				} else {
					$edit_url=$key;
				}

				$cpu = $data[$key]['CPU'] / 10;
				$cpu = number_format($cpu, 1);
				if ($cpu == '0.0')	$cpu = 0;
			?>
			<div class="units-table-row <?php if ($status == 'suspended') echo 'disabled'; ?> js-unit"
				data-sort-name="<?= tohtml(strtolower($key)) ?>"
				data-sort-memory="<?= tohtml($data[$key]["MEM"]) ?>"
				data-sort-cpu="<?= tohtml($cpu) ?>"
				data-sort-uptime="<?= tohtml($data[$key]["RTIME"]) ?>">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="service[]" value="<?= tohtml($key) ?>">
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
					</div>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Servicio") ?>:</span>
					<i class="bi <?= tohtml($state_icon) ?> u-mr5"></i>
					<a href="/edit/server/<? echo $edit_url ?>/" title="<?= tohtml( "Editar") ?>: <?= tohtml($key) ?>">
						<?= tohtml($key) ?>
					</a>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<li class="units-table-row-action shortcut-enter" data-key-action="href">
							<a
								class="units-table-row-action-link"
								href="/edit/server/<? echo $edit_url ?>/"
								title="<?= tohtml( "Editar") ?>"
							>
								<i class="bi bi-pencil icon-orange"></i>
								<span class="u-hide-desktop"><?= tohtml( "Editar") ?></span>
							</a>
						</li>
						<li class="units-table-row-action shortcut-s" data-key-action="js">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/restart/service/?<?= tohtml(http_build_query(["srv" => $key, "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml( "Reiniciar") ?>"
								data-confirm-title="<?= tohtml( "Reiniciar") ?>"
								data-confirm-message="<?= tohtml(sprintf("¿Está seguro de que desea reiniciar el servicio %s?", $key)) ?>"
							>
								<i class="bi bi-arrow-counterclockwise icon-highlight"></i>
								<span class="u-hide-desktop"><?= tohtml( "Reiniciar") ?></span>
							</a>
						</li>
						<li class="units-table-row-action shortcut-delete" data-key-action="js">
							<a
								class="units-table-row-action-link data-controls js-confirm-action"
								href="/<?= tohtml($action) ?>/service/?<?= tohtml(http_build_query(["srv" => $key, "token" => $_SESSION["token"]])) ?>"
								title="<?= tohtml($action_text) ?>"
								data-confirm-title="<?= tohtml($action_text) ?>"
								data-confirm-message="<?php if ($action == 'stop') { echo sprintf('¿Está seguro de que desea detener el servicio %s?', $key); } else { echo sprintf('¿Está seguro de que desea iniciar el servicio %s?', $key); }?>"
							>
								<i class="bi <?= tohtml($spnd_icon) ?> <?= tohtml($spnd_icon_class) ?>"></i>
								<span class="u-hide-desktop"><?= tohtml($action_text) ?></span>
							</a>
						</li>
					</ul>
				</div>
				<div class="units-table-cell">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Descripción") ?>:</span>
					<?= tohtml( _($data[$key]["SYSTEM"])) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Tiempo Activo") ?>:</span>
					<?= tohtml(humanize_time($data[$key]["RTIME"])) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "CPU") ?>:</span>
					<?= tohtml($cpu) ?>
				</div>
				<div class="units-table-cell u-text-bold u-text-center-desktop">
					<span class="u-hide-desktop"><?= tohtml( "Memoria") ?>:</span>
					<?= tohtml($data[$key]["MEM"]) ?> <?= tohtml( "MB") ?>
				</div>
			</div>
		<?php } ?>
	</div>

</div>
