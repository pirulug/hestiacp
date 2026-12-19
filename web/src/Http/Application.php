<?php
declare(strict_types=1);

namespace Hestia\Http;

class Application
{
	private static ?Kernel $kernel = null;

	public static function boot(string $webRoot): Kernel
	{
		if (self::$kernel !== null) {
			return self::$kernel;
		}

		$router = new Router();

		$webRoutes = $webRoot . "/routes/web.php";
		if (is_file($webRoutes)) {
			$registerWeb = require $webRoutes;
			if (is_callable($registerWeb)) {
				$registerWeb($router);
			}
		}

		$apiRoutes = $webRoot . "/routes/api.php";
		if (is_file($apiRoutes)) {
			$registerApi = require $apiRoutes;
			if (is_callable($registerApi)) {
				$registerApi($router);
			}
		}

		self::$kernel = new Kernel($router);
		return self::$kernel;
	}

	public static function dispatch(string $webRoot): bool
	{
		$kernel = self::boot($webRoot);
		$request = Request::capture();
		$response = $kernel->handle($request);
		if ($response === null) {
			return false;
		}
		$response->send();
		return true;
	}
}
