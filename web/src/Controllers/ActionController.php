<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class ActionController
{
	/**
	 * Create a route handler that dispatches an action script under web/src/Actions/.
	 *
	 * @return callable(Request): Response
	 */
	public static function file(string $relativePath): callable
	{
		$clean = ltrim(str_replace("\\", "/", $relativePath), "/");
		return static function (Request $request) use ($clean): Response {
			$fullPath = (string) $_SERVER["DOCUMENT_ROOT"] . "/src/Actions/" . $clean;
			if (!is_file($fullPath)) {
				return Response::html("404 Not Found", 404);
			}
			return Response::action($fullPath);
		};
	}
}
