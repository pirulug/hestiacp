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
		<p class="login-subtitle"><?= tohtml("Ingresa tus credenciales para acceder al panel") ?></p>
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
		<div class="login-field">
			<label for="password" class="form-label u-side-by-side">
				<span><?= tohtml("Contraseña") ?></span>
				<?php if ($_SESSION["POLICY_SYSTEM_PASSWORD_RESET"] !== "no") { ?>
					<a class="login-form-link" href="/reset/">
						<?= tohtml("¿Olvidaste tu contraseña?") ?>
					</a>
				<?php } ?>
			</label>
			<div class="login-input-wrap">
				<i class="bi bi-lock login-input-icon"></i>
				<input type="password" class="form-control login-input login-input-has-toggle" name="password" id="password" placeholder="••••••••" autocomplete="current-password" required>
				<button type="button" class="login-password-toggle" aria-label="<?= tohtml("Mostrar contraseña") ?>" onclick="var p=document.getElementById('password'),i=this.querySelector('i');if(p.type==='password'){p.type='text';i.className='bi bi-eye-slash';}else{p.type='password';i.className='bi bi-eye';}">
					<i class="bi bi-eye"></i>
				</button>
			</div>
		</div>
		<button type="submit" class="button login-submit">
			<i class="bi bi-box-arrow-in-right"></i>
			<span><?= tohtml("Entrar") ?></span>
		</button>
	</form>
</div>
