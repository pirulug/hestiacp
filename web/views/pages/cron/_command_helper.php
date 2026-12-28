<?php
$cron_home_dir = $cron_home_dir ?? ("/home/" . ($user_plain ?? ""));
$cron_user_param = $cron_user_param ?? "";
$cron_php_versions = is_array($cron_php_versions ?? null) ? $cron_php_versions : [];
$cron_web_domains = is_array($cron_web_domains ?? null) ? $cron_web_domains : [];
$cron_cmd_value = $cron_cmd_value ?? "";
?>
<div
	class="u-mb20 cron-command-helper js-cron-command-helper"
	data-home="<?= tohtml($cron_home_dir) ?>"
	data-user="<?= tohtml($cron_user_param) ?>"
	data-api-url="/api/cron/files"
>
	<div class="cron-command-header">
		<label for="v_cmd" class="form-label"><?= tohtml("Comando") ?></label>
		<div class="cron-command-actions">
			<button type="button" class="button button-secondary cron-helper-btn js-cron-open-picker">
				<i class="bi bi-folder2-open icon-lightblue"></i><?= tohtml("Elegir archivo") ?>
			</button>
			<button type="button" class="button button-secondary cron-helper-btn js-cron-toggle-builder" aria-expanded="false">
				<i class="bi bi-terminal icon-purple"></i><?= tohtml("Asistente de comando") ?>
			</button>
		</div>
	</div>

	<input
		type="text"
		class="form-control"
		name="v_cmd"
		id="v_cmd"
		value="<?= tohtml($cron_cmd_value) ?>"
		placeholder="<?= tohtml("/usr/bin/php " . $cron_home_dir . "/web/ejemplo.com/public_html/cron.php") ?>"
	>

	<div class="cron-builder-panel js-cron-builder-panel" hidden>
		<div class="cron-builder-grid">
			<div class="cron-builder-field">
				<label for="cron_cmd_type" class="form-label"><?= tohtml("Tipo de comando") ?></label>
				<select id="cron_cmd_type" class="form-select js-cron-cmd-type" form="">
					<option value="php"><?= tohtml("PHP CLI (ejecutar archivo .php)") ?></option>
					<option value="bash"><?= tohtml("Script Bash (/bin/bash)") ?></option>
					<option value="node"><?= tohtml("Node.js (node)") ?></option>
					<option value="python"><?= tohtml("Python 3 (python3)") ?></option>
					<option value="curl"><?= tohtml("Peticion HTTP (curl)") ?></option>
					<option value="wget"><?= tohtml("Peticion HTTP (wget)") ?></option>
					<option value="wordpress"><?= tohtml("WordPress Cron (wp-cron.php)") ?></option>
					<option value="laravel"><?= tohtml("Laravel Scheduler (artisan schedule:run)") ?></option>
					<option value="custom"><?= tohtml("Archivo ejecutable directo") ?></option>
				</select>
			</div>

			<div class="cron-builder-field js-cron-php-group">
				<label for="cron_php_bin" class="form-label"><?= tohtml("Version de PHP") ?></label>
				<select id="cron_php_bin" class="form-select js-cron-php-bin" form="">
					<option value="/usr/bin/php"><?= tohtml("PHP predeterminado (/usr/bin/php)") ?></option>
					<?php foreach ($cron_php_versions as $php_ver) { ?>
						<option value="<?= tohtml("/usr/bin/php" . $php_ver) ?>">
							<?= tohtml("PHP " . $php_ver . " (/usr/bin/php" . $php_ver . ")") ?>
						</option>
					<?php } ?>
				</select>
			</div>

			<?php if (!empty($cron_web_domains)) { ?>
				<div class="cron-builder-field">
					<label for="cron_domain_select" class="form-label"><?= tohtml("Dominio web (opcional)") ?></label>
					<select id="cron_domain_select" class="form-select js-cron-domain" form="">
						<option value=""><?= tohtml("-- Seleccionar dominio --") ?></option>
						<?php foreach ($cron_web_domains as $dom) { ?>
							<option value="<?= tohtml($dom) ?>"><?= tohtml($dom) ?></option>
						<?php } ?>
					</select>
				</div>
			<?php } ?>

			<div class="cron-builder-field cron-builder-field-wide">
				<label for="cron_target_input" class="form-label js-cron-target-label"><?= tohtml("Archivo o ruta") ?></label>
				<div class="cron-target-row">
					<input
						type="text"
						id="cron_target_input"
						class="form-control js-cron-target"
						form=""
						placeholder="<?= tohtml($cron_home_dir . "/web/ejemplo.com/public_html/cron.php") ?>"
					>
					<button type="button" class="button button-secondary cron-helper-btn js-cron-open-picker js-cron-builder-browse">
						<i class="bi bi-folder2-open icon-lightblue"></i><?= tohtml("Explorar") ?>
					</button>
				</div>
			</div>
		</div>

		<div class="cron-builder-options">
			<label class="cron-builder-checkbox">
				<input type="checkbox" class="js-cron-silence" form="">
				<span><?= tohtml("Silenciar salida (> /dev/null 2>&1)") ?></span>
			</label>
		</div>

		<div class="cron-builder-footer">
			<div class="cron-builder-preview-wrap">
				<span class="cron-builder-preview-label"><?= tohtml("Vista previa") ?>:</span>
				<code class="cron-builder-preview js-cron-preview"><?= tohtml("Selecciona un tipo y un archivo o URL") ?></code>
			</div>
			<button type="button" class="button button-secondary js-cron-apply-command">
				<i class="bi bi-check2-circle icon-green"></i><?= tohtml("Aplicar comando") ?>
			</button>
		</div>
	</div>

	<dialog class="cron-file-picker js-cron-file-picker" aria-labelledby="cron-picker-title">
		<div class="cron-picker-header">
			<h2 id="cron-picker-title" class="cron-picker-title">
				<i class="bi bi-folder2-open icon-lightblue"></i><?= tohtml("Seleccionar archivo") ?>
			</h2>
			<button type="button" class="cron-picker-close js-cron-picker-close" title="<?= tohtml("Cerrar") ?>" aria-label="<?= tohtml("Cerrar") ?>">
				<i class="bi bi-x-lg"></i>
			</button>
		</div>

		<div class="cron-picker-shortcuts">
			<button type="button" class="cron-picker-chip js-cron-picker-shortcut" data-path="<?= tohtml($cron_home_dir) ?>">
				<i class="bi bi-house"></i><?= tohtml("Inicio") ?>
			</button>
			<button type="button" class="cron-picker-chip js-cron-picker-shortcut" data-path="<?= tohtml($cron_home_dir . "/web") ?>">
				<i class="bi bi-globe"></i><?= tohtml("web") ?>
			</button>
			<?php foreach ($cron_web_domains as $dom) { ?>
				<button
					type="button"
					class="cron-picker-chip js-cron-picker-shortcut"
					data-path="<?= tohtml($cron_home_dir . "/web/" . $dom . "/public_html") ?>"
					title="<?= tohtml($cron_home_dir . "/web/" . $dom . "/public_html") ?>"
				>
					<i class="bi bi-folder"></i><?= tohtml($dom) ?>
				</button>
			<?php } ?>
		</div>

		<div class="cron-picker-nav">
			<button type="button" class="button button-secondary cron-picker-up js-cron-picker-up" disabled title="<?= tohtml("Subir un nivel") ?>">
				<i class="bi bi-arrow-up"></i><?= tohtml("Subir") ?>
			</button>
			<div class="cron-picker-breadcrumbs js-cron-picker-breadcrumbs" aria-label="<?= tohtml("Ruta actual") ?>"></div>
			<input
				type="search"
				class="form-control cron-picker-filter js-cron-picker-filter"
				form=""
				placeholder="<?= tohtml("Filtrar archivos...") ?>"
				aria-label="<?= tohtml("Filtrar archivos") ?>"
			>
		</div>

		<div class="cron-picker-body">
			<div class="cron-picker-status js-cron-picker-status" hidden></div>
			<div class="cron-picker-list js-cron-picker-list" role="listbox" aria-label="<?= tohtml("Archivos y carpetas") ?>"></div>
		</div>

		<div class="cron-picker-footer">
			<span class="cron-picker-hint">
				<?= tohtml("Al elegir un archivo se detecta automaticamente el interprete (.php, .sh, .js, .py).") ?>
			</span>
			<button type="button" class="button button-secondary js-cron-picker-close">
				<?= tohtml("Cancelar") ?>
			</button>
		</div>
	</dialog>
</div>
