<?php
$host = "localhost";
$username = "root";
$password = "";

// Connect without selecting a database first
$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it does not exist
$sql_db = "CREATE DATABASE IF NOT EXISTS personal_site";
if ($conn->query($sql_db) === TRUE) {
    echo "<p>Database <strong>personal_site</strong> is ready.</p>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db("personal_site");

// Create contacts table if it does not exist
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