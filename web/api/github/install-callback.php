<?php
use function Hestiacp\quoteshellarg\quoteshellarg;

ob_start();
include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

$installation_id = trim($_GET["installation_id"] ?? "");
$state = trim($_GET["state"] ?? "");

if (empty($installation_id) || !ctype_digit($installation_id)) {
	$_SESSION["error_msg"] = _("ID de instalación de GitHub faltante o inválido.");
	header("Location: /list/github/");
	exit();
}

$state_data = hestia_github_verify_state($state);
if ($state_data === null || ($state_data["flow"] ?? "") !== "install") {
	$_SESSION["error_msg"] = _("El estado de instalación de GitHub expiró o no es válido. Inténtalo de nuevo.");
	header("Location: /list/github/");
	exit();
}

$target_user = $user_plain;
$return_domain = "";

if (!empty($state_data["user"]) && ($_SESSION["userContext"] === "admin" || $state_data["user"] === $user_plain)) {
	$target_user = $state_data["user"];
}
if (!empty($state_data["domain"])) {
	$return_domain = $state_data["domain"];
}

// Save installation first, then resolve account login from installation repositories
$cmd =
	HESTIA_CMD .
	"v-add-user-github " .
	quoteshellarg($target_user) .
	" " .
	quoteshellarg($installation_id) .
	" " .
	quoteshellarg("github") .
	" " .
	quoteshellarg("User");

exec($cmd, $output, $return_var);
check_return_code($return_var, $output);
unset($output);

if (empty($_SESSION["error_msg"])) {
	unset($_SESSION["github_token_cache"][$target_user]);
	$token = hestia_github_get_user_token($target_user);
	if (!empty($token)) {
		$repo_res = hestia_github_api_request(
			"https://api.github.com/installation/repositories?per_page=1",
			$token,
		);
		if ($repo_res["code"] === 200 && !empty($repo_res["json"]["repositories"][0]["owner"]["login"])) {
			$owner = $repo_res["json"]["repositories"][0]["owner"];
			exec(
				HESTIA_CMD .
					"v-add-user-github " .
					quoteshellarg($target_user) .
					" " .
					quoteshellarg($installation_id) .
					" " .
					quoteshellarg($owner["login"]) .
					" " .
					quoteshellarg($owner["type"] ?? "User"),
			);
		}
	}
	$_SESSION["ok_msg"] = _("Cuenta de GitHub conectada correctamente. Ya puedes seleccionar repositorios y desplegar en un clic.");
}

if (!empty($return_domain)) {
	$q = ["domain" => $return_domain, "token" => $_SESSION["token"]];
	if ($target_user !== $_SESSION["user"]) {
		$q["user"] = $target_user;
	}
	header("Location: /edit/git/?" . http_build_query($q));
	exit();
}

header("Location: /list/github/");
exit();
