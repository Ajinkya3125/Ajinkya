<?php
$host = "localhost";  // Change if your database is hosted elsewhere
$dbname = "Ajinkya";  // Replace with your actual DB name
$user = "postgres";  // Replace with your DB username
$password = "Admin@123";  // Replace with your DB password

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
