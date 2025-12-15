<?php

if (isset($_REQUEST['Submit'])) {
	$id = filter_input(INPUT_GET, 'id', FILTER_UNSAFE_RAW);
	if ($id === null) {
		$id = filter_input(INPUT_POST, 'id', FILTER_UNSAFE_RAW);
	}

	$id = $id !== null ? trim($id) : '';

	if ($id === '' || !ctype_digit($id)) {
		$html .= '<div class="warning">Please provide a numeric user ID.</div>';
		return;
	}

	$userId = (int) $id;

	switch ($_DVWA['SQLI_DB']) {
		case MYSQL:
			$connection = $GLOBALS['___mysqli_ston'] ?? null;
			if (!($connection instanceof mysqli)) {
				$html .= '<div class="warning">Database connection unavailable.</div>';
				return;
			}

			$stmt = mysqli_prepare($connection, 'SELECT first_name, last_name FROM users WHERE user_id = ?');
			if ($stmt === false) {
				$html .= '<div class="warning">Unable to query users securely.</div>';
				return;
			}

			mysqli_stmt_bind_param($stmt, 'i', $userId);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_bind_result($stmt, $first, $last);

			$rows = 0;
			while (mysqli_stmt_fetch($stmt)) {
				$rows++;
				$safeFirst = htmlspecialchars($first, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
				$safeLast  = htmlspecialchars($last, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
				$html     .= "<pre>ID: {$userId}<br />First name: {$safeFirst}<br />Surname: {$safeLast}</pre>";
			}

			if ($rows === 0) {
				$html .= '<pre>No user found for that ID.</pre>';
			}

			mysqli_stmt_close($stmt);
			break;

		case SQLITE:
			global $sqlite_db_connection;

			if (!($sqlite_db_connection instanceof SQLite3)) {
				$html .= '<div class="warning">SQLite backend unavailable.</div>';
				return;
			}

			$statement = $sqlite_db_connection->prepare('SELECT first_name, last_name FROM users WHERE user_id = :id');
			if ($statement === false) {
				$html .= '<div class="warning">Unable to prepare SQLite statement.</div>';
				return;
			}

			$statement->bindValue(':id', $userId, SQLITE3_INTEGER);
			$results = $statement->execute();

			$rows = 0;
			if ($results instanceof SQLite3Result) {
				while ($row = $results->fetchArray(SQLITE3_ASSOC)) {
					$rows++;
					$safeFirst = htmlspecialchars($row['first_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
					$safeLast  = htmlspecialchars($row['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
					$html     .= "<pre>ID: {$userId}<br />First name: {$safeFirst}<br />Surname: {$safeLast}</pre>";
				}

				$results->finalize();
			}

			if ($rows === 0) {
				$html .= '<pre>No user found for that ID.</pre>';
			}

			$statement->close();
			break;
	}
}

?>
