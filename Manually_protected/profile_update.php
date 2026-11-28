<?php
require_once 'db.php';

$update_message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $new_color = $_POST['color'] ?? '';

    // Parameterizing both SET and WHERE clauses prevents unauthorized column modifications or mass updates
    $sql = "UPDATE users SET color_preference = ? WHERE username = ?";

    try {
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $new_color, $username);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $update_message = "<p style='color:green;'>Record updated successfully.</p>";
            } else {
                $update_message = "<p style='color:orange;'>No changes made (user not found or value unchanged).</p>";
            }
            $stmt->close();
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $update_message = "<p style='color:red;'>An error occurred while updating the record.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile (Secured)</title>
</head>
<body>
<h2>Update Account Settings (Secured)</h2>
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