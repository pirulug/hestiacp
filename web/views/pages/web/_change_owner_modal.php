<?php
$modal_available_users = is_array($available_users ?? null) ? $available_users : [];
if (($_SESSION["userContext"] ?? "") === "admin" && count($modal_available_users) > 1) {
?>
<dialog class="panel-modal js-owner-modal" aria-labelledby="owner-modal-title">
	<form method="post" action="/change/web/owner/" class="js-owner-modal-form">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="v_domain" value="" class="js-owner-domain-input">
		<input type="hidden" name="v_current_owner" value="" class="js-owner-current-input">

		<div class="panel-modal-header">
			<h2 id="owner-modal-title" class="panel-modal-title">
				<i class="bi bi-person-gear icon-teal"></i><?= tohtml("Cambiar propietario del dominio") ?>
			</h2>
			<button type="button" class="panel-modal-close js-owner-modal-close" title="<?= tohtml("Cerrar") ?>" aria-label="<?= tohtml("Cerrar") ?>">
				<i class="bi bi-x-lg"></i>
			</button>
		</div>

		<div class="panel-modal-body">
			<div class="panel-modal-summary">
				<div>
					<span class="panel-modal-label"><?= tohtml("Dominio") ?>:</span>
					<strong class="js-owner-domain-label"></strong>
				</div>
				<div>
					<span class="panel-modal-label"><?= tohtml("Propietario actual") ?>:</span>
					<strong class="js-owner-current-label"></strong>
				</div>
			</div>

			<div class="u-mb15">
				<label for="v_new_owner_select" class="form-label"><?= tohtml("Nuevo propietario") ?></label>
				<select id="v_new_owner_select" name="v_new_owner" class="form-select js-owner-target-select" required>
					<?php foreach ($modal_available_users as $u_item) { ?>
						<option value="<?= tohtml($u_item) ?>"><?= tohtml($u_item) ?></option>
					<?php } ?>
				</select>
			</div>

			<div class="panel-modal-warning">
				<i class="bi bi-exclamation-triangle icon-yellow"></i>
				<span>
					<?= tohtml("Se transferiran los archivos web, certificados SSL, configuracion Git, cuentas FTP y, si existen para el mismo dominio, la zona DNS y el correo.") ?>
				</span>
			</div>
		</div>

		<div class="panel-modal-footer">
			<button type="button" class="button button-secondary js-owner-modal-close">
				<?= tohtml("Cancelar") ?>
			</button>
			<button type="submit" class="button">
				<i class="bi bi-arrow-left-right icon-green"></i><?= tohtml("Transferir dominio") ?>
			</button>
		</div>
	</form>
</dialog>
<?php } ?>
