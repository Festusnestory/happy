<?php
// Start the session
session_start();

// Connect to the database
$host = "localhost"; // your database host
$dbname = "trademo2_pre_site"; // your database name
$username = "trademo2_presite"; // your database username
$password = "{0@pMLb7[o{w"; // your database password

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Set error mode
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}