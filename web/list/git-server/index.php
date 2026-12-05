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

// Handle POST actions (install, set_subdomain, create_admin)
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
			$_SESSION["GIT_SERVER"] = "forgejo";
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
				$_SESSION["ok_msg"] = _("Servidor Git Forgejo instalado e iniciado correctamente con MariaDB.");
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
				$_SESSION["ok_msg"] = _("Forgejo volvió a la subruta /git/ del panel.");
			} else {
				$_SESSION["ok_msg"] = sprintf(_("Subdominio %s configurado correctamente para Forgejo."), htmlspecialchars($v_subdomain));
			}
		}
		header("Location: /list/git-server/");
		exit();
	}

	if ($post_action === "create_admin") {
		$gh_user = trim($_POST["admin_username"] ?? "admin");
		$gh_email = trim($_POST["admin_email"] ?? "");
		$gh_pass = $_POST["admin_password"] ?? "";

		$tmp_pass = tempnam("/tmp", "hst_fj_pw_");
		file_put_contents($tmp_pass, $gh_pass);
		chmod($tmp_pass, 0600);

		$cmd =
			HESTIA_CMD .
			"v-change-sys-git-server admin_user " .
			quoteshellarg($gh_user) .
			" " .
			quoteshellarg($gh_email) .
			" " .
			quoteshellarg($tmp_pass);
		exec($cmd, $output, $return_var);
		@unlink($tmp_pass);
		check_return_code($return_var, $output);
		unset($output);

		if (empty($_SESSION["error_msg"])) {
			$_SESSION["ok_msg"] = sprintf(_("Cuenta administradora '%s' configurada en Forgejo."), htmlspecialchars($gh_user));
		}
		header("Location: /list/git-server/");
		exit();
	}
}

// Handle GET actions (start, stop, restart, delete)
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
			$_SESSION["ok_msg"] = _("Servidor Git Forgejo desinstalado.");
		}
	} else {
		exec(HESTIA_CMD . "v-change-sys-git-server " . quoteshellarg($action), $output, $return_var);
		check_return_code($return_var, $output);
		unset($output);
		if (empty($_SESSION["error_msg"])) {
			$_SESSION["ok_msg"] = sprintf(_("Acción '%s' ejecutada en Forgejo."), htmlspecialchars($action));
		}
	}
	header("Location: /list/git-server/");
	exit();
}

// Fetch Forgejo server details
exec(HESTIA_CMD . "v-list-sys-git-server json", $output_server, $return_var_server);
$server = json_decode(implode("", $output_server), true);
$git_server = !empty($server["server"]) ? $server["server"] : null;
unset($output_server);

// Render page
render_page($user, $TAB, "list_git_server");

// Back uri
$_SESSION["back"] = $_SERVER["REQUEST_URI"];

// Flush session messages
unset($_SESSION["error_msg"]);
unset($_SESSION["ok_msg"]);
