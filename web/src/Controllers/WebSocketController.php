<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class WebSocketController extends BaseController
{
	public function edit(Request $request): Response
	{
		$domain = trim((string) $request->query("domain", ""));
		if ($domain === "") {
			return $this->redirect("/list/web/");
		}

		$ctx = $this->resolveUserContext($request, $domain);
		$userPlain = $ctx["user_plain"];
		$userArg = $ctx["user_arg"];
		$userParam = $ctx["user_param"];

		$domainRes = $this->cmd->json("v-list-web-domain", [$userPlain, $domain, "json"]);
		if ($domainRes["code"] !== 0 || empty($domainRes["data"][$domain])) {
			check_return_code_redirect($domainRes["code"], $domainRes["output"], "/list/web/");
			return $this->redirect("/list/web/");
		}
		$domainInfo = $domainRes["data"][$domain];
		$hasSsl = (($domainInfo["SSL"] ?? "no") === "yes");

		$action = trim((string) ($request->query("action") ?? ""));

		if ($action === "fetch_logs") {
			return $this->fetchLogs($request, $userPlain, $domain);
		}

		if ($action !== "") {
			return $this->handleAction($request, $action, $userPlain, $domain, $userParam);
		}

		if ($request->isPost() && !empty($request->post("add_ws"))) {
			return $this->handleAdd($request, $userPlain, $domain, $userParam);
		}

		$wsRes = $this->cmd->json("v-list-web-domain-websockets", [$userPlain, $domain, "json"]);
		$endpoints = is_array($wsRes["data"]) ? $wsRes["data"] : [];

		return $this->render($userArg, "WEB", "edit_web_websocket", [
			"user_plain" => $userPlain,
			"v_domain" => $domain,
			"v_has_ssl" => $hasSsl,
			"v_endpoints" => $endpoints,
			"v_default_work_dir" => "/home/" . $userPlain . "/web/" . $domain . "/public_html",
		]);
	}

	private function handleAdd(Request $request, string $userPlain, string $domain, string $userParam): Response
	{
		verify_csrf($request->post);
		$redirectUrl = "/edit/websocket/?domain=" . urlencode($domain) . $userParam;

		$wsPath = trim((string) $request->post("v_ws_path", "/ws"));
		if ($wsPath === "") {
			$wsPath = "/ws";
		}
		if (!str_starts_with($wsPath, "/")) {
			$wsPath = "/" . $wsPath;
		}
		$targetPort = trim((string) $request->post("v_target_port", ""));
		$targetHost = trim((string) $request->post("v_target_host", "127.0.0.1"));
		$targetPath = trim((string) $request->post("v_target_path", ""));
		$readTimeout = trim((string) $request->post("v_read_timeout", "86400"));
		$managedService = !empty($request->post("v_managed_service")) ? "yes" : "no";
		$workDir = trim((string) $request->post("v_work_dir", ""));
		$startCmd = trim((string) $request->post("v_start_cmd", ""));

		if (!preg_match('/^\/[a-zA-Z0-9._\/-]*$/', $wsPath) || str_contains($wsPath, "..")) {
			$_SESSION["error_msg"] = "La ruta WebSocket no es valida (ejemplo: /ws o /socket.io/).";
			return $this->redirect($redirectUrl);
		}

		if (!ctype_digit($targetPort) || (int) $targetPort < 1024 || (int) $targetPort > 65535) {
			$_SESSION["error_msg"] = "El puerto local debe ser un numero entre 1024 y 65535.";
			return $this->redirect($redirectUrl);
		}

		if ($targetHost !== "127.0.0.1" && $targetHost !== "localhost") {
			$targetHost = "127.0.0.1";
		}

		if ($targetPath !== "" && (!preg_match('/^\/[a-zA-Z0-9._\/-]*$/', $targetPath) || str_contains($targetPath, ".."))) {
			$_SESSION["error_msg"] = "La ruta destino en el backend no es valida.";
			return $this->redirect($redirectUrl);
		}

		if (!ctype_digit($readTimeout) || (int) $readTimeout < 60 || (int) $readTimeout > 86400) {
			$readTimeout = "86400";
		}

		$startCmdB64 = "";
		if ($managedService === "yes") {
			if ($startCmd === "") {
				$_SESSION["error_msg"] = "Debes indicar el comando de inicio si activas el servicio administrado.";
				return $this->redirect($redirectUrl);
			}
			$startCmdB64 = base64_encode(str_replace(["\r", "\n"], "", $startCmd));
		}

		$res = $this->cmd->run("v-add-web-domain-websocket", [
			$userPlain,
			$domain,
			$wsPath,
			$targetPort,
			$targetHost,
			$targetPath,
			$readTimeout,
			$managedService,
			$workDir,
			$startCmdB64,
		]);
		check_return_code($res["code"], $res["output"]);

		if (empty($_SESSION["error_msg"])) {
			$_SESSION["ok_msg"] = sprintf(
				'WebSocket "%s" (puerto %s) configurado correctamente.',
				$wsPath,
				$targetPort,
			);
		}

		return $this->redirect($redirectUrl);
	}

	private function handleAction(Request $request, string $action, string $userPlain, string $domain, string $userParam): Response
	{
		verify_csrf($request->query);
		$redirectUrl = "/edit/websocket/?domain=" . urlencode($domain) . $userParam;
		$wsId = trim((string) $request->query("id", ""));

		if ($action === "delete") {
			if ($wsId === "" || !preg_match("/^[a-zA-Z0-9_-]+$/", $wsId)) {
				$_SESSION["error_msg"] = "Identificador de WebSocket no valido.";
				return $this->redirect($redirectUrl);
			}
			$res = $this->cmd->run("v-delete-web-domain-websocket", [$userPlain, $domain, $wsId]);
			check_return_code($res["code"], $res["output"]);
			if (empty($_SESSION["error_msg"])) {
				$_SESSION["ok_msg"] = "WebSocket eliminado correctamente.";
			}
			return $this->redirect($redirectUrl);
		}

		if (in_array($action, ["start", "stop", "restart"], true)) {
			if ($wsId === "" || !preg_match("/^[a-zA-Z0-9_-]+$/", $wsId)) {
				$_SESSION["error_msg"] = "Identificador de WebSocket no valido.";
				return $this->redirect($redirectUrl);
			}
			$res = $this->cmd->run("v-manage-web-domain-websocket", [$userPlain, $domain, $wsId, $action]);
			check_return_code($res["code"], $res["output"]);
			if (empty($_SESSION["error_msg"])) {
				$labels = [
					"start" => "Servicio WebSocket iniciado correctamente.",
					"stop" => "Servicio WebSocket detenido correctamente.",
					"restart" => "Servicio WebSocket reiniciado correctamente.",
				];
				$_SESSION["ok_msg"] = $labels[$action];
			}
			return $this->redirect($redirectUrl);
		}

		return $this->redirect($redirectUrl);
	}

	private function fetchLogs(Request $request, string $owner, string $domain): Response
	{
		verify_csrf($request->query);
		session_write_close();

		$wsId = trim((string) $request->query("id", ""));
		if (
			!preg_match("/^[a-zA-Z0-9_-]+$/", $owner) ||
			!preg_match("/^[a-zA-Z0-9.-]+$/", $domain) ||
			str_contains($domain, "..") ||
			!preg_match("/^[a-zA-Z0-9_-]+$/", $wsId)
		) {
			return $this->json(["status" => "error", "message" => "Parametros invalidos."], 400);
		}

		$logBase = "/home/" . $owner . "/web/" . $domain . "/log";
		$logPath = $logBase . "/ws_" . $wsId . ".log";
		$content = "";

		$realBase = realpath($logBase);
		$realFile = realpath($logPath);
		if ($realBase !== false && $realFile !== false && str_starts_with($realFile, $realBase . DIRECTORY_SEPARATOR) && is_readable($realFile)) {
			$size = filesize($realFile);
			if ($size !== false && $size > 0) {
				$fp = fopen($realFile, "rb");
				if ($fp !== false) {
					$readBytes = min($size, 32768);
					fseek($fp, -$readBytes, SEEK_END);
					$content = (string) fread($fp, $readBytes);
					fclose($fp);
				}
			}
		}

		return $this->json([
			"status" => "ok",
			"log" => $content !== "" ? $content : "No hay registros disponibles todavia.",
			"updated_at" => date("H:i:s"),
		]);
	}
}
