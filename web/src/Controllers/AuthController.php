<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

use function Hestiacp\quoteshellarg\quoteshellarg;

class AuthController extends BaseController
{
	public function login(Request $request): Response
	{
		$GLOBALS["TAB"] = "LOGIN";
		$TAB = "LOGIN";

		if (array_key_exists("logout", $request->query)) {
			unset($_SESSION);
			session_unset();
			session_destroy();
			return $this->redirect("/login/");
		}

		// Actions for an already authenticated session
		if (isset($_SESSION["user"])) {
			$loginAs = trim((string) $request->query("loginas", ""));

			// Admin user impersonation
			if (($_SESSION["userContext"] ?? "") === "admin" && $loginAs !== "") {
				if (verify_csrf($request->query)) {
					$impersonator = (string) $_SESSION["user"];
					$userRes = $this->cmd->json("v-list-user", [$loginAs, "json"]);
					if ($userRes["code"] === 0 && !empty($userRes["data"])) {
						$data = $userRes["data"];
						reset($data);
						$_SESSION["look"] = (string) key($data);

						$vUser = quoteshellarg($loginAs);
						$vImpersonator = quoteshellarg($impersonator);
						$this->cmd->run("v-log-action", [
							$impersonator,
							"Info",
							"Security",
							"Logged in as another user (User: " . $vUser . ")",
						]);
						$this->cmd->run("v-log-action", [
							"system",
							"Warning",
							"Security",
							"User impersonation session started (User: " . $vUser . ", Administrator: " . $vImpersonator . ")",
						]);

						unset($_SESSION["_sf2_attributes"], $_SESSION["_sf2_meta"]);

						$rawEditLink = (string) $request->query("edit_link", "");
						if ($rawEditLink !== "") {
							$editLink = urldecode($rawEditLink);
							if (preg_match('#^/edit/[^\\\\\s\x00-\x1f\x7f]*$#', $editLink)) {
								$url =
									$editLink .
									(str_contains($editLink, "?") ? "&" : "?") .
									"token=" .
									($_SESSION["token"] ?? "");
								return $this->redirect($url);
							}
						}
						return $this->redirect("/login/");
					}
					return $this->redirect("/");
				}
				return Response::streamed();
			}

			if ($loginAs === "") {
				if (($_SESSION["userContext"] ?? "") === "admin" && !isset($_SESSION["look"])) {
					return $this->redirect("/list/user/");
				}

				$activeUser = (($_SESSION["userContext"] ?? "") === "admin" && ($_SESSION["look"] ?? "") !== "")
					? (string) $_SESSION["look"]
					: (string) $_SESSION["user"];

				$userRes = $this->cmd->json("v-list-user", [$activeUser, "json"]);
				$data = $userRes["data"];
				$userPlain = (string) ($GLOBALS["user_plain"] ?? $activeUser);

				return $this->redirect($this->landingPageForUser($data[$userPlain] ?? ($data[$activeUser] ?? [])));
			}

			if (($_SESSION["userContext"] ?? "") !== "admin" && $loginAs !== "") {
				return $this->redirect("/login/");
			}

			return Response::streamed();
		}

		// Handle login form submission (step 1: username, step 2: password, step 3: 2FA)
		$postUser = (string) $request->post("user", "");
		if ($postUser !== "" && preg_match('/^[[:alnum:]][-|\.|_[:alnum:]]{0,28}[[:alnum:]]$/', $postUser)) {
			$_SESSION["login"]["username"] = $postUser;
		}

		$error = null;
		$postPassword = (string) $request->post("password", "");
		$postTwofa = (string) $request->post("twofa", "");
		$hadPostPassword = $postPassword !== "";

		if (
			!empty($_SESSION["login"]["username"]) &&
			!empty($_SESSION["login"]["password"]) &&
			$postTwofa !== ""
		) {
			$authResult = $this->authenticateUser(
				$request,
				(string) $_SESSION["login"]["username"],
				(string) $_SESSION["login"]["password"],
				$postTwofa,
			);
			if ($authResult instanceof Response) {
				return $authResult;
			}
			$error = $authResult;
			$_POST = [];
		} elseif (!empty($_SESSION["login"]["username"]) && $postPassword !== "") {
			$authResult = $this->authenticateUser(
				$request,
				(string) $_SESSION["login"]["username"],
				$postPassword,
			);
			if ($authResult instanceof Response) {
				return $authResult;
			}
			$error = $authResult;
			$_POST = [];
		}

		load_hestia_config();

		if (empty($_SESSION["language"])) {
			$cfgRes = $this->cmd->json("v-list-sys-config", ["json"]);
			$lang = (string) ($cfgRes["data"]["config"]["LANGUAGE"] ?? "en");
			$langRes = $this->cmd->json("v-list-sys-languages", ["json"]);
			$languages = $langRes["data"];
			$_SESSION["language"] = in_array($lang, $languages, true) ? $lang : "en";
		}

		$token = bin2hex(random_bytes(16));
		$_SESSION["token"] = $token;

		$docRoot = (string) $_SERVER["DOCUMENT_ROOT"];
		$user_plain = (string) ($GLOBALS["user_plain"] ?? "");
		$GLOBALS["error"] = $error;
		$GLOBALS["token"] = $token;

		require_once $docRoot . "/views/header.php";
		if (!empty($_SESSION["login"]["password"])) {
			require_once $docRoot . "/views/pages/login/login_2.php";
		} elseif (empty($_SESSION["login"]["username"])) {
			require_once $docRoot . "/views/pages/login/login" .
				(($_SESSION["LOGIN_STYLE"] ?? "") !== "old" ? "" : "_a") .
				".php";
		} elseif (!$hadPostPassword) {
			require_once $docRoot . "/views/pages/login/login_1.php";
		} else {
			require_once $docRoot . "/views/pages/login/login" .
				(($_SESSION["LOGIN_STYLE"] ?? "") !== "old" ? "" : "_a") .
				".php";
		}
		require_once $docRoot . "/views/includes/login-footer.php";

		return Response::streamed();
	}

