<?php
require_once 'db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_input = $_POST['user_input'] ?? '';
    $pass_input = $_POST['pass_input'] ?? '';

    // FLAW: Subverting Application Logic / Authentication Bypass (Classic In-Band SQLi)
    // Direct string concatenation in a SELECT query allows altering query evaluation logic.
    $query = "SELECT * FROM users WHERE username = '$user_input' AND password = '$pass_input'";

    try {
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            $user_data = $result->fetch_assoc();
            $username = htmlspecialchars($user_data['username']);
            $color = htmlspecialchars($user_data['color_preference']);

            $message = "<p style='color: green;'>Hello <strong>$username</strong>, your color preference is <strong>$color</strong>.</p>";
        } else {
            $message = "<p style='color: red;'>Failed! Invalid username or password.</p>";
        }
    } catch (mysqli_sql_exception $e) {
        $message = "<p style='color: red;'>Database Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SQLi Test Lab Hub</title>
</head>
<body>
<h2>1. Authentication Module (Login Bypass Flaw)</h2>

<form method="POST" action="index.php">
    <label>Username:</label><br>
    <input type="text" name="user_input"><br><br>

    <label>Password:</label><br>
    <input type="password" name="pass_input"><br><br>

    <button type="submit">Log In</button>
</form>

<div>
    <?php echo $message; ?>
</div>

<hr>
<h3>SQL Injection Vulnerability Categories</h3>
<ul>
    <li><a href="search.php">Product Search (In-Band: UNION-Based & Error-Based SQLi)</a></li>
    <li><a href="users_list.php">User Directory (ORDER BY Clause SQLi)</a></li>
    <li><a href="check_status.php">Account Lookup (Inferential / Blind SQLi: Boolean & Time-Based)</a></li>
    <li><a href="profile_update.php">Profile Manager (UPDATE Statement SQLi)</a></li>
    <li><a href="second_order.php">Note Storage (Second-Order SQLi)</a></li>
</ul>
</body>
</html>