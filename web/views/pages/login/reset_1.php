<div class="login">
	<a href="/" class="u-block u-mb40">
		<picture>
			<source srcset="/images/logo-white.svg" media="(prefers-color-scheme: dark)">
			<img src="/images/logo.svg" alt="<?= tohtml($_SESSION["APP_NAME"]) ?>" width="100" height="120">
		</picture>
	</a>
	<form method="post" action="/reset/">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<h1 class="login-title">
			<?= tohtml( "Contraseña Olvidada") ?>
		</h1>
		<?php if (!empty($error)) { ?>
			<p class="error"><?= tohtml($error) ?></p>
		<?php } ?>
		<div class="u-mb10">
			<label for="username" class="form-label"><?= tohtml( "Nombre de Usuario") ?></label>
			<input type="text" class="form-control" name="user" id="username" autocomplete="username" required autofocus>
		</div>
		<div class="u-mb20">
			<label for="email" class="form-label"><?= tohtml( "Correo electrónico") ?></label>
			<input type="email" class="form-control" name="email" id="email" autocomplete="email" required>
		</div>
		<div class="u-side-by-side">
			<button type="submit" class="button">
				<?= tohtml( "Enviar") ?>
			</button>
			<a href="/login/?logout" class="button button-secondary">
				<?= tohtml( "Atrás") ?>
			</a>
		</div>
	</form>
</div>
