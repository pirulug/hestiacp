<?php
header("Content-Type: application/json; charset=utf-8");

include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

$repo = trim($_GET["repo"] ?? "");
if (!preg_match('/^[a-zA-Z0-9._-]+\/[a-zA-Z0-9._-]+$/', $repo)) {
	session_write_close();
	http_response_code(400);
	echo json_encode(["status" => "error", "message" => "Invalid repository format (expected owner/name)"]);
	exit();
}

$target_user = $user_plain;
if ($_SESSION["userContext"] === "admin" && !empty($_GET["user"])) {
	$candidate = preg_replace("/[^a-zA-Z0-9_-]/", "", $_GET["user"]);
	if ($candidate === $_GET["user"]) {
		$target_user = $candidate;
	}
}

$force_refresh = !empty($_GET["refresh"]) && $_GET["refresh"] !== "0";
$cache_ttl = 90;
$now = time();
$cache_key = $target_user . ":" . strtolower($repo);
$cached_entry = $_SESSION["github_branches_cache"][$cache_key] ?? null;

if (
	!$force_refresh &&
	is_array($cached_entry) &&
	isset($cached_entry["branches"], $cached_entry["cached_at"]) &&
	($now - (int) $cached_entry["cached_at"]) < $cache_ttl
) {
	session_write_close();
	echo json_encode([
		"status" => "success",
		"cached" => true,
		"branches" => $cached_entry["branches"],
	]);
	exit();
}

$token = hestia_github_get_user_token($target_user);
if (empty($token)) {
	session_write_close();
	http_response_code(400);
	echo json_encode(["status" => "error", "message" => "GitHub account is not connected"]);
	exit();
}

$prev_etag = (!$force_refresh && is_array($cached_entry) && !empty($cached_entry["etag"])) ? (string) $cached_entry["etag"] : "";

// Release PHP session lock before making outbound HTTPS request
session_write_close();

$res = hestia_github_api_request(
	"https://api.github.com/repos/" . $repo . "/branches?per_page=100",
	$token,
	"GET",
	$prev_etag,
);

$branches = [];
$not_modified = false;
$next_etag = $res["etag"] ?? "";

if ($res["code"] === 304 && is_array($cached_entry) && isset($cached_entry["branches"])) {
	$branches = $cached_entry["branches"];
	$next_etag = $prev_etag;
	$not_modified = true;
} elseif ($res["code"] !== 200 || !is_array($res["json"])) {
	http_response_code(502);
	echo json_encode([
		"status" => "error",
		"message" => $res["json"]["message"] ?? "Failed to fetch branches from GitHub",
	]);
	exit();
} else {
	foreach ($res["json"] as $b) {
		if (!empty($b["name"])) {
			$branches[] = $b["name"];
		}
	}
}

if (@session_start()) {
	$_SESSION["github_branches_cache"][$cache_key] = [
		"branches" => $branches,
		"etag" => $next_etag,
		"cached_at" => time(),
	];
	session_write_close();
}

echo json_encode([
	"status" => "success",
	"cached" => $not_modified,
	"branches" => $branches,
]);
