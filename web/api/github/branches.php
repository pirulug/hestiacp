<?php
header("Content-Type: application/json; charset=utf-8");

include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

$repo = trim($_GET["repo"] ?? "");
if (!preg_match('/^[a-zA-Z0-9._-]+\/[a-zA-Z0-9._-]+$/', $repo)) {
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

$token = hestia_github_get_user_token($target_user);
if (empty($token)) {
	http_response_code(400);
	echo json_encode(["status" => "error", "message" => "GitHub account is not connected"]);
	exit();
}

$res = hestia_github_api_request(
	"https://api.github.com/repos/" . $repo . "/branches?per_page=100",
	$token,
);

if ($res["code"] !== 200 || !is_array($res["json"])) {
	http_response_code(502);
	echo json_encode([
		"status" => "error",
		"message" => $res["json"]["message"] ?? "Failed to fetch branches from GitHub",
	]);
	exit();
}

$branches = [];
foreach ($res["json"] as $b) {
	if (!empty($b["name"])) {
		$branches[] = $b["name"];
	}
}

echo json_encode([
	"status" => "success",
	"branches" => $branches,
]);
