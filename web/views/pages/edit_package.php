<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/package/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
		</div>
		<div class="toolbar-buttons">
			<button type="submit" class="button" form="main-form">
				<i class="bi bi-floppy icon-purple"></i><?= tohtml( "Guardar") ?>
			</button>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<form
		id="main-form"
		name="v_edit_package"
		method="post"
		class="<?= tohtml($v_status) ?>"
	>
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="save" value="save">

		<div class="form-container">
			<h1 class="u-mb20"><?= tohtml( "Editar Plan") ?></h1>
			<?php show_alert_message($_SESSION); ?>
			<div class="u-mb10">
				<label for="v_package_new" class="form-label"><?= tohtml( "Nombre del Plan") ?></label>
				<input type="text" class="form-control" name="v_package_new" id="v_package_new" value="<?= tohtml(trim($v_package_new, "'")) ?>" required>
				<input type="hidden" name="v_package" value="<?= tohtml(trim($v_package, "'")) ?>">
			</div>
			<div class="u-mb10">
				<label for="v_disk_quota" class="form-label">
					<?= tohtml( "Cuota") ?> <span class="optional">(<?= tohtml( "en MB") ?>)</span>
				</label>
				<div class="u-pos-relative">
					<input type="text" class="form-control" name="v_disk_quota" id="v_disk_quota" value="<?= tohtml(trim($v_disk_quota, "'")) ?>">
					<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
						<i class="bi bi-infinity"></i>
					</button>
				</div>
			</div>
			<div class="u-mb10">
				<label for="v_bandwidth" class="form-label">
					<?= tohtml( "Ancho de banda") ?> <span class="optional">(<?= tohtml( "en MB") ?>)</span>
				</label>
				<div class="u-pos-relative">
					<input type="text" class="form-control" name="v_bandwidth" id="v_bandwidth" value="<?= tohtml(trim($v_bandwidth, "'")) ?>">
					<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
						<i class="bi bi-infinity"></i>
					</button>
				</div>
			</div>
			<div class="u-mb10">
				<label for="v_backups" class="form-label"><?= tohtml( "Respaldos") ?></label>
				<input type="text" class="form-control" name="v_backups" id="v_backups" value="<?= tohtml(trim($v_backups, "'")) ?>">
			</div>
			<div class="u-mb10">
				<label for="v_backups_incremental" class="form-label"><?= tohtml( "Copias de seguridad incrementales") ?></label>
				<select class="form-select" name="v_backups_incremental" id="v_backups_incremental">
					<option value="no"><?='Desactivado'?></option>
					<option value="yes" <?php if (!empty($v_backups_incremental) && 'yes' == trim($v_backups_incremental, "''")): ?>
						selected
					<?php endif; ?>><?='Activado'?></option>
				</select>
			</div>
			<details class="collapse" id="web-options">
				<summary class="collapse-header">
					<?= tohtml( "WEB") ?>
				</summary>
				<div class="collapse-content">
					<div class="u-mb10">
						<label for="v_web_domains" class="form-label"><?= tohtml( "Dominios Web") ?></label>
						<div class="u-pos-relative">
							<input type="text" class="form-control" name="v_web_domains" id="v_web_domains" value="<?= tohtml(trim($v_web_domains, "'")) ?>">
							<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
								<i class="bi bi-infinity"></i>
							</button>
						</div>
					</div>
					<div class="u-mb10">
						<label for="v_web_aliases" class="form-label">
							<?= tohtml( "Alias Web") ?> <span class="optional">(<?= tohtml( "por dominio") ?>)</span>
						</label>
						<div class="u-pos-relative">
							<input type="text" class="form-control" name="v_web_aliases" id="v_web_aliases" value="<?= tohtml(trim($v_web_aliases, "'")) ?>">
							<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
								<i class="bi bi-infinity"></i>
							</button>
						</div>
					</div>
					<div class="u-mb10">
						<label for="v_web_template" class="form-label">
							<?= tohtml( "Plantilla Web") ?> <span class="optional"><?= tohtml(strtoupper($_SESSION["WEB_SYSTEM"])) ?></span>
						</label>
						<select class="form-select" name="v_web_template" id="v_web_template">
							<?php
							foreach ($web_templates as $key => $value) {
								echo "\t\t\t\t<option value=\"" . htmlentities($value) . "\"";
								if ((!empty($v_web_template)) && ($value == trim($v_web_template, "'"))) {
									echo ' selected';
								}
								echo ">" . htmlentities($value) . "</option>\n";
							}
							?>
						</select>
					</div>
					<?php if (!empty($_SESSION['WEB_BACKEND'])) {
						echo ""; ?>
						<div class="u-mb10">
								<label for="v_backend_template" class="form-label">
									<?= tohtml( "Plantilla Backend") ?> <span class="optional"><?= tohtml(strtoupper($_SESSION["WEB_BACKEND"])) ?></span>
								</label>
							<select class="form-select" name="v_backend_template" id="v_backend_template">
								<?php
								foreach ($backend_templates as $key => $value) {
									echo "\t\t\t\t<option value=\"" . $value . "\"";
									if ((!empty($v_backend_template)) && ($value == trim($v_backend_template, "'"))) {
										echo ' selected';
									}
									echo ">" . htmlentities($value) . "</option>\n";
								}
								?>
							</select>
						</div>
							<?php } ?>
					<?php if (!empty($_SESSION['PROXY_SYSTEM'])) {
						echo ""; ?>
						<div class="u-mb10">
								<label for="v_proxy_template" class="form-label">
									<?= tohtml( "Plantilla Proxy") ?> <span class="optional"><?= tohtml(strtoupper($_SESSION["PROXY_SYSTEM"])) ?></span>
								</label>
							<select class="form-select" name="v_proxy_template" id="v_proxy_template">
								<?php
								foreach ($proxy_templates as $key => $value) {
									echo "\t\t\t\t<option value=\"" . htmlentities($value) . "\"";
									if ((!empty($v_proxy_template)) && ($value == trim($v_proxy_template, "'"))) {
										echo ' selected';
									}
									echo ">" . htmlentities($value) . "</option>\n";
								}
								?>
							</select>
						</div>
							<?php } ?>
				</div>
			</details>
			<details class="collapse" id="dns-options">
				<summary class="collapse-header">
					<?= tohtml( "DNS") ?>
				</summary>
				<div class="collapse-content">
					<div class="u-mb10">
						<label for="v_dns_template" class="form-label">
							<?= tohtml( "Plantilla DNS") ?> <span class="optional"><?= tohtml(strtoupper($_SESSION["DNS_SYSTEM"])) ?></span>
						</label>
						<select class="form-select" name="v_dns_template" id="v_dns_template">
							<?php
							foreach ($dns_templates as $key => $value) {
								echo "\t\t\t\t<option value=\"" . htmlentities($value) . "\"";
								if ((!empty($v_dns_template)) && ($value == $v_dns_template)) {
									echo ' selected';
								}
								if ((!empty($v_dns_template)) && ($value == trim($v_dns_template, "'"))) {
									echo ' selected';
								}
								echo ">" . htmlentities($value) . "</option>\n";
							}
							?>
						</select>
					</div>
					<div class="u-mb10">
						<label for="v_dns_domains" class="form-label"><?= tohtml( "Zonas DNS") ?></label>
						<div class="u-pos-relative">
							<input type="text" class="form-control" name="v_dns_domains" id="v_dns_domains" value="<?= tohtml(trim($v_dns_domains, "'")) ?>">
							<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
								<i class="bi bi-infinity"></i>
							</button>
						</div>
					</div>
					<div class="u-mb10">
						<label for="v_dns_records" class="form-label">
							<?= tohtml( "Registros DNS") ?> <span class="optional">(<?= tohtml( "por dominio") ?>)</span>
						</label>
						<div class="u-pos-relative">
							<input type="text" class="form-control" name="v_dns_records" id="v_dns_records" value="<?= tohtml(trim($v_dns_records, "'")) ?>">
							<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
								<i class="bi bi-infinity"></i>
							</button>
						</div>
					</div>
					<?php if (isset($_SESSION["DNS_SYSTEM"]) && !empty($_SESSION["DNS_SYSTEM"])) { ?>
						<p class="form-label u-mb10"><?= tohtml( "Servidores de Nombres") ?></p>
						<div class="u-mb5">
							<input type="text" class="form-control" name="v_ns1" value="<?= tohtml(trim($v_ns1, "'")) ?>">
						</div>
						<div class="u-mb5">
							<input type="text" class="form-control" name="v_ns2" value="<?= tohtml(trim($v_ns2, "'")) ?>">
						</div>
						<?php require $_SERVER["HESTIA"] . "/web/views/includes/extra-ns-fields.php"; ?>
						<button type="button" class="form-link u-mt20 js-add-ns" <?php if ($v_ns8) echo 'style="display:none;"'; ?>>
							<?= tohtml( "Añadir servidor de nombres") ?>
						</button>
					<?php } ?>
				</div>
			</details>
			<details class="collapse" id="mail-options">
				<summary class="collapse-header">
					<?= tohtml( "CORREO") ?>
				</summary>
				<div class="collapse-content">
					<div class="u-mb10">
						<label for="v_mail_domains" class="form-label"><?= tohtml( "Dominios de Correo") ?></label>
						<div class="u-pos-relative">
							<input type="text" class="form-control" name="v_mail_domains" id="v_mail_domains" value="<?= tohtml(trim($v_mail_domains, "'")) ?>">
							<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
								<i class="bi bi-infinity"></i>
							</button>
						</div>
					</div>
					<div class="u-mb10">
						<label for="v_mail_accounts" class="form-label">
							<?= tohtml( "Cuentas de Correo") ?> <span class="optional">(<?= tohtml( "por dominio") ?>)</span>
						</label>
						<div class="u-pos-relative">
							<input type="text" class="form-control" name="v_mail_accounts" id="v_mail_accounts" value="<?= tohtml(trim($v_mail_accounts, "'")) ?>">
							<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
								<i class="bi bi-infinity"></i>
							</button>
						</div>
					</div>
					<div class="u-mb10">
						<label for="v_ratelimit" class="form-label">
							<?= tohtml( "Tráfico") ?> <span class="optional">(<?= tohtml( "por cuenta / hora") ?>)</span>
						</label>
						<input type="text" class="form-control" name="v_ratelimit" id="v_ratelimit" value="<?= tohtml(trim($v_ratelimit, "'")) ?>">
					</div>
				</div>
			</details>
			<details class="collapse" id="database-options">
				<summary class="collapse-header">
					<?= tohtml( "BBDD") ?>
				</summary>
				<div class="collapse-content">
					<div class="u-mb10">
						<label for="v_databases" class="form-label"><?= tohtml( "Bases de datos") ?></label>
						<div class="u-pos-relative">
							<input type="text" class="form-control" name="v_databases" id="v_databases" value="<?= tohtml(trim($v_databases, "'")) ?>">
							<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
								<i class="bi bi-infinity"></i>
							</button>
						</div>
					</div>
				</div>
			</details>
			<details class="collapse" id="system-options">
				<summary class="collapse-header">
					<?= tohtml( "Sistema") ?>
				</summary>
				<div class="collapse-content">
					<div class="u-mb10">
						<label for="v_cron_jobs" class="form-label"><?= tohtml( "Trabajos Cron") ?></label>
						<div class="u-pos-relative">
							<input type="text" class="form-control" name="v_cron_jobs" id="v_cron_jobs" value="<?= tohtml(trim($v_cron_jobs, "'")) ?>">
							<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
								<i class="bi bi-infinity"></i>
							</button>
						</div>
					</div>
					<div class="u-mb10">
						<label for="v_shell" class="form-label"><?= tohtml( "Acceso SSH") ?></label>
						<select class="form-select" name="v_shell" id="v_shell">
							<?php foreach ($shells as $key => $value): ?>
								<option value="<?= tohtml($value) ?>"
									<?php if (!empty($v_shell) && $value == trim($v_shell, "''")): ?>
										selected
									<?php endif; ?>
								>
									<?= tohtml($value) ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
			</details>

			<?php if ($_SESSION['RESOURCES_LIMIT'] == 'yes') { ?>
				<details class="collapse" id="system-resources-options">
					<summary class="collapse-header">
						<?= tohtml( "Recursos del sistema") ?>
					</summary>
					<div class="collapse-content">
						<div class="u-mb10">
							<label for="cfs_quota" class="form-label">
								<?= tohtml( "Cuota de CPU (en %)") ?>
							</label>
							<div class="u-pos-relative">
								<input type="text" class="form-control" name="v_cpu_quota" id="v_cpu_quota" value="<?= tohtml(trim($v_cpu_quota, "'")) ?>">
								<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
									<i class="bi bi-infinity"></i>
								</button>
							</div>
							<small class="form-text text-muted"><?= tohtml( "CPUQuota=20% asegura que los procesos ejecutados nunca obtendrán más del 20% de tiempo de CPU en una CPU.") ?></small>
						</div>

						<div class="u-mb10">
							<label for="cfs_period" class="form-label">
								<?= tohtml( "Periodo de cuota de CPU (en ms para mili segundos o s para segundos.)") ?>
							</label>
							<div class="u-pos-relative">
								<input type="text" class="form-control" name="v_cpu_quota_period" id="v_cpu_quota_period" value="<?= tohtml(trim($v_cpu_quota_period, "'")) ?>">
								<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
									<i class="bi bi-infinity"></i>
								</button>
							</div>
							<small class="form-text text-muted"><?= tohtml( "CPUQuotaPeriodSec=10ms para solicitar que la cuota de CPU se mida en períodos de 10ms.") ?></small>
						</div>

						<div class="u-mb10">
							<label for="memory_limit" class="form-label">
								<?= tohtml( "Límite de memoria (en bytes o con unidades como '2G')") ?>
							</label>
							<div class="u-pos-relative">
								<input type="text" class="form-control" name="v_memory_limit" id="v_memory_limit" value="<?= tohtml(trim($v_memory_limit, "'")) ?>">
								<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
									<i class="bi bi-infinity"></i>
								</button>
							</div>
							<small class="form-text text-muted"><?= tohtml( "Toma un tamaño de memoria en bytes. Si el valor es sufijo con K, M, G o T, el tamaño de memoria especificado es analizado como Kilobytes, Megabytes, Gigabytes o Terabytes (con la base 1024), respectivamente") ?></small>
						</div>

						<div class="u-mb10">
							<label for="swap_limit" class="form-label">
								<?= tohtml( "Límite de memoria Swap (en bytes o con unidades como '2G')") ?>
							</label>
							<div class="u-pos-relative">
								<input type="text" class="form-control" name="v_swap_limit" id="v_swap_limit" value="<?= tohtml(trim($v_swap_limit, "'")) ?>">
								<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
									<i class="bi bi-infinity"></i>
								</button>
							</div>
							<small class="form-text text-muted"><?= tohtml( "Toma un tamaño de memoria en bytes. Si el valor es sufijo con K, M, G o T, el tamaño de memoria especificado es analizado como Kilobytes, Megabytes, Gigabytes o Terabytes (con la base 1024), respectivamente") ?></small>
						</div>
					</div>
				</details>
			<?php } ?>

		</div>

	</form>

</div>
