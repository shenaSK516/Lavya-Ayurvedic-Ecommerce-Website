<?php
// Database connection

$servername = 'localhost'; 
$dbname = 'lavya_db'; 
$username = 'root'; 
$password = ''; 

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

error_reporting(0);
ini_set('display_errors', 0);
?>