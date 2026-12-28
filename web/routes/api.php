<?php
declare(strict_types=1);

use Hestia\Controllers\ActionController;
use Hestia\Controllers\CronController;
use Hestia\Controllers\GitHubController;
use Hestia\Http\Router;

return static function (Router $router): void {
	$router->get("/api/cron/files", [CronController::class, "files"]);
	$router->get("/api/github/repos", [GitHubController::class, "repos"]);
	$router->get("/api/github/repos.php", [GitHubController::class, "repos"]);
	$router->get("/api/github/branches", [GitHubController::class, "branches"]);
	$router->get("/api/github/branches.php", [GitHubController::class, "branches"]);

	// API & webhook actions (100% routed)
	$router->any("/api/github/install-callback.php", ActionController::file("api/github/install-callback.php"));
	$router->any("/api/github/install-callback", ActionController::file("api/github/install-callback.php"));
	$router->any("/api/github/manifest-callback.php", ActionController::file("api/github/manifest-callback.php"));
	$router->any("/api/github/manifest-callback", ActionController::file("api/github/manifest-callback.php"));
	$router->any("/api", ActionController::file("api/index.php"));
	$router->any("/api/vpn/auto.php", ActionController::file("api/vpn/auto.php"));
	$router->any("/api/vpn/auto", ActionController::file("api/vpn/auto.php"));
	$router->any("/api/webhook/github", ActionController::file("api/webhook/github/index.php"));
	$router->any("/api/webhook", ActionController::file("api/webhook/index.php"));
};