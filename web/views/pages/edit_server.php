<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a href="/list/server/" class="button button-secondary button-back js-button-back">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
			<a href="/list/ip/" class="button button-secondary">
				<i class="bi bi-ethernet icon-blue"></i><?= tohtml( "Red") ?>
			</a>
			<a href="/edit/server/whitelabel/" class="button button-secondary">
				<i class="bi bi-palette icon-blue"></i><?= tohtml( "Etiqueta Blanca") ?>
			</a>
			<a href="/edit/server/hestiaweb/" class="button button-secondary">
				<i class="bi bi-clock icon-blue"></i><?= tohtml( "Panel de trabajos Cron") ?>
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

	<!-- Begin form -->
	<div class="container">
		<?php
			$server_x_data = [
				"timezone" => $v_timezone ?? "",
				"theme" => $_SESSION["THEME"],
				"language" => $_SESSION["LANGUAGE"],
				"hasSmtpRelay" => $v_smtp_relay == "true",
				"remoteBackupEnabled" => !empty($v_backup_remote_adv),
				"incrementalBackups" => $v_backup_incremental ?? "",
				"backupType" => !empty($v_backup_type) ? trim($v_backup_type, "'") : "",
				"webmailAlias" => $_SESSION["WEBMAIL_ALIAS"] ?? "",
				"apiSystem" => $_SESSION["API_SYSTEM"],
				"legacyApi" => $_SESSION["API"],
			];
		?>
			<form
				x-data="<?= tohtml(json_encode($server_x_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR)) ?>"
				id="main-form"
				name="v_configure_server"
				method="post"
			>
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="save" value="save">

		<div class="form-container">
			<h1 class="u-mb20">
				<?= tohtml( "Configurar Servidor") ?>
			</h1>
			<?php show_alert_message($_SESSION); ?>

			<!-- Basic options section -->
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-gear u-mr10"></i><?= tohtml( "Opciones Básicas") ?>
				</summary>
				<div class="box-collapse-content">
					<div class="u-mb10">
						<label for="v_hostname" class="form-label">
							<?= tohtml( "Nombre del servidor") ?>
						</label>
						<input
							type="text"
							class="form-control"
							name="v_hostname"
							id="v_hostname"
							value="<?= tohtml(trim($v_hostname, "'")) ?>"
						>
					</div>
					<div class="u-mb10">
						<label for="v_timezone" class="form-label">
							<?= tohtml( "Zona Horaria") ?>
						</label>
						<select x-model="timezone" class="form-select" name="v_timezone" id="v_timezone">
							<?php foreach ($v_timezones as $key => $value) { ?>
								<option value="<?= tohtml($value) ?>">
									<?= tohtml($value) ?>
								</option>
							<?php } ?>
						</select>
					</div>
					<div class="u-mb10">
						<label for="v_theme" class="form-label">
							<?= tohtml( "Tema") ?>
						</label>
						<select x-model="theme" class="form-select" name="v_theme" id="v_theme">
							<?php foreach ($theme as $key => $value) { ?>
								<option value="<?= tohtml($value) ?>">
									<?= tohtml($value) ?>
								</option>
							<?php } ?>
						</select>
					</div>
					<div class="form-check u-mb20">
						<input
							class="form-check-input"
							type="checkbox"
							name="v_policy_user_change_theme"
							id="v_policy_user_change_theme"
							<?= tohtml($_SESSION["POLICY_USER_CHANGE_THEME"] == "no" ? "checked" : "") ?>
						>
						<label for="v_policy_user_change_theme">
							<?= tohtml( "Establecer como tema seleccionado para todos los usuarios") ?>
						</label>
					</div>
					<div class="u-mb10">
						<label for="v_language" class="form-label"><?= tohtml( "Idioma Predeterminado") ?></label>
						<select x-model="language" class="form-select" name="v_language" id="v_language">
							<?php foreach ($languages as $key => $value) { ?>
								<option value="<?= tohtml($key) ?>">
									<?= tohtml($value) ?>
								</option>
							<?php } ?>
						</select>
					</div>
					<div class="form-check u-mb10">
						<input
							class="form-check-input"
							type="checkbox"
							name="v_language_update"
							id="v_language_update"
						>
						<label for="v_language_update">
							<?= tohtml( "Establecer como lenguaje por defecto para todos los usuarios") ?>
						</label>
					</div>
					<div class="form-check">
						<input
							class="form-check-input"
							type="checkbox"
							name="v_debug_mode"
							id="v_debug_mode"
							<?= tohtml($_SESSION["DEBUG_MODE"] == "true" ? "checked" : "") ?>
						>
						<label for="v_debug_mode">
							<?= tohtml( "Activar el modo de depuración") ?>
						</label>
					</div>
				</div>
			</details>

			<!-- Updates section -->
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-git u-mr10"></i><?= tohtml( "Actualizaciones") ?>
				</summary>
				<div class="box-collapse-content">
					<p class="u-mb10">
						<?= tohtml( "Versión") ?>:
						<span class="optional">
							<?= tohtml($_SESSION["VERSION"]) ?>
						</span>
					</p>
					<?php if ($_SESSION["RELEASE_BRANCH"] !== "release") { ?>
						<p class="u-mb10">
							<?= tohtml( "Lanzamiento") ?>:
							<span class="optional">
								<?= tohtml($_SESSION["RELEASE_BRANCH"]) ?>
							</span>
						</p>
					<?php } ?>
					<p class="u-mb5">
						<?= tohtml( "Opciones") ?>
					</p>
					<div class="form-check">
						<input
							class="form-check-input"
							type="checkbox"
							name="v_experimental_features"
							id="v_experimental_features"
							<?= tohtml($_SESSION["POLICY_SYSTEM_ENABLE_BACON"] == "true" ? "checked" : "") ?>
						>
						<label for="v_experimental_features">
							<?= tohtml( "Activar las funciones de vista previa") ?>
						</label>
						<span class="hint">
							<a href="/list/server/preview/">
								(<?= tohtml( "Ver") ?>)
							</a>
						</span>
					</div>
					<div class="form-check">
						<input
							class="form-check-input"
							type="checkbox"
							name="v_upgrade_send_notification_email"
							id="v_upgrade_send_notification_email"
							<?= tohtml($_SESSION["UPGRADE_SEND_EMAIL"] == "true" ? "checked" : "") ?>
						>
						<label for="v_upgrade_send_notification_email">
							<?= tohtml( "Enviar un correo de notificación cuando una actualización se ha instalado") ?>
						</label>
					</div>
					<div class="form-check">
						<input
							class="form-check-input"
							type="checkbox"
							name="v_upgrade_send_email_log"
							id="v_upgrade_send_email_log"
							<?= tohtml($_SESSION["UPGRADE_SEND_EMAIL_LOG"] == "true" ? "checked" : "") ?>
						>
						<label for="v_upgrade_send_email_log">
							<?= tohtml( "Enviar historial de actualización por correo") ?>
						</label>
					</div>
				</div>
			</details>

			<!-- Web Server section -->
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-globe-americas u-mr10"></i><?= tohtml( "Servidor Web") ?>
				</summary>
				<div class="box-collapse-content">
					<?php if (!empty($_SESSION["PROXY_SYSTEM"])) { ?>
						<p>
							<?= tohtml( "Servidor Proxy") ?>:
							<span class="u-ml5">
								<?= tohtml($_SESSION["PROXY_SYSTEM"]) ?>
							</span>
							<a href="/edit/server/<?= tohtml(rawurlencode($_SESSION["PROXY_SYSTEM"])) ?>/" class="u-ml5">
								<i class="bi bi-pencil icon-orange"></i>
							</a>
						</p>
					<?php } ?>
					<?php if (!empty($_SESSION["WEB_SYSTEM"])) { ?>
						<p>
							<?= tohtml( "Servidor Web") ?>:
							<span class="u-ml5">
								<?= tohtml($_SESSION["WEB_SYSTEM"]) ?>
							</span>
							<a href="/edit/server/<?= tohtml(rawurlencode($_SESSION["WEB_SYSTEM"])) ?>/" class="u-ml5">
								<i class="bi bi-pencil icon-orange"></i>
							</a>
						</p>
					<?php } ?>
					<?php if (!empty($_SESSION["WEB_BACKEND"])) { ?>
						<p>
							<?= tohtml( "Intérprete PHP") ?>:
							<span class="u-ml5">
								<?= tohtml($_SESSION["WEB_BACKEND"]) ?>
							</span>
							<a href="/edit/server/<?= tohtml(rawurlencode($_SESSION["WEB_BACKEND"])) ?>/" class="u-ml5">
								<i class="bi bi-pencil icon-orange"></i>
							</a>
						</p>
					<?php } ?>
					<?php if (!empty($_SESSION["WEB_BACKEND_POOL"])) { ?>
						<p>
							<?= tohtml( "Modo de agrupación del Backend") ?>:
							<span class="u-ml5">
								<?= tohtml($_SESSION["WEB_BACKEND_POOL"]) ?>
							</span>
						</p>
					<?php } ?>
					<?php if (count($v_php_versions)) { ?>
						<div class="u-mt15">
							<p class="u-mb10">
								<?= tohtml( "Versiones PHP habilitadas") ?>
							</p>
							<div class="alert alert-info u-mb10" role="alert">
								<i class="bi bi-info-lg"></i>
								<p><?= tohtml( "Tomará algunos minutos guardar los cambios. Por favor sea paciente y no refresque la página hasta que termine.") ?></p>
							</div>
						</div>
						<?php foreach ($v_php_versions as $php_version) { ?>
							<div class="form-check">
								<input
									class="form-check-input"
									type="checkbox"
									id="<?= tohtml($php_version->name) ?>"
									name="v_php_versions[<?= tohtml($php_version->tpl) ?>]"
									<?= tohtml($php_version->installed ? "checked" : "") ?>
									<?= tohtml($php_version->protected ? "disabled" : "") ?>
								>
								<label for="<?= tohtml($php_version->name) ?>">
									<?= tohtml($php_version->name) ?>
								</label>
							</div>
							<?php foreach ($php_version->usedby as $wd_user => $wd_domains) { ?>
								<?php foreach ($wd_domains as $wd_domain) { ?>
									<p class="u-side-by-side" style="padding: 0 10px">
										<span>
											<i class="bi bi-person"></i>
											<?= tohtml($wd_user) ?>
										</span>
										<span class="optional"><?= tohtml($wd_domain) ?></span>
									</p>
								<?php } ?>
							<?php } ?>
						<?php } ?>
					<?php } ?>
					<?php if (!empty($_SESSION["WEB_BACKEND"])) { ?>
						<div class="u-mt10">
							<label for="v_php_default_version" class="form-label">
								<?= tohtml( "Versión PHP del Sistema") ?>
							</label>
							<select class="form-select" name="v_php_default_version" id="v_php_default_version">
								<?php foreach ($v_php_versions as $php_version) { ?>
									<?php if ($php_version->installed) { ?>
										<option
											value="<?= tohtml($php_version->version) ?>"
											<?= tohtml($php_version->name == DEFAULT_PHP_VERSION ? "selected" : "") ?>
										>
											<?= tohtml($php_version->name) ?>
										</option>
									<?php } ?>
								<?php } ?>
							</select>
						</div>
					<?php } ?>
				</div>
			</details>

			<!-- DNS Server section -->
			<?php if (!empty($_SESSION["DNS_SYSTEM"])) { ?>
				<details class="box-collapse u-mb10">
					<summary class="box-collapse-header">
						<i class="bi bi-journal-bookmark u-mr10"></i><?= tohtml( "Servidor DNS") ?>
					</summary>
					<div class="box-collapse-content">
						<p>
							<?= tohtml( "Servidor DNS") ?>:
							<span class="u-ml5">
								<?= tohtml($_SESSION["DNS_SYSTEM"]) ?>
							</span>
							<a href="/edit/server/<?= tohtml(rawurlencode($_SESSION["DNS_SYSTEM"])) ?>/" class="u-ml5">
								<i class="bi bi-pencil icon-orange"></i>
							</a>
						</p>
						<p>
							<?= tohtml( "Clúster de DNS") ?>:
							<span class="u-ml5">
								<?= tohtml($v_dns_cluster == "yes" ? "Sí" : "No") ?>
							</span>
						</p>
						<?php if ($v_dns_cluster == "yes") {
							$i = 0;
							foreach ($dns_cluster as $key => $value) {
								$i++;
							?>
							<div>
								<label for="v_dns_remote_host" class="form-label">
									<?= tohtml( "Servidor" . " #" . $i) ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_dns_remote_host"
									id="v_dns_remote_host"
									value="<?= tohtml($key) ?>"
									disabled
								>
							</div>
						<?php } } ?>
					</div>
				</details>
			<?php } ?>

			<!-- Mail Server section -->
			<?php if (!empty($_SESSION["MAIL_SYSTEM"])) { ?>
				<details class="box-collapse u-mb10">
					<summary class="box-collapse-header">
						<i class="bi bi-envelope-paper u-mr10"></i><?= tohtml( "Servidor de correo") ?>
					</summary>
					<div class="box-collapse-content">
						<p>
							<?= tohtml( "Servidor de correo") ?>:
							<span class="u-ml5">
								<?= tohtml($_SESSION["MAIL_SYSTEM"]) ?>
							</span>
							<a href="/edit/server/<?= tohtml(rawurlencode($_SESSION["MAIL_SYSTEM"])) ?>/" class="u-ml5">
								<i class="bi bi-pencil icon-orange"></i>
							</a>
						</p>
						<?php if (!empty($_SESSION["ANTIVIRUS_SYSTEM"])) { ?>
							<p>
								<?= tohtml( "Antivirus") ?>:
								<span class="u-ml5">
									<?= tohtml($_SESSION["ANTIVIRUS_SYSTEM"]) ?>
								</span>
								<a href="/edit/server/<?= tohtml(rawurlencode($_SESSION["ANTIVIRUS_SYSTEM"])) ?>/" class="u-ml5">
									<i class="bi bi-pencil icon-orange"></i>
								</a>
							</p>
						<?php } ?>
						<?php if (!empty($_SESSION["ANTISPAM_SYSTEM"])) { ?>
							<p>
								<?= tohtml( "Filtro de Spam") ?>:
								<span class="u-ml5">
									<?= tohtml($_SESSION["ANTISPAM_SYSTEM"]) ?>
								</span>
								<a href="/edit/server/<?= tohtml(rawurlencode($_SESSION["ANTISPAM_SYSTEM"])) ?>/" class="u-ml5">
									<i class="bi bi-pencil icon-orange"></i>
								</a>
							</p>
						<?php } ?>
						<?php if ($_SESSION["WEBMAIL_SYSTEM"]) { ?>
							<div class="u-mt15 u-mb10">
								<label for="v_webmail_alias" class="form-label">
									<?= tohtml( "Alias del Webmail") ?>
									<span x-cloak x-text="`${webmailAlias}.example.com`" class="hint"></span>
								</label>
								<input
									x-model="webmailAlias"
									type="text"
									class="form-control"
									name="v_webmail_alias"
									id="v_webmail_alias"
								>
							</div>
						<?php } ?>
						<div class="form-check u-mt20">
							<input
								x-model="hasSmtpRelay"
								class="form-check-input"
								type="checkbox"
								name="v_smtp_relay"
								id="v_smtp_relay"
							>
							<label for="v_smtp_relay">
								<?= tohtml( "Reenviador SMTP global") ?>
							</label>
						</div>
						<div
							x-cloak
							x-show="hasSmtpRelay"
							class="u-pl30 u-mt20"
						>
							<div class="u-mb10">
								<label for="v_smtp_relay_host" class="form-label">
									<?= tohtml( "Servidor") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_smtp_relay_host"
									id="v_smtp_relay_host"
									value="<?= tohtml(trim($v_smtp_relay_host, "'")) ?>"
								>
							</div>
							<div class="u-mb10">
								<label for="v_smtp_relay_port" class="form-label">
									<?= tohtml( "Puerto") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_smtp_relay_port"
									id="v_smtp_relay_port"
									value="<?= tohtml(trim($v_smtp_relay_port, "'")) ?>"
								>
							</div>
							<div class="u-mb10">
								<label for="v_smtp_relay_user" class="form-label">
									<?= tohtml( "Nombre de Usuario") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_smtp_relay_user"
									id="v_smtp_relay_user"
									value="<?= tohtml(trim($v_smtp_relay_user, "'")) ?>"
								>
							</div>
							<div class="u-mb10">
								<label for="v_smtp_relay_pass" class="form-label">
									<?= tohtml( "Contraseña") ?>
								</label>
								<div class="u-pos-relative">
									<input
										type="text"
										class="form-control js-password-input"
										name="v_smtp_relay_pass"
										id="v_smtp_relay_pass"
									>
								</div>
							</div>
						</div>
					</div>
				</details>
			<?php } ?>

			<!-- Databases section -->
			<?php if (!empty($_SESSION["DB_SYSTEM"])) { ?>
				<details class="box-collapse u-mb10">
					<summary class="box-collapse-header">
						<i class="bi bi-database u-mr10"></i><?= tohtml( "Bases de datos") ?>
					</summary>
					<div class="box-collapse-content">
						<div class="u-mb10">
							<p>
								<?= tohtml( "Soporte MySQL") ?>:
								<span class="u-ml5">
									<?= tohtml($v_mysql == "yes" ? "Sí" : "No") ?>
								</span>
								<a href="/edit/server/mysql/" class="u-ml5">
									<i class="bi bi-pencil icon-orange"></i>
								</a>
							</p>
						</div>
						<!-- MySQL / MariaDB Options-->
						<?php if ($v_mysql == "yes") { ?>
							<div class="u-mb20">
								<label for="v_mysql_url" class="form-label">
									<?= tohtml( "Alias de phpMyAdmin") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_mysql_url"
									id="v_mysql_url"
										value="<?= tohtml($_SESSION["DB_PMA_ALIAS"]) ?>"
								>
							</div>
							<div class="u-mb10">
								<label for="v_phpmyadmin_key" class="form-label">
									<?= tohtml( "Inicio de sesión único") ?>
									<span class="hint">
										<a
											href="https://hestiacp.com/docs/server-administration/databases.html"
											target="_blank"
										>
											(<?= tohtml( "Más información") ?>)
										</a>
									</span>
								</label>
								<select
									class="form-select"
									name="v_phpmyadmin_key"
									id="v_phpmyadmin_key"
									<?php $_SESSION["API"] != "yes" ? "disabled" : ""; ?>
								>
									<option value="no">
										<?= tohtml( "Desactivado") ?>
									</option>
									<option value="yes" <?= tohtml($_SESSION["PHPMYADMIN_KEY"] != "" ? "selected" : "") ?>>
										<?= tohtml( "Activado") ?>
									</option>
								</select>
							</div>
							<div class="u-mb10">
								<label for="v_pma_restrict" class="form-label">
									<?= tohtml( "Restringir phpMyAdmin a inicio de sesión de Hestia") ?>
									<span class="hint">
										<?= tohtml( "Bloquea el formulario de inicio de sesión propio de phpMyAdmin; sólo se puede acceder a través del enlace phpMyAdmin dentro de Hestia (requiere SSO arriba).") ?>
									</span>
								</label>
								<select
									class="form-select"
									name="v_pma_restrict"
									id="v_pma_restrict"
									<?php echo $_SESSION["PHPMYADMIN_KEY"] == "" ? "disabled" : ""; ?>
								>
									<option value="no">
										<?= tohtml( "Desactivado") ?>
									</option>
									<option value="yes" <?= tohtml($_SESSION["PMA_RESTRICT_ACCESS"] == "yes" ? "selected" : "") ?>>
										<?= tohtml( "Activado") ?>
									</option>
								</select>
							</div>
							<?php
								$i = 0;
								foreach ($v_mysql_hosts as $value) {
									$i++;
							?>
							<div class="u-pl30">
								<div class="u-mb10">
									<label for="v_mysql_host" class="form-label">
										<?= tohtml( "Servidor" . " #" . $i) ?>
									</label>
									<input
										type="text"
										class="form-control"
										name="v_mysql_host"
										id="v_mysql_host"
										value="<?= tohtml($value["HOST"]) ?>"
										disabled
									>
								</div>
								<div class="u-mb10">
									<label for="v_mysql_password" class="form-label">
										<?= tohtml( "Contraseña") ?>
									</label>
									<div class="u-pos-relative">
										<input
											type="text"
											class="form-control js-password-input"
											name="v_mysql_password"
											id="v_mysql_password"
										>
									</div>
								</div>
								<div class="u-mb10">
									<label for="v_mysql_max" class="form-label">
										<?= tohtml( "Número máximo de Bases de datos") ?>
									</label>
									<input
										type="text"
										class="form-control"
										name="v_mysql_max"
										id="v_mysql_max"
										value="<?= tohtml($value["MAX_DB"]) ?>"
										disabled
									>
								</div>
								<div class="u-mb10">
									<label for="v_mysql_current" class="form-label">
										<?= tohtml( "Número actual de bases de datos") ?>
									</label>
									<input
										type="text"
										class="form-control"
										name="v_mysql_current"
										id="v_mysql_current"
										value="<?= tohtml($value["U_DB_BASES"]) ?>"
										disabled
									>
								</div>
							</div>
						<?php } } ?>
						<!-- PostgreSQL Options-->
						<?php if ($v_pgsql == "yes") { ?>
							<div class="u-mb10">
								<p>
									<?= tohtml( "Soporte PostgreSQL") ?>:
									<span class="u-ml5">
										<?= tohtml($v_pgsql == "yes" ? "Sí" : "No") ?>
									</span>
									<a href="/edit/server/postgresql/" class="u-ml5">
										<i class="bi bi-pencil icon-orange"></i>
									</a>
								</p>
							</div>
							<div class="u-mb20">
								<label for="v_pgsql_url" class="form-label">
									<?= tohtml( "Alias de phpPgAdmin") ?>
								</label>
								<input type="text" class="form-control" name="v_pgsql_url" id="v_pgsql_url" value="<?= tohtml($_SESSION["DB_PGA_ALIAS"]) ?>">
							</div>
						<?php } ?>
						<?php if ($v_pgsql == "yes") {
							$i = 0;
							foreach ($v_pgsql_hosts as $value) {
								$i++;
							?>
							<div class="u-pl30">
								<div class="u-mb10">
									<label for="v_pgsql_host" class="form-label"><?= tohtml( "Servidor" . " #" . $i) ?></label>
									<input type="text" class="form-control" name="v_pgsql_host" id="v_pgsql_host" value="<?= tohtml($value["HOST"]) ?>" disabled>
								</div>
								<div class="u-mb10">
									<label for="v_psql_max" class="form-label">
										<?= tohtml( "Número máximo de Bases de datos") ?>
									</label>
									<input type="text" class="form-control" name="v_psql_max" id="v_psql_max" value="<?= tohtml($value["MAX_DB"]) ?>" disabled>
								</div>
								<div class="u-mb10">
									<label for="v_pgsql_max" class="form-label">
										<?= tohtml( "Número actual de bases de datos") ?>
									</label>
									<input type="text" class="form-control" name="v_pgsql_max" id="v_pgsql_max" value="<?= tohtml($value["U_DB_BASES"]) ?>" disabled>
								</div>
							</div>
						<?php }} ?>
					</div>
				</details>
			<?php } ?>

			<!-- Backups section -->
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-arrow-counterclockwise u-mr10"></i><?= tohtml( "Respaldos") ?>
				</summary>
				<div class="box-collapse-content">
					<div class="u-mb10">
						<label for="v_backup" class="form-label">
							<?= tohtml( "Respaldo Local") ?>
						</label>
						<select class="form-select" name="v_backup" id="v_backup">
							<option value="no">
								<?= tohtml( "No") ?>
							</option>
							<option value="yes" <?= tohtml($v_backup == "yes" ? "selected" : "") ?>>
								<?= tohtml( "Sí") ?>
							</option>
						</select>
					</div>
					<div class="u-mb10">
						<label for="v_backup_mode" class="form-label">
							<?= tohtml( "Compresión") ?>
							<a
								href="https://hestiacp.com/docs/server-administration/backup-restore.html#what-is-the-difference-between-zstd-and-gzip"
								target="_blank"
								class="u-ml5"
							>
								<i class="bi bi-question-circle"></i>
							</a>
						</label>
						<select class="form-select" name="v_backup_mode" id="v_backup_mode">
							<option value="gzip">
								gzip
							</option>
							<option value="zstd" <?= tohtml($v_backup_mode == "zstd" ? "selected" : "") ?>>
								zstd
							</option>
						</select>
					</div>
					<div class="u-mb10">
						<label for="v_backup_gzip" class="form-label">
							<?= tohtml( "Nivel de Compresión") ?>
							<a
								href="https://hestiacp.com/docs/server-administration/backup-restore.html#what-is-the-optimal-compression-ratio"
								target="_blank"
								class="u-ml5"
							>
								<i class="bi bi-question-circle"></i>
							</a>
						</label>
						<select class="form-select" name="v_backup_gzip" id="v_backup_gzip">
							<?php for ($level = 1; $level < 20; $level++) { ?>
								<option
									value="<?= tohtml($level) ?>"
									<?= tohtml($v_backup_gzip == $level ? "selected" : "") ?>
								>
									<?= tohtml($level) ?>
									<?= tohtml($level > 9 ? "(" . "Solo zstd" . ")" : "") ?>
								</option>
							<?php } ?>
						</select>
					</div>
					<div class="u-mb20">
						<label for="v_backup_dir" class="form-label">
							<?= tohtml( "Directorio") ?>
							<a
								href="https://hestiacp.com/docs/server-administration/backup-restore.html#how-to-change-default-backup-folder"
								target="_blank"
								class="u-ml5"
							>
								<i class="bi bi-question-circle"></i>
							</a>
						</label>
						<input
							type="text"
							class="form-control"
							name="v_backup_dir"
							id="v_backup_dir"
							value="<?= tohtml(trim($v_backup_dir, "'")) ?>"
							disabled
						>
					</div>
					<div class="form-check">
						<input
							x-model="remoteBackupEnabled"
							class="form-check-input"
							type="checkbox"
							name="v_backup_remote_adv"
							id="v_backup_remote_adv"
						>
						<label for="v_backup_remote_adv">
							<?= tohtml( "Respaldo Remoto") ?>
						</label>
					</div>
					<div x-cloak x-show="remoteBackupEnabled" class="u-pl30 u-mt20">
						<div class="u-mb10">
							<label for="backup_type" class="form-label">
								<?= tohtml( "Protocolo") ?>
								<a
									href="https://hestiacp.com/docs/server-administration/backup-restore.html#what-kind-of-protocols-are-currently-supported"
									target="_blank"
									class="u-ml5"
								>
									<i class="bi bi-question-circle"></i>
								</a>
							</label>
							<select
								x-model="backupType"
								class="form-select"
								name="v_backup_type"
								id="backup_type"
							>
								<option value="ftp">
									FTP
								</option>
								<option value="sftp">
									SFTP
								</option>
								<option value="b2">
									Backblaze
								</option>
								<option value="rclone">
									Rclone
								</option>
							</select>
						</div>
						<div x-cloak x-show="backupType == 'ftp' || backupType == 'sftp' || backupType == ''">
							<div class="u-mb10">
								<label for="v_backup_host" class="form-label">
									<?= tohtml( "Servidor") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_backup_host"
									id="v_backup_host"
									value="<?= tohtml(trim($v_backup_host, "'")) ?>"
								>
							</div>
							<div class="u-mb20">
								<label for="v_backup_port" class="form-label">
									<?= tohtml( "Puerto") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_backup_port"
									id="v_backup_port"
									value="<?= tohtml(trim($v_backup_port, "'")) ?>"
								>
							</div>
							<div class="u-mb10">
								<label for="v_backup_username" class="form-label">
									<?= tohtml( "Nombre de Usuario") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_backup_username"
									id="v_backup_username"
									value="<?= tohtml(trim($v_backup_username, "'")) ?>"
								>
							</div>
							<div class="u-mb20">
								<label for="v_backup_password" class="form-label">
									<?= tohtml( "Contraseña") ?>
								</label>
								<div class="u-pos-relative">
									<input
										type="text"
										class="form-control js-password-input"
										name="v_backup_password"
										id="v_backup_password"
										value="<?= tohtml(trim($v_backup_password, "'")) ?>"
									>
								</div>
							</div>
							<div class="u-mb10">
								<label for="v_backup_bpath" class="form-label">
									<?= tohtml( "Directorio") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_backup_bpath"
									id="v_backup_bpath"
									value="<?= tohtml(trim($v_backup_bpath, "'")) ?>"
								>
							</div>
						</div>
						<div x-cloak x-show="backupType == 'b2'">
							<div class="u-mb10">
								<label for="v_backup_bucket" class="form-label">
									Bucket
								</label>
								<input
									type="text"
									class="form-control"
									name="v_backup_bucket"
									id="v_backup_bucket"
									value="<?= tohtml(trim($v_backup_bucket, "'")) ?>"
								>
							</div>
							<div class="u-mb10">
								<label for="v_backup_application_id" class="form-label">
									Key ID
								</label>
								<input
									type="text"
									class="form-control"
									name="v_backup_application_id"
									id="v_backup_application_id"
									value="<?= tohtml(trim($v_backup_application_id, "'")) ?>"
								>
							</div>
							<div class="u-mb10">
								<label for="v_backup_application_key" class="form-label">
									Application Key
								</label>
								<input
									type="text"
									class="form-control"
									name="v_backup_application_key"
									id="v_backup_application_key"
									value="<?= tohtml(trim($v_backup_application_key, "'")) ?>"
								>
							</div>
						</div>
						<div x-cloak x-show="backupType == 'rclone'">
							<div class="u-mb10">
								<label for="v_rclone_host" class="form-label">
									<?= tohtml( "Servidor") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_rclone_host"
									id="v_rclone_host"
									value="<?= tohtml(trim($v_rclone_host, "'")) ?>"
								>
							</div>
							<div class="u-mb10">
								<label for="v_rclone_path" class="form-label">
									<?= tohtml( "Directorio") ?>
								</label>
								<input
									type="text"
									class="form-control"
									name="v_rclone_path"
									id="v_rclone_path"
									value="<?= tohtml(trim($v_rclone_path, "'")) ?>"
								>
							</div>
						</div>
					</div>
				</div>
			</details>
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-arrow-repeat u-mr10"></i><?= tohtml( "Copias de seguridad incrementales") ?>
				</summary>
				<div class="box-collapse-content">
					<div class="u-mb10">
						<label for="v_backup_incremental" class="form-label">
							<?= tohtml( "Habilitar respaldo incremental") ?>
						</label>
						<select class="form-select" name="v_backup_incremental" id="v_backup_incremental" x-model="incrementalBackups">
							<option value="no">
								<?= tohtml( "No") ?>
							</option>
							<option value="yes" <?= tohtml($v_backup_incremental == "yes" ? "selected" : "") ?>>
								<?= tohtml( "Sí") ?>
							</option>
						</select>
					</div>
						<div x-cloak x-show="incrementalBackups == 'yes'">
						<div class="u-mb10">
							<label for="v_repo" class="form-label">
								<?= tohtml( "Repositorio") ?>
							</label>
							<input
								type="text"
								class="form-control"
								name="v_repo"
								id="v_repo"
								value="<?= tohtml(trim($v_repo, "'")) ?>"
							>
						</div>
						<div class="u-mb10">
							<label for="v_repo" class="form-label">
								<?= tohtml( "Instantáneas") ?>
							</label>
							<input
								type="text"
								class="form-control"
								name="v_snapshots"
								id="v_snapshots"
								value="<?= tohtml(trim($v_snapshots, "'")) ?>"
							>
						</div>
						<div class="u-mb10">
							<label for="v_repo" class="form-label">
								<?= tohtml( "Mantener últimas copias diarias") ?>
							</label>
							<input
								type="text"
								class="form-control"
								name="v_keep_daily"
								id="v_keep_daily"
								value="<?= tohtml(trim($v_keep_daily, "'")) ?>"
							>
						</div>
						<div class="u-mb10">
							<label for="v_repo" class="form-label">
								<?= tohtml( "Mantener últimas copias semanales") ?>
							</label>
							<input
								type="text"
								class="form-control"
								name="v_keep_weekly"
								id="v_keep_weekly"
								value="<?= tohtml(trim($v_keep_weekly, "'")) ?>"
							>
						</div>
						<div class="u-mb10">
							<label for="v_repo" class="form-label">
								<?= tohtml( "Mantener últimas copias mensuales") ?>
							</label>
							<input
								type="text"
								class="form-control"
								name="v_keep_monthly"
								id="v_keep_monthly"
								value="<?= tohtml(trim($v_keep_monthly, "'")) ?>"
							>
						</div>
						<div class="u-mb10">
							<label for="v_repo" class="form-label">
								<?= tohtml( "Mantener últimas copias anuales") ?>
							</label>
							<input
								type="text"
								class="form-control"
								name="v_keep_yearly"
								id="v_keep_yearly"
								value="<?= tohtml(trim($v_keep_yearly, "'")) ?>"
							>
						</div>
					</div>
				</div>
			</details>

			<!-- SSL section -->
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-lock u-mr10"></i><?= tohtml( "SSL") ?>
				</summary>
				<div class="box-collapse-content">
					<div class="u-mb20">
						<label for="v_ssl_crt" class="form-label">
							<?= tohtml( "Certificado SSL") ?>
							<span id="generate-csr">
								/
								<a
									class="form-link"
									href="/generate/ssl/?<?= tohtml(http_build_query(["domain" => trim($v_hostname, '"')])) ?>"
									target="_blank"
								>
									<?= tohtml( "Generar Certificado SSL Autofirmado") ?>
								</a>
							</span>
						</label>
						<textarea
							class="form-control u-min-height100 u-console"
							name="v_ssl_crt"
							id="v_ssl_crt"
						><?= tohtml(trim($v_ssl_crt, "'")) ?></textarea>
					</div>
					<div class="u-mb20">
						<label for="v_ssl_key" class="form-label">
							<?= tohtml( "Clave privada SSL") ?>
						</label>
						<textarea
							class="form-control u-min-height100 u-console"
							name="v_ssl_key"
							id="v_ssl_key"
						><?= tohtml(trim($v_ssl_key, "'")) ?></textarea>
					</div>
					<ul class="values-list">
						<li class="values-list-item">
							<span class="values-list-label"><?= tohtml( "Expedido a") ?></span>
							<span class="values-list-value"><?= tohtml($v_ssl_subject) ?></span>
						</li>
						<?php if ($v_ssl_aliases) { ?>
							<li class="values-list-item">
								<span class="values-list-label"><?= tohtml( "Alternar") ?></span>
								<span class="values-list-value"><?= tohtml($v_ssl_aliases) ?></span>
							</li>
						<?php } ?>
						<li class="values-list-item">
							<span class="values-list-label"><?= tohtml( "No antes de") ?></span>
							<span class="values-list-value"><?= tohtml($v_ssl_not_before) ?></span>
						</li>
						<li class="values-list-item">
							<span class="values-list-label"><?= tohtml( "No después de") ?></span>
							<span class="values-list-value"><?= tohtml($v_ssl_not_after) ?></span>
						</li>
						<li class="values-list-item">
							<span class="values-list-label"><?= tohtml( "Firma") ?></span>
							<span class="values-list-value"><?= tohtml($v_ssl_signature) ?></span>
						</li>
						<li class="values-list-item">
							<span class="values-list-label"><?= tohtml( "Tamaño de la Clave") ?></span>
							<span class="values-list-value"><?= tohtml($v_ssl_pub_key) ?></span>
						</li>
						<li class="values-list-item">
							<span class="values-list-label"><?= tohtml( "Expedido por") ?></span>
							<span class="values-list-value"><?= tohtml($v_ssl_issuer) ?></span>
						</li>
					</ul>
				</div>
			</details>

			<!-- Security section -->
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-key u-mr10"></i><?= tohtml( "Seguridad") ?>
				</summary>
				<div class="box-collapse-content">

					<details class="collapse">
						<summary class="collapse-header">
							<?= tohtml( "Sistema") ?>
						</summary>
						<div class="collapse-content">
							<h3 class="u-mb10">
								<?= tohtml( "API") ?>
							</h3>
							<div class="u-mb10">
								<label for="v_api_system" class="form-label">
									<?= tohtml( "Habilitar acceso a la API") ?>
								</label>
								<select x-model="apiSystem" class="form-select" name="v_api_system" id="v_api_system">
									<option value="0">
										<?= tohtml( "Desactivado") ?>
									</option>
									<option value="1">
										<?= tohtml( "Habilitado para administrador (admin)") ?>
									</option>
									<option value="2">
										<?= tohtml( "Habilitado para todos los usuarios") ?>
									</option>
								</select>
							</div>
							<div class="u-mb10">
								<label for="v_api" class="form-label">
									<?= tohtml( "Habilitar acceso legacy a la API") ?>
								</label>
								<select x-model="legacyApi" class="form-select" name="v_api" id="v_api">
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no">
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<div x-cloak x-show="legacyApi === 'yes' || apiSystem > 0">
								<div class="u-mb10">
									<label for="v_api_allowed_ip" class="form-label u-side-by-side">
										<?= tohtml( "Direcciones IP permitidas para la API") ?>
										<span class="optional">1 IP address per line</span>
									</label>
									<textarea class="form-control" name="v_api_allowed_ip" id="v_api_allowed_ip"><?php
											foreach (explode(",", $_SESSION["API_ALLOWED_IP"]) as $ip) {
												echo trim($ip)."\n";
											}
										?></textarea>
								</div>
							</div>
							<h3 class="u-mt20 u-mb10">
								<?= tohtml( "Entrar") ?>
							</h3>
							<div class="u-mb10">
								<label for="v_login_style" class="form-label">
									<?= tohtml( "Estilo de pantalla de entrada") ?>
								</label>
								<select class="form-select" name="v_login_style" id="v_login_style">
									<option value="default">
										<?= tohtml( "Por defecto") ?>
									</option>
									<option value="old" <?= tohtml($_SESSION["LOGIN_STYLE"] == "old" ? "selected" : "") ?>>
										<?= tohtml( "Estilo antiguo") ?>
									</option>
								</select>
							</div>
							<div class="u-mb10">
								<label for="v_policy_system_password_reset" class="form-label">
									<?= tohtml( "Permitir a los usuarios restablecer su contraseña") ?>
								</label>
								<select
									class="form-select"
									name="v_policy_system_password_reset"
									id="v_policy_system_password_reset"
								>
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option
										value="no"
										<?= tohtml($_SESSION["POLICY_SYSTEM_PASSWORD_RESET"] == "no" ? "selected" : "") ?>
									>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<div class="u-mb20">
								<label for="v_inactive_session_timeout" class="form-label">
									<?= tohtml( "Tiempo de espera para sesiones inactivas") ?> (<?= tohtml( "Minutos") ?>)
								</label>
								<input
									type="text"
									class="form-control"
									name="v_inactive_session_timeout"
									id="v_inactive_session_timeout"
									value="<?= tohtml(trim($_SESSION["INACTIVE_SESSION_TIMEOUT"], "'")) ?>"
								>
							</div>
							<div class="u-mb10">
								<label for="v_policy_csrf_strictness" class="form-label">
									<?= tohtml( "Prevenir CSRF") ?>
								</label>
								<select
									class="form-select"
									name="v_policy_csrf_strictness"
									id="v_policy_csrf_strictness"
								>
									<option value="0">
										<?= tohtml( "Desactivado") ?>
									</option>
									<option value="1"	<?= tohtml($_SESSION["POLICY_CSRF_STRICTNESS"] == "1" ? "selected" : "") ?>>
										<?= tohtml( "Activado") ?>
									</option>
									<option value="2"	<?= tohtml($_SESSION["POLICY_CSRF_STRICTNESS"] == "2" ? "selected" : "") ?>>
										<?= tohtml( "Estricto") ?>
									</option>
								</select>
							</div>
						</div>
					</details>

					<?php if ($_SESSION["userContext"] === "admin" && $_SESSION["user"] === $_SESSION["ROOT_USER"]) { ?>
						<details class="collapse">
							<summary class="collapse-header">
								<?= tohtml( "Protección del Sistema") ?>
							</summary>
							<div class="collapse-content">
								<h3 class="u-mb10">
									<?= tohtml( "Cuenta del administrador del sistema") ?>
								</h3>
								<div class="u-mb10">
									<label for="v_policy_system_protected_admin" class="form-label">
										<?= tohtml( "Restringir acceso a solo lectura para otros administradores") ?>
									</label>
									<select
										class="form-select"
										name="v_policy_system_protected_admin"
										id="v_policy_system_protected_admin"
									>
										<option value="yes">
											<?= tohtml( "Sí") ?>
										</option>
										<option value="no" <?= tohtml($_SESSION["POLICY_SYSTEM_PROTECTED_ADMIN"] !== "yes" ? "selected" : "") ?>>
											<?= tohtml( "No") ?>
										</option>
									</select>
								</div>
								<div class="u-mb10">
									<label for="v_policy_system_hide_admin" class="form-label">
										<?= tohtml( "Ocultar cuenta a otros administradores") ?>
									</label>
									<select
										class="form-select"
										name="v_policy_system_hide_admin"
										id="v_policy_system_hide_admin"
									>
										<option value="yes">
											<?= tohtml( "Sí") ?>
										</option>
										<option value="no" <?= tohtml($_SESSION["POLICY_SYSTEM_HIDE_ADMIN"] !== "yes" ? "selected" : "") ?>>
											<?= tohtml( "No") ?>
										</option>
									</select>
								</div>
								<div class="u-mb10">
									<label for="v_policy_system_hide_services" class="form-label">
										<?= tohtml( "No permitir a otros administradores acceder a la configuración del servidor") ?>
									</label>
									<select
										class="form-select"
										name="v_policy_system_hide_services"
										id="v_policy_system_hide_services"
									>
										<option value="yes">
											<?= tohtml( "Sí") ?>
										</option>
										<option value="no" <?= tohtml($_SESSION["POLICY_SYSTEM_HIDE_SERVICES"] !== "yes" ? "selected" : "") ?>>
											<?= tohtml( "No") ?>
										</option>
									</select>
								</div>
							</div>
						</details>
					<?php } ?>

					<details class="collapse">
						<summary class="collapse-header">
							<?= tohtml( "Políticas") ?>
						</summary>
						<div class="collapse-content">
							<h3 class="u-mb10">
								<?= tohtml( "Usuarios") ?>
							</h3>
							<div class="u-mb10">
								<label for="v_policy_user_edit_details" class="form-label">
									<?= tohtml( "Permitir a los usuarios editar los detalles de su cuenta") ?>
								</label>
								<select
									class="form-select"
									name="v_policy_user_edit_details"
									id="v_policy_user_edit_details"
								>
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no" <?= tohtml($_SESSION["POLICY_USER_EDIT_DETAILS"] == "no" ? "selected" : "") ?>>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<div class="u-mb10">
								<label for="v_policy_user_edit_web_templates" class="form-label">
									<?= tohtml( "Permitir a los usuarios cambiar plantillas cuando editan dominios web") ?>
								</label>
								<select class="form-select" name="v_policy_user_edit_web_templates" id="v_policy_user_edit_web_templates">
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no" <?= tohtml($_SESSION["POLICY_USER_EDIT_WEB_TEMPLATES"] == "no" ? "selected" : "") ?>>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<div class="u-mb10">
								<label for="v_policy_user_edit_dns_templates" class="form-label">
									<?= tohtml( "Permitir a los usuarios cambiar plantillas cuando editan zonas DNS") ?>
								</label>
								<select
									class="form-select"
									name="v_policy_user_edit_dns_templates"
									id="v_policy_user_edit_dns_templates"
								>
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no" <?= tohtml($_SESSION["POLICY_USER_EDIT_DNS_TEMPLATES"] == "no" ? "selected" : "") ?>>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<div class="u-mb10">
								<label for="v_policy_user_view_logs" class="form-label">
									<?= tohtml( "Permitir a los usuarios ver el historial de Acciones y Acceso") ?>
								</label>
								<select
									class="form-select"
									name="v_policy_user_view_logs"
									id="v_policy_user_view_logs"
								>
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no" <?= tohtml($_SESSION["POLICY_USER_VIEW_LOGS"] == "no" ? "selected" : "") ?>>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<div class="u-mb10">
								<label for="v_policy_user_delete_logs" class="form-label">
									<?= tohtml( "Permitir a los usuarios eliminar el historial de acceso") ?>
								</label>
								<select
									class="form-select"
									name="v_policy_user_delete_logs"
									id="v_policy_user_delete_logs"
								>
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no" <?= tohtml($_SESSION["POLICY_USER_DELETE_LOGS"] == "no" ? "selected" : "") ?>>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<?php if ($_SESSION["POLICY_SYSTEM_ENABLE_BACON"] === "true") { ?>
								<div class="u-mb10">
									<label for="v_policy_user_view_suspended" class="form-label">
										<?= tohtml( "Permitir a los usuarios suspendidos acceder en modo sólo lectura") ?>
										<span class="hint">(<?= tohtml( "Vista previa") ?>)</span>
									</label>
									<select
										class="form-select"
										name="v_policy_user_view_suspended"
										id="v_policy_user_view_suspended"
									>
										<option value="yes">
											<?= tohtml( "Sí") ?>
										</option>
										<option value="no" <?= tohtml($_SESSION["POLICY_USER_VIEW_SUSPENDED"] == "no" ? "selected" : "") ?>>
											<?= tohtml( "No") ?>
										</option>
									</select>
								</div>
							<?php } ?>
							<div class="u-mb10">
								<label for="v_policy_backup_suspended_users" class="form-label">
									<?= tohtml( "Permitir a usuarios suspendidos crear nuevas copias de seguridad") ?>
								</label>
								<select
									class="form-select"
									name="v_policy_backup_suspended_users"
									id="v_policy_backup_suspended_users"
								>
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no" <?= tohtml($_SESSION["POLICY_BACKUP_SUSPENDED_USERS"] == "no" ? "selected" : "") ?>>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<div class="u-mb10">
								<label for="v_policy_sync_error_documents" class="form-label">
									<?= tohtml( "Error de sincronización de plantillas de documento al reconstruir el usuario") ?>
								</label>
								<select
									class="form-select"
									name="v_policy_sync_error_documents"
									id="v_policy_sync_error_documents"
								>
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no" <?= tohtml($_SESSION["POLICY_SYNC_ERROR_DOCUMENTS"] == "no" ? "selected" : "") ?>>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<div class="u-mb10">
								<label for="v_policy_sync_skeleton" class="form-label">
									<?= tohtml( "Sincronizar plantillas base") ?>
								</label>
								<select
									class="form-select"
									name="v_policy_sync_skeleton"
									id="v_policy_sync_skeleton"
								>
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no" <?= tohtml($_SESSION["POLICY_SYNC_SKELETON"] == "no" ? "selected" : "") ?>>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
							<h3 class="u-mt20 u-mb10">
								<?= tohtml( "Dominios") ?>
							</h3>
							<div class="u-mb10">
								<label for="v_enforce_subdomain_ownership" class="form-label">
									<?= tohtml( "Garantizar la propiedad de subdominios") ?>
								</label>
								<select
									class="form-select"
									name="v_enforce_subdomain_ownership"
									id="v_enforce_subdomain_ownership"
								>
									<option value="yes">
										<?= tohtml( "Sí") ?>
									</option>
									<option value="no" <?= tohtml($_SESSION["ENFORCE_SUBDOMAIN_OWNERSHIP"] == "no" ? "selected" : "") ?>>
										<?= tohtml( "No") ?>
									</option>
								</select>
							</div>
						</div>
					</details>

				</div>
			</details>

			<!-- Plugins section -->
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-puzzle u-mr10"></i><?= tohtml( "Extensiones") ?>
				</summary>
				<div class="box-collapse-content">
					<div class="u-mb10">
						<label for="v_plugin_app_installer" class="form-label">
							<?= tohtml( "Instalador rápido de aplicaciones") ?>
						</label>
						<select class="form-select" name="v_plugin_app_installer" id="v_plugin_app_installer">
							<option value="false">
								<?= tohtml( "No") ?>
							</option>
							<option value="true" <?= tohtml($_SESSION["PLUGIN_APP_INSTALLER"] == "true" ? "selected" : "") ?>>
								<?= tohtml( "Sí") ?>
							</option>
						</select>
					</div>
					<div class="u-mb10">
						<label for="v_filemanager" class="form-label">
							<?= tohtml( "Administrador de Archivos") ?>
						</label>
						<select class="form-select" name="v_filemanager" id="v_filemanager">
							<option value="false">
								<?= tohtml( "No") ?>
							</option>
							<option value="true" <?= tohtml($_SESSION["FILE_MANAGER"] == "true" ? "selected" : "") ?>>
								<?= tohtml( "Sí") ?>
							</option>
						</select>
					</div>
					<div class="u-mb10">
						<label for="v_web_terminal" class="form-label">
							<?= tohtml( "Terminal Web") ?>
						</label>
						<select class="form-select" name="v_web_terminal" id="v_web_terminal">
							<option value="false">
								<?= tohtml( "No") ?>
							</option>
							<option value="true" <?= tohtml($_SESSION["WEB_TERMINAL"] == "true" ? "selected" : "") ?>>
								<?= tohtml( "Sí") ?>
							</option>
						</select>
					</div>
					<div class="u-mb10">
						<label for="v_resources_limit" class="form-label">
							<?= tohtml( "Limitar Recursos del Sistema") ?>
						</label>
						<select class="form-select" name="v_resources_limit" id="v_resources_limit">
							<option value="no">
								<?= tohtml( "No") ?>
							</option>
							<option value="yes" <?= tohtml($_SESSION["RESOURCES_LIMIT"] == "yes" ? "selected" : "") ?>>
								<?= tohtml( "Sí") ?>
							</option>
						</select>
					</div>
					<div class="u-mb10">
						<label for="v_quota" class="form-label">
							<?= tohtml( "Cuota de Disco del Sistema de Archivos") ?>
						</label>
						<select class="form-select" name="v_quota" id="v_quota">
							<option value="no">
								<?= tohtml( "No") ?>
							</option>
							<option value="yes" <?= tohtml($_SESSION["DISK_QUOTA"] == "yes" ? "selected" : "") ?>>
								<?= tohtml( "Sí") ?>
							</option>
						</select>
					</div>
					<div class="u-mb10">
						<label for="v_firewall" class="form-label">
							<?= tohtml( "Cortafuegos") ?>
						</label>
						<select class="form-select" name="v_firewall" id="v_firewall">
							<option value="no">
								<?= tohtml( "No") ?>
							</option>
							<option value="yes" <?= tohtml($_SESSION["FIREWALL_SYSTEM"] == "iptables" ? "selected" : "") ?>>
								<?= tohtml( "Sí") ?>
							</option>
						</select>
					</div>
				</div>
			</details>
		</div>
	</form>
</div>
<!-- End form -->
