<?php
declare(strict_types=1);

namespace Hestia\Middleware;

use Hestia\Http\MiddlewareInterface;
use Hestia\Http\Request;
use Hestia\Http\Response;

class AdminOnlyMiddleware implements MiddlewareInterface
{
	public function __construct(private string $redirectTo = "/list/user/")
	{
	}

	public function handle(Request $request, callable $next): Response
	{
		if (($_SESSION["userContext"] ?? "") !== "admin") {
			return Response::redirect($this->redirectTo);
		}
		return $next($request);
	}
}
