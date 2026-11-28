<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "test_db";

// Set UTF-8 charset to prevent multibyte character encoding bypasses
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $username, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    // Log the actual error internally, show a generic message to the user
    error_log("Database Connection Error: " . $e->getMessage());
    die("A database connection error occurred. Please try again later.");
}
?>