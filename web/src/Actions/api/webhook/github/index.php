<?php
header("Content-Type: application/json; charset=utf-8");

define("HESTIA_CMD", "/usr/bin/sudo /usr/local/hestia/bin/");

try {
	require_once $_SERVER["DOCUMENT_ROOT"] . "/vendor/autoload.php";
} catch (Throwable $ex) {
	http_response_code(500);
	echo json_encode(["status" => "error", "message" => "Autoload error: " . $ex->getMessage()]);
	exit();
}

use function Hestiacp\quoteshellarg\quoteshellarg;

$signature = $_SERVER["HTTP_X_HUB_SIGNATURE_256"] ?? "";
$event_type = $_SERVER["HTTP_X_GITHUB_EVENT"] ?? "push";
$target_user = trim($_GET["user"] ?? "");
if (!empty($target_user) && preg_replace("/[^a-zA-Z0-9_-]/", "", $target_user) !== $target_user) {
	http_response_code(400);
	echo json_encode(["status" => "error", "message" => "Invalid user parameter"]);
	exit();
}

if (empty($signature)) {
	http_response_code(400);
	echo json_encode(["status" => "error", "message" => "Missing X-Hub-Signature-256 header"]);
	exit();
}

$raw_payload = file_get_contents("php://input");
if ($raw_payload === false) {
	$raw_payload = "";
}

$tmp_file = tempnam("/tmp", "hst_gh_wh_");
file_put_contents($tmp_file, $raw_payload);
chmod($tmp_file, 0600);

$cmd =
	HESTIA_CMD .
	"v-dispatch-github-webhook " .
	quoteshellarg($tmp_file) .
	" " .
	quoteshellarg($signature) .
	" " .
	quoteshellarg($event_type);

if (!empty($target_user)) {
	$cmd .= " " . quoteshellarg($target_user);
}

exec($cmd, $output, $return_var);
@unlink($tmp_file);

$response = implode("\n", $output);

if ($return_var === 43) {
	http_response_code(403);
	echo json_encode(["status" => "error", "message" => "Invalid GitHub App webhook signature"]);
	exit();
}

if ($return_var !== 0) {
	http_response_code(400);
	echo json_encode(["status" => "error", "message" => !empty($response) ? $response : "Webhook dispatch failed"]);
	exit();
}

http_response_code(200);
echo !empty($response) ? $response : json_encode(["status" => "success"]);