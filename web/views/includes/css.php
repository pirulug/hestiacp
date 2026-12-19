<?php
$configured_theme = !empty($_SESSION["userTheme"]) ? $_SESSION["userTheme"] : ($_SESSION["THEME"] ?? "dark");
if (!in_array($configured_theme, ["dark", "light", "system"], true)) {
	$configured_theme = $configured_theme === "default" ? "light" : "dark";
}
$allow_user_theme_toggle = ($_SESSION["POLICY_USER_CHANGE_THEME"] ?? "yes") !== "no";
?>
<link rel="icon" href="/images/favicon.png" type="image/png">
<link rel="shortcut icon" href="/images/favicon.png" type="image/png">
<link rel="alternate icon" href="/images/favicon.png" type="image/png">
<link rel="apple-touch-icon" href="/images/favicon.png">
<link rel="stylesheet" href="/css/themes/default.min.css?<?= JS_LATEST_UPDATE ?>">
<link id="hestia-dark-theme-css" rel="stylesheet" href="/css/themes/dark.min.css?<?= JS_LATEST_UPDATE ?>">
<script>
(function () {
	var serverDefault = <?= json_encode($configured_theme) ?>;
	var allowOverride = <?= $allow_user_theme_toggle ? "true" : "false" ?>;
	var saved = null;
	try {
		var lastServer = localStorage.getItem("hestia-theme-server");
		if (lastServer !== serverDefault) {
			localStorage.setItem("hestia-theme-server", serverDefault);
			localStorage.setItem("hestia-theme", serverDefault);
		}
		if (allowOverride) {
			saved = localStorage.getItem("hestia-theme");
		}
	} catch (e) {}

	var mode = (saved === "light" || saved === "dark" || saved === "system") ? saved : serverDefault;

	function resolveTheme(m) {
		if (m === "system") {
			return window.matchMedia && window.matchMedia("(prefers-color-scheme: light)").matches ? "light" : "dark";
		}
		return m === "light" ? "light" : "dark";
	}

	function applyTheme(resolved) {
		document.documentElement.setAttribute("data-theme", resolved);
		var darkCss = document.getElementById("hestia-dark-theme-css");
		if (darkCss) {
			darkCss.disabled = resolved === "light";
		}
	}

	applyTheme(resolveTheme(mode));

	if (window.matchMedia) {
		var mq = window.matchMedia("(prefers-color-scheme: light)");
		if (mq.addEventListener) {
			mq.addEventListener("change", function () {
				var cur = null;
				try {
					cur = localStorage.getItem("hestia-theme");
				} catch (e) {}
				if ((!cur && serverDefault === "system") || cur === "system") {
					applyTheme(resolveTheme("system"));
				}
			});
		}
	}

	window.toggleHestiaTheme = function () {
		var current = document.documentElement.getAttribute("data-theme") === "light" ? "light" : "dark";
		var next = current === "dark" ? "light" : "dark";
		applyTheme(next);
		try {
			localStorage.setItem("hestia-theme", next);
		} catch (e) {}
	};
})();
</script>
