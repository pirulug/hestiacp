<?php
declare(strict_types=1);

namespace Hestia\Http;

interface MiddlewareInterface
{
	/**
	 * @param callable(Request): Response $next
	 */
	public function handle(Request $request, callable $next): Response;
}
