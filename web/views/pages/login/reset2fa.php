<div class="login">
	<div class="login-header">
		<div class="login-shield-badge <?= !empty($success) ? "is-success" : "" ?>">
			<i class="bi <?= !empty($success) ? "bi-shield-check" : "bi-key" ?>"></i>
		</div>
		<h1 class="login-title">
			<?= tohtml(!empty($success) ? "Cuenta desbloqueada" : "Restablecer 2FA") ?>
		</h1>
		<?php if (empty($success)) { ?>
			<p class="login-subtitle">
				<?= tohtml("Usa tu código de recuperación para desactivar el doble factor") ?>
			</p>
		<?php } ?>
	</div>
	<?php if ($success) { ?>
		<div class="login-form">
			<div class="login-alert login-alert-success" role="status">
				<i class="bi bi-check-circle"></i>
				<span><?= tohtml("La autenticación de doble factor fue desactivada para tu cuenta. Ya puedes iniciar sesión normalmente.") ?></span>
			</div>
			<a href="/login/" class="button login-submit">
				<i class="bi bi-box-arrow-in-right"></i>
				<span><?= tohtml("Ir a iniciar sesión") ?></span>
			</a>
		</div>
	<?php } else { ?>
		<form class="login-form" method="post" action="/reset2fa/">
			<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
			<?php if (!empty($error)) { ?>
				<div class="login-alert login-alert-error" role="alert">
					<i class="bi bi-exclamation-circle"></i>
					<span><?= tohtml($error) ?></span>
				</div>
			<?php } ?>
			<div class="login-field">
				<label for="user" class="form-label"><?= tohtml("Nombre de Usuario") ?></label>
				<div class="login-input-wrap">
					<i class="bi bi-person login-input-icon"></i>
					<input type="text" class="form-control login-input" name="user" id="user" placeholder="<?= tohtml("usuario") ?>" autocomplete="username" required autofocus>
				</div>
			</div>
			<div class="login-field">
				<label for="twofa" class="form-label"><?= tohtml("Código de restablecimiento 2FA") ?></label>
				<div class="login-input-wrap">
					<i class="bi bi-shield-exclamation login-input-icon"></i>
					<input type="text" class="form-control login-input login-input-mono" name="twofa" id="twofa" placeholder="<?= tohtml("Código de recuperación") ?>" autocomplete="off" required>
				</div>
			</div>
			<div class="login-actions">
				<button type="submit" class="button login-submit">
					<i class="bi bi-unlock"></i>
					<span><?= tohtml("Desbloquear cuenta") ?></span>
				</button>
				<a href="/login/?logout" class="button button-secondary login-back">
					<i class="bi bi-arrow-left"></i>
					<span><?= tohtml("Atrás") ?></span>
				</a>
			</div>
		</form>
	<?php } ?>
</div>
