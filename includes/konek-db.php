<?php
/**
 * Database Connection untuk SPK Bantuan Sosial
 * Updated: 2026-01-06
 * Features: Prepared statements, error handling, helper functions
 */

// Database credentials
$servername = "127.0.0.1";
$db_user = "root";
$db_pass = "";
$db_name = "spk_bantuan_sosial";  // Updated database name
$port = 3306;

// Create connection using mysqli object-oriented
$conn = new mysqli($servername, $db_user, $db_pass, $db_name, $port);

// Check connection
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Legacy variable untuk backward compatibility
$koneksi = $conn;

/**
 * Helper function: Execute SELECT query dengan prepared statement
 * 
 * @param mysqli $conn Database connection
 * @param string $query SQL query dengan placeholders (?)
 * @param array $params Parameter values
 * @param string $types Parameter types (i=integer, s=string, d=double, b=blob)
 * @return mysqli_result|false
 * 
 * Example:
 *   $result = db_query($conn, "SELECT * FROM user WHERE username = ?", ['admin'], 's');
 *   $rows = $result->fetch_all(MYSQLI_ASSOC);
 */
function db_query($conn, $query, $params = [], $types = "") {
    $stmt = $conn->prepare($query);
    
    if ($stmt === false) {
        error_log("DB Query Error: " . $conn->error . " | Query: " . $query);
        return false;
    }
    
    // Bind parameters if provided
    if (!empty($params)) {
        if (empty($types)) {
            // Auto-detect types if not provided
            $types = str_repeat('s', count($params)); // Default to string
        }
        $stmt->bind_param($types, ...$params);
    }
    
    // Execute query
    if (!$stmt->execute()) {
        error_log("DB Execute Error: " . $stmt->error . " | Query: " . $query);
        $stmt->close();
        return false;
    }
    
    // Get result
    $result = $stmt->get_result();
    $stmt->close();
    
    return $result;
}

/**
 * Helper function: Execute INSERT/UPDATE/DELETE dengan prepared statement
 * 
 * @param mysqli $conn Database connection
 * @param string $query SQL query dengan placeholders (?)
 * @param array $params Parameter values
 * @param string $types Parameter types (i=integer, s=string, d=double, b=blob)
 * @return array ['success' => bool, 'affected_rows' => int, 'insert_id' => int]
 * 
 * Example:
 *   $result = db_execute($conn, "INSERT INTO user (username, password) VALUES (?, ?)", 
 *                        ['admin', 'hash'], 'ss');
 *   if ($result['success']) echo "Inserted ID: " . $result['insert_id'];
 */
function db_execute($conn, $query, $params = [], $types = "") {
    $stmt = $conn->prepare($query);
    
    if ($stmt === false) {
        error_log("DB Execute Prepare Error: " . $conn->error . " | Query: " . $query);
        return [
            'success' => false,
            'affected_rows' => 0,
            'insert_id' => 0,
            'error' => $conn->error
        ];
    }
    
    // Bind parameters if provided
    if (!empty($params)) {
        if (empty($types)) {
            // Auto-detect types
            $types = '';
            foreach ($params as $param) {
                if (is_int($param)) $types .= 'i';
                elseif (is_float($param)) $types .= 'd';
                else $types .= 's';
            }
        }
        $stmt->bind_param($types, ...$params);
    }
    
    // Execute
    $success = $stmt->execute();
    $affected_rows = $stmt->affected_rows;
    $insert_id = $stmt->insert_id;
    $error = $stmt->error;
    
    $stmt->close();
    
    return [
        'success' => $success,
        'affected_rows' => $affected_rows,
        'insert_id' => $insert_id,
        'error' => $error
    ];
}

/**
 * Helper function: Escape string untuk legacy code (use prepared statements instead!)
 * 
 * @param mysqli $conn Database connection
 * @param string $string String to escape
 * @return string Escaped string
 * 
 * @deprecated Use prepared statements (db_query/db_execute) instead
 */
function db_escape($conn, $string) {
    return $conn->real_escape_string($string);
}
