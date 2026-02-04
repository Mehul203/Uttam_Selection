<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// DB connection
include 'db.php';

$message = "";

// --- DELETE BLOG ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM blogs WHERE id=$id");
    $message = "<div class='alert alert-danger'>🗑️ Blog deleted!</div>";
}

// --- ADD NEW BLOG ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $title   = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $author  = $_SESSION['admin']; 
    $image   = "";

    // Image Upload
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        $target = "../uploads/" . $image; 

        if (!is_dir("../uploads")) {
            mkdir("../uploads", 0777, true);
        }

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $message = "<div class='alert alert-danger'>❌ Image upload failed!</div>";
        }
    }

    // Insert Blog
    $sql = "INSERT INTO blogs (title, content, image, author) 
            VALUES ('$title', '$content', '$image', '$author')";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'>✅ Blog added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
    }
}

// --- UPDATE BLOG ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id      = intval($_POST['id']);
    $title   = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $image   = $_POST['old_image'];

    // Image Upload (if new image selected)
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        $target = "../uploads/" . $image; 
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $sql = "UPDATE blogs SET title='$title', content='$content', image='$image' WHERE id=$id";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-info'>✏️ Blog updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
    }
}

// --- FETCH BLOGS ---
$blogs = $conn->query("SELECT * FROM blogs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Blogs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h3 class="mb-3">Manage Blogs</h3>
  
  <?= $message ?>

  <!-- ADD BLOG FORM -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="add" value="1">
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" placeholder="Enter blog title" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Content</label>
          <textarea name="content" class="form-control" rows="5" placeholder="Write your content..." required></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Cover Image</label>
          <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Save Blog</button>
      </form>
    </div>
  </div>

  <!-- BLOG LIST -->
  <h4>All Blogs</h4>
  <table class="table table-bordered bg-white shadow-sm">
    <thead>
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Title</th>
        <th>Author</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $blogs->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td>
          <?php if($row['image']): ?>
            <img src="../uploads/<?= $row['image'] ?>" width="80">
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['author']) ?></td>
        <td>
          <!-- Edit Button (Modal Trigger) -->
          <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
          <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this blog?')">Delete</a>
        </td>
      </tr>

      <!-- EDIT MODAL -->
      <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
              <input type="hidden" name="update" value="1">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <input type="hidden" name="old_image" value="<?= $row['image'] ?>">
              <div class="modal-header">
                <h5 class="modal-title">Edit Blog</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Title</label>
                  <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title']) ?>" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Content</label>
                  <textarea name="content" class="form-control" rows="5" required><?= htmlspecialchars($row['content']) ?></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Change Image</label>
                  <input type="file" name="image" class="form-control">
                  <?php if($row['image']): ?>
                    <img src="../uploads/<?= $row['image'] ?>" class="mt-2" width="100">
                  <?php endif; ?>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Update</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
