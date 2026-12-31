<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $comment = $_POST["comment"];

    $stmt = $conn->prepare(
        "INSERT INTO contacts (full_name, email, phone, comment) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $full_name, $email, $phone, $comment);

    if ($stmt->execute()) {
        echo "<h2>Thank you! Your comment was saved.</h2>";
        echo "<a href='../index.html'>Go back to profile</a>";
    } else {
        echo "<h2>Error saving your comment.</h2>";
        echo "<a href='../index.html'>Try again</a>";
    }

    $stmt->close();
    $conn->close();
}
?>