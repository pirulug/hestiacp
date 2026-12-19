<div class="login">
	<div class="login-header">
		<a href="/" class="login-logo">
			<picture>
				<source srcset="/images/logo-white.svg" media="(prefers-color-scheme: dark)">
				<img src="/images/logo.svg" alt="<?= tohtml($_SESSION["APP_NAME"]) ?>" width="56" height="68">
			</picture>
		</a>
		<h1 class="login-title">
			<?= tohtml(sprintf("Bienvenido a %s", $_SESSION["APP_NAME"])) ?>
		</h1>
		<p class="login-subtitle"><?= tohtml("Ingresa tu usuario para continuar") ?></p>
	</div>
	<form id="login-form" class="login-form" method="post" action="/login/">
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
				<input type="text" class="form-control login-input" name="user" id="username" placeholder="<?= tohtml("usuario") ?>" autocomplete="username" required autofocus>
			</div>
		</div>
		<button type="submit" class="button login-submit">
			<span><?= tohtml("Continuar") ?></span>
			<i class="bi bi-arrow-right"></i>
		</button>
	</form>
</div>
