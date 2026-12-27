<?php
/**
 * Runs a parameterized query on the legacy mysqli connection.
 *
 * Drop-in replacement for mysqli_query() in legacy pages: values are bound
 * as parameters instead of being concatenated into the SQL text. Returns a
 * mysqli_result for statements that produce rows, otherwise true, and false
 * when the statement cannot be prepared or executed.
 */
if (!function_exists('db_query')) {
    function db_query(mysqli $db, string $sql, array $params = [])
    {
        if ($params === []) {
            return mysqli_query($db, $sql);
        }

        $statement = mysqli_prepare($db, $sql);
        if ($statement === false) {
            return false;
        }

        $types = '';
        $values = [];
        foreach ($params as $value) {
            if (is_int($value) || is_bool($value)) {
                $types .= 'i';
                $values[] = (int) $value;
            } elseif (is_float($value)) {
                $types .= 'd';
                $values[] = $value;
            } else {
                $types .= 's';
                $values[] = $value === null ? null : (string) $value;
            }
        }

        if (!mysqli_stmt_bind_param($statement, $types, ...$values) || !mysqli_stmt_execute($statement)) {
            return false;
        }

        $result = mysqli_stmt_get_result($statement);
        if ($result === false) {
            return mysqli_stmt_errno($statement) === 0;
        }
        return $result;
    }
}

/**
 * Reads a whole-number request field for the legacy JSON endpoints.
 * Ends the request with HTTP 400 when the field is missing or not an integer.
 */
if (!function_exists('legacy_post_int')) {
    function legacy_post_int(string $field): int
    {
        $value = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT);
        if ($value === false) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Invalid request', 'code' => 0]);
            exit();
        }
        return $value;
    }
}
