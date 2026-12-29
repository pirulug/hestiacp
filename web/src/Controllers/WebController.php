<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class WebController extends BaseController {
	public function index(Request $request): Response {
		$ctx        = $this->resolveUserContext($request);
		$domainsRes = $this->cmd->json("v-list-web-domains", [$ctx["user_plain"], "json"]);
		$ipsRes     = $this->cmd->json("v-list-sys-ips", ["json"]);

		$availableUsers = [];
		if (($_SESSION["userContext"] ?? "") === "admin") {
			$usersRes = $this->cmd->json("v-list-users", ["json"]);
			foreach ($usersRes["data"] as $uName => $uInfo) {
				if (($uInfo["SUSPENDED"] ?? "no") !== "yes") {
					$availableUsers[] = (string) $uName;
				}
			}
			sort($availableUsers, SORT_NATURAL | SORT_FLAG_CASE);
		}

		return $this->render($ctx["user_arg"], "WEB", "list_web", [
			"data" => $this->sortData($domainsRes["data"]),
			"ips" => $ipsRes["data"],
			"available_users" => $availableUsers,
			], true);
	}

	public function changeOwner(Request $request): Response {
		verify_csrf($request->post);

		if (($_SESSION["userContext"] ?? "") !== "admin") {
			return $this->redirect("/list/web/");
		}

		$domain = trim((string) $request->post("v_domain", ""));
		$newUser = trim((string) $request->post("v_new_owner", ""));
		$currentOwner = trim((string) $request->post("v_current_owner", ""));

		if ($domain === "" || $newUser === "") {
			$_SESSION["error_msg"] = "Debes especificar el dominio y el nuevo propietario.";
			return $this->redirect("/list/web/");
		}

		if (!preg_match("/^[a-zA-Z0-9._-]+$/", $domain) || !preg_match("/^[a-zA-Z0-9_-]+$/", $newUser)) {
			$_SESSION["error_msg"] = "Formato de dominio o usuario no valido.";
			return $this->redirect("/list/web/");
		}

		if ($currentOwner !== "" && $currentOwner === $newUser) {
			$_SESSION["error_msg"] = "El usuario seleccionado ya es propietario de este dominio.";
			return $this->redirect("/list/web/");
		}

		$res = $this->cmd->run("v-change-domain-owner", [$domain, $newUser]);
		check_return_code($res["code"], $res["output"]);

		if (empty($_SESSION["error_msg"])) {
			$_SESSION["ok_msg"] = sprintf(
				'El dominio "%s" fue transferido correctamente al usuario "%s".',
				$domain,
				$newUser,
			);
		}

		return $this->redirect("/list/web/");
	}
}
