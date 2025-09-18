<?php
// db.php
$host = 'localhost';  // Assuming local or replace with actual host
$dbname = 'dbw7z89xljcsz9';
$username = 'uxp2tzs9hrqjd';
$password = 'ddmb1bzrxjkd';

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}
?>