<?php
require_once 'db.php';

$message = '';
$processed_data = '';

// Step 1: Storage Phase (Data is written directly into the table)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_note'])) {
    $user = $_POST['username'];
    $note = $_POST['note'];

    // FLAW: Second-Order SQL Injection (Stage 1 - Storage)
    // The application stores raw user input into the database without sanitization or parameterization.
    $stmt = "INSERT INTO user_notes (username, note) VALUES ('$user', '$note')";
    $conn->query($stmt);
    $message = "<p style='color:green;'>Note stored in database table!</p>";
}

// Step 2: Execution Phase (Retrieved stored data is processed in a secondary query unsafely)
if (isset($_GET['fetch_user'])) {
    $user_to_fetch = $_GET['fetch_user'];

    $get_note_sql = "SELECT note FROM user_notes WHERE username = '$user_to_fetch' ORDER BY id DESC LIMIT 1";
    $note_res = $conn->query($get_note_sql);

    if ($note_res && $note_res->num_rows > 0) {
        $row = $note_res->fetch_assoc();
        $stored_note = $row['note'];

        // FLAW: Second-Order SQL Injection (Stage 2 - Execution)
        // The application implicitly trusts data fetched from its own database.
        // It concatenates $stored_note into a new query without escaping or parameterization.
        $secondary_sql = "SELECT * FROM users WHERE username = '$stored_note'";

        try {
            $sec_res = $conn->query($secondary_sql);
            if ($sec_res && $sec_res->num_rows > 0) {
                $user_info = $sec_res->fetch_assoc();
                $processed_data = "<p>Secondary query matched user: " . htmlspecialchars($user_info['username']) . "</p>";
            } else {
                $processed_data = "<p>Secondary query executed. Search value was: " . htmlspecialchars($stored_note) . "</p>";
            }
        } catch (mysqli_sql_exception $e) {
            $processed_data = "<p style='color:red;'>Second-Order Query Error: " . $e->getMessage() . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Second-Order SQLi Lab</title>
</head>
<body>
<h2>Second-Order SQL Injection Module</h2>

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
