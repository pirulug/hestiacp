<?php
use function Hestiacp\quoteshellarg\quoteshellarg;

ob_start();
include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

if ($_SESSION["userContext"] !== "admin" || !empty($_SESSION["look"])) {
	header("Location: /list/web/");
	exit();
}

$code = trim($_GET["code"] ?? "");
$state = trim($_GET["state"] ?? "");

if (empty($code)) {
	$_SESSION["error_msg"] = _("Missing GitHub App manifest conversion code.");
	header("Location: /list/github/");
	exit();
}

$state_data = hestia_github_verify_state($state);
if ($state_data === null || ($state_data["flow"] ?? "") !== "manifest") {
	$_SESSION["error_msg"] = _("Invalid or expired GitHub App setup state. Please try again.");
	header("Location: /list/github/");
	exit();
}

$res = hestia_github_api_request(
	"https://api.github.com/app-manifests/" . urlencode($code) . "/conversions",
	"",
	"POST",
);

if ($res["code"] !== 201 || empty($res["json"]["id"]) || empty($res["json"]["pem"])) {
	$msg = $res["json"]["message"] ?? ($res["error"] ?: "HTTP " . $res["code"]);
	$_SESSION["error_msg"] = sprintf(_("GitHub App creation failed: %s"), htmlspecialchars($msg));
	header("Location: /list/github/");
	exit();
}

$app = $res["json"];
$tmp_pem = tempnam("/tmp", "hst_gh_pem_");
file_put_contents($tmp_pem, $app["pem"]);
chmod($tmp_pem, 0600);

$cmd =
	HESTIA_CMD .
	"v-add-sys-github-app " .
	quoteshellarg((string) $app["id"]) .
	" " .
	quoteshellarg((string) ($app["slug"] ?? "")) .
	" " .
	quoteshellarg((string) ($app["client_id"] ?? "")) .
	" " .
	quoteshellarg((string) ($app["client_secret"] ?? "")) .
	" " .
	quoteshellarg((string) ($app["webhook_secret"] ?? "")) .
	" " .
	quoteshellarg($tmp_pem);

exec($cmd, $output, $return_var);
@unlink($tmp_pem);

check_return_code($return_var, $output);
if (empty($_SESSION["error_msg"])) {
	$_SESSION["GITHUB_APP"] = "yes";
	$_SESSION["GITHUB_APP_SLUG"] = (string) ($app["slug"] ?? "");
	$_SESSION["ok_msg"] = sprintf(
		_("GitHub App (%s) has been created and configured automatically."),
		htmlspecialchars((string) ($app["slug"] ?? $app["id"])),
	);
}

header("Location: /list/github/");
exit();
