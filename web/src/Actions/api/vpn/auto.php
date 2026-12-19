<?php
header("Content-Type: application/json; charset=utf-8");

define("HESTIA_CMD", "/usr/bin/sudo /usr/local/hestia/bin/");

try {
	require_once $_SERVER["DOCUMENT_ROOT"] . "/vendor/autoload.php";
} catch (Throwable $ex) {
	http_response_code(500);
	echo json_encode(["status" => "error", "message" => "Autoload error"]);
	exit();
}

use function Hestiacp\quoteshellarg\quoteshellarg;

// Optional shared app key check if VPN_AUTO_KEY is configured in hestia.conf
$hestia_conf = "/usr/local/hestia/conf/hestia.conf";
if (is_readable($hestia_conf)) {
	$conf_raw = @file_get_contents($hestia_conf);
	if ($conf_raw && preg_match("/^VPN_AUTO_KEY='([^']+)'/m", $conf_raw, $m)) {
		$expected_key = $m[1];
		$provided_key = $_SERVER["HTTP_X_PIRUHOST_VPN_KEY"] ?? "";
		if (!hash_equals($expected_key, $provided_key)) {
			http_response_code(403);
			echo json_encode(["status" => "error", "message" => "Clave de aplicacion VPN invalida"]);
			exit();
		}
	}
}

$raw = file_get_contents("php://input");
$json = !empty($raw) ? json_decode($raw, true) : [];
$device = trim((string) ($json["device"] ?? ($_POST["device"] ?? ($_GET["device"] ?? ""))));
$device = strtolower(preg_replace("/[^a-zA-Z0-9_-]+/", "-", $device));
$device = trim($device, "-");
$device = substr($device, 0, 32);

if (empty($device) || !preg_match("/^[a-z0-9][-a-z0-9_]{0,31}$/", $device)) {
	http_response_code(400);
	echo json_encode(["status" => "error", "message" => "Nombre de equipo invalido"]);
	exit();
}

exec(HESTIA_CMD . "v-auto-vpn-client " . quoteshellarg($device), $output, $return_var);
$response = implode("\n", $output);

if ($return_var !== 0 || empty($response)) {
	http_response_code(400);
	echo !empty($response)
		? $response
		: json_encode(["status" => "error", "message" => "No se pudo configurar el cliente VPN"]);
	exit();
}

http_response_code(200);
echo $response;