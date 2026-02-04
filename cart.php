<?php
session_start();

// Flash message helper
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Handle Clear Cart
if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
    set_flash('success', 'Cart cleared successfully.');
    header("Location: cart.php");
    exit;
}

// Handle Quantity Increase
if (isset($_POST['increase'])) {
    $id = $_POST['increase'];
    $_SESSION['cart'][$id]['quantity']++;
    header("Location: cart.php");
    exit;
}

// Handle Quantity Decrease
if (isset($_POST['decrease'])) {
    $id = $_POST['decrease'];
    if ($_SESSION['cart'][$id]['quantity'] > 1) {
        $_SESSION['cart'][$id]['quantity']--;
    } else {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit;
}

// Handle Save Cart (stores in cookie for 7 days)
if (isset($_POST['save_cart'])) {
    $cartToSave = $_SESSION['cart'] ?? [];
    setcookie('saved_cart', json_encode($cartToSave), time() + (7 * 24 * 60 * 60), '/');
    set_flash('success', 'Cart saved. You can load it later.');
    header("Location: cart.php");
    exit;
}

// Handle Load Saved Cart from cookie
if (isset($_POST['load_saved'])) {
    if (!empty($_COOKIE['saved_cart'])) {
        $decoded = json_decode($_COOKIE['saved_cart'], true);
        if (is_array($decoded)) {
            $_SESSION['cart'] = $decoded;
            set_flash('success', 'Saved cart loaded.');
        } else {
            set_flash('danger', 'Saved cart is corrupted.');
        }
    } else {
        set_flash('warning', 'No saved cart found.');
    }
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
$flash = get_flash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="m-0">🛒 Your Cart</h2>
        <a href="index.php" class="btn btn-outline-secondary">⬅️ Continue Shopping</a>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
    <?php endif; ?>

    <?php if (empty($cart)): ?>
        <div class="alert alert-warning">Cart is empty.</div>
    <?php else: ?>

        <!-- Cart Actions -->
        <div class="d-flex gap-2 mb-3">
            <form method="post">
                <button type="submit" name="clear_cart" class="btn btn-danger">🧹 Clear Cart</button>
            </form>
            <form method="post">
                <button type="submit" name="save_cart" class="btn btn-outline-primary">💾 Save Cart</button>
            </form>
            <form method="post">
                <button type="submit" name="load_saved" class="btn btn-outline-secondary">📥 Load Saved</button>
            </form>
        </div>

        <div class="card shadow-sm">
        <div class="table-responsive">
        <table class="table table-bordered m-0">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $item): ?>
                    <tr>
                        <td><img src="uploads/<?= $item['image'] ?>" width="60"></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= $item['size'] ?></td>
                        <td><?= $item['color'] ?></td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td>
                            <form method="post" class="d-flex align-items-center">
                                <button type="submit" name="decrease" value="<?= $item['id'] ?>" class="btn btn-sm btn-outline-secondary">−</button>
                                <span class="mx-2"><?= $item['quantity'] ?></span>
                                <button type="submit" name="increase" value="<?= $item['id'] ?>" class="btn btn-sm btn-outline-secondary">+</button>
                            </form>
                        </td>
                        <td>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    </tr>
                    <?php $total += $item['price'] * $item['quantity']; ?>
                <?php endforeach; ?>
                <tr class="table-light">
                    <td colspan="6" class="text-end fw-bold">Total:</td>
                    <td class="fw-bold">₹<?= number_format($total, 2) ?></td>
                </tr>
            </tbody>
        </table>
        </div>
        </div>

        <!-- Checkout Button -->
        <div class="mt-3 d-flex justify-content-end">
            <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
        </div>

    <?php endif; ?>
</div>

</body>
</html>
