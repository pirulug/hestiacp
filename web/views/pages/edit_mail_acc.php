<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/mail/?<?= tohtml(http_build_query(["domain" => trim($v_domain, "'"), "token" => $_SESSION["token"]])) ?>">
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
			hasAutoReply: <?= tohtml($v_autoreply == "yes" ? "true" : "false") ?>
		}"
		id="main-form"
		name="v_edit_mail_acc"
		method="post"
		class="<?= tohtml($v_status) ?>"
	>
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="save" value="save">

		<div class="form-container form-container-wide">
			<h1 class="u-mb20"><?= tohtml( "Editar Cuenta de Correo") ?></h1>
			<?php show_alert_message($_SESSION); ?>
			<div class="sidebar-right-grid">
				<div class="sidebar-right-grid-content">
					<div class="u-mb10">
						<label for="v_email" class="form-label"><?= tohtml( "Cuenta") ?></label>
						<input type="text" class="form-control" name="v_email" id="v_email" value="<?= tohtml($_GET["account"] . "@" . $_GET["domain"]) ?>" disabled>
						<input type="hidden" name="v_domain" value="<?= tohtml(trim($v_domain, "'")) ?>">
						<input type="hidden" name="v_account" value="<?= tohtml(trim($v_account, "'")) ?>" class="js-account-input">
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
					<p class="u-mb10"><?= tohtml( "Tu contraseña debe tener al menos") ?>:</p>
					<ul class="u-list-bulleted u-mb20">
						<li><?= tohtml( "8 caracteres de largo") ?></li>
						<li><?= tohtml( "1 carácter en mayúsculas y 1 en minúsculas") ?></li>
						<li><?= tohtml( "1 número") ?></li>
					</ul>
					<div class="u-mb10">
						<label for="v_send_email" class="form-label">
							<?= tohtml( "Credenciales de correo electrónico a:") ?>
						</label>
						<input type="email" class="form-control" name="v_send_email" id="v_send_email" value="<?= tohtml(trim($v_send_email, "'")) ?>">
					</div>
					<div class="u-mb10">
						<label for="v_quota" class="form-label">
							<?= tohtml( "Cuota") ?> <span class="optional">(<?= tohtml( "en MB") ?>)</span>
						</label>
						<div class="u-pos-relative">
							<input type="text" class="form-control" name="v_quota" id="v_quota" value="<?php if (!empty($v_quota)) {echo htmlentities(trim($v_quota, "'"));} else { echo "0"; } ?>">
							<button type="button" class="unlimited-toggle js-unlimited-toggle" title="<?= tohtml( "Ilimitado") ?>">
								<i class="bi bi-infinity"></i>
							</button>
						</div>
					</div>
					<div class="u-mb10">
						<label for="v_aliases" class="form-label">
							<?= tohtml( "Alias") ?> <span class="optional">(<?= tohtml( "Usar parte local sin nombre de dominio") ?>)</span>
						</label>
						<textarea class="form-control" name="v_aliases" id="v_aliases"><?= tohtml(trim($v_aliases, "'")) ?></textarea>
					</div>
					<div class="form-check">
						<input class="form-check-input js-discard-all-mail" type="checkbox" name="v_blackhole" id="v_blackhole" <?php if ($v_blackhole == 'yes') echo 'checked' ?>>
						<label for="v_blackhole">
							<?= tohtml( "Descartar todo el correo") ?>
						</label>
					</div>
					<div class="form-check <?php if ($v_blackhole == 'yes') { echo 'u-hidden'; } ?>">
						<input class="form-check-input js-do-not-store-checkbox" type="checkbox" name="v_fwd_only" id="v_fwd_for" <?php if ($v_fwd_only == 'yes') echo 'checked' ?>>
						<label for="v_fwd_for">
							<?= tohtml( "No almacenar correo reenviado") ?>
						</label>
					</div>
					<div class="u-mb10">
						<label for="v_fwd" class="form-label">
							<?= tohtml( "Reenviar a") ?> <span class="optional">(<?= tohtml( "una o más direcciones de correo") ?>)</span>
						</label>
						<textarea class="form-control js-forward-to-textarea" name="v_fwd" id="v_fwd" <?php if ($v_blackhole == 'yes') echo "disabled"; ?>><?= tohtml(trim($v_fwd, "'")) ?></textarea>
					</div>
					<div class="form-check u-mb10">
						<input x-model="hasAutoReply" class="form-check-input" type="checkbox" name="v_autoreply" id="v_autoreply">
						<label for="v_autoreply">
							<?= tohtml( "Auto-Respuesta") ?>
						</label>
					</div>
					<div x-cloak x-show="hasAutoReply" id="autoreplytable">
						<div class="u-mb10">
							<label for="v_autoreply_message" class="form-label"><?= tohtml( "Mensaje") ?></label>
							<textarea class="form-control" name="v_autoreply_message" id="v_autoreply_message"><?= tohtml(trim($v_autoreply_message, "'")) ?></textarea>
						</div>
					</div>
					<div class="u-mb20">
						<label for="v_rate" class="form-label">
							<?= tohtml( "Tráfico") ?> <span class="optional">(<?= tohtml( "correo / hora") ?>)</span>
						</label>
						<input type="text" class="form-control" name="v_rate" id="v_rate" value="<?= tohtml(trim($v_rate, "'")) ?>" <?php if ($_SESSION['userContext'] != "admin"){ echo "disabled"; }?>>
					</div>
				</div>
				<div class="sidebar-right-grid-sidebar">
					<?php require $_SERVER["HESTIA"] . "/web/views/includes/email-settings-panel.php"; ?>
				</div>
			</div>
		</div>

	</form>

</div>
