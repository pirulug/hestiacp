<?php
use function Hestiacp\quoteshellarg\quoteshellarg;

ob_start();
$TAB = "SERVER";

// Main include
include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";

// Strictly admin-only (same as VPN)
if ($_SESSION["userContext"] !== "admin" || !empty($_SESSION["look"])) {
	header("Location: /list/user/");
	exit();
}

// Handle POST actions (install, set_subdomain, add_user)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	verify_csrf($_POST);
	$post_action = $_POST["action"] ?? "";

	if ($post_action === "install") {
		$v_port = trim($_POST["port"] ?? "3000");
		$v_root_url = trim($_POST["root_url"] ?? "");
		$v_subdomain = trim($_POST["subdomain"] ?? "");
		$v_enable_ssl = !empty($_POST["enable_ssl"]) ? "yes" : "no";

		$cmd = HESTIA_CMD . "v-add-sys-git-server " . quoteshellarg($v_port) . " " . quoteshellarg($v_root_url);
		exec($cmd, $output, $return_var);
		check_return_code($return_var, $output);
		unset($output);

		if (empty($_SESSION["error_msg"])) {
			$_SESSION["GIT_SERVER"] = "gogs";
			if (!empty($v_subdomain)) {
				// $user is already quoteshellarg-escaped by main.php
				$sub_cmd =
					HESTIA_CMD .
					"v-change-sys-git-server subdomain " .
					quoteshellarg($v_subdomain) .
					" " .
					quoteshellarg($v_enable_ssl) .
					" " .
					$user;
				exec($sub_cmd, $sub_output, $sub_return);
				check_return_code($sub_return, $sub_output);
				unset($sub_output);
			}
			if (empty($_SESSION["error_msg"])) {
				$_SESSION["ok_msg"] = _("Servidor Git Gogs instalado e iniciado correctamente con MariaDB.");
			}
		}
		header("Location: /list/git-server/");
		exit();
	}

	if ($post_action === "set_subdomain") {
		$v_subdomain = trim($_POST["subdomain"] ?? "");
		$v_enable_ssl = !empty($_POST["enable_ssl"]) ? "yes" : "no";
		$cmd =
			HESTIA_CMD .
			"v-change-sys-git-server subdomain " .
			quoteshellarg($v_subdomain) .
			" " .
			quoteshellarg($v_enable_ssl) .
			" " .
			$user;
		exec($cmd, $output, $return_var);
		check_return_code($return_var, $output);
		unset($output);
		if (empty($_SESSION["error_msg"])) {
			if ($v_subdomain === "none" || $v_subdomain === "panel") {
				$_SESSION["ok_msg"] = _("Gogs volvió a la subruta /git/ del servidor.");
			} else {
				$_SESSION["ok_msg"] = sprintf(_("Subdominio %s configurado correctamente para Gogs."), htmlspecialchars($v_subdomain));
			}
		}
		header("Location: /list/git-server/");
		exit();
	}

	if ($post_action === "add_user") {
		$g_user = trim($_POST["git_username"] ?? "");
		$g_email = trim($_POST["git_email"] ?? "");
		$g_pass = $_POST["git_password"] ?? "";
		$g_admin = !empty($_POST["git_is_admin"]) ? "yes" : "no";
		$g_max = trim($_POST["git_max_repos"] ?? "-1");
		if ($g_max === "") {
			$g_max = "-1";
		}

		$tmp_pass = tempnam("/tmp", "hst_gogs_pw_");
		file_put_contents($tmp_pass, $g_pass);
		chmod($tmp_pass, 0600);

		$cmd =
			HESTIA_CMD .
			"v-add-git-server-user " .
			quoteshellarg($g_user) .
			" " .
			quoteshellarg($g_email) .
			" " .
			quoteshellarg($tmp_pass) .
			" " .
			quoteshellarg($g_admin) .
			" " .
			quoteshellarg($g_max);
		exec($cmd, $output, $return_var);
		@unlink($tmp_pass);
		check_return_code($return_var, $output);
		unset($output);

		if (empty($_SESSION["error_msg"])) {
			$_SESSION["ok_msg"] = sprintf(_("Usuario '%s' creado correctamente en Gogs."), htmlspecialchars($g_user));
		}
		header("Location: /list/git-server/");
		exit();
	}
}

