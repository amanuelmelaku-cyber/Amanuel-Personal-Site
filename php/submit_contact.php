<?php
require_once "db.php";

// Only process submissions sent via POST (prevents accidental direct visits)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // "?? ''" avoids warnings if a field was somehow missing from $_POST
    $full_name = trim($_POST["full_name"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $phone     = trim($_POST["phone"] ?? "");
    $comment   = trim($_POST["comment"] ?? "");

    // Server-side backup check in case JavaScript validation was bypassed
    if ($full_name === "" || $email === "" || $comment === "") {
        echo "<h2>Please fill in Name, Email, and Comment.</h2>";
        echo "<a href='../index.html'>Go back to profile</a>";
        $conn->close();
        exit;
    }

    // Prepared statement: "?" placeholders keep user input separate from SQL commands (prevents SQL injection)
    $stmt = $conn->prepare(
        "INSERT INTO contacts (full_name, email, phone, comment) VALUES (?, ?, ?, ?)"
    );

    // "ssss" means all 4 placeholders are strings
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
} else {
    echo "<p>Invalid request method.</p>";
    echo "<a href='../index.html'>Go back to profile</a>";
}
?>