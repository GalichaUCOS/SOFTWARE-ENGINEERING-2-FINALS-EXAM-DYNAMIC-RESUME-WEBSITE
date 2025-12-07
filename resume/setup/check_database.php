<?php
// setup/check_database.php
// Run this to check and fix the database schema
require_once __DIR__ . '/../core/db.php';

echo "<h1>Database Schema Check</h1>";

// Check if image_path column exists in about table
try {
    $stmt = $pdo->query("DESCRIBE about");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h2>About Table Columns:</h2>";
    echo "<ul>";
    foreach ($columns as $col) {
        echo "<li>$col</li>";
    }
    echo "</ul>";
    
    if (in_array('image_path', $columns)) {
        echo "<p style='color: green;'>✓ About table has image_path column</p>";
    } else {
        echo "<p style='color: red;'>✗ About table is missing image_path column</p>";
        echo "<p>Running migration...</p>";
        
        try {
            // Add the column
            $pdo->exec("ALTER TABLE about ADD COLUMN image_path VARCHAR(255) AFTER content");
            echo "<p style='color: green;'>✓ Successfully added image_path column to about table</p>";
        } catch (Exception $e) {
            echo "<p style='color: red;'>Error adding column: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<h2>Uploads Directories:</h2>";
echo "<ul>";

$uploadDirs = [
    'uploads/about/' => __DIR__ . '/../uploads/about/',
    'uploads/projects/' => __DIR__ . '/../uploads/projects/',
    'uploads/certificates/' => __DIR__ . '/../uploads/certificates/'
];

foreach ($uploadDirs as $name => $path) {
    if (is_dir($path)) {
        echo "<li style='color: green;'>✓ $name exists</li>";
    } else {
        echo "<li style='color: orange;'>✗ $name missing - attempting to create...</li>";
        if (mkdir($path, 0755, true)) {
            echo "<li style='color: green;'>✓ Successfully created $name</li>";
        } else {
            echo "<li style='color: red;'>✗ Failed to create $name</li>";
        }
    }
}

echo "</ul>";

echo "<hr>";
echo "<p><a href='../admin/admin.php'>Back to Admin</a></p>";
?>
