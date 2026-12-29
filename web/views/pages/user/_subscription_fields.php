<?php
$sub_is_edit = !empty($sub_edit_mode);
$sub_is_admin = ($_SESSION["userContext"] ?? "") === "admin";
$sub_target_is_admin = (($v_role ?? "user") === "admin") || (!empty($v_username) && $v_username === ($_SESSION["ROOT_USER"] ?? ""));
$sub_plan = $v_subscription_plan ?? "unlimited";
$sub_expire = trim((string) ($v_subscription_expire ?? ""));
$sub_auto = ($v_subscription_auto_suspend ?? "yes") !== "no";
$sub_grace = (string) ($v_subscription_grace_days ?? "0");
$sub_suspended = ($v_suspended ?? "no") === "yes";

$sub_badge_class = "is-unlimited";
$sub_badge_text = "Ilimitada";
if ($sub_expire !== "" && $sub_expire !== "unlimited") {
	$today_dt = new DateTimeImmutable("today");
	$exp_dt = DateTimeImmutable::createFromFormat("!Y-m-d", $sub_expire);
	if ($exp_dt instanceof DateTimeImmutable) {
		$diff_days = (int) $today_dt->diff($exp_dt)->format("%r%a");
		$grace_int = ctype_digit($sub_grace) ? (int) $sub_grace : 0;
		if ($diff_days > 7) {
			$sub_badge_class = "is-active";
			$sub_badge_text = sprintf("Activa (%d dias restantes)", $diff_days);
		} elseif ($diff_days >= 0) {
			$sub_badge_class = "is-warning";
			$sub_badge_text = $diff_days === 0 ? "Vence hoy" : sprintf("Por vencer (%d dias)", $diff_days);
		} elseif ($diff_days >= -$grace_int && $grace_int > 0) {
			$sub_badge_class = "is-warning";
			$sub_badge_text = sprintf("En periodo de gracia (%d dias)", $grace_int + $diff_days);
		} else {
			$sub_badge_class = "is-expired";
			$sub_badge_text = sprintf("Vencida hace %d dias", abs($diff_days));
		}
	}
}
?>
<?php if ($sub_is_admin && !$sub_target_is_admin) { ?>
<div class="sub-box js-subscription-box u-mb20">
	<div class="sub-box-header">
		<span class="sub-box-title">
			<i class="bi bi-calendar-check icon-teal"></i><?= tohtml("Suscripcion y vencimiento") ?>
		</span>
		<?php if ($sub_is_edit) { ?>
			<span class="sub-badge <?= tohtml($sub_badge_class) ?>"><?= tohtml($sub_badge_text) ?></span>
		<?php } ?>
	</div>

	<div class="sub-box-grid">
		<div>
			<label for="v_subscription_plan" class="form-label"><?= tohtml("Duracion contratada") ?></label>
			<select class="form-select js-sub-plan" name="v_subscription_plan" id="v_subscription_plan">
				<option value="unlimited" <?= $sub_plan === "unlimited" || $sub_expire === "" ? "selected" : "" ?>><?= tohtml("Sin vencimiento (Ilimitado)") ?></option>
				<option value="1m" <?= $sub_plan === "1m" && $sub_expire !== "" ? "selected" : "" ?>><?= tohtml("1 mes") ?></option>
				<option value="3m" <?= $sub_plan === "3m" && $sub_expire !== "" ? "selected" : "" ?>><?= tohtml("3 meses") ?></option>
				<option value="6m" <?= $sub_plan === "6m" && $sub_expire !== "" ? "selected" : "" ?>><?= tohtml("6 meses") ?></option>
				<option value="12m" <?= $sub_plan === "12m" && $sub_expire !== "" ? "selected" : "" ?>><?= tohtml("1 ano (12 meses)") ?></option>
				<option value="custom" <?= $sub_plan === "custom" && $sub_expire !== "" ? "selected" : "" ?>><?= tohtml("Fecha personalizada") ?></option>
			</select>
		</div>

		<div class="js-sub-expire-group" <?= ($sub_plan === "unlimited" || $sub_expire === "") ? "hidden" : "" ?>>
			<label for="v_subscription_expire" class="form-label"><?= tohtml("Fecha de vencimiento") ?></label>
			<input
				type="date"
				class="form-control js-sub-expire"
				name="v_subscription_expire"
				id="v_subscription_expire"
				value="<?= tohtml($sub_expire) ?>"
			>
		</div>
	</div>

	<?php if ($sub_is_edit) { ?>
		<div class="sub-quick-actions">
			<span class="sub-quick-label"><?= tohtml("Extender rapidamente") ?>:</span>
			<button type="button" class="sub-quick-btn js-sub-extend" data-months="1">+1 mes</button>
			<button type="button" class="sub-quick-btn js-sub-extend" data-months="3">+3 meses</button>
			<button type="button" class="sub-quick-btn js-sub-extend" data-months="6">+6 meses</button>
			<button type="button" class="sub-quick-btn js-sub-extend" data-months="12">+1 ano</button>
		</div>
	<?php } ?>

	<div class="sub-box-options js-sub-options-group" <?= ($sub_plan === "unlimited" || $sub_expire === "") ? "hidden" : "" ?>>
		<div class="form-check">
			<input
				class="form-check-input"
				type="checkbox"
				name="v_subscription_auto_suspend"
				id="v_subscription_auto_suspend"
				value="yes"
				<?= $sub_auto ? "checked" : "" ?>
			>
			<label for="v_subscription_auto_suspend">
				<?= tohtml("Suspender cuenta automaticamente al vencer") ?>
			</label>
		</div>

		<div class="sub-grace-row">
			<label for="v_subscription_grace_days" class="form-label"><?= tohtml("Dias de gracia tras vencimiento") ?></label>
			<input
				type="number"
				class="form-control sub-grace-input"
				name="v_subscription_grace_days"
				id="v_subscription_grace_days"
				min="0"
				max="90"
				value="<?= tohtml($sub_grace) ?>"
			>
		</div>

		<?php if ($sub_is_edit && $sub_suspended) { ?>
			<div class="form-check u-mt10">
				<input
					class="form-check-input"
					type="checkbox"
					name="v_subscription_unsuspend"
					id="v_subscription_unsuspend"
					value="yes"
					checked
				>
				<label for="v_subscription_unsuspend">
					<?= tohtml("Quitar suspension automaticamente si la nueva fecha esta vigente") ?>
				</label>
			</div>
		<?php } ?>
	</div>
</div>
<?php } elseif (!$sub_is_admin && $sub_expire !== "" && $sub_expire !== "unlimited") { ?>
<div class="sub-box u-mb20">
	<div class="sub-box-header">
		<span class="sub-box-title">
			<i class="bi bi-calendar-check icon-teal"></i><?= tohtml("Estado de suscripcion") ?>
		</span>
		<span class="sub-badge <?= tohtml($sub_badge_class) ?>"><?= tohtml($sub_badge_text) ?></span>
	</div>
	<p class="u-mb0">
		<?= tohtml("Fecha de vencimiento") ?>: <strong><?= tohtml($sub_expire) ?></strong>
	</p>
</div>
<?php } ?>
