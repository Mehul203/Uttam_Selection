<?php
session_start();
include_once __DIR__ . '/db.php';

// Expect user context from session (phone preferred; fallback name)
$profile = $_SESSION['user'] ?? ($_SESSION['customer'] ?? []);
$userPhone = trim($profile['phone'] ?? ($profile['mobile'] ?? ''));
$userName = trim($profile['name'] ?? ($profile['fullname'] ?? ($profile['full_name'] ?? '')));

// Fallback to last placed order identifiers if profile lacks phone/name
if ($userPhone === '' || $userName === '') {
    $last = $_SESSION['last_order'] ?? [];
    if ($userPhone === '') { $userPhone = trim($last['phone'] ?? ''); }
    if ($userName === '') { $userName = trim($last['name'] ?? ''); }
}

// If still missing, try cookies to persist identity across logouts
if ($userPhone === '' || $userName === '') {
    if ($userPhone === '' && isset($_COOKIE['user_phone'])) { $userPhone = trim($_COOKIE['user_phone']); }
    if ($userName === '' && isset($_COOKIE['user_name'])) { $userName = trim($_COOKIE['user_name']); }
}

// If we have user identity now, refresh cookies for 30 days
if ($userPhone !== '' || $userName !== '') {
    $cookieExpire = time() + (30 * 24 * 60 * 60);
    if ($userPhone !== '') { setcookie('user_phone', $userPhone, $cookieExpire, '/'); }
    if ($userName !== '') { setcookie('user_name', $userName, $cookieExpire, '/'); }
}

// Use existing DB connection
$mysqli = null;
if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }

if (!$mysqli) {
    die('Database connection not available.');
}

// Ensure return columns exist before any SELECTs reference them
$needReturnStatus = true;
$needReturnReason = true;
if ($result = $mysqli->query("SHOW COLUMNS FROM `order_name` LIKE 'return_status'")) {
    if ($result->num_rows > 0) { $needReturnStatus = false; }
    $result->close();
}
if ($result = $mysqli->query("SHOW COLUMNS FROM `order_name` LIKE 'return_reason'")) {
    if ($result->num_rows > 0) { $needReturnReason = false; }
    $result->close();
}
if ($needReturnStatus) { $mysqli->query("ALTER TABLE `order_name` ADD COLUMN `return_status` VARCHAR(50) NULL AFTER `order_status`"); }
if ($needReturnReason) { $mysqli->query("ALTER TABLE `order_name` ADD COLUMN `return_reason` VARCHAR(255) NULL AFTER `return_status`"); }

// Handle cancel request (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $orderId = $_POST['cancel_order'];
    $reason = trim($_POST['cancel_reason'] ?? '');
    if ($reason === '') { $reason = 'No reason provided'; }
    // Ensure column exists (optional safe-guard)
    $mysqli->query("ALTER TABLE `order_name` ADD COLUMN IF NOT EXISTS `cancel_reason` VARCHAR(255) NULL AFTER `payment_status`");
    // Only allow cancel if order belongs to user (by phone/name) and not already delivered/cancelled
    $stmt = $mysqli->prepare("UPDATE `order_name` SET `payment_status`='Cancelled', `cancel_reason`=? WHERE `order_id`=? AND (`phone`=? OR `name`=?) AND `payment_status` NOT IN ('Cancelled','Delivered')");
    if ($stmt) {
        $stmt->bind_param('ssss', $reason, $orderId, $userPhone, $userName);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: my_orders.php');
    exit;
}

// Handle return request (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return_order'])) {
    $orderId = $_POST['return_order'];
    $reason = trim($_POST['return_reason'] ?? '');
    if ($reason === '') { $reason = 'No reason provided'; }
    // Ensure columns exist (optional safe-guard)
    $mysqli->query("ALTER TABLE `order_name` ADD COLUMN IF NOT EXISTS `return_status` VARCHAR(50) NULL AFTER `order_status`");
    $mysqli->query("ALTER TABLE `order_name` ADD COLUMN IF NOT EXISTS `return_reason` VARCHAR(255) NULL AFTER `return_status`");
    // Allow return only if order belongs to user and is delivered and not already returned/cancelled
    $stmt = $mysqli->prepare("UPDATE `order_name` SET `return_status`='Requested', `return_reason`=? WHERE `order_id`=? AND (`phone`=? OR `name`=?) AND `payment_status` NOT IN ('Cancelled') AND LOWER(`order_status`)='delivered' AND (return_status IS NULL OR return_status='')");
    if ($stmt) {
        $stmt->bind_param('ssss', $reason, $orderId, $userPhone, $userName);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: my_orders.php');
    exit;
}

// Fetch orders for user (prefer phone, but also match by name if both present)
if ($userPhone !== '' && $userName !== '') {
    $stmt = $mysqli->prepare("SELECT order_id, total, payment_method, payment_status, order_status, return_status, return_reason, created_at, address, city, pincode FROM `order_name` WHERE phone=? OR name=? ORDER BY id DESC");
    $stmt->bind_param('ss', $userPhone, $userName);
} elseif ($userPhone !== '') {
    $stmt = $mysqli->prepare("SELECT order_id, total, payment_method, payment_status, order_status, return_status, return_reason, created_at, address, city, pincode FROM `order_name` WHERE phone=? ORDER BY id DESC");
    $stmt->bind_param('s', $userPhone);
} else {
    $stmt = $mysqli->prepare("SELECT order_id, total, payment_method, payment_status, order_status, return_status, return_reason, created_at, address, city, pincode FROM `order_name` WHERE name=? ORDER BY id DESC");
    $stmt->bind_param('s', $userName);
}
$orders = [];
if ($stmt && $stmt->execute()) {
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) { $orders[] = $row; }
    $stmt->close();
}