// Handle GET actions (service controls and user suspend/unsuspend/delete)
$action = $_GET["action"] ?? "";
if (in_array($action, ["start", "stop", "restart", "delete"], true)) {
	verify_csrf($_GET);
	if ($action === "delete") {
		$purge = ($_GET["purge"] ?? "no") === "yes" ? "yes" : "no";
		exec(HESTIA_CMD . "v-delete-sys-git-server " . quoteshellarg($purge), $output, $return_var);
		check_return_code($return_var, $output);
		unset($output);
		if (empty($_SESSION["error_msg"])) {
			unset($_SESSION["GIT_SERVER"]);
			$_SESSION["ok_msg"] = _("Servidor Git Gogs desinstalado.");
		}
	} else {
		exec(HESTIA_CMD . "v-change-sys-git-server " . quoteshellarg($action), $output, $return_var);
		check_return_code($return_var, $output);
		unset($output);
		if (empty($_SESSION["error_msg"])) {
			$_SESSION["ok_msg"] = sprintf(_("Acción '%s' ejecutada en Gogs."), htmlspecialchars($action));
		}
	}
	header("Location: /list/git-server/");
	exit();
}

if (in_array($action, ["suspend_user", "unsuspend_user", "delete_user"], true) && !empty($_GET["git_user"])) {
	verify_csrf($_GET);
	$target_git_user = trim($_GET["git_user"]);
	if ($action === "delete_user") {
		exec(HESTIA_CMD . "v-delete-git-server-user " . quoteshellarg($target_git_user), $output, $return_var);
		check_return_code($return_var, $output);
		unset($output);
		if (empty($_SESSION["error_msg"])) {
			$_SESSION["ok_msg"] = sprintf(_("Usuario '%s' eliminado de Gogs."), htmlspecialchars($target_git_user));
		}
	} else {
		$sub_act = $action === "suspend_user" ? "suspend" : "unsuspend";
		exec(
			HESTIA_CMD . "v-change-git-server-user " . quoteshellarg($target_git_user) . " " . quoteshellarg($sub_act),
			$output,
			$return_var,
		);
		check_return_code($return_var, $output);
		unset($output);
		if (empty($_SESSION["error_msg"])) {
			$_SESSION["ok_msg"] =
				$sub_act === "suspend"
					? sprintf(_("Usuario '%s' puesto en pausa en Gogs."), htmlspecialchars($target_git_user))
					: sprintf(_("Usuario '%s' reactivado en Gogs."), htmlspecialchars($target_git_user));
		}
	}
	header("Location: /list/git-server/");
	exit();
}

// Fetch Gogs server details
exec(HESTIA_CMD . "v-list-sys-git-server json", $output_server, $return_var_server);
$server = json_decode(implode("", $output_server), true);
$git_server = !empty($server["server"]) ? $server["server"] : null;
unset($output_server);

// Fetch Gogs users list
$git_users = [];
if (!empty($git_server)) {
	exec(HESTIA_CMD . "v-list-git-server-users json", $output_users, $return_var_users);
	$decoded_users = json_decode(implode("", $output_users), true);
	if (is_array($decoded_users)) {
		$git_users = $decoded_users;
	}
	unset($output_users);
}

// Render page
render_page($user, $TAB, "list_git_server");

// Back uri
$_SESSION["back"] = $_SERVER["REQUEST_URI"];

// Flush session messages
unset($_SESSION["error_msg"]);
unset($_SESSION["ok_msg"]);
