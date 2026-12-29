<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class GitController extends BaseController
{
	public function edit(Request $request): Response
	{
		require_once $_SERVER["DOCUMENT_ROOT"] . "/inc/github_app.php";

		$domain = trim((string) $request->query("domain", ""));
		if ($domain === "") {
			return $this->redirect("/list/web/");
		}

		$ctx = $this->resolveUserContext($request, $domain);
		$userPlain = $ctx["user_plain"];
		$userArg = $ctx["user_arg"];
		$userParam = $ctx["user_param"];

		// Verify domain exists for this user
		$domainRes = $this->cmd->run("v-list-web-domain", [$userPlain, $domain, "json"]);
		if ($domainRes["code"] !== 0) {
			check_return_code_redirect($domainRes["code"], $domainRes["output"], "/list/web/");
			return $this->redirect("/list/web/");
		}

		$action = (string) ($request->query("action") ?? ($request->query("amp;action") ?? ""));

		if ($action === "fetch_logs") {
			return $this->fetchLogs($request, $userPlain, $domain);
		}

		if ($action === "fetch_commits") {
			return $this->fetchCommits($request, $userPlain, $domain);
		}

		if ($action !== "") {
			return $this->handleAction($request, $action, $userPlain, $domain, $userParam);
		}

		if ($request->isPost() && !empty($request->post("save"))) {
			$postResp = $this->handleSave($request, $userPlain, $domain, $userParam);
			if ($postResp !== null) {
				return $postResp;
			}
		}

		$gitRes = $this->cmd->json("v-list-web-domain-git", [$userPlain, $domain, "json"]);
		$gitInfo = $gitRes["data"];

		$vConfigured = ($gitInfo["CONFIGURED"] ?? "no") === "yes";
		$vRepo = (string) ($gitInfo["REPO"] ?? "");
		$vBranch = (string) ($gitInfo["BRANCH"] ?? "main");
		$vDeployDir = (string) ($gitInfo["DEPLOY_DIR"] ?? "public_html");
		$vAuthType = (string) ($gitInfo["AUTH_TYPE"] ?? "none");
		$vWebhookSecret = (string) ($gitInfo["WEBHOOK_SECRET"] ?? "");
		$vLastCommit = (string) ($gitInfo["LAST_COMMIT"] ?? "");
		$vLastCommitMsg = (string) ($gitInfo["LAST_COMMIT_MSG"] ?? "");
		$vLastCommitAuthor = (string) ($gitInfo["LAST_COMMIT_AUTHOR"] ?? "");
		$vLastCommitDate = (string) ($gitInfo["LAST_COMMIT_DATE"] ?? "");
		$vLastDeployStatus = (string) ($gitInfo["LAST_DEPLOY_STATUS"] ?? "success");
		$vLastDeployDuration = (string) ($gitInfo["LAST_DEPLOY_DURATION"] ?? "0");
		$vZeroDowntime = ($gitInfo["ZERO_DOWNTIME"] ?? "no") === "yes";
		$vCurrentRelease = (string) ($gitInfo["CURRENT_RELEASE"] ?? "");
		$vReleases = is_array($gitInfo["RELEASES"] ?? null) ? $gitInfo["RELEASES"] : [];
		$vPostDeploy = !empty($gitInfo["POST_DEPLOY_B64"])
			? (string) base64_decode((string) $gitInfo["POST_DEPLOY_B64"])
			: (string) ($gitInfo["POST_DEPLOY"] ?? "");
		$vPostDeploy = str_replace("\r", "", $vPostDeploy);
		$vAutoDeploy = ($gitInfo["AUTO_DEPLOY"] ?? "yes") === "yes";
		$vDeployKey = (string) ($gitInfo["DEPLOY_KEY"] ?? "");

		if ($vDeployKey === "") {
			$keyRes = $this->cmd->run("v-make-web-domain-git-key", [$userPlain, $domain]);
			if ($keyRes["code"] === 0) {
				$vDeployKey = trim($keyRes["raw"]);
			}
		}

		$backendPort = !empty($_SESSION["BACKEND_PORT"]) ? (string) $_SESSION["BACKEND_PORT"] : "8083";
		$panelHost = !empty($_SERVER["HTTP_HOST"]) ? (string) $_SERVER["HTTP_HOST"] : (string) gethostname();
		if (!str_contains($panelHost, ":") && $backendPort !== "" && $backendPort !== "80" && $backendPort !== "443") {
			$webhookHost = $panelHost . ":" . $backendPort;
		} else {
			$webhookHost = $panelHost;
		}
		$vWebhookUrlClean = "https://" . $webhookHost . "/api/webhook/?user=" . urlencode($userPlain) . "&domain=" . urlencode($domain);
		$vWebhookUrl = $vWebhookUrlClean . "&secret=" . urlencode($vWebhookSecret);

		$ownerName = $userPlain !== "" ? $userPlain : (string) ($_SESSION["user"] ?? "");
		$logBase = "/home/" . $ownerName . "/web/" . $domain . "/log";
		$vBuildLog = $this->readLogTail($logBase . "/git_build.log", $logBase);
		$vGithubLog = $this->readLogTail($logBase . "/git_webhook.log", $logBase);

		$ghRes = $this->cmd->json("v-list-user-github", [$userPlain, "json"]);
		$vGithubUser = $ghRes["data"];
		$vGithubConnectUrl = "";
		if (!empty($vGithubUser["APP_SLUG"])) {
			$ghState = hestia_github_sign_state([
				"flow" => "install",
				"user" => $ownerName,
				"domain" => $domain,
				"ts" => time(),
			]);
			$vGithubConnectUrl =
				"https://github.com/apps/" .
				rawurlencode((string) $vGithubUser["APP_SLUG"]) .
				"/installations/new?state=" .
				urlencode($ghState);
		}

		$prefillRepo = trim((string) $request->query("prefill_repo", ""));
		if (!$vConfigured && $prefillRepo !== "" && preg_match('/^[a-zA-Z0-9._-]+\/[a-zA-Z0-9._-]+$/', $prefillRepo)) {
			$vRepo = "https://github.com/" . $prefillRepo . ".git";
			$vAuthType = "github_app";
			$prefillBranch = trim((string) $request->query("prefill_branch", ""));
			if ($prefillBranch !== "") {
				$vBranch = (string) preg_replace('/[^a-zA-Z0-9._\/-]/', "", $prefillBranch);
			}
		}

		return $this->render($userArg, "WEB", "edit_web_git", [
			"user_plain" => $userPlain,
			"owner_name" => $ownerName,
			"v_domain" => $domain,
			"v_configured" => $vConfigured,
			"v_repo" => $vRepo,
			"v_branch" => $vBranch,
			"v_deploy_dir" => $vDeployDir,
			"v_auth_type" => $vAuthType,
			"v_webhook_secret" => $vWebhookSecret,
			"v_last_commit" => $vLastCommit,
			"v_last_commit_msg" => $vLastCommitMsg,
			"v_last_commit_author" => $vLastCommitAuthor,
			"v_last_commit_date" => $vLastCommitDate,
			"v_last_deploy_status" => $vLastDeployStatus,
			"v_last_deploy_duration" => $vLastDeployDuration,
			"v_zero_downtime" => $vZeroDowntime,
			"v_current_release" => $vCurrentRelease,
			"v_releases" => $vReleases,
			"v_post_deploy" => $vPostDeploy,
			"v_auto_deploy" => $vAutoDeploy,
			"v_deploy_key" => $vDeployKey,
			"v_webhook_url_clean" => $vWebhookUrlClean,
			"v_webhook_url" => $vWebhookUrl,
			"v_build_log" => $vBuildLog,
			"v_github_log" => $vGithubLog,
			"v_github_user" => $vGithubUser,
			"v_github_connect_url" => $vGithubConnectUrl,
		]);
	}

	private function fetchLogs(Request $request, string $owner, string $domain): Response
	{
		verify_csrf($request->query);
		session_write_close();

		if (!preg_match("/^[a-zA-Z0-9_-]+$/", $owner) || !preg_match("/^[a-zA-Z0-9.-]+$/", $domain) || str_contains($domain, "..")) {
			return $this->json(["status" => "error"], 400);
		}

		$logBase = "/home/" . $owner . "/web/" . $domain . "/log";
		$gitConf = "/usr/local/hestia/data/users/" . $owner . "/git.conf";

		$rustRes = $this->cmd->core("git-logs-json", [$gitConf, $domain, $logBase]);
		if ($rustRes !== null && $rustRes["code"] === 0 && !empty($rustRes["output"])) {
			$decoded = json_decode(implode("", $rustRes["output"]), true);
			if (is_array($decoded)) {
				$decoded["updated_at"] = date("H:i:s");
				return $this->json($decoded);
			}
		}

		$stRes = $this->cmd->json("v-list-web-domain-git", [$owner, $domain, "json"]);
		$stInfo = $stRes["data"];

		return $this->json([
			"status" => "ok",
			"build_log" => $this->readLogTail($logBase . "/git_build.log", $logBase),
			"github_log" => $this->readLogTail($logBase . "/git_webhook.log", $logBase),
			"deploy_status" => $stInfo["LAST_DEPLOY_STATUS"] ?? "success",
			"deploy_duration" => $stInfo["LAST_DEPLOY_DURATION"] ?? "0",
			"last_commit" => $stInfo["LAST_COMMIT"] ?? "",
			"last_commit_msg" => $stInfo["LAST_COMMIT_MSG"] ?? "",
			"last_commit_author" => $stInfo["LAST_COMMIT_AUTHOR"] ?? "",
			"last_commit_date" => $stInfo["LAST_COMMIT_DATE"] ?? "",
			"updated_at" => date("H:i:s"),
		]);
	}

	private function fetchCommits(Request $request, string $owner, string $domain): Response
	{
		verify_csrf($request->query);
		session_write_close();

		if (!preg_match("/^[a-zA-Z0-9_-]+$/", $owner) || !preg_match("/^[a-zA-Z0-9.-]+$/", $domain) || str_contains($domain, "..")) {
			return $this->json(["status" => "error", "message" => "Parametros invalidos."], 400);
		}

		$refresh = !empty($request->query("refresh")) && (string) $request->query("refresh") !== "0";
		$limitRaw = (string) $request->query("limit", "30");
		$limit = ctype_digit($limitRaw) ? (string) min(100, max(1, (int) $limitRaw)) : "30";

		$res = $this->cmd->run("v-list-web-domain-git-commits", [
			$owner,
			$domain,
			$limit,
			$refresh ? "yes" : "no",
		]);

		if ($res["code"] !== 0) {
			return $this->json([
				"status" => "error",
				"message" => trim($res["raw"]) !== "" ? trim($res["raw"]) : "No se pudieron obtener los commits.",
			], 400);
		}

		$currentHash = "";
		$commits = [];
		foreach ($res["output"] as $line) {
			if (str_starts_with($line, "CURRENT")) {
				$parts = explode("\t", $line, 2);
				$currentHash = trim((string) ($parts[1] ?? ""));
				continue;
			}
			$fields = explode("\x1f", $line, 5);
			if (count($fields) < 5) {
				continue;
			}
			[$hash, $short, $author, $date, $message] = $fields;
			$commits[] = [
				"hash" => $hash,
				"short" => $short,
				"author" => $author,
				"date" => $date,
				"message" => $message,
				"is_current" => $currentHash !== "" && $hash === $currentHash,
			];
		}

		return $this->json([
			"status" => "ok",
			"current_commit" => $currentHash,
			"commits" => $commits,
		]);
	}

	private function handleAction(Request $request, string $action, string $userPlain, string $domain, string $userParam): Response
	{
		verify_csrf($request->query);
		$redirectUrl = "/edit/git/?domain=" . urlencode($domain) . $userParam;

		if ($action === "pull") {
			$buildFlag = strtolower((string) $request->query("build", "yes"));
			$runBuild = in_array($buildFlag, ["no", "0", "false", "skip"], true) ? "no" : "yes";
			$commit = trim((string) $request->query("commit", ""));
			if ($commit !== "" && !preg_match("/^[0-9a-fA-F]{7,40}$/", $commit)) {
				$_SESSION["error_msg"] = "El hash de commit seleccionado no es valido.";
				return $this->redirect($redirectUrl);
			}

			$args = [$userPlain, $domain, "", $runBuild];
			if ($commit !== "") {
				$args[] = $commit;
			}
			$res = $this->cmd->run("v-update-web-domain-git", $args);
			if ($res["code"] === 0) {
				$shortCommit = $commit !== "" ? substr($commit, 0, 7) : "";
				if ($shortCommit !== "") {
					$_SESSION["ok_msg"] = $runBuild === "no"
						? sprintf("Commit %s desplegado correctamente (Build Pipeline omitido).", $shortCommit)
						: sprintf("Commit %s desplegado y construido correctamente.", $shortCommit);
				} else {
					$_SESSION["ok_msg"] = $runBuild === "no"
						? "Git repository updated successfully (Build Pipeline skipped)."
						: "Git repository updated and deployed successfully.";
				}
			} else {
				$_SESSION["error_msg"] = "Failed to update Git repository: " . implode(" ", $res["output"]);
			}
			return $this->redirect($redirectUrl);
		}

		if ($action === "generate_key") {
			$res = $this->cmd->run("v-make-web-domain-git-key", [$userPlain, $domain, "yes"]);
			if ($res["code"] === 0) {
				$_SESSION["ok_msg"] = "SSH Deploy Key generated successfully.";
			} else {
				$_SESSION["error_msg"] = "Failed to generate SSH Deploy Key: " . implode(" ", $res["output"]);
			}
			return $this->redirect($redirectUrl);
		}

		if ($action === "rotate_secret") {
			$res = $this->cmd->run("v-change-web-domain-git-secret", [$userPlain, $domain]);
			if ($res["code"] === 0) {
				$_SESSION["ok_msg"] = "Webhook secret rotated successfully.";
			} else {
				$_SESSION["error_msg"] = "Failed to rotate webhook secret: " . implode(" ", $res["output"]);
			}
			return $this->redirect($redirectUrl);
		}

		if ($action === "rollback") {
			$rel = trim((string) $request->query("release", ""));
			$args = [$userPlain, $domain];
			if ($rel !== "") {
				$args[] = $rel;
			}
			$res = $this->cmd->run("v-rollback-web-domain-git", $args);
			if ($res["code"] === 0) {
				$_SESSION["ok_msg"] = "Rolled back Git release successfully.";
			} else {
				$_SESSION["error_msg"] = "Failed to rollback Git release: " . implode(" ", $res["output"]);
			}
			return $this->redirect($redirectUrl);
		}

		if ($action === "delete") {
			$res = $this->cmd->run("v-delete-web-domain-git", [$userPlain, $domain]);
			if ($res["code"] === 0) {
				$_SESSION["ok_msg"] = "Git repository disconnected successfully.";
			} else {
				$_SESSION["error_msg"] = "Failed to disconnect Git repository: " . implode(" ", $res["output"]);
			}
			return $this->redirect($redirectUrl);
		}

		return $this->redirect($redirectUrl);
	}

	private function handleSave(Request $request, string $userPlain, string $domain, string $userParam): ?Response
	{
		verify_csrf($request->post);

		$vRepo = trim((string) $request->post("v_repo", ""));
		$vBranch = trim((string) $request->post("v_branch", "main"));
		$vDeployDir = trim((string) $request->post("v_deploy_dir", "public_html"));
		$vAuthType = trim((string) $request->post("v_auth_type", "none"));
		$vAuthToken = trim((string) $request->post("v_auth_token", ""));
		$vPostDeploy = trim((string) $request->post("v_post_deploy", ""));
		$vAutoDeploy = !empty($request->post("v_auto_deploy")) ? "yes" : "no";
		$vZeroDowntime = !empty($request->post("v_zero_downtime")) ? "yes" : "no";

		if ($vRepo === "") {
			$_SESSION["error_msg"] = "Repository URL is required.";
			return null;
		}

		$res = $this->cmd->run("v-add-web-domain-git", [
			$userPlain,
			$domain,
			$vRepo,
			$vBranch,
			$vDeployDir,
			$vAuthType,
			$vAuthToken,
			$vPostDeploy,
			$vAutoDeploy,
			$vZeroDowntime,
		]);

		if ($res["code"] === 0) {
			$_SESSION["ok_msg"] = "Git repository connected and deployed successfully.";
			return $this->redirect("/edit/git/?domain=" . urlencode($domain) . $userParam);
		}

		$_SESSION["error_msg"] = "Error connecting Git repository: " . implode(" ", $res["output"]);
		return null;
	}

	private function readLogTail(string $filepath, string $expectedDir = "", int $maxLines = 120, int $maxBytes = 65536): string
	{
		$args = [$filepath, "--lines", (string) $maxLines, "--max-bytes", (string) $maxBytes];
		if ($expectedDir !== "") {
			$args[] = "--expected-dir";
			$args[] = $expectedDir;
		}
		$rustRes = $this->cmd->core("log-tail", $args);
		if ($rustRes !== null && $rustRes["code"] === 0) {
			return $rustRes["raw"];
		}

		$parent = dirname($filepath);
		if (is_link($parent) || is_link($filepath) || !file_exists($filepath) || !is_readable($filepath)) {
			return "";
		}
		if ($expectedDir !== "") {
			$realDir = realpath($expectedDir);
			$realFile = realpath($filepath);
			if ($realDir === false || $realFile === false || !str_starts_with($realFile, $realDir . DIRECTORY_SEPARATOR)) {
				return "";
			}
		}
		$size = filesize($filepath);
		if ($size === false || $size === 0) {
			return "";
		}
		$fp = @fopen($filepath, "rb");
		if (!$fp) {
			return "";
		}
		$offset = max(0, $size - $maxBytes);
		if ($offset > 0) {
			fseek($fp, $offset, SEEK_SET);
		}
		$chunk = fread($fp, $maxBytes);
		fclose($fp);
		if ($chunk === false || $chunk === "") {
			return "";
		}
		$lines = explode("\n", str_replace("\r\n", "\n", $chunk));
		if ($offset > 0 && count($lines) > 1) {
			array_shift($lines);
		}
		if (count($lines) > $maxLines) {
			$lines = array_slice($lines, -$maxLines);
		}
		return ($offset > 0 ? "... (showing last " . $maxLines . " lines)\n" : "") . implode("\n", $lines);
	}
}
