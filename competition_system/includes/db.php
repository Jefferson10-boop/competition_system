<?php
$host = 'localhost';
$dbname = 'competition_db';
$username = 'root';
$password = ''; // Default XAMPP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully"; // Uncomment to test connection
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>