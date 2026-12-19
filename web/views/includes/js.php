<script defer src="/js/dist/main.min.js?<?= JS_LATEST_UPDATE ?>"></script>
<script defer src="/js/dist/alpinejs-collapse.min.js?<?= JS_LATEST_UPDATE ?>"></script>
<script defer src="/js/dist/alpinejs.min.js?<?= JS_LATEST_UPDATE ?>"></script>
<script>
	document.documentElement.classList.replace('no-js', 'js');
	document.addEventListener('alpine:init', () => {
		Alpine.store('globals', {
			USER_PREFIX: '<?= $user_plain ?>_',
			UNLIMITED: '<?= "Ilimitado" ?>',
			NOTIFICATIONS_EMPTY: '<?= "Sin notificaciones" ?>',
			NOTIFICATIONS_DELETE_ALL: '<?= "Borrar todas las notificaciones" ?>',
			CONFIRM_LEAVE_PAGE: '<?= "¿Estás seguro de abandonar esta página?" ?>',
			ERROR_MESSAGE: '<?= !empty($_SESSION["error_msg"]) ? htmlentities($_SESSION["error_msg"],ENT_QUOTES) : "" ?>',
			BLACKLIST: '<?= "LISTA NEGRA" ?>',
			IPVERSE: '<?= "IPVERSE" ?>'
		});
	})
</script>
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
