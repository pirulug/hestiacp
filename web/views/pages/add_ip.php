<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/ip/">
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
		x-data="{
			showUserTable: <?= tohtml(empty($v_dedicated) ? "true" : "false") ?>
		}"
		id="main-form"
		name="v_add_ip"
		method="post"
	>
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="ok" value="Add">

		<div class="form-container">
			<h1 class="u-mb20"><?= tohtml( "Añadir dirección IP") ?></h1>
			<?php show_alert_message($_SESSION); ?>
			<div class="u-mb10">
				<label for="v_ip" class="form-label"><?= tohtml( "Dirección IP") ?></label>
				<input type="text" class="form-control" name="v_ip" id="v_ip" value="<?= tohtml(trim($v_ip, "'")) ?>">
			</div>
			<div class="u-mb10">
				<label for="v_netmask" class="form-label"><?= tohtml( "Máscara de Red") ?></label>
				<input type="text" class="form-control" name="v_netmask" id="v_netmask" value="<?= tohtml(trim($v_netmask, "'")) ?>">
			</div>
			<div class="u-mb10">
				<label for="v_interface" class="form-label"><?= tohtml( "Interfaz") ?></label>
				<select class="form-select" name="v_interface" id="v_interface">
					<?php
						foreach ($interfaces as $key => $value) {
							echo "\t\t\t\t<option value=\"".htmlentities($value)."\"";
							if ((!empty($v_interface)) && ( $value == $v_interface )) echo ' selected';
							echo ">".htmlentities($value)."</option>\n";
						}
					?>
				</select>
			</div>
			<div class="form-check u-mb10">
				<input x-model="showUserTable" class="form-check-input" type="checkbox" name="v_shared" id="v_shared">
				<label for="v_shared">
					<?= tohtml( "Compartida") ?>
				</label>
			</div>
			<div x-cloak x-show="!showUserTable" id="usrtable">
				<div class="u-mb10">
					<label for="v_owner" class="form-label"><?= tohtml( "Usuario asignado") ?></label>
					<select class="form-select" name="v_owner" id="v_owner">
						<?php
							foreach ($users as $key => $value) {
								echo "\t\t\t\t<option value=\"".htmlentities($value)."\"";
								if ((!empty($v_owner)) && ( $value == $v_owner )) echo ' selected';
								echo ">".htmlentities($value)."</option>\n";
							}
						?>
					</select>
				</div>
			</div>
			<div class="u-mb10">
				<label for="v_name" class="form-label">
					<?= tohtml( "Dominio Asignado") ?> <span class="optional">(<?= tohtml( "Opcional") ?>)</span>
				</label>
				<input type="text" class="form-control" name="v_name" id="v_name" value="<?= tohtml(trim($v_name, "'")) ?>">
			</div>
			<div class="u-mb10">
				<label for="v_nat" class="form-label">
					<?= tohtml( "Asociación NAT IP") ?> <span class="optional">(<?= tohtml( "Opcional") ?>)</span>
				</label>
				<input type="text" class="form-control" name="v_nat" id="v_nat" value="<?= tohtml(trim($v_nat, "'")) ?>">
			</div>
		</div>

	</form>

</div>
