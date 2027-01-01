<?php
declare(strict_types=1);

namespace Hestiacp\quoteshellarg;

if (!function_exists(__NAMESPACE__ . "\\quoteshellarg")) {
	/**
	 * UTF-8 safe single-quote shell argument escaper (Vanilla PHP replacement for hestiacp/phpquoteshellarg).
	 */
	function quoteshellarg(string|int|float|bool|null $arg): string
	{
		if ($arg === null) {
			return "''";
		}
		if (is_bool($arg)) {
			$str = $arg ? "1" : "";
		} else {
			$str = (string) $arg;
		}
		// Strip null bytes and escape single quotes safely for POSIX sh / bash
		$str = str_replace("\0", "", $str);
		return "'" . str_replace("'", "'\\''", $str) . "'";
	}
}
