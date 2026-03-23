<?php
$servername = "localhost";   // Keep this as is
$username = "root";          // Default MySQL username in XAMPP
$password = "";              // Leave blank (no password for root)
$database = "voting";        // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set character encoding
$conn->set_charset("utf8");
?>
