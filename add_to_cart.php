<?php
session_start();
include 'db.php'; // <-- DB connection file

// Ensure user is logged in before allowing add to cart
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'login_required']);
    exit;
}

if (!isset($_POST['product_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Product ID missing']);
    exit;
}

$product_id = intval($_POST['product_id']);

// Use prepared statements to prevent SQL injection
$stmt = mysqli_prepare($conn, "SELECT id, name, image, price, size, color FROM products WHERE id = ?");
if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Query prepare failed']);
    exit;
}
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Product not found']);
    exit;
}

$product = mysqli_fetch_assoc($result);

$item = [
    'id' => $product['id'],
    'name' => $product['name'],
    'image' => $product['image'],
    'price' => $product['price'],
    'size' => $product['size'],
    'color' => $product['color'],
    'quantity' => 1
];

// Add or update cart
if (isset($_SESSION['cart'][$product['id']])) {
    $_SESSION['cart'][$product['id']]['quantity'] += 1;
} else {
    $_SESSION['cart'][$product['id']] = $item;
}

echo json_encode(['status' => 'success']);
exit;
