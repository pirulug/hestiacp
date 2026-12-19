<?php
declare(strict_types=1);

namespace Hestia\Http;

class Request
{
	public readonly string $method;
	public readonly string $path;
	/** @var array<string, mixed> */
	public readonly array $query;
	/** @var array<string, mixed> */
	public readonly array $post;
	/** @var array<string, mixed> */
	public readonly array $server;
	/** @var array<string, string> */
	private array $routeParams = [];
	/** @var array<string, mixed> */
	private array $attributes = [];

	/**
	 * @param array<string, mixed> $query
	 * @param array<string, mixed> $post
	 * @param array<string, mixed> $server
	 */
	public function __construct(
		string $method,
		string $path,
		array $query = [],
		array $post = [],
		array $server = [],
	) {
		$this->method = strtoupper($method);
		$normalized = "/" . trim($path, "/");
		if (str_ends_with($normalized, "/index.php")) {
			$normalized = substr($normalized, 0, -strlen("/index.php")) ?: "/";
		}
		$this->path = $normalized === "/" ? "/" : $normalized;
		$this->query = $query;
		$this->post = $post;
		$this->server = $server;
	}

	public static function capture(): self
	{
		$method = (string) ($_SERVER["REQUEST_METHOD"] ?? "GET");
		$uri = (string) ($_SERVER["REQUEST_URI"] ?? "/");
		$path = (string) (parse_url($uri, PHP_URL_PATH) ?: "/");
		return new self($method, $path, $_GET, $_POST, $_SERVER);
	}

	public function query(string $key, mixed $default = null): mixed
	{
		return $this->query[$key] ?? $default;
	}

	public function post(string $key, mixed $default = null): mixed
	{
		return $this->post[$key] ?? $default;
	}

	public function input(string $key, mixed $default = null): mixed
	{
		return $this->post[$key] ?? ($this->query[$key] ?? $default);
	}

	public function header(string $name, string $default = ""): string
	{
		$key = "HTTP_" . strtoupper(str_replace("-", "_", $name));
		return (string) ($this->server[$key] ?? $default);
	}

	public function isPost(): bool
	{
		return $this->method === "POST";
	}

	/**
	 * @param array<string, string> $params
	 */
	public function withRouteParams(array $params): self
	{
		$clone = clone $this;
		$clone->routeParams = $params;
		return $clone;
	}

	public function param(string $key, ?string $default = null): ?string
	{
		return $this->routeParams[$key] ?? $default;
	}

	public function withAttribute(string $key, mixed $value): self
	{
		$clone = clone $this;
		$clone->attributes[$key] = $value;
		return $clone;
	}

	public function attribute(string $key, mixed $default = null): mixed
	{
		return $this->attributes[$key] ?? $default;
	}
}
