<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/db/">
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

	<form id="main-form" name="v_edit_db" method="post" class="<?= tohtml($v_status) ?>">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="save" value="save">

		<div class="form-container">
			<h1 class="u-mb20"><?= tohtml( "Editar Bases de Datos") ?></h1>
			<?php show_alert_message($_SESSION); ?>
			<div class="u-mb10">
				<label for="v_database" class="form-label"><?= tohtml( "Base de Datos") ?></label>
				<input type="text" class="form-control js-db-hint-database-name" name="v_database" id="v_database" value="<?= tohtml(trim($v_database, "'")) ?>" disabled>
				<small class="hint"></small>
			</div>
			<div class="u-mb10">
				<label for="v_dbuser" class="form-label u-side-by-side">
					<?= tohtml( "Nombre de Usuario") ?>
					<em><small>(<?= tohtml(sprintf("El tamaño máximo de caracteres es %s, incluyendo el prefijo", 32)) ?>)</small></em>
				</label>
				<input type="text" class="form-control js-db-hint-username" name="v_dbuser" id="v_dbuser" value="<?= tohtml(trim($v_dbuser, "'")) ?>">
				<small class="hint"></small>
			</div>
			<div class="u-mb10">
				<label for="v_password" class="form-label">
					<?= tohtml( "Contraseña") ?>
					<button type="button" title="<?= tohtml( "Generar") ?>" class="u-unstyled-button u-ml5 js-generate-password">
						<i class="bi bi-arrow-repeat icon-green"></i>
					</button>
				</label>
				<div class="u-pos-relative u-mb10">
					<input type="text" class="form-control js-password-input" name="v_password" id="v_password" value="<?= tohtml(trim($v_password, "'")) ?>">
					<div class="password-meter">
						<meter max="4" class="password-meter-input js-password-meter"></meter>
					</div>
				</div>
			</div>
			<?php require $_SERVER["HESTIA"] . "/web/views/includes/password-requirements.php"; ?>
			<div class="u-mb10">
				<label for="v_type" class="form-label"><?= tohtml( "Tipo") ?></label>
				<input type="text" class="form-control" name="v_type" id="v_type" value="<?= tohtml(trim($v_type, "'")) ?>" disabled>
			</div>
			<div class="u-mb10">
				<label for="v_host" class="form-label"><?= tohtml( "Servidor") ?></label>
				<input type="text" class="form-control" name="v_host" id="v_host" value="<?= tohtml(trim($v_host, "'")) ?>" disabled>
			</div>
			<div class="u-mb10">
				<label for="v_charset" class="form-label"><?= tohtml( "Juego de caracteres") ?></label>
				<input type="text" class="form-control" name="v_charset" id="v_charset" value="<?= tohtml(trim($v_charset, "'")) ?>" disabled>
			</div>
		</div>

	</form>

</div>
