<?php
$host = 'localhost';
$username = 'root';
$password = ''; // Default XAMPP password
$database = 'advanced_digital_learning';

try {
    $conn = new PDO("mysql:host=$host;port=3307;dbname=$database;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
