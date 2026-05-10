<?php
// Database configuration
$host = 'localhost';
$dbname = 'Hospital_Management_System';
$username = 'root'; // Default XAMPP username
$password = '';     // Default XAMPP password is empty

// Create connection using PDO (Professional Standard for Security)
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set error mode to exception to catch mistakes early
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If connection fails, show a professional error message
    die("Database Connection Failed: " . $e->getMessage());
}
?>