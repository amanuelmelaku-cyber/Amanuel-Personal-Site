<?php
// Connect to MySQL without choosing a database yet (because it might not exist yet)
$host = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// "IF NOT EXISTS" prevents an error if you run this setup script more than once
$sql_db = "CREATE DATABASE IF NOT EXISTS personal_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql_db) === TRUE) {
    echo "<p>Database <strong>personal_site</strong> is ready.</p>";
} else {
    die("Error creating database: " . $conn->error);
}

// Switch into the newly created/existing database
$conn->select_db("personal_site");

// AUTO_INCREMENT gives each row a unique ID; TIMESTAMP records when the comment was sent
$sql_table = "CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_table) === TRUE) {
    echo "<p>Table <strong>contacts</strong> is ready.</p>";
    echo "<a href='../index.html'>Go to Personal Website</a>";
} else {
    die("Error creating table: " . $conn->error);
}

$conn->close();
?>