function status_step($status, $orderStatus) {
    $status = strtolower($status);
    $os = strtolower($orderStatus);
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
    <title>My Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .stepper { display: grid; grid-template-columns: repeat(4, 1fr); gap: .5rem; }
        .step { position: relative; text-align: center; font-size: .85rem; }
        .step .dot { width: 22px; height: 22px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; position: relative; z-index: 2; }
        .step.done .dot { background: #198754; color: #fff; }
        .step.pending .dot { background: #e9ecef; color: #6c757d; }
        .step.cancelled .dot { background: #dc3545; color: #fff; }
        .step .label { margin-top: .25rem; display: block; color: #6c757d; }
        .badge-status { text-transform: capitalize; }
        /* connector lines */
        .step::before { content: ""; position: absolute; top: 9px; left: -50%; width: calc(100% - 22px); height: 4px; background: #e9ecef; z-index: 0; }
        .step::after { content: ""; position: absolute; top: 9px; left: -50%; height: 4px; background: #198754; z-index: 1; width: 0; transition: width .3s ease; }
        .step:first-child::before, .step:first-child::after { display: none; }
        .step.done::after { width: calc(100% - 22px); }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="m-0">My Orders</h2>
        <a href="index.php" class="btn btn-outline-secondary">⬅️ Home</a>
    </div>

    <?php if ($userPhone === '' && $userName === ''): ?>
        <div class="alert alert-warning">We couldn't identify your account. Please sign in so we can fetch your orders.</div>
    <?php elseif (empty($orders)): ?>
        <div class="alert alert-info">No orders found for your account.</div>
    <?php else: ?>
        <div class="vstack gap-3">
            <?php foreach ($orders as $order): ?>
                <?php $step = status_step($order['payment_status'], $order['order_status'] ?? 'Placed'); ?>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                            <div>
                                <div class="fw-semibold">Order ID: <?= htmlspecialchars($order['order_id']) ?></div>
                                <div class="text-muted small">Placed: <?= htmlspecialchars(date('d M Y, h:i A', strtotime($order['created_at']))) ?></div>
                            </div>
                            <div class="text-end">
                                <div class="h5 m-0">₹<?= number_format($order['total'], 2) ?></div>
                                <span class="badge bg-secondary badge-status"><?= htmlspecialchars($order['order_status'] ?? 'Placed') ?></span>
                                <?php if (!empty($order['return_status'])): ?>
                                    <span class="badge bg-warning text-dark">Return <?= htmlspecialchars($order['return_status']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (strtolower($order['payment_status']) !== 'cancelled'): ?>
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
                        <?php else: ?>
                        <div class="alert alert-warning py-2">This order was cancelled.</div>
                        <?php endif; ?>

                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <div class="text-muted small">
                                    Delivery Address: <?= htmlspecialchars($order['address']) ?>, <?= htmlspecialchars($order['city']) ?> - <?= htmlspecialchars($order['pincode']) ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <?php if (!in_array(strtolower($order['payment_status']), ['delivered','cancelled'])): ?>
                                        <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#cancelModal" data-order="<?= htmlspecialchars($order['order_id']) ?>">Cancel Order</button>
                                    <?php endif; ?>
                                    <?php if (strtolower($order['order_status']) === 'delivered' && empty($order['return_status'])): ?>
                                        <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#returnModal" data-order="<?= htmlspecialchars($order['order_id']) ?>">Return Order</button>
                                    <?php endif; ?>
                                    <a class="btn btn-outline-secondary btn-sm" href="order_details.php?id=<?= urlencode($order['order_id']) ?>">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
<div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Cancel Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="cancel_order" id="cancelOrderId" value="">
          <div class="mb-3">
            <label class="form-label">Reason for cancellation</label>
            <select name="cancel_reason" class="form-select" required>
              <option value="">Select a reason</option>
              <option value="Ordered by mistake">Ordered by mistake</option>
              <option value="Found a better price">Found a better price</option>
              <option value="Delivery taking too long">Delivery taking too long</option>
              <option value="Change of mind">Change of mind</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-danger">Confirm Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="returnModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Return Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="return_order" id="returnOrderId" value="">
          <div class="mb-3">
            <label class="form-label">Reason for return</label>
            <select name="return_reason" class="form-select" required>
              <option value="">Select a reason</option>
              <option value="Wrong/Defective item received">Wrong/Defective item received</option>
              <option value="Size/fit issue">Size/fit issue</option>
              <option value="Item not as described">Item not as described</option>
              <option value="Quality not as expected">Quality not as expected</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-warning">Submit Return</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var modal = document.getElementById('cancelModal');
  modal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var orderId = button.getAttribute('data-order');
    document.getElementById('cancelOrderId').value = orderId;
  });
  var rmodal = document.getElementById('returnModal');
  if (rmodal) {
    rmodal.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;
      var orderId = button.getAttribute('data-order');
      document.getElementById('returnOrderId').value = orderId;
    });
  }
});
</script>


