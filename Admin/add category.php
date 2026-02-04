<?php
session_start();

// Agar login nahi hai to login page bheje
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php"); 
    exit();
}
?>


<?php
include 'db.php';

// 🗑 DELETE CATEGORY (with products)
if (isset($_GET['delete_id'])) {
    $deleteId = (int)$_GET['delete_id'];

    // Step 1: Delete products linked to this category
    $conn->query("DELETE FROM products WHERE category_id = $deleteId");

    // Step 2: Find category image
    $res = $conn->query("SELECT image FROM categories WHERE id=$deleteId LIMIT 1");
    $imgRow = $res ? $res->fetch_assoc() : null;

    // Step 3: Delete category
    if ($conn->query("DELETE FROM categories WHERE id=$deleteId") === TRUE) {
        // Delete image from uploads folder
        if ($imgRow && !empty($imgRow['image'])) {
            $filePath = '../uploads/' . $imgRow['image'];
            if (is_file($filePath)) { @unlink($filePath); }
        }
        echo "<script>alert('Category and its products deleted successfully'); window.location.href='add category.php';</script>";
    } else {
        echo "<script>alert('Error deleting category: " . $conn->error . "');</script>";
    }
    exit();
}

// ✏ FETCH CATEGORY TO EDIT
$editCat = null;
if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    $res = $conn->query("SELECT * FROM categories WHERE id=$editId LIMIT 1");
    if ($res && $res->num_rows === 1) {
        $editCat = $res->fetch_assoc();
    }
}

// 🔄 UPDATE EXISTING CATEGORY
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);

    $imageSql = '';
    if (isset($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $imageTmp = $_FILES['image']['tmp_name'];
        $uploadDir = '../uploads/';
        $uploadPath = $uploadDir . $imageName;

        if (move_uploaded_file($imageTmp, $uploadPath)) {
            // Remove old image
            $oldRes = $conn->query("SELECT image FROM categories WHERE id=$id LIMIT 1");
            if ($oldRes && $oldRow = $oldRes->fetch_assoc()) {
                $oldPath = '../uploads/' . $oldRow['image'];
                if (is_file($oldPath)) { @unlink($oldPath); }
            }
            $imageSql = ", image='" . $conn->real_escape_string($imageName) . "'";
        }
    }

    $sql = "UPDATE categories SET name='$name', caption='$caption' $imageSql WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Category updated successfully'); window.location.href='add category.php';</script>";
        exit();
    } else {
        echo "<script>alert('Database error: " . $conn->error . "');</script>";
    }
}

// ➕ ADD NEW CATEGORY
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);

    $imageName = time() . '_' . basename($_FILES['image']['name']); // unique name
    $imageTmp = $_FILES['image']['tmp_name'];

    $uploadDir = '../uploads/';
    $uploadPath = $uploadDir . $imageName;

    if (move_uploaded_file($imageTmp, $uploadPath)) {
        $sql = "INSERT INTO categories (name, image, caption) VALUES ('$name', '$imageName', '$caption')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Category added successfully');</script>";
        } else {
            echo "<script>alert('Database error: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Failed to upload image.');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- ✅ Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto shadow" style="max-width: 600px;">
            <div class="card-header bg-primary text-white text-center">
                <h4>Add New Category</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <?php if ($editCat): ?>
                        <input type="hidden" name="id" value="<?= (int)$editCat['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter category name" value="<?= $editCat ? htmlspecialchars($editCat['name']) : '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Caption</label>
                        <input type="text" name="caption" class="form-control" placeholder="Enter category caption" value="<?= $editCat ? htmlspecialchars($editCat['caption']) : '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" <?= $editCat ? '' : 'required' ?>>
                        <?php if ($editCat && !empty($editCat['image'])): ?>
                            <div class="mt-2">
                                <img src="../uploads/<?= htmlspecialchars($editCat['image']) ?>" alt="Current Image" style="height:60px; border:1px solid #e9ecef; padding:2px; border-radius:4px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid">
                        <?php if ($editCat): ?>
                            <button type="submit" name="update" class="btn btn-primary">Update Category</button>
                        <?php else: ?>
                            <button type="submit" name="submit" class="btn btn-success">Add Category</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="card mx-auto shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="m-0">Manage Categories</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Caption</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $catRes = $conn->query("SELECT id, name, image, caption FROM categories ORDER BY id DESC");
                            if ($catRes):
                                while ($row = $catRes->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= (int)$row['id'] ?></td>
                                <td><?php if (!empty($row['image'])): ?><img src="../uploads/<?= htmlspecialchars($row['image']) ?>" style="height:40px; border-radius:4px; border:1px solid #e9ecef; padding:1px;"><?php endif; ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['caption']) ?></td>
                                <td class="text-end">
                                    <a href="add category.php?edit_id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="add category.php?delete_id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
                                </td>
                            </tr>
                            <?php
                                endwhile;
                            endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (Optional for better experience) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
