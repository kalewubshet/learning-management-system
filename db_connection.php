<?php
// Database credentials
$host = "localhost";
$user = "root";
$pass = ""; // Default XAMPP password is empty
$dbname = "lms";
// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    // Stop execution and show error if connection fails
    die("❌ Database Connection Failed: " . $conn->connect_error);
}

// Set character set to utf8mb4 to handle special characters/emojis correctly
$conn->set_charset("utf8mb4");

// Optional: Uncomment the line below to test if it works, then comment it out again.
// echo "✅ Database Connected Successfully";
?>