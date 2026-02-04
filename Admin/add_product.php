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

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $size = isset($_POST['size']) ? mysqli_real_escape_string($conn, $_POST['size']) : '';
    $color = isset($_POST['color']) ? mysqli_real_escape_string($conn, $_POST['color']) : '';
    $price = isset($_POST['price']) ? $_POST['price'] : '';
    $category_id = $_POST['category_id'];
    $stock_quantity = isset($_POST['stock_quantity']) ? (int)$_POST['stock_quantity'] : 0;

    // Handle multiple image upload
    $main_image = '';
    $image_names = [];

    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $img_name = time() . '_' . basename($_FILES['images']['name'][$key]);
            $img_tmp = $_FILES['images']['tmp_name'][$key];

            $upload_path = "../uploads/" . $img_name;

            if (move_uploaded_file($img_tmp, $upload_path)) {
                $image_names[] = $img_name;
            }
        }

        if (!empty($image_names)) {
            $main_image = $image_names[0];
        }
    }

    // Insert into products
    $insert = "INSERT INTO products (name, image, description, size, price, color, category_id, stock_quantity)
               VALUES ('$name', '$main_image', '$description', '$size', '$price', '$color', '$category_id', '$stock_quantity')";
    mysqli_query($conn, $insert);

    $product_id = mysqli_insert_id($conn);

    foreach ($image_names as $img) {
        mysqli_query($conn, "INSERT INTO product_images (product_id, image) VALUES ('$product_id', '$img')");
    }

    // ✅ Redirect करके refresh पर duplicate entry रोकेंगे
    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
    exit();
}

// Fetch categories
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        .form-container {
            max-width: 600px;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            margin: 40px auto;
        }
        @media (max-width: 576px) {
            .form-container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <?php if (isset($_GET['success'])) { ?>
        <div id="successMsg" class="alert alert-success text-center mt-3">✅ Product added successfully!</div>
    <?php } ?>

    <div class="form-container">
        <h2 class="text-center mb-4">Add Product</h2>
        <form method="post" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label">Product Name:</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Product Images (multiple):</label>
                <input type="file" name="images[]" class="form-control" multiple required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Size:</label>
                    <input type="text" name="size" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Color:</label>
                    <input type="text" name="color" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Price (₹):</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category:</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock Quantity:</label>
                <input type="number" name="stock_quantity" min="0" value="0" class="form-control" required>
            </div>

            <button type="submit" name="submit" class="btn btn-success w-100">Add Product</button>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ✅ Success message 1 second बाद हट जाएगा
    setTimeout(function() {
        let msg = document.getElementById('successMsg');
        if (msg) {
            msg.style.display = 'none';
        }
    }, 1000);
</script>
</body>
</html>
