<?php
require_once 'db.php';

$search_result = '';
$query_error = '';

if (isset($_GET['query'])) {
    $search_input = $_GET['query'];

    // Wrap wildcards around the parameter value in PHP, not inside the SQL string
    $wildcard_search = "%" . $search_input . "%";

    $sql = "SELECT id, name, description, price FROM products WHERE name LIKE ?";

    try {
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $wildcard_search);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $search_result .= "<p><strong>Item:</strong> " . htmlspecialchars($row['name']) .
                            " | <strong>Price:</strong> $" . htmlspecialchars($row['price']) .
                            "<br><strong>Description:</strong> " . htmlspecialchars($row['description']) . "</p><hr>";
                }
            } else {
                $search_result = "<p>No products found matching that criteria.</p>";
            }
            $stmt->close();
        }
    } catch (mysqli_sql_exception $e) {
        // Error suppression prevents schema disclosure via Error-Based SQLi
        error_log($e->getMessage());
        $query_error = "<p style='color:red;'>An error occurred while searching products.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Search (Secured)</title>
</head>
<body>
<h2>Product Search Module (Secured)</h2>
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