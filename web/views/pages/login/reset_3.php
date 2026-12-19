<div class="login">
	<div class="login-header">
		<div class="login-shield-badge">
			<i class="bi bi-lock"></i>
		</div>
		<h1 class="login-title"><?= tohtml("Nueva contraseña") ?></h1>
		<p class="login-subtitle"><?= tohtml("Define una nueva contraseña segura para tu cuenta") ?></p>
	</div>
	<form class="login-form" method="post">
		<?php if (!empty($error)) { ?>
			<div class="login-alert login-alert-error" role="alert">
				<i class="bi bi-exclamation-circle"></i>
				<span><?= tohtml($error) ?></span>
			</div>
		<?php } ?>
		<input type="hidden" name="action" value="confirm">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="user" value="<?= tohtml($_GET["user"] ?? "") ?>">
		<input type="hidden" name="code" value="<?= tohtml($_GET["code"] ?? "") ?>">
		<div class="login-field">
			<label for="password" class="form-label"><?= tohtml("Nueva Contraseña") ?></label>
			<div class="login-input-wrap">
				<i class="bi bi-lock login-input-icon"></i>
				<input type="password" class="form-control login-input login-input-has-toggle" name="password" id="password" autocomplete="new-password" required autofocus>
				<button type="button" class="login-password-toggle" aria-label="<?= tohtml("Mostrar contraseña") ?>" onclick="var p=document.getElementById('password'),i=this.querySelector('i');if(p.type==='password'){p.type='text';i.className='bi bi-eye-slash';}else{p.type='password';i.className='bi bi-eye';}">
					<i class="bi bi-eye"></i>
				</button>
			</div>
		</div>
		<div class="login-field">
			<label for="password_confirm" class="form-label"><?= tohtml("Confirmar Contraseña") ?></label>
			<div class="login-input-wrap">
				<i class="bi bi-lock-fill login-input-icon"></i>
				<input type="password" class="form-control login-input" name="password_confirm" id="password_confirm" autocomplete="new-password" required>
			</div>
		</div>
		<div class="login-actions">
			<button type="submit" class="button login-submit">
				<i class="bi bi-check-lg"></i>
				<span><?= tohtml("Restablecer contraseña") ?></span>
			</button>
			<a href="/login/" class="button button-secondary login-back">
				<i class="bi bi-arrow-left"></i>
				<span><?= tohtml("Atrás") ?></span>
			</a>
		</div>
	</form>
</div>
