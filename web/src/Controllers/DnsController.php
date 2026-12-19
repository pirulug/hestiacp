<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class DnsController extends BaseController
{
	public function index(Request $request): Response
	{
		$ctx = $this->resolveUserContext($request);
		$domain = trim((string) $request->query("domain", ""));
		$action = trim((string) $request->query("action", ""));

		if ($domain === "") {
			$res = $this->cmd->json("v-list-dns-domains", [$ctx["user_plain"], "json"]);
			return $this->render($ctx["user_arg"], "DNS", "list_dns", [
				"data" => $this->sortData($res["data"]),
			], true);
		}

		if ($action !== "") {
			$res = $this->cmd->json("v-list-dnssec-public-key", [$ctx["user_plain"], $domain, "json"]);
			$data = $res["data"];
			$flagNum = (int) ($data[$domain]["FLAG"] ?? 0);
			$flag = match ($flagNum) {
				257 => "KSK (257)",
				256 => "ZSK (256)",
				default => "",
			};

			$algoNum = (int) ($data[$domain]["ALGORITHM"] ?? 0);
			$algorithm = match ($algoNum) {
				3 => "3 - DSA",
				5 => "5 - RSA/SHA1",
				6 => "6 - DSA-NSEC3-SHA1",
				7 => "7 - RSA/SHA1-NSEC3-SHA1",
				8 => "8 - RSA/SHA256",
				10 => "10 - RSA/SHA512",
				12 => "12 - ECC-GOST",
				13 => "13 - ECDSAP256/SHA256",
				14 => "14 - ECDSAP384/SHA384",
				15 => "15 - ED25519/SHA512",
				16 => "16 - ED448/SHA912",
				default => "Unknown",
			};

			return $this->render($ctx["user_arg"], "DNS", "list_dns_public", [
				"data" => $data,
				"domain" => $domain,
				"flag" => $flag,
				"algorithm" => $algorithm,
			], true);
		}

		$res = $this->cmd->json("v-list-dns-records", [$ctx["user_plain"], $domain, "json"]);
		return $this->render($ctx["user_arg"], "DNS", "list_dns_rec", [
			"data" => $this->sortData($res["data"]),
		], true);
	}
}
