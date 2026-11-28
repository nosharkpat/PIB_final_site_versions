<?php
require_once 'db.php';

$update_message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $new_color = $_POST['color'] ?? '';

    // FLAW: SQL Injection in UPDATE Statements
    // Direct string concatenation inside an UPDATE query allows modifying unassigned table columns
    // or manipulating the WHERE clause to update multiple records simultaneously.
    $sql = "UPDATE users SET color_preference = '$new_color' WHERE username = '$username'";

    try {
        if ($conn->query($sql) === TRUE) {
            $update_message = "<p style='color:green;'>Record updated successfully.</p>";
        }
    } catch (mysqli_sql_exception $e) {
        $update_message = "<p style='color:red;'>Update Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile (UPDATE SQLi Lab)</title>
</head>
<body>
<h2>Update Account Settings</h2>
<form method="POST" action="profile_update.php">
    <label>Target Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>New Color Preference:</label><br>
    <input type="text" name="color" required><br><br>

    <button type="submit">Update Record</button>
</form>

<div>
    <?php echo $update_message; ?>
</div>
<br><a href="index.php">Back to Hub</a>
</body>
</html>
