<?php
// Local database settings
$host = "localhost";
$dbname = "personal_site";
$username = "root";
$password = "";

// Open a connection to MySQL using the database name above
$conn = new mysqli($host, $username, $password, $dbname);

// Stop the script immediately if the connection fails
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Use utf8mb4 so special characters, emojis, and non-Latin text (like Amharic) save properly
$conn->set_charset("utf8mb4");
?>