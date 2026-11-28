<?php
require_once 'db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_input = $_POST['user_input'] ?? '';
    $pass_input = $_POST['pass_input'] ?? '';

    $query = "SELECT * FROM users WHERE username = ? AND password = ?";

    try {
        $stmt = $conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param("ss", $user_input, $pass_input);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $user_data = $result->fetch_assoc();
                $username = htmlspecialchars($user_data['username']);
                $color = htmlspecialchars($user_data['color_preference']);

                $message = "<p style='color: green;'>Hello <strong>$username</strong>, your color preference is <strong>$color</strong>.</p>";
            } else {
                $message = "<p style='color: red;'>Failed! Invalid username or password.</p>";
            }
            $stmt->close();
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $message = "<p style='color: red;'>An internal error occurred.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SQLi Test Lab Hub (Secured)</title>
</head>
<body>
<h2>1. Authentication Module (Secured)</h2>

<form method="POST" action="index.php">
    <label>Username:</label><br>
    <input type="text" name="user_input" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="pass_input" required><br><br>

    <button type="submit">Log In</button>
</form>

<div>
    <?php echo $message; ?>
</div>

<hr>
<h3>Secured Application Modules</h3>
<ul>
    <li><a href="search.php">Product Search (Parameterized LIKE)</a></li>
    <li><a href="users_list.php">User Directory (Allow-Listed ORDER BY)</a></li>
    <li><a href="check_status.php">Account Lookup (Parameterized Lookup)</a></li>
    <li><a href="profile_update.php">Profile Manager (Parameterized UPDATE)</a></li>
    <li><a href="second_order.php">Note Storage (Full Two-Stage Parameterization)</a></li>
</ul>
</body>
</html>