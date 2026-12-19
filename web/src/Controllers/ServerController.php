<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class ServerController extends BaseController
{
	/**
	 * Map query flag => [TAB name, binary name, filter web html, require exit 0]
	 *
	 * @var array<string, array{0: string, 1: string, 2: bool, 3: bool}>
	 */
	private const INFO_VIEWS = [
		"cpu" => ["CPU", "v-list-sys-cpu-status", false, false],
		"mem" => ["MEMORY", "v-list-sys-memory-status", false, false],
		"disk" => ["DISK", "v-list-sys-disk-status", false, false],
		"net" => ["NETWORK", "v-list-sys-network-status", false, false],
		"web" => ["WEB", "v-list-sys-web-status", true, false],
		"dns" => ["DNS", "v-list-sys-dns-status", false, false],
		"mail" => ["MAIL", "v-list-sys-mail-status", false, true],
		"db" => ["DB", "v-list-sys-db-status", false, true],
	];

	/**
	 * Consolidated allowlist for /edit/server/{service} endpoints.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private const SERVICE_CONFIGS = [
		"iptables" => ["redirect" => "/list/firewall/"],
		"web-terminal" => ["redirect" => "/list/server/"],
		"wireguard" => ["redirect" => "/list/vpn/"],
		"cron" => [
			"template" => "edit_server_service",
			"path" => "/etc/crontab",
			"readonly" => true,
			"readonly_msg" => "Info (modo de sólo lectura): Crontab sólo se puede editar via SSH.",
		],
		"crond" => [
			"template" => "edit_server_service",
			"path" => "/etc/crontab",
			"readonly" => true,
			"readonly_msg" => "Info (modo de sólo lectura): Crontab sólo se puede editar via SSH.",
		],
		"hestiaweb" => [
			"template" => "edit_server_service",
			"service" => "hestiaweb",
			"path" => "/var/spool/cron/crontabs/hestiaweb",
			"title" => "Panel de trabajos Cron",
			"force_restart" => true,
			"trailing_newline" => true,
		],
		"apache2" => ["template" => "edit_server_httpd", "service" => "apache2", "path" => "/etc/apache2/apache2.conf"],
		"httpd" => ["template" => "edit_server_httpd", "service" => "httpd", "path" => "/etc/httpd/conf/httpd.conf"],
		"exim" => ["template" => "edit_server_service", "service" => "exim", "path" => "/etc/exim/exim.conf"],
		"exim4" => ["template" => "edit_server_service", "service" => "exim4", "path" => "/etc/exim4/exim4.conf.template"],
		"fail2ban" => ["template" => "edit_server_service", "service" => "fail2ban", "path" => "/etc/fail2ban/jail.local"],
		"named" => ["template" => "edit_server_service", "service" => "named", "path" => "/etc/named.conf"],
		"ssh" => ["template" => "edit_server_service", "service" => "ssh", "path" => "/etc/ssh/sshd_config"],
		"clamav-daemon" => ["template" => "edit_server_service", "service" => "clamd", "list_plain" => "v-list-sys-clamd-config"],
		"proftpd" => ["template" => "edit_server_service", "service" => "proftpd", "list_plain" => "v-list-sys-proftpd-config"],
		"spamassassin" => ["template" => "edit_server_service", "service" => "spamassassin", "list_plain" => "v-list-sys-spamd-config"],
		"spamd" => ["template" => "edit_server_service", "service" => "spamd", "list_plain" => "v-list-sys-spamd-config"],
		"vsftpd" => ["template" => "edit_server_service", "service" => "vsftpd", "list_plain" => "v-list-sys-vsftpd-config"],
		"nginx" => ["template" => "edit_server_nginx", "service" => "nginx", "list_json" => "v-list-sys-nginx-config"],
		"mariadb" => ["template" => "edit_server_mysql", "service" => "mariadb", "list_json" => "v-list-sys-mysql-config"],
		"mysql" => ["template" => "edit_server_mysql", "service" => "mysql", "list_json" => "v-list-sys-mysql-config"],
		"mysqld" => ["template" => "edit_server_mysql", "service" => "mysqld", "list_json" => "v-list-sys-mysql-config"],
		"php" => ["template" => "edit_server_php", "service" => "php", "list_json" => "v-list-sys-php-config"],
		"php-fpm" => ["template" => "edit_server_php", "service" => "php", "list_json" => "v-list-sys-php-config"],
		"php5-fpm" => ["template" => "edit_server_php", "service" => "php", "list_json" => "v-list-sys-php-config"],
	];

	public function index(Request $request): Response
	{
		foreach (self::INFO_VIEWS as $flag => [$tab, $binary, $rewriteWeb, $onlyOnZero]) {
			if (array_key_exists($flag, $request->query)) {
				return $this->streamServerInfo($tab, $binary, $rewriteWeb, $onlyOnZero);
			}
		}

		$ctx = $this->resolveUserContext($request);
		$sysRes = $this->cmd->json("v-list-sys-info", ["json"]);
		$phpRes = $this->cmd->json("v-list-sys-php", ["json"]);
		$servicesRes = $this->cmd->json("v-list-sys-services", ["json"]);

		$phpfpm = [];
		foreach ($phpRes["data"] as $version) {
			$phpfpm[] = "php" . $version . "-fpm";
		}

		$data = $servicesRes["data"];
		ksort($data);

		return $this->render($ctx["user_arg"], "SERVER", "list_services", [
			"sys" => $sysRes["data"],
			"php" => $phpRes["data"],
			"phpfpm" => $phpfpm,
			"data" => $data,
		], true);
	}

	public function editService(Request $request): Response
	{
		$serviceKey = (string) ($request->param("service") ?? "");
		if (!isset(self::SERVICE_CONFIGS[$serviceKey])) {
			$errPage = $_SERVER["DOCUMENT_ROOT"] . "/views/error/404.html";
			$body = is_file($errPage) ? (string) file_get_contents($errPage) : "404 Not Found";
			return Response::html($body, 404);
		}

		$cfg = self::SERVICE_CONFIGS[$serviceKey];
		if (isset($cfg["redirect"])) {
			return $this->redirect((string) $cfg["redirect"]);
		}

		$ctx = $this->resolveUserContext($request);

		if (!empty($request->post("save"))) {
			if (!empty($cfg["readonly"])) {
				$_SESSION["ok_msg"] = (string) ($cfg["readonly_msg"] ?? "Modo de sólo lectura.");
			} else {
				verify_csrf($request->post);
				$restart = !empty($cfg["force_restart"])
					? "yes"
					: (empty($request->post("v_restart")) ? "no" : "yes");

				$rawConfig = (string) $request->post("v_config", "");
				if ($rawConfig !== "") {
					$newConf = tempnam("/tmp", "hst_");
					if ($newConf !== false) {
						$content = str_replace("\r\n", "\n", $rawConfig);
						if (!empty($cfg["trailing_newline"]) && !str_ends_with($content, "\n")) {
							$content .= "\n";
						}
						file_put_contents($newConf, $content);
						$res = $this->cmd->run("v-change-sys-service-config", [
							$newConf,
							(string) $cfg["service"],
							$restart,
						]);
						check_return_code($res["code"], $res["output"]);
						if (is_file($newConf)) {
							unlink($newConf);
						}
					}
				}

				if (empty($_SESSION["error_msg"]) && empty($cfg["force_restart"])) {
					$_SESSION["ok_msg"] = "Los cambios se guardaron.";
				}
			}
		}

		$vars = [
			"v_service_name" => (string) ($cfg["title"] ?? strtoupper($serviceKey)),
		];
		$configPath = "";

		if (isset($cfg["list_json"])) {
			$listRes = $this->cmd->json((string) $cfg["list_json"], ["json"]);
			$confData = $listRes["data"]["CONFIG"] ?? [];
			if (is_array($confData)) {
				foreach ($confData as $k => $v) {
					$vars["v_" . $k] = $v;
				}
				$configPath = (string) ($confData["config_path"] ?? "");
			}
		} elseif (isset($cfg["list_plain"])) {
			$plainRes = $this->cmd->run((string) $cfg["list_plain"], ["plain"]);
			$configPath = trim(implode("\n", $plainRes["output"]));
			$vars["v_config_path"] = $configPath;
		} else {
			$configPath = (string) ($cfg["path"] ?? "");
			$vars["v_config_path"] = $configPath;
		}

		if ($configPath !== "") {
			$configParts = preg_split("/\s+/", trim($configPath));
			$singleConfigPath = is_array($configParts) && !empty($configParts[0]) ? $configParts[0] : trim($configPath);
			$vars["v_config_path"] = $singleConfigPath;
			$openRes = $this->cmd->run("v-open-fs-config", [$singleConfigPath]);
			$vars["v_config"] = implode("\n", $openRes["output"]);
		} else {
			$vars["v_config"] = "";
		}

		return $this->render($ctx["user_arg"], "SERVER", (string) $cfg["template"], $vars);
	}

	private function streamServerInfo(string $tab, string $binary, bool $rewriteWeb, bool $onlyOnZero): Response
	{
		$GLOBALS["TAB"] = $tab;
		$TAB = $tab;
		include $_SERVER["DOCUMENT_ROOT"] . "/views/pages/server/list_server_info.php";

		$res = $this->cmd->run($binary);
		if (!$onlyOnZero || $res["code"] === 0) {
			foreach ($res["output"] as $line) {
				if ($rewriteWeb) {
					$line = str_replace('border="0"', 'border="1"', $line);
					$line = str_replace('bgcolor="#ffffff"', "", $line);
					$line = str_replace('bgcolor="#000000"', 'bgcolor="#282828"', $line);
				}
				echo $line . "\n";
			}
		}

		echo "</pre>\n</div>\n</main>\n";
		include $_SERVER["DOCUMENT_ROOT"] . "/views/includes/app-footer.php";
		echo "</div>\n";
		include $_SERVER["DOCUMENT_ROOT"] . "/views/includes/jump-to-top-link.php";
		echo "</body>\n</html>\n";

		return Response::streamed();
	}
}
