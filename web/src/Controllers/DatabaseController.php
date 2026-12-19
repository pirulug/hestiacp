<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class DatabaseController extends BaseController
{
	public function index(Request $request): Response
	{
		$ctx = $this->resolveUserContext($request);
		$res = $this->cmd->json("v-list-databases", [$ctx["user_plain"], "json"]);

		return $this->render($ctx["user_arg"], "DB", "list_db", [
			"data" => $this->sortData($res["data"]),
		], true);
	}
}
