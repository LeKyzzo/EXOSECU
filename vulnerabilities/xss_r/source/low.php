<?php

header('Content-Security-Policy: default-src \'self\'; script-src \'self\'; object-src \'none\'; base-uri \'self\'; frame-ancestors \'none\'');
header('X-Content-Type-Options: nosniff');

$name = filter_input(INPUT_GET, 'name', FILTER_UNSAFE_RAW);

if ($name !== null) {
	$name = trim($name);
	if ($name !== '') {
		$html .= '<pre>Hello ' . htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>';
	}
}

?>
