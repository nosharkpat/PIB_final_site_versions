<?php
require_once 'db.php';

$requested_sort = $_GET['sort'] ?? 'id';

// Allow-list of valid column identifiers
$allowed_columns = ['id', 'username', 'color_preference'];

// Validate input against the allow-list; fall back to 'id' if tampered with
if (in_array($requested_sort, $allowed_columns, true)) {
    $sort_column = $requested_sort;
} else {
    $sort_column = 'id';
}

// Safe to concatenate because $sort_column is guaranteed to match a hardcoded string
$sql = "SELECT id, username, color_preference FROM users ORDER BY " . $sort_column . " ASC";

try {
    $result = $conn->query($sql);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $error_msg = "Unable to retrieve user directory.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Directory (Secured)</title>
</head>
<body>
<h2>User Directory Module (Secured)</h2>
<p>Sort options:
    <a href="users_list.php?sort=id">Sort by ID</a> |
    <a href="users_list.php?sort=username">Sort by Username</a> |
    <a href="users_list.php?sort=color_preference">Sort by Color</a>
</p>

<?php if (isset($error_msg)): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error_msg); ?></p>
<?php elseif ($result && $result->num_rows > 0): ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Color Preference</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['color_preference']); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>
<br><a href="index.php">Back to Hub</a>
</body>
</html>