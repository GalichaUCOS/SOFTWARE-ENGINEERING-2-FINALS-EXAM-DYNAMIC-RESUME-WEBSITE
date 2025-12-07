<?php
// core/db.php
session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'resume_db';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default; change if needed

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
    
    // Auto-migration: Add image_path column to about table if it doesn't exist
    try {
        $stmt = $pdo->query("DESCRIBE about");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('image_path', $columns)) {
            $pdo->exec("ALTER TABLE about ADD COLUMN image_path VARCHAR(255) AFTER content");
        }
    } catch (Exception $e) {
        // Silently fail if table doesn't exist yet
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo "Database connection failed: " . $e->getMessage();
    exit;
}
