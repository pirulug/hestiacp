<?php
use function Hestiacp\quoteshellarg\quoteshellarg;

ob_start();
$TAB = "CRON";

// Main include
include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";

// Check POST request
if (!empty($_POST["ok"]) && $read_only !== true) {
	// Check token
	verify_csrf($_POST);

	// Check empty fields
	if (!isset($_POST["v_min"]) || $_POST["v_min"] == "") {
		$errors[] = "Minuto";
	}
	if (!isset($_POST["v_hour"]) || $_POST["v_hour"] == "") {
		$errors[] = "Hora";
	}
	if (!isset($_POST["v_day"]) || $_POST["v_day"] == "") {
		$errors[] = "Día";
	}
	if (!isset($_POST["v_month"]) || $_POST["v_month"] == "") {
		$errors[] = "Mes";
	}
	if (!isset($_POST["v_wday"]) || $_POST["v_wday"] == "") {
		$errors[] = "Día de la semana";
	}
	if (!isset($_POST["v_cmd"]) || $_POST["v_cmd"] == "") {
		$errors[] = "Comando";
	}
	if (!empty($errors[0])) {
		foreach ($errors as $i => $error) {
			if ($i == 0) {
				$error_msg = $error;
			} else {
				$error_msg = $error_msg . ", " . $error;
			}
		}
		$_SESSION["error_msg"] = sprintf('El campo "%s" no puede estar vacio.', $error_msg);
	}

	// Protect input
	$v_min = quoteshellarg($_POST["v_min"]);
	$v_hour = quoteshellarg($_POST["v_hour"]);
	$v_day = quoteshellarg($_POST["v_day"]);
	$v_month = quoteshellarg($_POST["v_month"]);
	$v_wday = quoteshellarg($_POST["v_wday"]);
	$v_cmd = quoteshellarg($_POST["v_cmd"]);

	// Add cron job
	if (empty($_SESSION["error_msg"])) {
		exec(
			HESTIA_CMD .
				"v-add-cron-job " .
				$user .
				" " .
				$v_min .
				" " .
				$v_hour .
				" " .
				$v_day .
				" " .
				$v_month .
				" " .
				$v_wday .
				" " .
				$v_cmd,
			$output,
			$return_var,
		);
		check_return_code($return_var, $output);
		unset($output);
	}

	// Flush field values on success
	if (empty($_SESSION["error_msg"])) {
		$_SESSION["ok_msg"] = "El trabajo cron se ha creado correctamente.";
		unset($v_min);
		unset($v_hour);
		unset($v_day);
		unset($v_month);
		unset($v_wday);
		unset($v_cmd);
		unset($output);
	}
}

if (empty($v_cmd)) {
	$v_cmd = "";
}
if (empty($v_month)) {
	$v_month = "";
}
if (empty($v_day)) {
	$v_day = "";
}
if (empty($v_wday)) {
	$v_wday = "";
}
if (empty($v_hour)) {
	$v_hour = "";
}
if (empty($v_min)) {
	$v_min = "";
}

// Get current system time
exec(HESTIA_CMD . "v-get-sys-timezone", $output, $return_var);
date_default_timezone_set($output[0]);
$current_timestamp = time();
unset($output);

// Gather environment data for command helper & file picker
$cron_target_user = $user_plain ?? trim($user, "'");
$cron_user_param = "";
if ($_SESSION["userContext"] === "admin" && !empty($_GET["user"]) && preg_match("/^[a-zA-Z0-9_-]+$/", (string) $_GET["user"])) {
	$cron_target_user = (string) $_GET["user"];
	$cron_user_param = $cron_target_user;
}
$cron_home_dir = "/home/" . $cron_target_user;

exec(HESTIA_CMD . "v-list-sys-php json", $php_output, $php_return_var);
$cron_php_versions = [];
if ($php_return_var === 0 && !empty($php_output)) {
	$decoded_php = json_decode(implode("", $php_output), true);
	if (is_array($decoded_php)) {
		foreach ($decoded_php as $ver) {
			if (is_string($ver) && preg_match("/^[0-9]+(\.[0-9]+)*$/", $ver)) {
				$cron_php_versions[] = $ver;
			}
		}
		usort($cron_php_versions, static fn (string $a, string $b): int => version_compare($b, $a));
	}
}
unset($php_output);

exec(HESTIA_CMD . "v-list-web-domains " . quoteshellarg($cron_target_user) . " json", $domains_output, $domains_return_var);
$cron_web_domains = [];
if ($domains_return_var === 0 && !empty($domains_output)) {
	$decoded_domains = json_decode(implode("", $domains_output), true);
	if (is_array($decoded_domains)) {
		$cron_web_domains = array_keys($decoded_domains);
		sort($cron_web_domains, SORT_NATURAL | SORT_FLAG_CASE);
	}
}
unset($domains_output);

// Render
render_page($user, $TAB, "add_cron");

// Flush session messages
unset($_SESSION["error_msg"]);
unset($_SESSION["ok_msg"]);
