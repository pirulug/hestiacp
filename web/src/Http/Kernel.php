<?php
declare(strict_types=1);

namespace Hestia\Http;

class Kernel
{
	/** @var array<int, MiddlewareInterface|class-string<MiddlewareInterface>> */
	private array $globalMiddlewares;

	/**
	 * @param array<int, MiddlewareInterface|class-string<MiddlewareInterface>> $globalMiddlewares
	 */
	public function __construct(
		private Router $router,
		array $globalMiddlewares = [],
	) {
		$this->globalMiddlewares = $globalMiddlewares;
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
		return $this->router->match($request);
	}

	public function handle(Request $request): ?Response
	{
		$matched = $this->router->match($request);
		if ($matched === null) {
			return null;
		}

		$request = $request->withRouteParams($matched["params"]);
		$handler = $matched["handler"];

		$core = function (Request $req) use ($handler): Response {
			if (is_array($handler)) {
				[$class, $method] = $handler;
				$instance = new $class();
				$result = $instance->$method($req);
			} else {
				$result = $handler($req);
			}
			return $result instanceof Response ? $result : Response::html((string) $result);
		};

		$stack = array_merge($this->globalMiddlewares, $matched["middlewares"]);
		$pipeline = array_reduce(
			array_reverse($stack),
			function (callable $next, MiddlewareInterface|string $mw): callable {
				return function (Request $req) use ($next, $mw): Response {
					$instance = is_string($mw) ? new $mw() : $mw;
					return $instance->handle($req, $next);
				};
			},
			$core,
		);

		try {
			return $pipeline($request);
		} catch (\Throwable $e) {
			error_log(
				sprintf(
					"[Hestia Kernel] Uncaught %s: %s in %s:%d",
					$e::class,
					$e->getMessage(),
					$e->getFile(),
					$e->getLine(),
				),
			);
			while (ob_get_level() > 0) {
				ob_end_clean();
			}
			if (str_starts_with($request->path, "/api")) {
				return Response::json(["status" => "error", "message" => "Error interno del servidor"], 500);
			}
			$docRoot = (string) ($request->server["DOCUMENT_ROOT"] ?? ($_SERVER["DOCUMENT_ROOT"] ?? ""));
			$errFile = $docRoot !== "" ? $docRoot . "/views/error/50x.html" : "";
			$body = $errFile !== "" && is_file($errFile) ? (string) file_get_contents($errFile) : "500 Internal Server Error";
			return Response::html($body, 500);
		}
	}
}