	public function logout(Request $request): Response
	{
		verify_csrf($request->query);

		if (!empty($_SESSION["look"])) {
			$vUser = quoteshellarg((string) $_SESSION["look"]);
			$vImpersonator = quoteshellarg((string) $_SESSION["user"]);
			$this->cmd->run("v-log-action", [
				"system",
				"Warning",
				"Security",
				"User impersonation session ended (User: " . $vUser . ", Administrator: " . $vImpersonator . ")",
			]);
			unset($_SESSION["look"], $_SESSION["_sf2_attributes"], $_SESSION["_sf2_meta"]);
			return $this->redirect("/");
		}

		if (!empty($_SESSION["token"]) && !empty($_SESSION["user"])) {
			unset($_SESSION["userTheme"]);
			$this->cmd->run("v-log-user-logout", [
				(string) $_SESSION["user"],
				(string) $_SESSION["token"],
			]);
		}

		unset($_SESSION);
		session_unset();
		session_destroy();
		return $this->redirect("/login/");
	}

	/**
	 * @return Response|string|false
	 */
	private function authenticateUser(Request $request, string $user, string $password, string $twofa = ""): Response|string|false
	{
		unset($_SESSION["login"]);

		if (!verify_csrf($request->post, true)) {
			$_POST = [];
			$_GET = [];
			session_unset();
			if (session_status() === PHP_SESSION_ACTIVE) {
				session_destroy();
			}
			session_start();
			return false;
		}

		$ip = (string) get_real_user_ip();
		$userAgent = (string) ($_SERVER["HTTP_USER_AGENT"] ?? "");
		$sessionToken = (string) $request->post("token", "");

		$saltRes = $this->cmd->json("v-get-user-salt", [$user, $ip, "json"]);
		if ($saltRes["code"] > 0) {
			sleep(2);
			if ($saltRes["code"] === 5) {
				return "La cuenta ha sido suspendida";
			}
			if ($saltRes["code"] === 1) {
				return "Método hash no soportado";
			}
			return "Usuario o contraseña no válido";
		}

		$pam = $saltRes["data"];
		$salt = (string) ($pam[$user]["SALT"] ?? "");
		$method = (string) ($pam[$user]["METHOD"] ?? "");
		$hash = "";

		if ($method === "md5") {
			$hash = crypt($password, '$1$' . $salt . '$');
		} elseif ($method === "sha-512") {
			if (preg_match('/^rounds=[1-9][0-9]{3,8}\$[a-zA-Z0-9.\/]{1,16}\z/', $salt)) {
				$hash = crypt($password, '$6$' . $salt . '$');
			} else {
				$hash = crypt($password, '$6$rounds=5000$' . $salt . '$');
				$hash = str_replace('$rounds=5000', "", $hash);
			}
		} elseif ($method === "yescrypt") {
			$fp = tmpfile();
			if ($fp !== false) {
				$tmpPath = stream_get_meta_data($fp)["uri"];
				fwrite($fp, $password . "\n");
				fflush($fp);
				$pwRes = $this->cmd->run("v-check-user-password", [$user, $tmpPath, $ip, "yes"]);
				$hash = (string) ($pwRes["output"][0] ?? "");
				fclose($fp);
			}
		} elseif ($method === "des") {
			$hash = crypt($password, $salt);
		}

		$tmpHashFile = tempnam("/tmp", "hst_");
		if ($tmpHashFile === false) {
			sleep(2);
			return "Usuario o contraseña no válido";
		}
		file_put_contents($tmpHashFile, $hash . "\n");

		$checkRes = $this->cmd->run("v-check-user-hash", [$user, $tmpHashFile, $ip]);
		@unlink($tmpHashFile);

		if ($checkRes["code"] > 0) {
			sleep(2);
			$this->cmd->run("v-log-user-login", [$user, $ip, "failed", $sessionToken, $userAgent]);
			return "Usuario o contraseña no válido";
		}

		$userRes = $this->cmd->json("v-list-user", [$user, "json"]);
		$data = $userRes["data"];
		$userInfo = $data[$user] ?? [];

		if (($userInfo["LOGIN_DISABLED"] ?? "") === "yes") {
			sleep(2);
			$this->cmd->run("v-log-user-login", [$user, $ip, "failed", $sessionToken, $userAgent, "yes", "Login disabled for this user"]);
			return "Usuario o contraseña no válido";
		}

		if (($userInfo["LOGIN_USE_IPLIST"] ?? "") === "yes") {
			$allowedIps = array_map("trim", explode(",", (string) ($userInfo["LOGIN_ALLOW_IPS"] ?? "")));
			if (!in_array($ip, $allowedIps, true)) {
				sleep(2);
				$this->cmd->run("v-log-user-login", [$user, $ip, "failed", $sessionToken, $userAgent, "yes", "IP address not in allowed list"]);
				return "Usuario o contraseña no válido";
			}
		}

		if (($userInfo["TWOFA"] ?? "") !== "") {
			if ($twofa === "") {
				$_SESSION["login"]["username"] = $user;
				$_SESSION["login"]["password"] = $password;
				return false;
			}
			if (strlen($twofa) >= 10) {
				sleep(2);
				$_SESSION["login"]["username"] = $user;
				$_SESSION["login"]["password"] = $password;
				return "Token 2FA no válido o inexistente";
			}
			$twofaRes = $this->cmd->run("v-check-user-2fa", [$user, $twofa]);
			if ($twofaRes["code"] !== 0) {
				sleep(2);
				$_SESSION["login"]["username"] = $user;
				$_SESSION["login"]["password"] = $password;
				if (isset($_SESSION["failed_twofa"])) {
					if ($_SESSION["failed_twofa"] > 2) {
						$this->cmd->run("v-log-user-login", [$user, $ip, "failed", $sessionToken, $userAgent, "yes", "Invalid or missing 2FA token"]);
					}
					$_SESSION["failed_twofa"]++;
				} else {
					$_SESSION["failed_twofa"] = 1;
				}
				unset($_POST["twofa"]);
				return "Token 2FA no válido o inexistente";
			}
		}

		$_SESSION["user"] = (string) key($data);
		$sessionUser = $_SESSION["user"];

		$this->cmd->run("v-log-user-login", [$sessionUser, $ip, "success", $sessionToken, $userAgent]);

		$_SESSION["LAST_ACTIVITY"] = time();
		$_SESSION["userContext"] = (string) ($userInfo["ROLE"] ?? "user");
		$_SESSION["userTheme"] = (string) ($userInfo["THEME"] ?? "");
		if (($_SESSION["POLICY_USER_CHANGE_THEME"] ?? "") !== "yes") {
			unset($_SESSION["userTheme"]);
		}
		$_SESSION["userSortOrder"] = !empty($userInfo["PREF_UI_SORT"]) ? (string) $userInfo["PREF_UI_SORT"] : "name";

		$langRes = $this->cmd->json("v-list-sys-languages", ["json"]);
		$languages = $langRes["data"];
		$userLang = (string) ($data[$sessionUser]["LANGUAGE"] ?? "en");
		$_SESSION["language"] = in_array($userLang, $languages, true) ? $userLang : "en";

		session_regenerate_id(true);

		if (!empty($_SESSION["request_uri"])) {
			$target = (string) $_SESSION["request_uri"];
			unset($_SESSION["request_uri"]);
			return $this->redirect($target);
		}

		if ($_SESSION["userContext"] === "admin") {
			return $this->redirect("/list/user/");
		}

		return $this->redirect($this->landingPageForUser($userInfo));
	}

	/**
	 * @param array<string, mixed> $userInfo
	 */
	private function landingPageForUser(array $userInfo): string
	{
		if (($userInfo["WEB_DOMAINS"] ?? "0") !== "0") {
			return "/list/web/";
		}
		if (($userInfo["DNS_DOMAINS"] ?? "0") !== "0") {
			return "/list/dns/";
		}
		if (($userInfo["MAIL_DOMAINS"] ?? "0") !== "0") {
			return "/list/mail/";
		}
		if (($userInfo["DATABASES"] ?? "0") !== "0") {
			return "/list/db/";
		}
		if (($userInfo["CRON_JOBS"] ?? "0") !== "0") {
			return "/list/cron/";
		}
		if (($userInfo["BACKUPS"] ?? "0") !== "0") {
			return "/list/backup/";
		}
		return "/error/";
	}
}
