<?php
require_once 'db.php';

$sort_column = $_GET['sort'] ?? 'id';

// FLAW: SQL Injection in ORDER BY Clause
// Column names and sort orders cannot be bound using standard parameterized query markers (?).
// Concatenating input directly into ORDER BY allows injecting arbitrary sorting expressions or conditional clauses.
$sql = "SELECT id, username, color_preference FROM users ORDER BY " . $sort_column . " ASC";

try {
    $result = $conn->query($sql);
} catch (mysqli_sql_exception $e) {
    $error_msg = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Directory (ORDER BY SQLi Lab)</title>
</head>
<body>
<h2>User Directory Module</h2>
<p>Sort options:
    <a href="users_list.php?sort=id">Sort by ID</a> |
    <a href="users_list.php?sort=username">Sort by Username</a> |
    <a href="users_list.php?sort=color_preference">Sort by Color</a>
</p>

<?php if (isset($error_msg)): ?>
    <p style="color:red;">Query Error: <?php echo htmlspecialchars($error_msg); ?></p>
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