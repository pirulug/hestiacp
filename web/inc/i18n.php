<?php
// Spanish-only UI helpers (web/locale removed)

setlocale(LC_ALL, "es_ES.UTF-8", "en_US.UTF-8", "C.UTF-8", "C");

function detect_user_language() {
	return "es";
}

function translate_json($string) {
	if ($string === "es") {
		return "Español (Spanish)";
	}
	return strtoupper((string) $string);
}

/**
 * Support translation strings that contain {placeholder} HTML tags.
 */
function htmlify_trans($string, $closingTag) {
	$arguments = func_get_args();
	return preg_replace_callback(
		"/{(.*?)}/",
		function ($matches) use ($arguments, $closingTag) {
			static $i = 1;
			$i++;
			return $arguments[$i] . $matches[1] . $closingTag;
		},
		$string,
	);
}

function get_email_template($file, $language) {
	if (
		file_exists(
			$_SERVER["HESTIA"] . "/data/templates/email/" . $language . "/" . $file . ".html",
		)
	) {
		return file_get_contents(
			$_SERVER["HESTIA"] . "/data/templates/email/" . $language . "/" . $file . ".html",
		);
	}
	if (file_exists($_SERVER["HESTIA"] . "/data/templates/email/" . $file . ".html")) {
		return file_get_contents($_SERVER["HESTIA"] . "/data/templates/email/" . $file . ".html");
	}
	return false;
}

function translate_email($string, $replace) {
	$array1 = $array2 = [];
	foreach ($replace as $key => $value) {
		$array1[] = "{{" . $key . "}}";
		$array2[] = $value;
	}
	return str_replace($array1, $array2, $string);
}

function detect_login_language() {}
