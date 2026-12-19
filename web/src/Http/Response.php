<?php
declare(strict_types=1);

namespace Hestia\Http;

class Response
{
	/** @var array<string, string> */
	private array $headers;
	private bool $alreadySent;
	private ?string $actionFile;

	/**
	 * @param array<string, string> $headers
	 */
	public function __construct(
		private string $body = "",
		private int $status = 200,
		array $headers = [],
		bool $alreadySent = false,
		?string $actionFile = null,
	) {
		$this->headers = $headers;
		$this->alreadySent = $alreadySent;
		$this->actionFile = $actionFile;
	}

	/**
	 * @param array<string, mixed> $data
	 */
	public static function json(array $data, int $status = 200): self
	{
		return new self(
			(string) json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
			$status,
			["Content-Type" => "application/json; charset=utf-8"],
		);
	}

	public static function html(string $html, int $status = 200): self
	{
		return new self(
			$html,
			$status,
			["Content-Type" => "text/html; charset=utf-8"],
		);
	}

	public static function redirect(string $url, int $status = 302): self
	{
		return new self("", $status, ["Location" => $url]);
	}

	/**
	 * Marker response for legacy render_page() output already streamed to PHP output buffer.
	 */
	public static function streamed(): self
	{
		return new self("", 200, [], true);
	}

	/**
	 * Marker response that instructs the Front Controller to execute an action script in global scope.
	 */
	public static function action(string $filePath): self
	{
		return new self("", 200, [], true, $filePath);
	}

	public function actionFile(): ?string
	{
		return $this->actionFile;
	}

	public function status(): int
	{
		return $this->status;
	}

	public function body(): string
	{
		return $this->body;
	}

	/**
	 * @return array<string, string>
	 */
	public function headers(): array
	{
		return $this->headers;
	}

	public function isAlreadySent(): bool
	{
		return $this->alreadySent;
	}

	public function send(): void
	{
		if ($this->alreadySent) {
			return;
		}
		while (ob_get_level() > 0) {
			ob_end_clean();
		}
		http_response_code($this->status);
		foreach ($this->headers as $name => $value) {
			header($name . ": " . $value);
		}
		echo $this->body;
	}
}
