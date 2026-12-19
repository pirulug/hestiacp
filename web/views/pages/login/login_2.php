<div class="login">
	<a href="/" class="u-block u-mb40">
		<picture>
			<source srcset="/images/logo-white.svg" media="(prefers-color-scheme: dark)">
			<img src="/images/logo.svg" alt="<?= tohtml($_SESSION["APP_NAME"]) ?>" width="100" height="120">
		</picture>
	</a>
	<form id="login-form" method="post" action="/login/">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<h1 class="login-title">
			<?= tohtml( "Autenticación de Doble Factor") ?>
		</h1>
		<?php if (!empty($error)) { ?>
			<p class="error"><?= tohtml($error) ?></p>
		<?php } ?>
		<div class="u-mb20">
			<label for="twofa" class="form-label u-side-by-side">
				<?= tohtml( "Token 2FA") ?>
				<a class="login-form-link" href="/reset2fa/">
					<?= tohtml( "Token olvidado") ?>
				</a>
			</label>
			<input type="text" class="form-control" name="twofa" id="twofa" autocomplete="one-time-code" required autofocus>
		</div>
		<div class="u-side-by-side">
			<button type="submit" class="button">
				<i class="bi bi-box-arrow-in-right"></i><?= tohtml( "Entrar") ?>
			</button>
			<a href="/login/?logout" class="button button-secondary">
				<?= tohtml( "Atrás") ?>
			</a>
		</div>
	</form>
</div>
