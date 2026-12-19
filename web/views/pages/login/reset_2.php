<div class="login">
	<div class="login-header">
		<div class="login-shield-badge">
			<i class="bi bi-patch-check"></i>
		</div>
		<h1 class="login-title"><?= tohtml("Confirmar código") ?></h1>
		<p class="login-subtitle"><?= tohtml("Revisa tu bandeja de entrada e ingresa el código recibido") ?></p>
	</div>
	<form class="login-form" method="get" action="/reset/">
		<?php if (!empty($error)) { ?>
			<div class="login-alert login-alert-error" role="alert">
				<i class="bi bi-exclamation-circle"></i>
				<span><?= tohtml($error) ?></span>
			</div>
		<?php } ?>
		<div class="login-alert login-alert-success" role="status">
			<i class="bi bi-check-circle"></i>
			<span><?= tohtml("El código de restablecimiento fue enviado a tu dirección de correo.") ?></span>
		</div>
		<div class="login-field">
			<input type="hidden" name="action" value="confirm">
			<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
			<input type="hidden" name="user" value="<?= tohtml($_GET["user"] ?? "") ?>">
			<label for="code" class="form-label"><?= tohtml("Código de restablecimiento") ?></label>
			<div class="login-input-wrap">
				<i class="bi bi-key login-input-icon"></i>
				<input type="text" class="form-control login-input login-input-mono" name="code" id="code" required autofocus>
			</div>
		</div>
		<div class="login-actions">
			<button type="submit" class="button login-submit">
				<i class="bi bi-check2"></i>
				<span><?= tohtml("Confirmar") ?></span>
			</button>
			<a href="/reset/" class="button button-secondary login-back">
				<i class="bi bi-arrow-left"></i>
				<span><?= tohtml("Atrás") ?></span>
			</a>
		</div>
	</form>
</div>
