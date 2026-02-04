<?php
session_start();
include_once __DIR__ . '/db.php';

// Uses existing DB connection from included db.php (expects $conn or $con)
function save_order_db($order) {
    $mysqli = null;
    if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
    if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }
    if (!$mysqli) { return false; }

    @$mysqli->query("ALTER TABLE `order_name` ADD COLUMN IF NOT EXISTS `order_status` VARCHAR(30) NOT NULL DEFAULT 'Placed' AFTER `payment_status`");
    $stmt = $mysqli->prepare("INSERT INTO `order_name` (`order_id`,`name`,`phone`,`address`,`city`,`pincode`,`total`,`payment_method`,`payment_status`,`order_status`) VALUES (?,?,?,?,?,?,?,?,?,?)");
    if (!$stmt) { return false; }
    $orderId = $order['order_id'] ?? '';
    $name = $order['name'] ?? '';
    $phone = $order['phone'] ?? '';
    $address = $order['address'] ?? '';
    $city = $order['city'] ?? '';
    $pincode = $order['pincode'] ?? '';
    $total = (float)($order['total'] ?? 0);
    $paymentMethod = $order['payment_method'] ?? '';
    $paymentStatus = $order['payment_status'] ?? '';
    $orderStatus = $order['order_status'] ?? 'Placed';
    $stmt->bind_param('ssssssdsss', $orderId, $name, $phone, $address, $city, $pincode, $total, $paymentMethod, $paymentStatus, $orderStatus);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

// Require a pending order
$pending = $_SESSION['pending_order'] ?? null;
if (!$pending) {
    header('Location: checkout.php');
    exit;
}

// Simulate payment confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'confirm') {
        $orderId = 'ORD' . date('YmdHis');
        $_SESSION['last_order'] = array_merge($pending, [
            'order_id' => $orderId,
            'payment_status' => 'Paid via ' . strtoupper($pending['payment_method']),
            'order_status' => 'Placed',
        ]);
        @save_order_db($_SESSION['last_order']);
        unset($_SESSION['pending_order']);
        unset($_SESSION['cart']);
        header('Location: checkout.php');
        exit;
    } else if ($action === 'cancel') {
        // Back to checkout with data preserved
        header('Location: checkout.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="m-0">Payment</h2>
        <a href="checkout.php" class="btn btn-outline-secondary">⬅️ Back</a>
    </div>

    <div class="alert alert-info">Only Cash on Delivery is available on checkout now.</div>
</div>
</body>
</html>


