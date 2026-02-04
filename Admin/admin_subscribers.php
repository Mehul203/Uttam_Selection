<?php
// ===== Database Connection =====
include 'db.php';

// ===== Delete Subscriber (if requested) =====
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM subscribers WHERE id = $id");
    header("Location: admin_subscribers.php"); // refresh after delete
    exit;
}

// ===== Fetch All Subscribers =====
$result = $conn->query("SELECT * FROM subscribers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Subscribers List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

  <h2 class="text-center mb-4">📩 Subscribers List</h2>

  <table class="table table-bordered table-striped text-center">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Email</th>
        <th>Subscribed At</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0) { ?>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= $row['subscribed_at'] ?></td>
          <td>
            <a href="admin_subscribers.php?delete=<?= $row['id'] ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure you want to delete this subscriber?');">
               Delete
            </a>
          </td>
        </tr>
        <?php } ?>
      <?php } else { ?>
        <tr>
          <td colspan="4">No subscribers yet.</td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

</body>
</html>
