<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a href="/edit/server/" class="button button-secondary" id="btn-back">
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

<!-- Begin form -->
<div class="container">
	<form
		x-data="{
			hide_docs: '<?= tohtml($v_hide_docs ?? "no") ?>',
		}"
		id="main-form"
		name="v_configure_server"
		method="post"
	>
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="save" value="save">

		<div class="form-container">
			<h1 class="u-mb20">
				<?= tohtml( "Opciones de Etiqueta Blanca") ?>
			</h1>
			<?php show_alert_message($_SESSION); ?>

			<!-- Basic options section -->
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-gear u-mr15"></i>
					<?= tohtml( "General") ?>
				</summary>
				<div class="box-collapse-content">
					<div class="u-mb10">
						<label for="v_app_name" class="form-label">
							<?= tohtml( "Nombre de la Aplicación") ?>
						</label>
						<input
							type="text"
							class="form-control"
							name="v_app_name"
							id="v_app_name"
							value="<?= tohtml(trim($v_app_name, "'")) ?>"
						>
					</div>
					<div class="u-mb10">
						<label for="v_title" class="form-label">
							<?= tohtml( "Título") ?><span class="optional">(<?= tohtml( "Variables soportadas") ?>: {{appname}}, {{hostname}}, {{ip}} and {{page}} )</span>
						</label>
						<input
							type="text"
							class="form-control"
							name="v_title"
							id="v_title"
							value="<?= tohtml(trim($v_title, "'")) ?>"
						>
					</div>
					<div class="u-mb10">
						<label for="v_from_name" class="form-label">
							<?= tohtml( "Nombre del remitente") ?><span class="optional">(<?= tohtml( "Por defecto") ?>: <?= tohtml(trim($v_app_name, "'")) ?>)</span>
						</label>
						<input
							type="text"
							class="form-control"
							name="v_from_name"
							id="v_from_name"
							value="<?= tohtml(trim($v_from_name, "'")) ?>"
						>
					</div>
					<div class="u-mb10">
						<label for="v_from_email" class="form-label">
							<?= tohtml( "Dirección de correo electrónico del remitente") ?><span class="optional">(<?= tohtml( "Por defecto") ?>: <?= tohtml(sprintf("noreply@%s", trim(get_hostname(), "'"))) ?>)</span>
						</label>
						<input
							type="email"
							class="form-control"
							name="v_from_email"
							id="v_from_email"
							value="<?= tohtml(trim($v_from_email, "'")) ?>"
						>
					</div>
					<div class="u-mb10">
						<label for="v_subject_email" class="form-label">
							<?= tohtml( "Asunto del correo") ?><span class="optional">(<?= tohtml( "Variables soportadas") ?>: {{appname}}, {{hostname}}, {{subject}} )</span>
						</label>
						<input
							type="text"
							class="form-control"
							name="v_subject_email"
							id="v_subject_email"
							value="<?= tohtml(trim($v_subject_email, "'")) ?>"
						>
					</div>
					<div class="u-mb10">
						<label for="v_hide_docs" class="form-label">
							<?= tohtml( "Ocultar enlace a la documentación") ?>
						</label>
						<select x-model="hide_docs" class="form-select" name="v_hide_docs" id="v_hide_docs">
							<option value="yes"><?= tohtml( "Sí") ?></option>
							<option value="no"><?= tohtml( "No") ?></option>
						</select>
					</div>
				</div>
			</details>
			<!-- Custom Logo options section -->
			<details class="box-collapse u-mb10">
				<summary class="box-collapse-header">
					<i class="bi bi-gear u-mr15"></i>
					<?= tohtml( "Personalizar Logo") ?>
				</summary>
				<div class="box-collapse-content">
					<div class="u-mb10">
						<label for="v_custom_logo" class="form-label">
							<?= tohtml( "Personalizar Logo") ?>
						</label>
					</div>
					<div class="u-mb10">
						<p class="u-mb10"><?= tohtml(sprintf("Subir los archivos a %s", "/usr/local/hestia/web/views/images/custom/")) ?></p>
						<ul>
							<li><code>logo.svg</code> <small>(100px x 120px)</small></li>
							<li><code>logo.png</code> <small>(100px x 120px)</small></li>
							<li><code>logo-header.svg</code> <small>(54px x 29px)</small></li>
							<li><code>favicon.png</code> <small>(64px x 64px)</small></li>
							<li><code>favicon.ico</code> <small>(16px x 16px)</small></li>
						</ul>
					</div>
					<div class="u-mb10">
						<input type="checkbox" id="v_update_logo" name="v_update_logo" value="yes">
						<label for="v_update_logo" class="form-label">
							<?= tohtml( "Actualizar logo") ?>
						</label>
					</div>
					<div class="u-mb10">
						<input type="checkbox" id="v_reset_logo" name="v_reset_logo" value="yes">
						<label for="v_reset_logo" class="form-label">
							<?= tohtml( "Restablecer Logo") ?>
						</label>
					</div>
			</details>
		</div>
	</form>
</div>
<!-- End form -->
