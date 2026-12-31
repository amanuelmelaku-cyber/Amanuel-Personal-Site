<?php
require_once "db.php";

$sql = "SELECT id, full_name, email, phone, comment, created_at FROM contacts ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Saved Comments</title>
  <link rel="stylesheet" href="../css/styles.css" />
</head>
<body>

  <header>
    <h1>Saved Comments & Contacts</h1>
    <p class="contact-links">
      <a href="../index.html">Back to Profile</a>
    </p>
  </header>

  <main>
    <?php if ($result && $result->num_rows > 0): ?>
      <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Comment</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
              <td><?php echo htmlspecialchars($row["email"]); ?></td>
              <td><?php echo htmlspecialchars($row["phone"]); ?></td>
              <td><?php echo nl2br(htmlspecialchars($row["comment"])); ?></td>
              <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No comments saved yet.</p>
    <?php endif; ?>
  </main>

</body>
</html>
<?php
$conn->close();
?>