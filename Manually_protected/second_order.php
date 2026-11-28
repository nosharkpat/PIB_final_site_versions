<?php
require_once 'db.php';

$message = '';
$processed_data = '';

// Step 1: Storage Phase (Parameterized INSERT)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_note'])) {
    $user = $_POST['username'] ?? '';
    $note = $_POST['note'] ?? '';

    $query = "INSERT INTO user_notes (username, note) VALUES (?, ?)";

    try {
        $stmt = $conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param("ss", $user, $note);
            $stmt->execute();
            $stmt->close();
            $message = "<p style='color:green;'>Note stored safely in database table!</p>";
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $message = "<p style='color:red;'>Error storing note.</p>";
    }
}

// Step 2: Execution Phase (Parameterized SELECT for both retrieval and secondary query)
if (isset($_GET['fetch_user'])) {
    $user_to_fetch = $_GET['fetch_user'];

    try {
        // 2a. Safely fetch the stored note
        $get_note_sql = "SELECT note FROM user_notes WHERE username = ? ORDER BY id DESC LIMIT 1";
        $stmt1 = $conn->prepare($get_note_sql);
        $stmt1->bind_param("s", $user_to_fetch);
        $stmt1->execute();
        $note_res = $stmt1->get_result();

        if ($note_res && $note_res->num_rows > 0) {
            $row = $note_res->fetch_assoc();
            $stored_note = $row['note'];
            $stmt1->close();

            // 2b. Do not trust data from the database; parameterize the secondary query
            $secondary_sql = "SELECT * FROM users WHERE username = ?";
            $stmt2 = $conn->prepare($secondary_sql);
            $stmt2->bind_param("s", $stored_note);
            $stmt2->execute();
            $sec_res = $stmt2->get_result();

            if ($sec_res && $sec_res->num_rows > 0) {
                $user_info = $sec_res->fetch_assoc();
                $processed_data = "<p>Secondary query matched user: " . htmlspecialchars($user_info['username']) . "</p>";
            } else {
                $processed_data = "<p>Secondary query executed safely. Search value was: " . htmlspecialchars($stored_note) . "</p>";
            }
            $stmt2->close();
        } else {
            $processed_data = "<p>No stored notes found for that user.</p>";
            $stmt1->close();
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $processed_data = "<p style='color:red;'>An error occurred during retrieval.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Second-Order SQLi Lab (Secured)</title>
</head>
<body>
<h2>Second-Order SQL Injection Module (Secured)</h2>

<h3>1. Input Storage</h3>
<form method="POST" action="second_order.php">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Note String:</label><br>
    <input type="text" name="note" required><br><br>

    <button type="submit" name="save_note">Save Entry</button>
</form>

<hr>

<h3>2. Trigger Secondary Query</h3>
<form method="GET" action="second_order.php">
    <label>Fetch stored note for user:</label><br>
    <input type="text" name="fetch_user" required><br><br>
    <button type="submit">Execute Secondary Query</button>
</form>

<div>
    <?php
    echo $message;
    echo $processed_data;
    ?>
</div>
<br><a href="index.php">Back to Hub</a>
</body>
</html>