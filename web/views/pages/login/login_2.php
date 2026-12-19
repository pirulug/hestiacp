<div class="login">
	<div class="login-header">
		<div class="login-shield-badge">
			<i class="bi bi-shield-lock"></i>
		</div>
		<h1 class="login-title">
			<?= tohtml("Verificación en dos pasos") ?>
		</h1>
		<p class="login-subtitle">
			<?= tohtml("Ingresa el código de 6 dígitos de tu aplicación autenticadora") ?>
		</p>
		<?php if (!empty($_SESSION["login"]["username"])) { ?>
			<div class="login-user-pill">
				<i class="bi bi-person-circle"></i>
				<span><?= tohtml($_SESSION["login"]["username"]) ?></span>
			</div>
		<?php } ?>
	</div>
	<form id="login-form" class="login-form" method="post" action="/login/">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="twofa" id="twofa" value="">
		<?php if (!empty($error)) { ?>
			<div class="login-alert login-alert-error" role="alert">
				<i class="bi bi-exclamation-circle"></i>
				<span><?= tohtml($error) ?></span>
			</div>
		<?php } ?>
		<div class="login-field">
			<div class="form-label u-side-by-side">
				<span><?= tohtml("Código 2FA") ?></span>
				<a class="login-form-link" href="/reset2fa/">
					<?= tohtml("¿Perdiste tu token?") ?>
				</a>
			</div>
			<div class="otp-group" id="otp-group" aria-label="<?= tohtml("Código de verificación de 6 dígitos") ?>">
				<input type="text" class="otp-digit" inputmode="numeric" pattern="[0-9]*" maxlength="1" autocomplete="one-time-code" aria-label="Dígito 1" autofocus>
				<input type="text" class="otp-digit" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 2">
				<input type="text" class="otp-digit" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 3">
				<span class="otp-sep" aria-hidden="true">-</span>
				<input type="text" class="otp-digit" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 4">
				<input type="text" class="otp-digit" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 5">
				<input type="text" class="otp-digit" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 6">
			</div>
		</div>
		<div class="login-actions">
			<button type="submit" class="button login-submit" id="otp-submit">
				<i class="bi bi-shield-check"></i>
				<span><?= tohtml("Verificar y entrar") ?></span>
			</button>
			<a href="/login/?logout" class="button button-secondary login-back">
				<i class="bi bi-arrow-left"></i>
				<span><?= tohtml("Atrás") ?></span>
			</a>
		</div>
	</form>
</div>
<script>
(function () {
	const form = document.getElementById("login-form");
	const hiddenInput = document.getElementById("twofa");
	const digits = Array.from(document.querySelectorAll("#otp-group .otp-digit"));
	if (!form || !hiddenInput || digits.length === 0) return;

	let submitted = false;
	function syncValue(autoSubmit) {
		const code = digits.map((el) => el.value).join("");
		hiddenInput.value = code;
		if (autoSubmit && code.length === digits.length && !submitted) {
			submitted = true;
			form.submit();
		}
	}

	digits.forEach((input, idx) => {
		input.addEventListener("input", (e) => {
			const clean = (e.target.value || "").replace(/\D/g, "");
			if (clean.length > 1) {
				clean.slice(0, digits.length).split("").forEach((ch, i) => {
					if (digits[i]) digits[i].value = ch;
				});
				const nextIdx = Math.min(clean.length, digits.length - 1);
				digits[nextIdx].focus();
				syncValue(true);
				return;
			}
			e.target.value = clean;
			if (clean !== "" && idx < digits.length - 1) {
				digits[idx + 1].focus();
			}
			syncValue(true);
		});

		input.addEventListener("keydown", (e) => {
			if (e.key === "Backspace" && input.value === "" && idx > 0) {
				digits[idx - 1].value = "";
				digits[idx - 1].focus();
				syncValue(false);
			} else if (e.key === "ArrowLeft" && idx > 0) {
				digits[idx - 1].focus();
			} else if (e.key === "ArrowRight" && idx < digits.length - 1) {
				digits[idx + 1].focus();
			}
		});

		input.addEventListener("paste", (e) => {
			e.preventDefault();
			const text = ((e.clipboardData || window.clipboardData).getData("text") || "").replace(/\D/g, "");
			if (!text) return;
			text.slice(0, digits.length).split("").forEach((ch, i) => {
				if (digits[i]) digits[i].value = ch;
			});
			const nextIdx = Math.min(text.length, digits.length - 1);
			digits[nextIdx].focus();
			syncValue(true);
		});
	});

	form.addEventListener("submit", (e) => {
		syncValue(false);
		if (hiddenInput.value.length < digits.length) {
			e.preventDefault();
			const firstEmpty = digits.find((d) => d.value === "") || digits[0];
			firstEmpty.focus();
		}
	});
})();
</script>
