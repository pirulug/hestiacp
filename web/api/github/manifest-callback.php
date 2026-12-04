<?php
use function Hestiacp\quoteshellarg\quoteshellarg;

// SameSite=Strict session cookies are omitted on cross-site redirects from github.com.
// Bounce once on same-origin before starting PHP session so the real session cookie is sent.
if (empty($_COOKIE[session_name()]) && empty($_GET["_cb"])) {
	$params = $_GET;
	$params["_cb"] = "1";
	$self = strtok($_SERVER["REQUEST_URI"] ?? "/api/github/manifest-callback.php", "?");
	$next_url = $self . "?" . http_build_query($params);
	header("Content-Type: text/html; charset=utf-8");
	echo "<!doctype html><html><head><meta charset=\"utf-8\">";
	echo "<meta http-equiv=\"refresh\" content=\"0;url=" . htmlspecialchars($next_url, ENT_QUOTES, "UTF-8") . "\">";
	echo "</head><body style=\"background:#1c1c1c;color:#fff;font-family:sans-serif;padding:40px;text-align:center;\">";
	echo "<p>Completando conexión con GitHub...</p>";
	echo "<script>window.location.replace(" . json_encode($next_url) . ");</script>";
	echo "</body></html>";
	exit();
}

ob_start();
include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

$code = trim($_GET["code"] ?? "");
$state = trim($_GET["state"] ?? "");

if (empty($code)) {
	$_SESSION["error_msg"] = _("Falta el código de verificación de la GitHub App.");
	header("Location: /list/github/");
	exit();
}

$state_data = hestia_github_verify_state($state);
if ($state_data === null || ($state_data["flow"] ?? "") !== "manifest") {
	$_SESSION["error_msg"] = _("El estado de configuración de GitHub expiró o no es válido. Inténtalo de nuevo.");
	header("Location: /list/github/");
	exit();
}

$scope = $state_data["scope"] ?? "system";
$is_admin_direct = $_SESSION["userContext"] === "admin" && empty($_SESSION["look"]);

if ($scope === "system" && !$is_admin_direct) {
	$_SESSION["error_msg"] = _("Solo el administrador del servidor puede configurar la GitHub App global.");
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
	$_SESSION["error_msg"] = sprintf(_("Error al crear la GitHub App: %s"), htmlspecialchars($msg));
	header("Location: /list/github/");
	exit();
}

$app = $res["json"];
$tmp_pem = tempnam("/tmp", "hst_gh_pem_");
file_put_contents($tmp_pem, $app["pem"]);
chmod($tmp_pem, 0600);

if ($scope === "user") {
	$target_user = $user_plain;
	$cmd =
		HESTIA_CMD .
		"v-add-user-github-app " .
		quoteshellarg($target_user) .
		" " .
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

	if (empty($_SESSION["error_msg"]) && !empty($app["slug"])) {
		$install_state = hestia_github_sign_state([
			"flow" => "install",
			"user" => $target_user,
			"domain" => $state_data["domain"] ?? "",
			"ts" => time(),
		]);
		header(
			"Location: https://github.com/apps/" .
				rawurlencode((string) $app["slug"]) .
				"/installations/new?state=" .
				urlencode($install_state),
		);
		exit();
	}
} else {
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
			_("La GitHub App (%s) se creó y configuró automáticamente."),
			htmlspecialchars((string) ($app["slug"] ?? $app["id"])),
		);
	}
}

header("Location: /list/github/");
exit();
