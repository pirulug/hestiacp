<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class BackupController extends BaseController
{
	public function index(Request $request): Response
	{
		$ctx = $this->resolveUserContext($request);
		$backup = trim((string) $request->query("backup", ""));

		if ($backup === "") {
			$res = $this->cmd->json("v-list-user-backups", [$ctx["user_plain"], "json"]);
			return $this->render($ctx["user_arg"], "BACKUP", "list_backup", [
				"data" => $this->sortData($res["data"]),
			], true);
		}

		$res = $this->cmd->json("v-list-user-backup", [$ctx["user_plain"], $backup, "json"]);
		return $this->render($ctx["user_arg"], "BACKUP", "list_backup_detail", [
			"data" => array_reverse($res["data"], true),
		], true);
	}
}
