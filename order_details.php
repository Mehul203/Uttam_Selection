<?php
session_start();
include_once __DIR__ . '/db.php';

// Resolve user identity (for ownership check)
$profile = $_SESSION['user'] ?? ($_SESSION['customer'] ?? []);
$userPhone = trim($profile['phone'] ?? ($profile['mobile'] ?? ''));
$userName = trim($profile['name'] ?? ($profile['fullname'] ?? ($profile['full_name'] ?? '')));

// Use existing DB connection
$mysqli = null;
if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }
if (!$mysqli) { die('Database connection not available.'); }

// Get order id
$orderId = isset($_GET['id']) ? trim($_GET['id']) : '';
if ($orderId === '') { die('Order ID is required.'); }

// Fetch order with ownership check (prefer phone/name if available)
$order = null;
if ($userPhone !== '' || $userName !== '') {
    $stmt = $mysqli->prepare("SELECT order_id, name, phone, address, city, pincode, total, payment_method, payment_status, order_status, created_at FROM `order_name` WHERE order_id=? AND (phone=? OR name=?) LIMIT 1");
    $ph = $userPhone !== '' ? $userPhone : '0';
    $nm = $userName !== '' ? $userName : '0';
    if ($stmt) {
        $stmt->bind_param('sss', $orderId, $ph, $nm);
        $stmt->execute();
        $res = $stmt->get_result();
        $order = $res->fetch_assoc();
        $stmt->close();
    }
}
if (!$order) {
    // Fallback without ownership (e.g., missing session). At least show order by id.
    $stmt = $mysqli->prepare("SELECT order_id, name, phone, address, city, pincode, total, payment_method, payment_status, order_status, created_at FROM `order_name` WHERE order_id=? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('s', $orderId);
        $stmt->execute();
        $res = $stmt->get_result();
        $order = $res->fetch_assoc();
        $stmt->close();
    }
}

function status_step_val($orderStatus) {
    $os = strtolower((string)$orderStatus);
    if ($os === 'cancelled') return 0;
    if ($os === 'placed') return 1;
    if ($os === 'packed') return 2;
    if ($os === 'shipped') return 3;
    if ($os === 'delivered' || $os === 'completed') return 4;
    return 1;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .stepper { display: grid; grid-template-columns: repeat(4, 1fr); gap: .5rem; }
        .step { position: relative; text-align: center; font-size: .9rem; }
        .step .dot { width: 26px; height: 26px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; }
        .step.done .dot { background: #198754; color: #fff; }
        .step.pending .dot { background: #e9ecef; color: #6c757d; }
        .step.cancelled .dot { background: #dc3545; color: #fff; }
        .step .label { margin-top: .25rem; display: block; color: #6c757d; }
        .step::before { content: ""; position: absolute; top: 11px; left: -50%; width: calc(100% - 26px); height: 4px; background: #e9ecef; z-index: 0; }
        .step::after { content: ""; position: absolute; top: 11px; left: -50%; height: 4px; background: #198754; z-index: 1; width: 0; transition: width .3s ease; }
        .step:first-child::before, .step:first-child::after { display: none; }
        .step.done::after { width: calc(100% - 26px); }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="m-0">Order Details</h2>
        <div class="d-flex gap-2">
            <a href="my_orders.php" class="btn btn-outline-secondary">⬅️ My Orders</a>
            <a href="index.php" class="btn btn-outline-secondary">Home</a>
        </div>
    </div>

    <?php if (!$order): ?>
        <div class="alert alert-danger">Order not found.</div>
    <?php else: ?>
        <?php $step = status_step_val($order['order_status'] ?? 'Placed'); ?>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <h5 class="mb-3">Order ID: <?= htmlspecialchars($order['order_id']) ?></h5>
                        <div class="text-muted small mb-2">Placed: <?= htmlspecialchars(date('d M Y, h:i A', strtotime($order['created_at']))) ?></div>
                        <div class="mb-2"><span class="badge bg-secondary" style="text-transform: capitalize;"><?= htmlspecialchars($order['order_status'] ?? 'Placed') ?></span></div>
                        <div class="stepper my-3">
                            <div class="step <?= $step>=1 ? 'done' : 'pending' ?>">
                                <div class="dot"><i class="bi bi-bag"></i></div>
                                <span class="label">Placed</span>
                            </div>
                            <div class="step <?= $step>=2 ? 'done' : 'pending' ?>">
                                <div class="dot"><i class="bi bi-box-seam"></i></div>
                                <span class="label">Packed</span>
                            </div>
                            <div class="step <?= $step>=3 ? 'done' : 'pending' ?>">
                                <div class="dot"><i class="bi bi-truck"></i></div>
                                <span class="label">Shipped</span>
                            </div>
                            <div class="step <?= $step>=4 ? 'done' : 'pending' ?>">
                                <div class="dot"><i class="bi bi-house-check"></i></div>
                                <span class="label">Delivered</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3 bg-light">
                            <div class="fw-semibold mb-2">Summary</div>
                            <div class="d-flex justify-content-between small"><span>Payment</span><span><?= htmlspecialchars($order['payment_method']) ?></span></div>
                            <div class="d-flex justify-content-between small"><span>Status</span><span><?= htmlspecialchars($order['payment_status']) ?></span></div>
                            <div class="d-flex justify-content-between"><span class="fw-semibold">Total</span><span class="fw-semibold">₹<?= number_format($order['total'], 2) ?></span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Delivery Address</h5>
                <div><?= htmlspecialchars($order['name']) ?></div>
                <div><?= htmlspecialchars($order['address']) ?>, <?= htmlspecialchars($order['city']) ?> - <?= htmlspecialchars($order['pincode']) ?></div>
                <div class="text-muted small">Phone: <?= htmlspecialchars($order['phone']) ?></div>
            </div>
        </div>

        <div class="alert alert-info mt-3 mb-0">Order item details are currently unavailable.</div>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


