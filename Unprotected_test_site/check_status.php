<?php
require_once 'db.php';

$status_message = '';

if (isset($_GET['username'])) {
    $username_input = $_GET['username'];

    // FLAW: Inferential / Blind SQL Injection (Boolean-Based & Time-Based)
    // The application returns no database errors or query data on screen.
    // It only outputs a generic binary true/false response ("User exists" vs "User does not exist").
    // The database engine will also execute injected time-delay commands (e.g. delay functions).
    $sql = "SELECT id FROM users WHERE username = '$username_input'";

    // Suppress verbosity to enforce blind environment logic
    $result = @$conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $status_message = "<p style='color:green;'>Status: Account exists in system.</p>";
    } else {
        $status_message = "<p style='color:red;'>Status: Account does not exist.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Lookup (Blind SQLi Lab)</title>
</head>
<body>
<h2>Account Status Check</h2>
<form method="GET" action="check_status.php">
    <label>Enter Username to Check:</label>
    <input type="text" name="username">
    <button type="submit">Check Status</button>
</form>

<div>
    <?php echo $status_message; ?>
</div>
<br><a href="index.php">Back to Hub</a>
</body>
</html>
