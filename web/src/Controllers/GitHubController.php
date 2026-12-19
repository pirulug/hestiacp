<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class GitHubController extends BaseController
{
	public function index(Request $request): Response
	{
		require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

		$ctx = $this->resolveUserContext($request);
		$userPlain = $ctx["user_plain"];
		$userArg = $ctx["user_arg"];
		$isGithubAdmin = $ctx["is_admin"];

		$action = (string) $request->query("action", "");
		if ($action === "disconnect") {
			verify_csrf($request->query);
			$args = [$userPlain];
			if ((string) $request->query("all", "no") === "yes") {
				$args[] = "all";
			}
			$res = $this->cmd->run("v-delete-user-github", $args);
			check_return_code($res["code"], $res["output"]);
			unset($_SESSION["github_token_cache"][$userPlain]);
			unset($_SESSION["github_repos_cache"][$userPlain]);
			unset($_SESSION["github_branches_cache"]);
			if (empty($_SESSION["error_msg"])) {
				$_SESSION["ok_msg"] = "Cuenta de GitHub desconectada.";
			}
			return $this->redirect("/list/github/");
		}

		if ($action === "delete_app" && $isGithubAdmin) {
			verify_csrf($request->query);
			$res = $this->cmd->run("v-delete-sys-github-app");
			check_return_code($res["code"], $res["output"]);
			unset($_SESSION["github_token_cache"]);
			unset($_SESSION["github_repos_cache"]);
			unset($_SESSION["github_branches_cache"]);
			if (empty($_SESSION["error_msg"])) {
				unset($_SESSION["GITHUB_APP"]);
				unset($_SESSION["GITHUB_APP_SLUG"]);
				$_SESSION["ok_msg"] = "Configuración de la GitHub App eliminada.";
			}
			return $this->redirect("/list/github/");
		}

		$githubApp = null;
		if ($isGithubAdmin) {
			$appRes = $this->cmd->json("v-list-sys-github-app", ["json"]);
			$githubApp = $appRes["data"];
		}

		$userRes = $this->cmd->json("v-list-user-github", [$userPlain, "json"]);
		$githubUser = $userRes["data"];
		if (!empty($githubUser["CONNECTED"]) && $githubUser["CONNECTED"] === "yes") {
			$_SESSION["GITHUB_CONNECTED"][$userPlain] = $githubUser["ACCOUNT_LOGIN"] ?? "conectado";
		} else {
			unset($_SESSION["GITHUB_CONNECTED"][$userPlain]);
		}

		$panelOrigin = hestia_github_panel_origin();
		$manifestState = hestia_github_sign_state(["flow" => "manifest", "scope" => "system", "ts" => time()]);
		$userManifestState = hestia_github_sign_state(["flow" => "manifest", "scope" => "user", "user" => $userPlain, "ts" => time()]);
		$installState = hestia_github_sign_state(["flow" => "install", "user" => $userPlain, "ts" => time()]);

		$githubManifestJson = json_encode(
			[
				"name" => "HestiaCP-" . substr((string) preg_replace("/[^a-zA-Z0-9-]/", "", (string) gethostname()), 0, 18),
				"url" => $panelOrigin,
				"hook_attributes" => [
					"url" => $panelOrigin . "/api/webhook/github/",
					"active" => true,
				],
				"redirect_url" => $panelOrigin . "/api/github/manifest-callback.php",
				"setup_url" => $panelOrigin . "/api/github/install-callback.php",
				"callback_urls" => [
					$panelOrigin . "/api/github/install-callback.php",
				],
				"public" => true,
				"default_permissions" => [
					"contents" => "read",
					"metadata" => "read",
				],
				"default_events" => ["push"],
			],
			JSON_UNESCAPED_SLASHES,
		);

		$userGithubManifestJson = json_encode(
			[
				"name" => "Hestia-" . substr((string) preg_replace("/[^a-zA-Z0-9-]/", "", $userPlain . "-" . gethostname()), 0, 22),
				"url" => $panelOrigin,
				"hook_attributes" => [
					"url" => $panelOrigin . "/api/webhook/github/?user=" . urlencode($userPlain),
					"active" => true,
				],
				"redirect_url" => $panelOrigin . "/api/github/manifest-callback.php",
				"setup_url" => $panelOrigin . "/api/github/install-callback.php",
				"callback_urls" => [
					$panelOrigin . "/api/github/install-callback.php",
				],
				"public" => false,
				"default_permissions" => [
					"contents" => "read",
					"metadata" => "read",
				],
				"default_events" => ["push"],
			],
			JSON_UNESCAPED_SLASHES,
		);

		$githubConnectUrl = "";
		if (!empty($githubUser["APP_SLUG"])) {
			$githubConnectUrl =
				"https://github.com/apps/" .
				rawurlencode((string) $githubUser["APP_SLUG"]) .
				"/installations/new?state=" .
				urlencode($installState);
		}

		$domainsRes = $this->cmd->json("v-list-web-domains", [$userPlain, "json"]);
		$userDomains = $domainsRes["data"];
		$githubRepoDomains = hestia_github_get_repo_domain_map($userPlain);

		return $this->render(
			$userArg,
			"GITHUB",
			"list_github",
			[
				"is_github_admin" => $isGithubAdmin,
				"github_app" => $githubApp,
				"github_user" => $githubUser,
				"panel_origin" => $panelOrigin,
				"manifest_state" => $manifestState,
				"user_manifest_state" => $userManifestState,
				"install_state" => $installState,
				"github_manifest_json" => $githubManifestJson,
				"user_github_manifest_json" => $userGithubManifestJson,
				"github_connect_url" => $githubConnectUrl,
				"user_domains" => $userDomains,
				"github_repo_domains" => $githubRepoDomains,
			],
			true,
		);
	}

	public function repos(Request $request): Response
	{
		require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

		$ctx = $this->resolveUserContext($request);
		$targetUser = $ctx["user_plain"];

		$forceRefresh = !empty($request->query("refresh")) && (string) $request->query("refresh") !== "0";
		$cacheTtl = 900;
		$now = time();
		$cachedEntry = $_SESSION["github_repos_cache"][$targetUser] ?? null;

		if (
			!$forceRefresh &&
			is_array($cachedEntry) &&
			isset($cachedEntry["repositories"], $cachedEntry["cached_at"]) &&
			($now - (int) $cachedEntry["cached_at"]) < $cacheTtl
		) {
			session_write_close();
			return $this->json([
				"status" => "success",
				"cached" => true,
				"cached_at" => (int) $cachedEntry["cached_at"],
				"total_count" => (int) ($cachedEntry["total_count"] ?? count($cachedEntry["repositories"])),
				"repositories" => $cachedEntry["repositories"],
			]);
		}

		$token = hestia_github_get_user_token($targetUser);
		if (empty($token)) {
			session_write_close();
			return $this->json(["status" => "error", "message" => "GitHub account is not connected"], 400);
		}

		$prevEtag = (!$forceRefresh && is_array($cachedEntry) && !empty($cachedEntry["etag"])) ? (string) $cachedEntry["etag"] : "";
		session_write_close();

		$repos = [];
		$totalCount = 0;
		$maxPages = 3;
		$firstEtag = "";
		$notModified = false;

		for ($page = 1; $page <= $maxPages; $page++) {
			$res = hestia_github_api_request(
				"https://api.github.com/installation/repositories?per_page=100&page=" . $page,
				$token,
				"GET",
				$page === 1 ? $prevEtag : "",
			);

			if ($page === 1 && $res["code"] === 304 && is_array($cachedEntry) && isset($cachedEntry["repositories"])) {
				$repos = $cachedEntry["repositories"];
				$totalCount = (int) ($cachedEntry["total_count"] ?? count($repos));
				$firstEtag = $prevEtag;
				$notModified = true;
				break;
			}

			if ($res["code"] !== 200 || !isset($res["json"]["repositories"])) {
				if ($page === 1) {
					return $this->json([
						"status" => "error",
						"message" => $res["json"]["message"] ?? "Failed to fetch repositories from GitHub",
					], 502);
				}
				break;
			}

			if ($page === 1 && !empty($res["etag"])) {
				$firstEtag = (string) $res["etag"];
			}

			$totalCount = (int) ($res["json"]["total_count"] ?? 0);
			$batch = $res["json"]["repositories"];

			foreach ($batch as $r) {
				$repos[] = [
					"full_name" => $r["full_name"] ?? "",
					"name" => $r["name"] ?? "",
					"owner" => $r["owner"]["login"] ?? "",
					"private" => !empty($r["private"]),
					"default_branch" => $r["default_branch"] ?? "main",
					"clone_url" => $r["clone_url"] ?? "",
					"html_url" => $r["html_url"] ?? "",
					"pushed_at" => $r["pushed_at"] ?? "",
				];
			}

			if (count($batch) < 100 || ($totalCount > 0 && count($repos) >= $totalCount)) {
				break;
			}
		}

		if (!$notModified) {
			usort($repos, static fn (array $a, array $b): int => strcmp((string) $b["pushed_at"], (string) $a["pushed_at"]));
		}

		$cachedAt = time();
		if (@session_start()) {
			$_SESSION["github_repos_cache"][$targetUser] = [
				"repositories" => $repos,
				"total_count" => $totalCount > 0 ? $totalCount : count($repos),
				"etag" => $firstEtag,
				"cached_at" => $cachedAt,
			];
			session_write_close();
		}

		return $this->json([
			"status" => "success",
			"cached" => $notModified,
			"cached_at" => $cachedAt,
			"total_count" => $totalCount > 0 ? $totalCount : count($repos),
			"repositories" => $repos,
		]);
	}

	public function branches(Request $request): Response
	{
		require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

		$repo = trim((string) $request->query("repo", ""));
		if (!preg_match('/^[a-zA-Z0-9._-]+\/[a-zA-Z0-9._-]+$/', $repo)) {
			session_write_close();
			return $this->json(["status" => "error", "message" => "Invalid repository format (expected owner/name)"], 400);
		}

		$ctx = $this->resolveUserContext($request);
		$targetUser = $ctx["user_plain"];

		$forceRefresh = !empty($request->query("refresh")) && (string) $request->query("refresh") !== "0";
		$cacheTtl = 600;
		$now = time();
		$cacheKey = $targetUser . ":" . strtolower($repo);
		$cachedEntry = $_SESSION["github_branches_cache"][$cacheKey] ?? null;

		if (
			!$forceRefresh &&
			is_array($cachedEntry) &&
			isset($cachedEntry["branches"], $cachedEntry["cached_at"]) &&
			($now - (int) $cachedEntry["cached_at"]) < $cacheTtl
		) {
			session_write_close();
			return $this->json([
				"status" => "success",
				"cached" => true,
				"branches" => $cachedEntry["branches"],
			]);
		}

		$token = hestia_github_get_user_token($targetUser);
		if (empty($token)) {
			session_write_close();
			return $this->json(["status" => "error", "message" => "GitHub account is not connected"], 400);
		}

		$prevEtag = (!$forceRefresh && is_array($cachedEntry) && !empty($cachedEntry["etag"])) ? (string) $cachedEntry["etag"] : "";
		session_write_close();

		$res = hestia_github_api_request(
			"https://api.github.com/repos/" . $repo . "/branches?per_page=100",
			$token,
			"GET",
			$prevEtag,
		);

		$branches = [];
		$notModified = false;
		$nextEtag = (string) ($res["etag"] ?? "");

		if ($res["code"] === 304 && is_array($cachedEntry) && isset($cachedEntry["branches"])) {
			$branches = $cachedEntry["branches"];
			$nextEtag = $prevEtag;
			$notModified = true;
		} elseif ($res["code"] !== 200 || !is_array($res["json"])) {
			return $this->json([
				"status" => "error",
				"message" => $res["json"]["message"] ?? "Failed to fetch branches from GitHub",
			], 502);
		} else {
			foreach ($res["json"] as $b) {
				if (!empty($b["name"])) {
					$branches[] = $b["name"];
				}
			}
		}

		if (@session_start()) {
			$_SESSION["github_branches_cache"][$cacheKey] = [
				"branches" => $branches,
				"etag" => $nextEtag,
				"cached_at" => time(),
			];
			session_write_close();
		}

		return $this->json([
			"status" => "success",
			"cached" => $notModified,
			"branches" => $branches,
		]);
	}
}
