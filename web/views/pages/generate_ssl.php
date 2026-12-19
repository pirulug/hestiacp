<div class="container">

	<form id="main-form" name="v_generate_csr" method="post">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="generate" value="generate">

		<div class="form-container">
			<h1 class="u-mb20"><?= tohtml( "Generar Certificado SSL Autofirmado") ?></h1>
			<?php show_alert_message($_SESSION); ?>
			<div class="u-mb10">
				<label for="v_domain" class="form-label"><?= tohtml( "Dominio") ?></label>
				<input type="text" class="form-control" name="v_domain" id="v_domain" value="<?= tohtml(trim($v_domain, "'")) ?>">
			</div>
			<div class="u-mb10">
				<label for="v_aliases" class="form-label"><?= tohtml( "Alias") ?></label>
				<textarea class="form-control" name="v_aliases" id="v_aliases"><?= tohtml(trim($v_aliases, "'")) ?></textarea>
			</div>
			<div class="u-mb10">
				<label for="v_email" class="form-label">
					<?= tohtml( "Correo electrónico") ?>
					<span class="optional">(<?php print "Opcional"; ?>)</span>
				</label>
				<input type="email" class="form-control" name="v_email" id="v_email" value="<?= tohtml(trim($v_email, "'")) ?>">
			</div>
			<div class="u-mb10">
				<label for="v_country" class="form-label">
					<?= tohtml( "País") ?>
					<span class="optional">(<?= tohtml( "Código de dos letras ISO 3166-1 alfa-2") ?>)</span>
				</label>
				<input type="text" class="form-control" name="v_country" id="v_country" value="<?= tohtml(trim($v_country, "'")) ?>">
			</div>
			<div class="u-mb10">
				<label for="v_state" class="form-label">
					<?= tohtml( "Estado / Provincia") ?>
				</label>
				<input type="text" class="form-control" name="v_state" id="v_state" value="<?= tohtml(trim($v_state, "'")) ?>">
			</div>
			<div class="u-mb10">
				<label for="v_locality" class="form-label">
					<?= tohtml( "Ciudad / Localidad") ?>
				</label>
				<input type="text" class="form-control" name="v_locality" id="v_locality" value="<?= tohtml(trim($v_locality, "'")) ?>">
			</div>
			<div class="u-mb20">
				<label for="v_org" class="form-label">
					<?= tohtml( "Organización") ?>
				</label>
				<input type="text" class="form-control" name="v_org" id="v_org" value="<?= tohtml(trim($v_org, "'")) ?>">
			</div>
			<div class="u-mb20">
				<label for="v_key_algo" class="form-label"><?= tohtml( "Key Type") ?></label>
				<select class="form-select" name="v_key_algo" id="v_key_algo">
					<option value="ecdsa-256" <?php if ($v_key_algo === "ecdsa-256") echo 'selected'; ?>>ECDSA P-256 (<?= tohtml("recommended") ?>)</option>
					<option value="ecdsa-384" <?php if ($v_key_algo === "ecdsa-384") echo 'selected'; ?>>ECDSA P-384</option>
					<option value="rsa" <?php if ($v_key_algo === "rsa") echo 'selected'; ?>>RSA 4096</option>
				</select>
			</div>
			<div>
				<button type="submit" class="button" name="generate">
					<?= tohtml( "Generar") ?>
				</button>
			</div>
		</div>

	</form>

</div>
