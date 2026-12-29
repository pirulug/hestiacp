<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class UserController extends BaseController
{
	public function index(Request $request): Response
	{
		if (($_SESSION["userContext"] ?? "") === "user") {
			return $this->redirect("/login/");
		}
		if (!empty($_SESSION["look"])) {
			return $this->redirect("/login/");
		}

		$ctx = $this->resolveUserContext($request);
		$res = ($_SESSION["userContext"] ?? "") === "admin"
			? $this->cmd->json("v-list-users", ["json"])
			: $this->cmd->json("v-list-user", [$ctx["user_plain"], "json"]);

		$data = $this->sortData($res["data"]);

		return $this->render($ctx["user_arg"], "USER", "list_user", [
			"data" => $data,
		], true);
	}

	public function renewSubscription(Request $request): Response
	{
		verify_csrf($request->post);

		if (($_SESSION["userContext"] ?? "") !== "admin") {
			return $this->redirect("/list/user/");
		}

		$targetUser = trim((string) $request->post("v_user", ""));
		if ($targetUser === "" || !preg_match("/^[a-zA-Z0-9_-]+$/", $targetUser)) {
			$_SESSION["error_msg"] = "Usuario invalido.";
			return $this->redirect("/list/user/");
		}

		$userRes = $this->cmd->json("v-list-user", [$targetUser, "json"]);
		$userInfo = $userRes["data"][$targetUser] ?? null;
		if (!is_array($userInfo)) {
			$_SESSION["error_msg"] = "No se encontro el usuario especificado.";
			return $this->redirect("/list/user/");
		}

		if (($userInfo["ROLE"] ?? "") === "admin" || $targetUser === ($_SESSION["ROOT_USER"] ?? "")) {
			$_SESSION["error_msg"] = "Las cuentas de administrador no tienen vencimiento de suscripcion.";
			return $this->redirect("/list/user/");
		}

		$action = trim((string) $request->post("v_subscription_action", "custom"));
		$customExpire = trim((string) $request->post("v_subscription_expire", ""));
		$autoSuspend = !empty($request->post("v_subscription_auto_suspend")) ? "yes" : "no";
		$graceDaysRaw = (string) $request->post("v_subscription_grace_days", "0");
		$graceDays = ctype_digit($graceDaysRaw) ? min(90, max(0, (int) $graceDaysRaw)) : 0;
		$unsuspend = !empty($request->post("v_subscription_unsuspend")) ? "yes" : "no";

		$today = new \DateTimeImmutable("today");
		$currentExpire = trim((string) ($userInfo["SUBSCRIPTION_EXPIRE"] ?? ""));
		$currentStart = trim((string) ($userInfo["SUBSCRIPTION_START"] ?? ""));

		$plan = "custom";
		$newExpire = "";
		$startDate = $currentStart !== "" ? $currentStart : $today->format("Y-m-d");

		$monthsMap = [
			"+1m" => [1, "1m"],
			"+3m" => [3, "3m"],
			"+6m" => [6, "6m"],
			"+12m" => [12, "12m"],
		];

		if ($action === "unlimited") {
			$plan = "unlimited";
			$newExpire = "unlimited";
			$startDate = "";
		} elseif (isset($monthsMap[$action])) {
			[$months, $plan] = $monthsMap[$action];
			$baseDate = $today;
			if ($currentExpire !== "" && $currentExpire !== "unlimited") {
				$parsed = \DateTimeImmutable::createFromFormat("!Y-m-d", $currentExpire);
				if ($parsed instanceof \DateTimeImmutable && $parsed > $today) {
					$baseDate = $parsed;
				}
			}
			$newExpire = $baseDate->modify("+" . $months . " months")->format("Y-m-d");
			if ($baseDate == $today) {
				$startDate = $today->format("Y-m-d");
			}
		} else {
			$parsed = \DateTimeImmutable::createFromFormat("!Y-m-d", $customExpire);
			if (!$parsed instanceof \DateTimeImmutable || $parsed->format("Y-m-d") !== $customExpire) {
				$_SESSION["error_msg"] = "Fecha de vencimiento no valida (formato YYYY-MM-DD).";
				return $this->redirect("/list/user/");
			}
			$plan = "custom";
			$newExpire = $customExpire;
		}

		$res = $this->cmd->run("v-change-user-subscription", [
			$targetUser,
			$newExpire,
			$plan,
			$autoSuspend,
			(string) $graceDays,
			$startDate,
			$unsuspend,
		]);
		check_return_code($res["code"], $res["output"]);

		if (empty($_SESSION["error_msg"])) {
			if ($newExpire === "unlimited") {
				$_SESSION["ok_msg"] = sprintf('La suscripcion de "%s" se establecio como ilimitada.', $targetUser);
			} else {
				$_SESSION["ok_msg"] = sprintf('Suscripcion de "%s" actualizada hasta %s.', $targetUser, $newExpire);
			}
		}

		return $this->redirect("/list/user/");
	}
}
