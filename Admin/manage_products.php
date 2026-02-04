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

// Message variable
$message = "";
$messageType = "";

// Delete product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    mysqli_query($conn, "DELETE FROM product_images WHERE product_id=$id");
    $message = "❌ Product deleted successfully!";
    $messageType = "danger";
}

// Update product (edit form submit)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $size = mysqli_real_escape_string($conn, $_POST['size']);
    $color = mysqli_real_escape_string($conn, $_POST['color']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $stock_quantity = (int)$_POST['stock_quantity'];

    mysqli_query($conn, "UPDATE products SET 
        name='$name',
        description='$description',
        size='$size',
        color='$color',
        price='$price',
        category_id='$category_id',
        stock_quantity='$stock_quantity'
        WHERE id=$id
    ");

    $message = "✅ Product updated successfully!";
    $messageType = "success";
}

// Fetch categories
$categories = mysqli_query($conn, "SELECT * FROM categories");

// Fetch products
$products = mysqli_query($conn, "SELECT p.*, c.name AS category 
                                FROM products p 
                                LEFT JOIN categories c ON p.category_id = c.id 
                                ORDER BY p.id DESC");

// If editing product
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .table-container { overflow-x: auto; }
        .product-img { width: 60px; height: 60px; object-fit: cover; }
        @media (max-width: 768px) { table { font-size: 14px; } .product-img { width: 40px; height: 40px; } }
        @media (max-width: 576px) { .edit-form input, .edit-form textarea, .edit-form select { font-size: 14px; } }
    </style>
</head>
<body>

<div class="container mt-4">

    <h2 class="text-center mb-4">📦 Manage Products</h2>

    <!-- ✅ Message -->
    <?php if (!empty($message)) { ?>
        <div id="msgAlert" class="alert alert-<?= $messageType ?> text-center"><?= $message ?></div>
    <?php } ?>

    <?php if ($editData) { ?>
        <!-- Edit Form -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">✏️ Edit Product</div>
            <div class="card-body">
                <form method="post" class="edit-form">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Product Name:</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($editData['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description:</label>
                        <textarea name="description" class="form-control" required><?= htmlspecialchars($editData['description']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Size:</label>
                            <input type="text" name="size" class="form-control" value="<?= htmlspecialchars($editData['size']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Color:</label>
                            <input type="text" name="color" class="form-control" value="<?= htmlspecialchars($editData['color']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price (₹):</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?= $editData['price'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category:</label>
                        <select name="category_id" class="form-select" required>
                            <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
                                <option value="<?= $cat['id'] ?>" <?= ($editData['category_id']==$cat['id']?'selected':'') ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stock Quantity:</label>
                        <input type="number" name="stock_quantity" min="0" value="<?= $editData['stock_quantity'] ?>" class="form-control" required>
                    </div>

                    <button type="submit" name="update" class="btn btn-success w-100">Update Product</button>
                </form>
            </div>
        </div>
    <?php } ?>

    <!-- Product Table -->
    <div class="table-container">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-success">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock Qty</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($products)) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><img src="../uploads/<?= $row['image'] ?>" class="product-img"></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['category']) ?></td>
                    <td>₹<?= $row['price'] ?></td>
                    <td>
                        <?php if ($row['stock_quantity'] > 0) { ?>
                            <?= $row['stock_quantity'] ?>
                        <?php } else { ?>
                            <span class="text-danger fw-bold">Out of Stock</span>
                        <?php } ?>
                    </td>
                    <td>
                        <a class="btn btn-sm btn-primary" href="?edit=<?= $row['id'] ?>">✏️ Edit</a>
                        <a class="btn btn-sm btn-danger" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this product?')">🗑 Delete</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ✅ Message 1 second बाद hide
    setTimeout(function() {
        let msg = document.getElementById('msgAlert');
        if (msg) { msg.style.display = 'none'; }
    }, 1000);
</script>

</body>
</html>
