<?php
// Database connection using PDO

$host = "localhost";   // XAMPP MySQL server
$db   = "se-ghana";    // Your DB name
$user = "root";        // Default XAMPP user
$pass = "";            // Default XAMPP has no password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
