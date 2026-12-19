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

		return $this->render($ctx["user_arg"], "WEB", "list_web", [
			"data" => $this->sortData($domainsRes["data"]),
			"ips" => $ipsRes["data"],
			], true);
	}
}
