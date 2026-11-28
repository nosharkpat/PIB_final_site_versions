<?php
//require_once 'db.php';

$names = ['user', 'test_user', 'member', 'dev', 'guest', 'admin_alt', 'analyst', 'tech'];
$colors = ['red', 'blue', 'green', 'yellow', 'purple', 'orange', 'pink', 'teal'];

// Generate 50 random records automatically
for ($i = 1; $i <= 50; $i++) {
    $random_name = $names[array_rand($names)] . '_' . $i;
    $random_pass = 'pass_' . rand(1000, 9999);
    $random_color = $colors[array_rand($colors)];

    $query = "INSERT INTO users (username, password, color_preference) 
              VALUES ('$random_name', '$random_pass', '$random_color')";
    $conn->query($query);
}

echo "Successfully added 50 random users to the database!";
?>
