<?php
declare(strict_types=1);

$uriPath = (string) (parse_url((string) ($_SERVER["REQUEST_URI"] ?? "/"), PHP_URL_PATH) ?: "/");
$normalizedPath = "/" . trim($uriPath, "/");
if (str_ends_with($normalizedPath, "/index.php")) {
	$normalizedPath = substr($normalizedPath, 0, -strlen("/index.php")) ?: "/";
}

if ($normalizedPath === "/") {
	session_start();
	header("Location: /" . (isset($_SESSION["user"]) ? "list/user" : "login") . "/");
	exit();
}

require_once $_SERVER["DOCUMENT_ROOT"] . "/vendor/autoload.php";

$kernel = Hestia\Http\Application::boot($_SERVER["DOCUMENT_ROOT"]);
$request = Hestia\Http\Request::capture();
$matched = $kernel->match($request);

if ($matched === null) {
	http_response_code(404);
	$errPage = $_SERVER["DOCUMENT_ROOT"] . "/views/error/404.html";
	if (is_file($errPage)) {
		readfile($errPage);
	} else {
		echo "404 Not Found";
	}
	exit();
}

// Closure handlers (ActionController::file) manage their own inc/main.php in global scope
if (!is_array($matched["handler"])) {
	$actionResponse = $kernel->handle($request);
	if ($actionResponse !== null && $actionResponse->actionFile() !== null) {
		require $actionResponse->actionFile();
		exit();
	}
	if ($actionResponse !== null) {
		$actionResponse->send();
		exit();
	}
	http_response_code(404);
	exit();
}

// OOP Controllers: initialize session/auth via inc/main.php and dispatch through Kernel
ob_start();
if ($normalizedPath === "/login" || $normalizedPath === "/login/index.php") {
	define("NO_AUTH_REQUIRED", true);
	$TAB = "LOGIN";
}
$tabMap = [
	"/list/user" => "USER",
	"/list/web" => "WEB",
	"/list/db" => "DB",
	"/list/dns" => "DNS",
	"/list/mail" => "MAIL",
	"/list/cron" => "CRON",
	"/list/backup" => "BACKUP",
	"/list/server" => "SERVER",
	"/edit/server" => "SERVER",
	"/list/github" => "GITHUB",
	"/edit/git" => "WEB",
	"/edit/websocket" => "WEB",
];
foreach ($tabMap as $prefix => $tabName) {
	if (str_starts_with($normalizedPath, $prefix)) {
		if ($prefix === "/edit/git") {
			unset($_SESSION["error_msg"]);
		}
		$TAB = $tabName;
		break;
	}
}

include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";

$response = $kernel->handle($request);
if ($response === null) {
	while (ob_get_level() > 0) {
		ob_end_clean();
	}
	http_response_code(404);
	exit();
}

$response->send();
