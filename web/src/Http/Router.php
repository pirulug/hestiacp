<?php
declare(strict_types=1);

namespace Hestia\Http;

class Router
{
	/**
	 * @var array<int, array{
	 *   methods: string[],
	 *   pattern: string,
	 *   regex: string,
	 *   handler: callable|array{0: class-string, 1: string},
	 *   middlewares: array<int, MiddlewareInterface|class-string<MiddlewareInterface>>
	 * }>
	 */
	private array $routes = [];

	/**
	 * @param string[] $methods
	 * @param callable|array{0: class-string, 1: string} $handler
	 * @param array<int, MiddlewareInterface|class-string<MiddlewareInterface>> $middlewares
	 */
	public function add(array $methods, string $pattern, callable|array $handler, array $middlewares = []): self
	{
		$normalized = "/" . trim($pattern, "/");
		if ($normalized === "/") {
			$regex = "#^/$#";
		} else {
			$escaped = preg_replace_callback(
				"/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/",
				fn (array $m) => "(?P<" . $m[1] . ">[^/]+)",
				$normalized,
			);
			$regex = "#^" . $escaped . "$#";
		}

		$this->routes[] = [
			"methods" => array_map("strtoupper", $methods),
			"pattern" => $normalized,
			"regex" => $regex,
			"handler" => $handler,
			"middlewares" => $middlewares,
		];

		return $this;
	}

	/**
	 * @param callable|array{0: class-string, 1: string} $handler
	 * @param array<int, MiddlewareInterface|class-string<MiddlewareInterface>> $middlewares
	 */
	public function get(string $pattern, callable|array $handler, array $middlewares = []): self
	{
		return $this->add(["GET", "HEAD"], $pattern, $handler, $middlewares);
	}

	/**
	 * @param callable|array{0: class-string, 1: string} $handler
	 * @param array<int, MiddlewareInterface|class-string<MiddlewareInterface>> $middlewares
	 */
	public function post(string $pattern, callable|array $handler, array $middlewares = []): self
	{
		return $this->add(["POST"], $pattern, $handler, $middlewares);
	}

	/**
	 * @param callable|array{0: class-string, 1: string} $handler
	 * @param array<int, MiddlewareInterface|class-string<MiddlewareInterface>> $middlewares
	 */
	public function any(string $pattern, callable|array $handler, array $middlewares = []): self
	{
		return $this->add(["GET", "POST", "HEAD"], $pattern, $handler, $middlewares);
	}

	/**
	 * @return array{
	 *   handler: callable|array{0: class-string, 1: string},
	 *   params: array<string, string>,
	 *   middlewares: array<int, MiddlewareInterface|class-string<MiddlewareInterface>>
	 * }|null
	 */
	public function match(Request $request): ?array
	{
		foreach ($this->routes as $route) {
			if (!in_array($request->method, $route["methods"], true)) {
				continue;
			}
			if (preg_match($route["regex"], $request->path, $matches)) {
				$params = [];
				foreach ($matches as $k => $v) {
					if (is_string($k)) {
						$params[$k] = $v;
					}
				}
				return [
					"handler" => $route["handler"],
					"params" => $params,
					"middlewares" => $route["middlewares"],
				];
			}
		}
		return null;
	}
}
