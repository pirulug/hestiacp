<?php
header("Content-Type: application/json; charset=utf-8");

include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

$target_user = $user_plain;
if ($_SESSION["userContext"] === "admin" && !empty($_GET["user"])) {
	$candidate = preg_replace("/[^a-zA-Z0-9_-]/", "", $_GET["user"]);
	if ($candidate === $_GET["user"]) {
		$target_user = $candidate;
	}
}

$force_refresh = !empty($_GET["refresh"]) && $_GET["refresh"] !== "0";
$cache_ttl = 120;
$now = time();
$cached_entry = $_SESSION["github_repos_cache"][$target_user] ?? null;

// Serve fresh session cache immediately without touching GitHub API
if (
	!$force_refresh &&
	is_array($cached_entry) &&
	isset($cached_entry["repositories"], $cached_entry["cached_at"]) &&
	($now - (int) $cached_entry["cached_at"]) < $cache_ttl
) {
	session_write_close();
	echo json_encode([
		"status" => "success",
		"cached" => true,
		"cached_at" => (int) $cached_entry["cached_at"],
		"total_count" => (int) ($cached_entry["total_count"] ?? count($cached_entry["repositories"])),
		"repositories" => $cached_entry["repositories"],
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

// Release PHP session lock before making outbound HTTPS requests to GitHub API
session_write_close();

$repos = [];
$total_count = 0;
$max_pages = 10;
$first_etag = "";
$not_modified = false;

for ($page = 1; $page <= $max_pages; $page++) {
	$res = hestia_github_api_request(
		"https://api.github.com/installation/repositories?per_page=100&page=" . $page,
		$token,
		"GET",
		$page === 1 ? $prev_etag : "",
	);

	if ($page === 1 && $res["code"] === 304 && is_array($cached_entry) && isset($cached_entry["repositories"])) {
		$repos = $cached_entry["repositories"];
		$total_count = (int) ($cached_entry["total_count"] ?? count($repos));
		$first_etag = $prev_etag;
		$not_modified = true;
		break;
	}

	if ($res["code"] !== 200 || !isset($res["json"]["repositories"])) {
		if ($page === 1) {
			http_response_code(502);
			echo json_encode([
				"status" => "error",
				"message" => $res["json"]["message"] ?? "Failed to fetch repositories from GitHub",
			]);
			exit();
		}
		break;
	}

	if ($page === 1 && !empty($res["etag"])) {
		$first_etag = $res["etag"];
	}

	$total_count = (int) ($res["json"]["total_count"] ?? 0);
	$batch = $res["json"]["repositories"];

	foreach ($batch as $r) {
		$repos[] = [
			"full_name" => $r["full_name"] ?? "",
			"name" => $r["name"] ?? "",
			"owner" => $r["owner"]["login"] ?? "",
			"private" => !empty($r["private"]),
			"default_branch" => $r["default_branch"] ?? "main",
			"clone_url" => $r["clone_url"] ?? "",
			"html_url" => $r["html_url"] ?? "",
			"pushed_at" => $r["pushed_at"] ?? "",
		];
	}

	if (count($batch) < 100 || ($total_count > 0 && count($repos) >= $total_count)) {
		break;
	}
}

if (!$not_modified) {
	usort($repos, function ($a, $b) {
		return strcmp($b["pushed_at"], $a["pushed_at"]);
	});
}

$cached_at = time();
if (@session_start()) {
	$_SESSION["github_repos_cache"][$target_user] = [
		"repositories" => $repos,
		"total_count" => $total_count > 0 ? $total_count : count($repos),
		"etag" => $first_etag,
		"cached_at" => $cached_at,
	];
	session_write_close();
}

echo json_encode([
	"status" => "success",
	"cached" => $not_modified,
	"cached_at" => $cached_at,
	"total_count" => $total_count > 0 ? $total_count : count($repos),
	"repositories" => $repos,
]);
