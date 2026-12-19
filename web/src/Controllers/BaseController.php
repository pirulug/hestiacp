<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;
use Hestia\Services\HestiaCommand;

use function Hestiacp\quoteshellarg\quoteshellarg;

abstract class BaseController
{
	protected HestiaCommand $cmd;

	public function __construct()
	{
		$this->cmd = new HestiaCommand();
	}

	/**
	 * Resolve active user context (respecting admin impersonation and ?user=).
	 *
	 * @return array{user_plain: string, user_arg: string, is_admin: bool, user_param: string}
	 */
	protected function resolveUserContext(Request $request, ?string $domainForOwnerLookup = null): array
	{
		$userPlain = (string) ($GLOBALS["user_plain"] ?? ($_SESSION["user"] ?? ""));
		$isAdmin = ($_SESSION["userContext"] ?? "") === "admin" && empty($_SESSION["look"]);

		if (($_SESSION["userContext"] ?? "") === "admin") {
			$queryUser = trim((string) $request->query("user", ""));
			if ($queryUser !== "" && preg_match("/^[a-zA-Z0-9_-]+$/", $queryUser)) {
				$userPlain = $queryUser;
			} elseif ($domainForOwnerLookup !== null && $domainForOwnerLookup !== "") {
				$ownerRes = $this->cmd->run("v-search-domain-owner", [$domainForOwnerLookup, "web"]);
				if ($ownerRes["code"] === 0 && !empty($ownerRes["output"][0])) {
					$userPlain = trim($ownerRes["output"][0]);
				}
			}
		}

		$userParam = "";
		$rawQueryUser = (string) $request->query("user", "");
		if ($rawQueryUser !== "") {
			$userParam = "&user=" . urlencode($rawQueryUser);
		} elseif ($userPlain !== "" && isset($_SESSION["user"]) && $userPlain !== $_SESSION["user"]) {
			$userParam = "&user=" . urlencode($userPlain);
		}

		return [
			"user_plain" => $userPlain,
			"user_arg" => quoteshellarg($userPlain),
			"is_admin" => $isAdmin,
			"user_param" => $userParam,
		];
	}

	/**
	 * Render a HestiaCP page template using the existing render_page() layout engine.
	 *
	 * @param array<string, mixed> $vars
	 */
	protected function render(string $userArg, string $tab, string $template, array $vars = [], bool $saveBackUri = false): Response
	{
		foreach ($vars as $key => $value) {
			$GLOBALS[$key] = $value;
		}
		$GLOBALS["TAB"] = $tab;

		render_page($userArg, $tab, $template);

		if ($saveBackUri && isset($_SERVER["REQUEST_URI"])) {
			$_SESSION["back"] = $_SERVER["REQUEST_URI"];
		}

		unset($_SESSION["error_msg"]);
		unset($_SESSION["ok_msg"]);

		return Response::streamed();
	}

	/**
	 * @param array<string, mixed> $data
	 */
	protected function json(array $data, int $status = 200): Response
	{
		return Response::json($data, $status);
	}

	protected function redirect(string $url): Response
	{
		return Response::redirect($url);
	}

	/**
	 * Sort Hestia associative list data according to userSortOrder preference.
	 *
	 * @param array<string, mixed> $data
	 * @return array<string, mixed>
	 */
	protected function sortData(array $data): array
	{
		if (($_SESSION["userSortOrder"] ?? "") === "name") {
			ksort($data);
			return $data;
		}
		return array_reverse($data, true);
	}
}
