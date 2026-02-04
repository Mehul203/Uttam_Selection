<?php
session_start();

// Agar login nahi hai to login page bheje
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php"); 
    exit();
}
?>


<?php
include_once __DIR__ . '/../db.php';

// Check admin auth (placeholder). Replace with real admin check.
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
if (!$isAdmin) {
    // For now, allow access to view. To restrict, uncomment below
    // die('Access denied');
}

$mysqli = null;
if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }
if (!$mysqli) { die('Database connection not available.'); }

// Ensure return-related columns exist
$cols = [];
if ($resultCols = $mysqli->query("SHOW COLUMNS FROM `order_name`")) {
    while ($row = $resultCols->fetch_assoc()) { $cols[strtolower($row['Field'])] = true; }
    $resultCols->close();
}
if (!isset($cols['return_status'])) { $mysqli->query("ALTER TABLE `order_name` ADD COLUMN `return_status` VARCHAR(50) NULL AFTER `order_status`"); }
if (!isset($cols['return_reason'])) { $mysqli->query("ALTER TABLE `order_name` ADD COLUMN `return_reason` VARCHAR(255) NULL AFTER `return_status`"); }
if (!isset($cols['cancel_reason'])) { $mysqli->query("ALTER TABLE `order_name` ADD COLUMN `cancel_reason` VARCHAR(255) NULL AFTER `payment_status`"); }

// Handle delete order (admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order'])) {
    $orderId = trim($_POST['delete_order']);
    if ($orderId !== '') {
        $stmt = $mysqli->prepare("DELETE FROM `order_name` WHERE order_id=?");
        if ($stmt) {
            $stmt->bind_param('s', $orderId);
            $stmt->execute();
            $stmt->close();
            $_SESSION['flash'] = ['type' => 'success', 'text' => 'User order deleted successfully.'];
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'text' => 'Failed to delete order.'];
        }
    }
    header('Location: admin_orders.php');
    exit();
}

// Handle admin-triggered return request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return_order'])) {
    $orderId = trim($_POST['return_order']);
    $reason = trim($_POST['return_reason'] ?? '');
    if ($reason === '') { $reason = 'No reason provided'; }
    $stmt = $mysqli->prepare("UPDATE `order_name` SET return_status='Requested', return_reason=? WHERE order_id=? AND (return_status IS NULL OR return_status='')");
    if ($stmt) {
        $stmt->bind_param('ss', $reason, $orderId);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: admin_orders.php');
    exit();
}

// Fetch all orders
$result = $mysqli->query("SELECT id, order_id, name, phone, total, order_status, payment_status, cancel_reason, return_status, return_reason, created_at FROM `order_name` ORDER BY id DESC");
$orders = [];
if ($result) {
    while ($row = $result->fetch_assoc()) { $orders[] = $row; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
.center-flex {
    display: flex;
    justify-content: center; /* horizontal center */
    align-items: center;     /* vertical center */
}

    </style>
</head>
<body class="bg-light">
<div class="container py-5">
   <div class="mb-4 center-flex">
    <h2 class="m-0">Orders</h2>
</div>


    <?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= htmlspecialchars($f['type']) ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($f['text']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>


    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped m-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Total</th>
                        <th>Order Status</th>
                        <th>Return Status</th>
                        <th>Return Reason</th>
                        <th>Cancel Reason</th>
                        <th>Placed</th>
                        <th>View</th>
                        <th>Delete</th>
                        <th>Return</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= (int)$o['id'] ?></td>
                        <td><?= htmlspecialchars($o['order_id']) ?></td>
                        <td><?= htmlspecialchars($o['name']) ?></td>
                        <td><?= htmlspecialchars($o['phone']) ?></td>
                        <td>₹<?= number_format($o['total'], 2) ?></td>
                        <td>
                            <?php $os = strtolower(trim($o['order_status'] ?? '')); $ps = strtolower(trim($o['payment_status'] ?? '')); ?>
                            <?php if ($os === 'delivered'): ?>
                                <span class="badge bg-success">Delivered</span>
                            <?php elseif ($os === 'shipped'): ?>
                                <span class="badge bg-primary">Shipped</span>
                            <?php elseif ($os === 'packed'): ?>
                                <span class="badge bg-info text-dark">Packed</span>
                            <?php elseif ($os === 'placed' || $os === ''): ?>
                                <span class="badge bg-secondary">Placed</span>
                            <?php elseif ($os === 'cancelled' || $os === 'canceled' || $ps === 'cancelled' || $ps === 'canceled'): ?>
                                <span class="badge bg-danger" title="<?= htmlspecialchars($o['cancel_reason'] ?? '') ?>">Cancelled</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= htmlspecialchars($o['order_status']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php $rs = strtolower(trim($o['return_status'] ?? '')); $rreason = trim($o['return_reason'] ?? ''); ?>
                            <?php if ($rs === 'approved'): ?>
                                <span class="badge bg-success" title="<?= htmlspecialchars($rreason) ?>">Approved</span>
                            <?php elseif ($rs === 'requested'): ?>
                                <span class="badge bg-warning text-dark" title="<?= htmlspecialchars($rreason) ?>">Requested</span>
                            <?php elseif ($rs === 'rejected'): ?>
                                <span class="badge bg-danger" title="<?= htmlspecialchars($rreason) ?>">Rejected</span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="small" style="max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?= htmlspecialchars($o['return_reason'] ?? '') ?>
                        </td>
                        <td class="small" style="max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?= htmlspecialchars($o['cancel_reason'] ?? '') ?>
                        </td>
                        <td><?= htmlspecialchars(date('d M Y, h:i A', strtotime($o['created_at']))) ?></td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="admin_order_detail.php?id=<?= urlencode($o['order_id']) ?>">Open</a>
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-order="<?= htmlspecialchars($o['order_id']) ?>">Delete</button>
                        </td>
                        <td>
                            <?php if (strtolower($o['order_status'] ?? '') === 'delivered' && empty($o['return_status'])): ?>
                                <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#returnModal" data-order="<?= htmlspecialchars($o['order_id']) ?>">Return</button>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title">Delete Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="delete_order" id="deleteOrderId" value="">
          <p class="mb-0">Are you sure you want to delete this order? This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Delete</button>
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
  var rmodal = document.getElementById('returnModal');
  if (rmodal) {
    rmodal.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;
      var orderId = button.getAttribute('data-order');
      document.getElementById('returnOrderId').value = orderId;
    });
  }
  var dmodal = document.getElementById('deleteModal');
  if (dmodal) {
    dmodal.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;
      var orderId = button.getAttribute('data-order');
      document.getElementById('deleteOrderId').value = orderId;
    });
  }
});
</script>
</body>
</html>


