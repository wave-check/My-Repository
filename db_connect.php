<?php
$host = "localhost"; // Change if using a different server
$user = "root"; // Default MySQL username
$password = ""; // Default MySQL password (empty for XAMPP)
$database = "community_platform"; // Your database name

// Create MySQL connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
