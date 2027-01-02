<?php
require_once "db.php";

// ORDER BY created_at DESC shows the newest comments at the top
$sql = "SELECT id, full_name, email, phone, comment, created_at FROM contacts ORDER BY created_at DESC";
$result = $conn->query($sql);

// Small helper so we don't repeat long htmlspecialchars() calls in the HTML table
function esc($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Saved Comments</title>
  <link rel="stylesheet" href="../css/styles.css" />
  <style>
    /* Simple table spacing kept local to this page */
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      border: 1px solid lightgray;
      padding: 8px;
      text-align: left;
      vertical-align: top;
    }
    th {
      background-color: whitesmoke;
    }
  </style>
</head>
<body>

  <header>
    <h1>Saved Comments &amp; Contacts</h1>
    <p class="contact-links">
      <a href="../index.html">Back to Profile</a>
    </p>
  </header>

  <main>
    <?php if ($result && $result->num_rows > 0): ?>
      <table>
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
              <td><?php echo esc($row["full_name"]); ?></td>
              <td><?php echo esc($row["email"]); ?></td>
              <td><?php echo esc($row["phone"]); ?></td>
              <!-- esc() prevents XSS scripts; nl2br() turns line breaks into <br> tags -->
              <td><?php echo nl2br(esc($row["comment"])); ?></td>
              <td><?php echo esc($row["created_at"]); ?></td>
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