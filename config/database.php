<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sportsgear_pro');

// Disable mysqli exceptions 
mysqli_report(MYSQLI_REPORT_OFF);

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Function to sanitize input
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Function to execute query
function query($sql) {
    global $conn;
    $result = @mysqli_query($conn, $sql);
    if (!$result) {
        // Log the error but don't expose it to users
        error_log("Database query error: " . mysqli_error($conn));
        error_log("Failed query: " . $sql);
    }
    return $result;
}

// Function to fetch single row
function fetch_row($result) {
    return mysqli_fetch_assoc($result);
}

// Function to fetch all rows
function fetch_all($result) {
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Function to get last insert ID
function last_id() {
    global $conn;
    return mysqli_insert_id($conn);
}

// Function to escape string
function escape($value) {
    global $conn;
    return mysqli_real_escape_string($conn, $value);
}
?>
