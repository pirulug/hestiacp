<div class="panel">
	<h2 class="u-text-H3 u-mb10"><?= "Ajustes Comunes de Cuenta" ?></h2>
	<p class="u-mb10">
		<?= "Conectar a la cuenta usando credenciales:" ?>
	</p>
	<div class="u-mb10">
		<label for="email_settings_username"><?= "Nombre de Usuario" ?></label>
		<div class="clipboard">
			<input type="text" class="form-control clipboard-input js-copy-input js-account-output" name="email_settings_username" id="email_settings_username" value="<?= htmlentities(trim($v_account, "'")) ?>@<?= htmlentities(trim($v_domain, "'")) ?>" data-postfix="@<?= htmlentities(trim($v_domain, "'")) ?>" readonly>
			<button type="button" class="clipboard-button js-copy-button" title="<?= "Copiar al portapapeles" ?>">
				<i class="bi bi-copy"></i>
			</button>
		</div>
	</div>
	<div class="u-mb10">
		<label for="email_settings_password"><?= "Contraseña" ?></label>
		<div class="clipboard">
			<input type="text" class="form-control clipboard-input js-copy-input js-password-output" name="email_settings_password" id="email_settings_password" readonly>
			<button type="button" class="clipboard-button js-copy-button" title="<?= "Copiar al portapapeles" ?>">
				<i class="bi bi-copy"></i>
			</button>
		</div>
	</div>
	<?php if ($_SESSION["WEBMAIL_SYSTEM"]) { ?>
		<div class="u-mb10">
			<label for="email_settings_webmail"><?= "Webmail" ?></label>
			<div class="clipboard">
				<input type="text" class="form-control clipboard-input js-copy-input" name="email_settings_webmail" id="email_settings_webmail" value="http://<?= htmlentities($v_webmail_alias) ?>" readonly>
				<button type="button" class="clipboard-button js-copy-button" title="<?= "Copiar al portapapeles" ?>">
					<i class="bi bi-copy"></i>
				</button>
			</div>
		</div>
	<?php } ?>
	<div class="u-mb20">
		<label for="email_settings_hostname"><?= "Nombre del servidor" ?></label>
		<div class="clipboard">
			<input type="text" class="form-control clipboard-input js-copy-input" name="email_settings_hostname" id="email_settings_hostname" value="mail.<?= htmlentities($v_domain) ?>" readonly>
			<button type="button" class="clipboard-button js-copy-button" title="<?= "Copiar al portapapeles" ?>">
				<i class="bi bi-copy"></i>
			</button>
		</div>
	</div>
	<h2 class="u-text-H3 u-mb10"><?= "Ajustes IMAP" ?></h2>
	<ul class="values-list u-mb20">
		<li class="values-list-item">
			<span class="values-list-label"><?= "Autenticación" ?></span>
			<span class="values-list-value"><?= "Contraseña normal" ?></span>
		</li>
		<li class="values-list-item">
			<span class="values-list-label">SSL/TLS</span>
			<span class="values-list-value"><?= "Puerto" ?> 993</span>
		</li>
		<li class="values-list-item">
			<span class="values-list-label">STARTTLS</span>
			<span class="values-list-value"><?= "Puerto" ?> 143</span>
		</li>
		<li class="values-list-item">
			<span class="values-list-label"><?= "Sin encriptación" ?></span>
			<span class="values-list-value"><?= "Puerto" ?> 143</span>
		</li>
	</ul>
	<h2 class="u-text-H3 u-mb10"><?= "Ajustes POP3" ?></h2>
	<ul class="values-list u-mb20">
		<li class="values-list-item">
			<span class="values-list-label"><?= "Autenticación" ?></span>
			<span class="values-list-value"><?= "Contraseña normal" ?></span>
		</li>
		<li class="values-list-item">
			<span class="values-list-label">SSL/TLS</span>
			<span class="values-list-value"><?= "Puerto" ?> 995</span>
		</li>
		<li class="values-list-item">
			<span class="values-list-label">STARTTLS</span>
			<span class="values-list-value"><?= "Puerto" ?> 110</span>
		</li>
		<li class="values-list-item">
			<span class="values-list-label"><?= "Sin encriptación" ?></span>
			<span class="values-list-value"><?= "Puerto" ?> 110</span>
		</li>
	</ul>
	<h2 class="u-text-H3 u-mb10"><?= "Ajustes SMTP" ?></h2>
	<ul class="values-list">
		<li class="values-list-item">
			<span class="values-list-label"><?= "Autenticación" ?></span>
			<span class="values-list-value"><?= "Contraseña normal" ?></span>
		</li>
		<li class="values-list-item">
			<span class="values-list-label">SSL/TLS</span>
			<span class="values-list-value"><?= "Puerto" ?> 465</span>
		</li>
		<li class="values-list-item">
			<span class="values-list-label">STARTTLS</span>
			<span class="values-list-value"><?= "Puerto" ?> 587</span>
		</li>
		<li class="values-list-item">
			<span class="values-list-label"><?= "Sin encriptación" ?></span>
			<span class="values-list-value"><?= "Puerto" ?> 25</span>
		</li>
	</ul>
</div>
