<?php
use function Hestiacp\quoteshellarg\quoteshellarg;

ob_start();
$TAB = "CRON";

include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";

// Edit as someone else?
if ($_SESSION["userContext"] === "admin" && !empty($_GET["user"])) {
	$user = quoteshellarg($_GET["user"]);
}

// Check job id
if (empty($_GET["job"])) {
	header("Location: /list/cron/");
	exit();
}

// List cron job
$v_job = quoteshellarg($_GET["job"]);
exec(HESTIA_CMD . "v-list-cron-job " . $user . " " . $v_job . " 'json'", $output, $return_var);
check_return_code_redirect($return_var, $output, "/list/cron/");

$data = json_decode(implode("", $output), true);
unset($output);

// Parse cron job
$v_username = $user;
$v_job = $_GET["job"];
$v_min = $data[$v_job]["MIN"];
$v_hour = $data[$v_job]["HOUR"];
$v_day = $data[$v_job]["DAY"];
$v_month = $data[$v_job]["MONTH"];
$v_wday = $data[$v_job]["WDAY"];
$v_cmd = $data[$v_job]["CMD"];
$v_date = $data[$v_job]["DATE"];
$v_time = $data[$v_job]["TIME"];
$v_suspended = $data[$v_job]["SUSPENDED"];
if ($v_suspended == "yes") {
	$v_status = "suspended";
} else {
	$v_status = "active";
}

// Check POST request
if (!empty($_POST["save"]) && $read_only !== true) {
	// Check token
	verify_csrf($_POST);

	$v_username = $user;
	$v_job = quoteshellarg($_GET["job"]);
	$v_min = quoteshellarg($_POST["v_min"]);
	$v_hour = quoteshellarg($_POST["v_hour"]);
	$v_day = quoteshellarg($_POST["v_day"]);
	$v_month = quoteshellarg($_POST["v_month"]);
	$v_wday = quoteshellarg($_POST["v_wday"]);
	$v_cmd = quoteshellarg($_POST["v_cmd"]);

	// Save changes
	exec(
		HESTIA_CMD .
			"v-change-cron-job " .
			$user .
			" " .
			$v_job .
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

	$v_cmd = $_POST["v_cmd"];

	// Set success message
	if (empty($_SESSION["error_msg"])) {
		$_SESSION["ok_msg"] = "Los cambios se guardaron.";
	}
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

// Render page
render_page($user, $TAB, "edit_cron");

// Flush session messages
unset($_SESSION["error_msg"]);
unset($_SESSION["ok_msg"]);
