<?php
require_once 'db.php';

$search_result = '';
$query_error = '';

if (isset($_GET['query'])) {
    $search_input = $_GET['query'];

    // FLAW 1: In-Band UNION-Based SQL Injection
    // Dynamic concatenation inside a search SELECT query allows appending additional SELECT statements.
    $sql = "SELECT id, name, description, price FROM products WHERE name LIKE '%" . $search_input . "%'";

    try {
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $search_result .= "<p><strong>Item:</strong> " . htmlspecialchars($row['name']) .
                    " | <strong>Price:</strong> $" . htmlspecialchars($row['price']) .
                    "<br><strong>Description:</strong> " . htmlspecialchars($row['description']) . "</p><hr>";
            }
        } else {
            $search_result = "<p>No products found matching that criteria.</p>";
        }
    } catch (mysqli_sql_exception $e) {
        // FLAW 2: In-Band Error-Based SQL Injection
        // Displaying detailed database error output directly to the client exposes internal database structures.
        $query_error = "<p style='color:red;'><strong>Database Error Exposed:</strong> " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Search (In-Band SQLi Lab)</title>
</head>
<body>
<h2>Product Search Module</h2>
<form method="GET" action="search.php">
    <label>Search Product Name:</label>
    <input type="text" name="query">
    <button type="submit">Search</button>
</form>

<div>
    <?php
    echo $query_error;
    echo $search_result;
    ?>
</div>
<br><a href="index.php">Back to Hub</a>
</body>
</html>
