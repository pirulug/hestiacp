<?php
use function Hestiacp\quoteshellarg\quoteshellarg;

ob_start();
$TAB = "GITHUB";

// Main include
include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

$is_github_admin = $_SESSION["userContext"] === "admin" && empty($_SESSION["look"]);

// Handle GET actions
$action = $_GET["action"] ?? "";
if ($action === "disconnect") {
	verify_csrf($_GET);
	$clear_all = ($_GET["all"] ?? "no") === "yes" ? " all" : "";
	exec(HESTIA_CMD . "v-delete-user-github " . $user . $clear_all, $output, $return_var);
	check_return_code($return_var, $output);
	unset($output);
	unset($_SESSION["github_token_cache"][$user_plain]);
	unset($_SESSION["github_repos_cache"][$user_plain]);
	unset($_SESSION["github_branches_cache"]);
	if (empty($_SESSION["error_msg"])) {
		$_SESSION["ok_msg"] = _("Cuenta de GitHub desconectada.");
	}
	header("Location: /list/github/");
	exit();
}

if ($action === "delete_app" && $is_github_admin) {
	verify_csrf($_GET);
	exec(HESTIA_CMD . "v-delete-sys-github-app", $output, $return_var);
	check_return_code($return_var, $output);
	unset($output);
	unset($_SESSION["github_token_cache"]);
	unset($_SESSION["github_repos_cache"]);
	unset($_SESSION["github_branches_cache"]);
	if (empty($_SESSION["error_msg"])) {
		unset($_SESSION["GITHUB_APP"]);
		unset($_SESSION["GITHUB_APP_SLUG"]);
		$_SESSION["ok_msg"] = _("Configuración de la GitHub App eliminada.");
	}
	header("Location: /list/github/");
	exit();
}

// Fetch system GitHub App status (admin)
$github_app = null;
if ($is_github_admin) {
	exec(HESTIA_CMD . "v-list-sys-github-app json", $out_app, $ret_app);
	$github_app = json_decode(implode("", $out_app), true);
	unset($out_app);
}

// Fetch user GitHub connection status ($user is already quoteshellarg-escaped by main.php)
exec(HESTIA_CMD . "v-list-user-github " . $user . " json", $out_user, $ret_user);
$github_user = json_decode(implode("", $out_user), true);
unset($out_user);
if (!empty($github_user["CONNECTED"]) && $github_user["CONNECTED"] === "yes") {
	$_SESSION["GITHUB_CONNECTED"][$user_plain] = $github_user["ACCOUNT_LOGIN"] ?? "conectado";
} else {
	unset($_SESSION["GITHUB_CONNECTED"][$user_plain]);
}

$panel_origin = hestia_github_panel_origin();
$manifest_state = hestia_github_sign_state(["flow" => "manifest", "scope" => "system", "ts" => time()]);
$user_manifest_state = hestia_github_sign_state(["flow" => "manifest", "scope" => "user", "user" => $user_plain, "ts" => time()]);
$install_state = hestia_github_sign_state(["flow" => "install", "user" => $user_plain, "ts" => time()]);

$github_manifest_json = json_encode(
	[
		"name" => "HestiaCP-" . substr(preg_replace("/[^a-zA-Z0-9-]/", "", gethostname()), 0, 18),
		"url" => $panel_origin,
		"hook_attributes" => [
			"url" => $panel_origin . "/api/webhook/github/",
			"active" => true,
		],
		"redirect_url" => $panel_origin . "/api/github/manifest-callback.php",
		"setup_url" => $panel_origin . "/api/github/install-callback.php",
		"callback_urls" => [
			$panel_origin . "/api/github/install-callback.php",
		],
		"public" => true,
		"default_permissions" => [
			"contents" => "read",
			"metadata" => "read",
		],
		"default_events" => ["push"],
	],
	JSON_UNESCAPED_SLASHES,
);

$user_github_manifest_json = json_encode(
	[
		"name" => "Hestia-" . substr(preg_replace("/[^a-zA-Z0-9-]/", "", $user_plain . "-" . gethostname()), 0, 22),
		"url" => $panel_origin,
		"hook_attributes" => [
			"url" => $panel_origin . "/api/webhook/github/?user=" . urlencode($user_plain),
			"active" => true,
		],
		"redirect_url" => $panel_origin . "/api/github/manifest-callback.php",
		"setup_url" => $panel_origin . "/api/github/install-callback.php",
		"callback_urls" => [
			$panel_origin . "/api/github/install-callback.php",
		],
		"public" => false,
		"default_permissions" => [
			"contents" => "read",
			"metadata" => "read",
		],
		"default_events" => ["push"],
	],
	JSON_UNESCAPED_SLASHES,
);

$github_connect_url = "";
if (!empty($github_user["APP_SLUG"])) {
	$github_connect_url =
		"https://github.com/apps/" .
		rawurlencode($github_user["APP_SLUG"]) .
		"/installations/new?state=" .
		urlencode($install_state);
}

// Fetch user web domains for quick deploy linking
exec(HESTIA_CMD . "v-list-web-domains " . $user . " json", $out_domains, $ret_domains);
$user_domains = json_decode(implode("", $out_domains), true);
if (!is_array($user_domains)) {
	$user_domains = [];
}
unset($out_domains);

// Map linked repositories -> domains in <1ms using hestia-core Rust binary
$github_repo_domains = hestia_github_get_repo_domain_map($user_plain);

// Render page
render_page($user, $TAB, "list_github");

// Back uri
$_SESSION["back"] = $_SERVER["REQUEST_URI"];

// Flush session messages
unset($_SESSION["error_msg"]);
unset($_SESSION["ok_msg"]);
