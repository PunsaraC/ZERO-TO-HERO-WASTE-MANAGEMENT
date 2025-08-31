<?php
// db_connect.php

$servername = "localhost"; // Or your server IP
$username = "root";        // Your database username
$password = "19990205";            // Your database password
$dbname = "waste_db";      // The database name we created

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}
?>