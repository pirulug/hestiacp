<?php
use function Hestiacp\quoteshellarg\quoteshellarg;

function hestia_github_panel_origin() {
	$backend_port = !empty($_SESSION["BACKEND_PORT"]) ? $_SESSION["BACKEND_PORT"] : "8083";
	$panel_host = !empty($_SERVER["HTTP_HOST"]) ? $_SERVER["HTTP_HOST"] : gethostname();
	if (!str_contains($panel_host, ":") && !empty($backend_port) && $backend_port !== "80" && $backend_port !== "443") {
		$panel_host .= ":" . $backend_port;
	}
	return "https://" . $panel_host;
}

function hestia_github_sign_state($data) {
	$secret = $_SESSION["token"] ?? "";
	$json = json_encode($data);
	$b64 = rtrim(strtr(base64_encode($json), "+/", "-_"), "=");
	$sig = hash_hmac("sha256", $b64, $secret);
	return $b64 . "." . $sig;
}

function hestia_github_verify_state($state) {
	if (empty($state) || !str_contains($state, ".")) {
		return null;
	}
	$secret = $_SESSION["token"] ?? "";
	if (empty($secret)) {
		return null;
	}
	[$b64, $sig] = explode(".", $state, 2);
	$expected = hash_hmac("sha256", $b64, $secret);
	if (!hash_equals($expected, $sig)) {
		return null;
	}
	$decoded = base64_decode(strtr($b64, "-_", "+/"));
	$data = json_decode((string) $decoded, true);
	return is_array($data) ? $data : null;
}

function hestia_github_api_request($url, $token = "", $method = "GET", $etag = "") {
	$headers = [
		"Accept: application/vnd.github+json",
		"User-Agent: HestiaCP-GitHub-App",
		"X-GitHub-Api-Version: 2022-11-28",
	];
	if (!empty($token)) {
		$headers[] = "Authorization: Bearer " . $token;
	}
	if (!empty($etag) && $method === "GET") {
		$headers[] = "If-None-Match: " . $etag;
	}

	$response_etag = "";
	$ch = curl_init($url);
	$opts = [
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_TIMEOUT => 10,
		CURLOPT_CONNECTTIMEOUT => 5,
		CURLOPT_ENCODING => "",
		CURLOPT_HTTPHEADER => $headers,
		CURLOPT_HEADERFUNCTION => function ($curl, $header_line) use (&$response_etag) {
			if (stripos($header_line, "etag:") === 0) {
				$response_etag = trim(substr($header_line, 5));
			}
			return strlen($header_line);
		},
	];
	if ($method === "POST") {
		$opts[CURLOPT_POST] = true;
	}
	curl_setopt_array($ch, $opts);
	$body = curl_exec($ch);
	$code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
	$err = curl_error($ch);
	curl_close($ch);

	return [
		"code" => $code,
		"body" => (string) $body,
		"json" => $code === 304 ? null : json_decode((string) $body, true),
		"etag" => $response_etag,
		"error" => $err,
	];
}

function hestia_github_get_user_token($user_plain) {
	$cache_key = $user_plain;
	if (
		!empty($_SESSION["github_token_cache"][$cache_key]["token"]) &&
		($_SESSION["github_token_cache"][$cache_key]["expires"] ?? 0) > time()
	) {
		return $_SESSION["github_token_cache"][$cache_key]["token"];
	}

	exec(HESTIA_CMD . "v-get-github-token " . quoteshellarg($user_plain), $out, $ret);
	if ($ret !== 0 || empty($out[0])) {
		return "";
	}
	$token = trim($out[0]);
	$_SESSION["github_token_cache"][$cache_key] = [
		"token" => $token,
		"expires" => time() + 2700,
	];
	return $token;
}

/**
 * Returns a map of normalized lowercase `owner/repo` => ["domain1.com", ...] for a user.
 * Uses `hestia-core git-domain-map-json` when available for sub-millisecond parsing.
 */
function hestia_github_get_repo_domain_map($user_plain) {
	if (!preg_match("/^[a-zA-Z0-9_-]+$/", (string) $user_plain)) {
		return [];
	}
	$git_conf = "/usr/local/hestia/data/users/" . $user_plain . "/git.conf";
	if (!is_readable($git_conf)) {
		return [];
	}

	$core_bin = defined("HESTIA_DIR_BIN") ? HESTIA_DIR_BIN . "hestia-core" : "/usr/local/hestia/bin/hestia-core";
	if (is_executable($core_bin)) {
		$out = [];
		$ret = 0;
		exec(quoteshellarg($core_bin) . " git-domain-map-json " . quoteshellarg($git_conf), $out, $ret);
		if ($ret === 0 && !empty($out)) {
			$decoded = json_decode(implode("", $out), true);
			if (is_array($decoded)) {
				return $decoded;
			}
		}
	}

	$map = [];
	$lines = @file($git_conf, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	if (!is_array($lines)) {
		return [];
	}
	foreach ($lines as $line) {
		if (preg_match("/DOMAIN='([^']+)'/", $line, $dm) && preg_match("/REPO='([^']+)'/", $line, $rm)) {
			$domain = $dm[1];
			$repo = strtolower(trim($rm[1]));
			$repo = preg_replace("#^(?:https?://github\.com/|git@github\.com:|ssh://git@github\.com/)#", "", $repo);
			$repo = preg_replace("/\.git$/", "", $repo);
			$repo = trim($repo, "/");
			if (str_contains($repo, "/")) {
				$map[$repo] = $map[$repo] ?? [];
				if (!in_array($domain, $map[$repo], true)) {
					$map[$repo][] = $domain;
				}
			}
		}
	}
	return $map;
}
