<?php
// Database connection settings
$host = "localhost";
$dbname = "phpblog";
$username = "root";
$password = "";

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    // Set error mode to throw exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Set character encoding to UTF8
    $pdo->exec("SET NAMES utf8");

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>