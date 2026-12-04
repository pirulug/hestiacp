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

$token = hestia_github_get_user_token($target_user);
if (empty($token)) {
	http_response_code(400);
	echo json_encode(["status" => "error", "message" => "GitHub account is not connected"]);
	exit();
}

$repos = [];
$total_count = 0;
$max_pages = 10;

for ($page = 1; $page <= $max_pages; $page++) {
	$res = hestia_github_api_request(
		"https://api.github.com/installation/repositories?per_page=100&page=" . $page,
		$token,
	);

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

usort($repos, function ($a, $b) {
	return strcmp($b["pushed_at"], $a["pushed_at"]);
});

echo json_encode([
	"status" => "success",
	"total_count" => $total_count > 0 ? $total_count : count($repos),
	"repositories" => $repos,
]);
