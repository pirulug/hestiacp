<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<?php if ($_SESSION["userContext"] === "admin" && $_SESSION["look"] == '') { ?>
				<a class="button button-secondary" href='/list/stats/'><i class="bi bi-binoculars icon-lightblue"></i><?= tohtml( "Estadísticas Generales") ?></a>
			<?php } ?>
		</div>
		<div class="toolbar-right">
			<?php if ($_SESSION["userContext"] === "admin" && $_SESSION["look"] == '') { ?>
				<form x-data x-bind="BulkEdit" action="/list/stats/" method="get">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
					<select class="form-select" name="user">
						<option value=""><?= tohtml( "Mostrar Por Usuario") ?></option>
						<?php
							foreach ($users as $key => $value) {
								if (($_SESSION['POLICY_SYSTEM_HIDE_ADMIN'] === 'yes') && ($value === $_SESSION['ROOT_USER'])) {
									// Hide admin user from statistics list
								} else {
								echo "\t\t\t\t<option value=\"".$value."\"";
								if ((!empty($v_user)) && ( $value == $_GET['user'])){
									echo ' selected';
								}
									echo ">".$value."</option>\n";
								}
							}
						?>
					</select>
					<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
						<i class="bi bi-arrow-right"></i>
					</button>
				</form>
			<?php } ?>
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

	<!-- Begin statistics list item loop -->
	<div class="stats">
		<?php foreach ($data as $key => $value) {
		++$i; ?>
			<div class="stats-item">

				<div class="stats-item-header">
					<i class="bi bi-bar-chart icon-dim stats-item-header-icon u-mr10"></i>
					<h2 class="stats-item-header-title">
						<?php $date = new DateTime($key);
						echo _($date -> format('M')) .' '.$date -> format('Y') ?>
					</h2>
				</div>

				<div class="stats-item-content">

					<div class="stats-item-summary">
						<h3 class="stats-item-summary-title">
							<span class="u-text-bold">
								<i class="bi bi-arrow-left-right icon-dim icon-large u-mr5" title="<?= tohtml( "Ancho de banda") ?>"></i>
								<?= tohtml( "Ancho de banda") ?>
							</span>
							<span class="u-mr10">
								<span class="u-text-bold"><?= tohtml(humanize_usage_size($data[$key]["U_BANDWIDTH"])) ?></span>
								<?= tohtml(humanize_usage_measure($data[$key]["U_BANDWIDTH"])) ?> / <span class="u-text-bold"><?= tohtml(humanize_usage_size($data[$key]["BANDWIDTH"])) ?></span>
									<?= tohtml(humanize_usage_measure($data[$key]["BANDWIDTH"])) ?>
							</span>
						</h3>
						<ul class="stats-item-summary-list u-mb10">
							<li class="stats-item-summary-list-item">
								<span>
									<?php if ($_SESSION["userContext"] === "admin" || ($_SESSION["userContext"] === "user" && $data[$key]["IP_OWNED"] != "0")) { ?>
										<?= tohtml( "Direcciones IP") ?>:
									<?php } ?>
								</span>
								<span>
									<span class="u-text-bold"><?= tohtml($data[$key]["IP_OWNED"]) ?></span>
									<?= tohtml( "IPs") ?>
								</span>
							</li>
						</ul>
						<h3 class="stats-item-summary-title">
							<span class="u-text-bold">
								<i class="bi bi-hdd icon-dim icon-large u-mr5" title="Disk"></i>
								<?= tohtml( "Disco") ?>
							</span>
							<span class="u-mr10">
								<span class="u-text-bold"><?= tohtml(humanize_usage_size($data[$key]["U_DISK"])) ?></span>
								<?= tohtml(humanize_usage_measure($data[$key]["U_DISK"])) ?> / <span class="u-text-bold"><?= tohtml(humanize_usage_size($data[$key]["DISK_QUOTA"])) ?></span>
										<?= tohtml(humanize_usage_measure($data[$key]["DISK_QUOTA"])) ?>
								</span>
							</span>
						</h3>
						<ul class="stats-item-summary-list">
							<li class="stats-item-summary-list-item">
								<span>
									<?= tohtml( "Web") ?>:
								</span>
								<span>
									<span class="u-text-bold"><?= tohtml(humanize_usage_size($data[$key]["U_DISK_WEB"])) ?></span>
									<?= tohtml(humanize_usage_measure($data[$key]["U_DISK_WEB"])) ?>
								</span>
							</li>
							<li class="stats-item-summary-list-item u-mb5">
								<span>
									<?= tohtml( "Bases de datos") ?>:
								</span>
								<span>
									<span class="u-text-bold"><?= tohtml(humanize_usage_size($data[$key]["U_DISK_DB"])) ?></span>
									<?= tohtml(humanize_usage_measure($data[$key]["U_DISK_DB"])) ?>
								</span>
							</li>
							<li class="stats-item-summary-list-item">
								<span>
									<?= tohtml( "Correo") ?>:
								</span>
								<span>
									<span class="u-text-bold"><?= tohtml(humanize_usage_size($data[$key]["U_DISK_MAIL"])) ?></span>
									<?= tohtml(humanize_usage_measure($data[$key]["U_DISK_MAIL"])) ?>
								</span>
							</li>
							<li class="stats-item-summary-list-item">
								<span>
									<?= tohtml( "Directorio de usuario") ?>:
								</span>
								<span>
									<span class="u-text-bold"><?= tohtml(humanize_usage_size($data[$key]["U_DISK_DIRS"])) ?></span>
									<?= tohtml(humanize_usage_measure($data[$key]["U_DISK_DIRS"])) ?>
								</span>
							</li>
						</ul>
					</div>

					<ul class="stats-item-list">
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Dominios Web") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_WEB_DOMAINS"]) ?>
							</span>
						</li>
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Dominios de Correo") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_MAIL_DOMAINS"]) ?>
							</span>
						</li>
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Dominios SSL") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_WEB_SSL"]) ?>
							</span>
						</li>
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Cuentas de Correo") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_MAIL_ACCOUNTS"]) ?>
							</span>
						</li>
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Alias Web") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_WEB_ALIASES"]) ?>
							</span>
						</li>
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Bases de datos") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_DATABASES"]) ?>
							</span>
						</li>
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Zonas DNS") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_DNS_DOMAINS"]) ?>
							</span>
						</li>
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Trabajos Cron") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_CRON_JOBS"]) ?>
							</span>
						</li>
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Registros DNS") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_DNS_RECORDS"]) ?>
							</span>
						</li>
						<li class="stats-item-list-item">
							<span class="stats-item-list-item-label">
								<?= tohtml( "Respaldos") ?>:
							</span>
							<span class="stats-item-list-item-value">
								<?= tohtml($data[$key]["U_BACKUPS"]) ?>
							</span>
						</li>
					</ul>

				</div>

			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d mes" : "%d meses"), $i); ?>
		</p>
	</div>

</div>
