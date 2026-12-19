<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class ServiceController extends BaseController
{
	public function start(Request $request): Response
	{
		verify_csrf($request->query);

		$srv = trim((string) $request->query("srv", ""));
		if ($srv !== "") {
			$res = $srv === "iptables"
				? $this->cmd->run("v-update-firewall")
				: $this->cmd->run("v-start-service", [$srv]);

			if ($res["code"] !== 0) {
				$error = implode("<br>", $res["output"]);
				if ($error === "") {
					$error = sprintf('Error al iniciar "%s"', htmlspecialchars($srv, ENT_QUOTES, "UTF-8"));
				}
				$_SESSION["error_srv"] = $error;
			}
		}

		return $this->redirect("/list/server/");
	}

	public function stop(Request $request): Response
	{
		verify_csrf($request->query);

		$srv = trim((string) $request->query("srv", ""));
		if ($srv !== "") {
			$res = $srv === "iptables"
				? $this->cmd->run("v-stop-firewall")
				: $this->cmd->run("v-stop-service", [$srv]);

			if ($res["code"] !== 0) {
				$error = implode("<br>", $res["output"]);
				if ($error === "") {
					$error = sprintf('Error al detener "%s"', htmlspecialchars($srv, ENT_QUOTES, "UTF-8"));
				}
				$_SESSION["error_srv"] = $error;
			}
		}

		return $this->redirect("/list/server/");
	}

	public function restart(Request $request): Response
	{
		verify_csrf($request->query);

		$srv = trim((string) $request->query("srv", ""));
		if ($srv !== "") {
			$res = $srv === "iptables"
				? $this->cmd->run("v-update-firewall")
				: $this->cmd->run("v-restart-service", [$srv, "yes"]);

			if ($res["code"] !== 0) {
				$error = implode("<br>", $res["output"]);
				if ($error === "") {
					$error = sprintf('Error al reiniciar "%s"', htmlspecialchars($srv, ENT_QUOTES, "UTF-8"));
				}
				$_SESSION["error_msg"] = $error;
			}
		}

		return $this->redirect("/list/server/");
	}

	public function restartSystem(Request $request): Response
	{
		verify_csrf($request->query);

		$resetTokenDir = "/var/tmp/";
		$token = $request->query("system_reset_token");
		if ($token !== null && is_numeric($token)) {
			clearstatcache();
			$resetTokenFile = $resetTokenDir . "hst_reset_" . $token;
			if (file_exists($resetTokenFile)) {
				unlink($resetTokenFile);
				sleep(5);
				return $this->redirect("/list/server/");
			}
			if (!empty($request->query("hostname"))) {
				touch($resetTokenFile);
				$_SESSION["error_msg"] = "¡El sistema se va a reiniciar AHORA!";
				$this->cmd->run("v-restart-system", ["yes"]);
			}
		}

		return $this->redirect("/list/server/");
	}
}
