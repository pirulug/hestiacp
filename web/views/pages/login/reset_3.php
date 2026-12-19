<div class="login">
	<a href="/" class="u-block u-mb40">
		<picture>
			<source srcset="/images/logo-white.svg" media="(prefers-color-scheme: dark)">
			<img src="/images/logo.svg" alt="<?= tohtml($_SESSION["APP_NAME"]) ?>" width="100" height="120">
		</picture>
	</a>
	<form method="post">
		<h1 class="login-title">
			<?= tohtml( "Contraseña Olvidada") ?>
		</h1>
		<?php if (!empty($error)) { ?>
			<p class="error"><?= tohtml($error) ?></p>
		<?php } ?>
		<div class="u-mb10">
			<input type="hidden" name="action" value="confirm">
			<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
			<input type="hidden" name="user" value="<?= tohtml($_GET["user"]) ?>">
			<input type="hidden" name="code" value="<?= tohtml($_GET["code"]) ?>">
			<label for="password" class="form-label"><?= tohtml( "Nueva Contraseña") ?></label>
			<input type="password" class="form-control" name="password" id="password" autocomplete="new-password" required autofocus>
		</div>
		<div class="u-mb20">
			<label for="password_confirm" class="form-label"><?= tohtml( "Confirmar Contraseña") ?></label>
			<input type="password" class="form-control" name="password_confirm" id="password_confirm" autocomplete="new-password" required>
		</div>
		<div class="u-side-by-side">
			<button type="submit" class="button">
				<?= tohtml( "Restablecer") ?>
			</button>
			<a href="/login/" class="button button-secondary">
				<?= tohtml( "Atrás") ?>
			</a>
		</div>
	</form>
</div>
