<?php

header('Content-Security-Policy: default-src \'self\'; script-src \'self\'; object-src \'none\'; base-uri \'self\'; frame-ancestors \'none\'');
header('X-Content-Type-Options: nosniff');

if (isset($_POST['btnSign'])) {
	$message = filter_input(INPUT_POST, 'mtxMessage', FILTER_UNSAFE_RAW);
	$name    = filter_input(INPUT_POST, 'txtName', FILTER_UNSAFE_RAW);

	$message = $message !== null ? trim($message) : '';
	$name    = $name !== null ? trim($name) : '';

	if ($message === '' || $name === '') {
		$html .= '<div class="warning">Both fields are required.</div>';
		return;
	}

	$safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	$safeName    = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

	$safeMessage = substr($safeMessage, 0, 500);
	$safeName    = substr($safeName, 0, 50);

	$connection = $GLOBALS['___mysqli_ston'] ?? null;

	if ($connection instanceof mysqli) {
		$stmt = mysqli_prepare($connection, 'INSERT INTO guestbook (comment, name) VALUES (?, ?)');
		if ($stmt === false) {
			$html .= '<div class="warning">Unable to store your message right now.</div>';
			return;
		}
		mysqli_stmt_bind_param($stmt, 'ss', $safeMessage, $safeName);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);
		$html .= '<div class="success">Guestbook entry saved securely.</div>';
	} else {
		$html .= '<div class="warning">Database connection unavailable.</div>';
	}
}

?>
