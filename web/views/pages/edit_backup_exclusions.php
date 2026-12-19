<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/backup/exclusions/">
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

	<form id="main-form" name="v_edit_backup_exclusions" method="post">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="save" value="save">

		<div class="form-container">
			<h1 class="u-mb20"><?= tohtml( "Editar exclusiones del respaldo") ?></h1>
			<?php show_alert_message($_SESSION); ?>
			<div class="u-mb10">
				<label for="v_web" class="form-label"><?= tohtml( "Dominios Web") ?></label>
				<textarea class="form-control" name="v_web" id="v_web" placeholder="<?= tohtml( "Escriba un nombre de dominio por línea. Para excluir todos, utilice *. Para excluir directorios específicos utilice el siguiente formato: domain.tld:public_html/cache:public_html/tmp") ?>"><?= tohtml(trim($v_web, "'")) ?></textarea>
			</div>
			<div class="u-mb10">
				<label for="v_mail" class="form-label"><?= tohtml( "Dominios de Correo") ?></label>
				<textarea class="form-control" name="v_mail" id="v_mail" placeholder="<?= tohtml( "Escriba un nombre de dominio por línea. Para excluir todos, utilice *. Para excluir cuentas específicas utilice el siguiente formato: domain.tld:info:support:postmaster") ?>"><?= tohtml(trim($v_mail, "'")) ?></textarea>
			</div>
			<div class="u-mb10">
				<label for="v_db" class="form-label"><?= tohtml( "Bases de datos") ?></label>
				<textarea class="form-control" name="v_db" id="v_db" placeholder="<?= tohtml( "Escriba un nombre de base de datos por línea. Para excluir todas, utilice *") ?>"><?= tohtml(trim($v_db, "'")) ?></textarea>
			</div>
			<div class="u-mb10">
				<label for="v_userdir" class="form-label"><?= tohtml( "Directorio de usuario") ?></label>
				<textarea class="form-control" name="v_userdir" id="v_userdir" placeholder="<?= tohtml( "Escriba un nombre de directorio por línea. Para excluir todos, utilice *") ?>"><?= tohtml(trim($v_userdir, "'")) ?></textarea>
			</div>
		</div>

	</form>

</div>
