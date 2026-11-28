<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "test_db";

// Enable MySQLi error reporting so database errors display directly on pages
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>