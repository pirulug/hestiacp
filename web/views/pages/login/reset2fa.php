<div class="login">
	<a href="/" class="u-block u-mb40">
		<picture>
			<source srcset="/images/logo-white.svg" media="(prefers-color-scheme: dark)">
			<img src="/images/logo.svg" alt="<?= tohtml($_SESSION["APP_NAME"]) ?>" width="100" height="120">
		</picture>
	</a>
	<?php if ($success) { ?>
		<div>
			<h1 class="login-title">
				<?= tohtml( "Cuenta Desbloqueada") ?>
			</h1>
			<div class="u-mt20">
				<p>
					<?= tohtml("Two-factor authentication is now turned off for your account.") ?>
					<br /><br />
					<?= tohtml("You may now proceed to log in.") ?>
				</p>
				<a href="/login/" class="button button-secondary">
					<?= tohtml( "Entrar") ?>
				</a>
			</div>
		</div>
	<?php } else { ?>
		<form method="post" action="/reset2fa/">
			<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
			<h1 class="login-title">
				<?= tohtml( "Desbloquear Cuenta") ?>
			</h1>
			<?php if (!empty($error)) { ?>
				<p class="error"><?= tohtml($error) ?></p>
			<?php } ?>
			<div class="u-mb10">
				<label for="user" class="form-label"><?= tohtml( "Nombre de Usuario") ?></label>
				<input type="text" class="form-control" name="user" id="user" autocomplete="username" required autofocus>
			</div>
			<div class="u-mb20">
				<label for="twofa" class="form-label"><?= tohtml( "Código de restablecimiento 2FA") ?></label>
				<input type="text" class="form-control" name="twofa" id="twofa" autocomplete="off" required>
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
	<?php } ?>
</div>
