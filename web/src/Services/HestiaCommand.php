<?php
declare(strict_types=1);

namespace Hestia\Services;

use function Hestiacp\quoteshellarg\quoteshellarg;

class HestiaCommand
{
	/**
	 * Execute a privileged Hestia bin command (`v-*`) with safe argument escaping.
	 *
	 * @param string[] $args
	 * @return array{code: int, output: string[], raw: string}
	 */
	public function run(string $binary, array $args = []): array
	{
		$escaped = array_map(static fn (string $a): string => quoteshellarg($a), $args);
		$cmd = HESTIA_CMD . $binary . (!empty($escaped) ? " " . implode(" ", $escaped) : "");
		$output = [];
		$code = 0;
		exec($cmd, $output, $code);

		return [
			"code" => $code,
			"output" => $output,
			"raw" => implode("\n", $output),
		];
	}

	/**
	 * Execute a Hestia bin command expecting JSON output.
	 *
	 * @param string[] $args
	 * @return array{code: int, data: array<string, mixed>, output: string[]}
	 */
	public function json(string $binary, array $args = []): array
	{
		$res = $this->run($binary, $args);
		$decoded = $res["code"] === 0 ? json_decode(implode("", $res["output"]), true) : null;

		return [
			"code" => $res["code"],
			"data" => is_array($decoded) ? $decoded : [],
			"output" => $res["output"],
		];
	}

	/**
	 * Execute a subcommand of the Rust `hestia-core` binary if available.
	 *
	 * @param string[] $args
	 * @return array{code: int, output: string[], raw: string}|null
	 */
	public function core(string $subcommand, array $args = []): ?array
	{
		$coreBin = (defined("HESTIA_DIR_BIN") ? HESTIA_DIR_BIN : "/usr/local/hestia/bin/") . "hestia-core";
		if (!is_executable($coreBin)) {
			return null;
		}
		$escaped = array_map(static fn (string $a): string => quoteshellarg($a), $args);
		$cmd = quoteshellarg($coreBin) . " " . quoteshellarg($subcommand) . (!empty($escaped) ? " " . implode(" ", $escaped) : "");
		$output = [];
		$code = 0;
		exec($cmd, $output, $code);

		return [
			"code" => $code,
			"output" => $output,
			"raw" => implode("\n", $output),
		];
	}
}
