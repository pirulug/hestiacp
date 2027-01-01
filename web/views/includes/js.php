<?php
$hestia_globals = [
	"USER_PREFIX" => ($user_plain ?? "") . "_",
	"UNLIMITED" => "Ilimitado",
	"NOTIFICATIONS_EMPTY" => "Sin notificaciones",
	"NOTIFICATIONS_DELETE_ALL" => "Borrar todas las notificaciones",
	"CONFIRM_LEAVE_PAGE" => "¿Estás seguro de abandonar esta página?",
	"ERROR_MESSAGE" => !empty($_SESSION["error_msg"]) ? htmlentities($_SESSION["error_msg"], ENT_QUOTES) : "",
	"BLACKLIST" => "LISTA NEGRA",
	"IPVERSE" => "IPVERSE",
];
?>
<script id="hestia-globals-json" type="application/json"><?= json_encode($hestia_globals, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
<script>
	document.documentElement.classList.replace("no-js", "js");
	(function() {
		var el = document.getElementById("hestia-globals-json");
		if (el && el.textContent) {
			try {
				window.HestiaGlobals = JSON.parse(el.textContent);
			} catch (_) {
				window.HestiaGlobals = {};
			}
		}
	})();
</script>
<script defer src="/js/dist/main.min.js?<?= JS_LATEST_UPDATE ?>"></script>
<?php $_SESSION["unset_alerts"] = true; ?>

<?php
$customScriptDir = $_SERVER["HESTIA"] . "/web/views/js/custom_scripts";
if (is_dir($customScriptDir)) {
	$customScriptDirectory = new DirectoryIterator($customScriptDir);
	foreach ($customScriptDirectory as $customScript) {
		$extension = $customScript->getExtension();
		if ($extension === "js") {
			$customScriptPath = "/js/custom_scripts/" . rawurlencode($customScript->getBasename());
			echo '<script defer src="' . $customScriptPath . '"></script>';
		} elseif ($extension === "php") {
			require_once $customScript->getPathname();
		}
	}
} ?>
