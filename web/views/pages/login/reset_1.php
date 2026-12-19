<div class="login">
	<div class="login-header">
		<div class="login-shield-badge">
			<i class="bi bi-envelope-check"></i>
		</div>
		<h1 class="login-title"><?= tohtml("Recuperar contraseña") ?></h1>
		<p class="login-subtitle"><?= tohtml("Te enviaremos un código de verificación a tu correo") ?></p>
	</div>
	<form class="login-form" method="post" action="/reset/">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<?php if (!empty($error)) { ?>
			<div class="login-alert login-alert-error" role="alert">
				<i class="bi bi-exclamation-circle"></i>
				<span><?= tohtml($error) ?></span>
			</div>
		<?php } ?>
		<div class="login-field">
			<label for="username" class="form-label"><?= tohtml("Nombre de Usuario") ?></label>
			<div class="login-input-wrap">
				<i class="bi bi-person login-input-icon"></i>
				<input type="text" class="form-control login-input" name="user" id="username" autocomplete="username" required autofocus>
			</div>
		</div>
		<div class="login-field">
			<label for="email" class="form-label"><?= tohtml("Correo electrónico") ?></label>
			<div class="login-input-wrap">
				<i class="bi bi-envelope login-input-icon"></i>
				<input type="email" class="form-control login-input" name="email" id="email" autocomplete="email" required>
			</div>
		</div>
		<div class="login-actions">
			<button type="submit" class="button login-submit">
				<i class="bi bi-send"></i>
				<span><?= tohtml("Enviar código") ?></span>
			</button>
			<a href="/login/?logout" class="button button-secondary login-back">
				<i class="bi bi-arrow-left"></i>
				<span><?= tohtml("Atrás") ?></span>
			</a>
		</div>
	</form>
</div>
