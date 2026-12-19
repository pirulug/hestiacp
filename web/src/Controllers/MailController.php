<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class MailController extends BaseController
{
	public function index(Request $request): Response
	{
		$ctx = $this->resolveUserContext($request);
		$domain = trim((string) $request->query("domain", ""));
		$dns = trim((string) $request->query("dns", ""));

		if ($domain === "") {
			$res = $this->cmd->json("v-list-mail-domains", [$ctx["user_plain"], "json"]);
			return $this->render($ctx["user_arg"], "MAIL", "list_mail", [
				"data" => $this->sortData($res["data"]),
			], true);
		}

		if ($dns !== "") {
			$domainRes = $this->cmd->json("v-list-mail-domain", [$ctx["user_plain"], $domain, "json"]);
			$ipsRes = $this->cmd->json("v-list-user-ips", [$ctx["user_plain"], "json"]);
			$dkimRes = $this->cmd->json("v-list-mail-domain-dkim-dns", [$ctx["user_plain"], $domain, "json"]);

			return $this->render($ctx["user_arg"], "MAIL", "list_mail_dns", [
				"data" => array_reverse($domainRes["data"], true),
				"ips" => array_reverse($ipsRes["data"], true),
				"dkim" => array_reverse($dkimRes["data"], true),
			], true);
		}

		$res = $this->cmd->json("v-list-mail-accounts", [$ctx["user_plain"], $domain, "json"]);
		return $this->render($ctx["user_arg"], "MAIL", "list_mail_acc", [
			"data" => $this->sortData($res["data"]),
		], true);
	}
}
