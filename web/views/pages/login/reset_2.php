<div class="login">
	<a href="/" class="u-block u-mb40">
		<picture>
			<source srcset="/images/logo-white.svg" media="(prefers-color-scheme: dark)">
			<img src="/images/logo.svg" alt="<?= tohtml($_SESSION["APP_NAME"]) ?>" width="100" height="120">
		</picture>
	</a>
	<form method="get" action="/reset/">
		<h1 class="login-title">
			<?= tohtml( "Contraseña Olvidada") ?>
		</h1>
		<?php if (!empty($error)) { ?>
			<p class="error"><?= tohtml($error) ?></p>
		<?php } ?>
		<p class="inline-success u-mb10">
			<?= tohtml( "El código de restablecimiento de contraseña ha sido enviado a tu dirección de correo") ?>
		</p>
		<div class="u-mb20">
			<input type="hidden" name="action" value="confirm">
			<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
			<input type="hidden" name="user" value="<?= tohtml($_GET["user"]) ?>">
			<label for="code" class="form-label"><?= tohtml( "Código de restablecimiento") ?></label>
			<input type="text" class="form-control" name="code" id="code" required autofocus>
		</div>
		<div class="u-side-by-side">
			<button type="submit" class="button">
				<?= tohtml( "Confirmar") ?>
			</button>
			<a href="/reset/" class="button button-secondary">
				<?= tohtml( "Atrás") ?>
			</a>
		</div>
	</form>
</div>
