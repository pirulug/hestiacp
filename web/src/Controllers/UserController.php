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
}
