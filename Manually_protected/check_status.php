<?php
require_once 'db.php';

$status_message = '';

if (isset($_GET['username'])) {
    $username_input = $_GET['username'];

    // Prepared statement ensures injected conditional logic or SLEEP() functions are treated as string literals
    $sql = "SELECT id FROM users WHERE username = ?";

    try {
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $username_input);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $status_message = "<p style='color:green;'>Status: Account exists in system.</p>";
            } else {
                $status_message = "<p style='color:red;'>Status: Account does not exist.</p>";
            }
            $stmt->close();
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $status_message = "<p style='color:red;'>Unable to verify account status.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Lookup (Secured)</title>
</head>
<body>
<h2>Account Status Check (Secured)</h2>
<form method="GET" action="check_status.php">
    <label>Enter Username to Check:</label>
    <input type="text" name="username" required>
    <button type="submit">Check Status</button>
</form>

<div>
    <?php echo $status_message; ?>
</div>
<br><a href="index.php">Back to Hub</a>
</body>
</html>