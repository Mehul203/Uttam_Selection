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

$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
if (!$isAdmin) {
    // For now, allow viewing
    // die('Access denied');
}

$mysqli = null;
if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }
if (!$mysqli) { die('Database connection not available.'); }

$orderId = $_GET['id'] ?? '';
if ($orderId === '') { die('Order ID missing'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_status'])) {
    $newStatus = $_POST['order_status'];
    $allowed = ['Placed','Packed','Shipped','Delivered','Completed','Cancelled'];
    if (!in_array($newStatus, $allowed)) { $newStatus = 'Placed'; }
    $stmt = $mysqli->prepare("UPDATE `order_name` SET `order_status`=? WHERE `order_id`=?");
    if ($stmt) {
        $stmt->bind_param('ss', $newStatus, $orderId);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: admin_order_detail.php?id=' . urlencode($orderId) . '&updated=1');
    exit;
}

$stmt = $mysqli->prepare("SELECT order_id, name, phone, address, city, pincode, total, payment_method, payment_status, order_status, created_at FROM `order_name` WHERE order_id=?");
$stmt->bind_param('s', $orderId);
$stmt->execute();
$res = $stmt->get_result();
$order = $res->fetch_assoc();
$stmt->close();

if (!$order) { die('Order not found'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Order Detail</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <h2 class="m-0">Order: <?= htmlspecialchars($order['order_id']) ?></h2>
            <?php
                $status = $order['order_status'] ?? 'Placed';
                $badge = 'secondary';
                if ($status === 'Packed') { $badge = 'info'; }
                elseif ($status === 'Shipped') { $badge = 'primary'; }
                elseif ($status === 'Delivered' || $status === 'Completed') { $badge = 'success'; }
                elseif ($status === 'Cancelled') { $badge = 'danger'; }
            ?>
            <span class="badge text-bg-<?= $badge ?>"><?= htmlspecialchars($status) ?></span>
        </div>
        <div class="d-flex gap-2">
            <a href="admin_orders.php" class="btn btn-outline-secondary">Back</a>
            <a href="admin_order_print.php?id=<?= urlencode($order['order_id']) ?>" target="_blank" class="btn btn-primary">
                Print Label
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-7">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title mb-3">Customer</h5>
                    <div><strong>Name:</strong> <?= htmlspecialchars($order['name']) ?></div>
                    <div><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></div>
                    <div><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?>, <?= htmlspecialchars($order['city']) ?> - <?= htmlspecialchars($order['pincode']) ?></div>
                </div>
            </div>
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Order Info</h5>
                    <div><strong>Total:</strong> ₹<?= number_format($order['total'], 2) ?></div>
                    <div class="d-flex align-items-center gap-2">
                        <strong>Payment:</strong>
                        <?php
                            $pay = $order['payment_status'] ?? 'Pending';
                            $payBadge = 'secondary';
                            if (strtolower($pay) === 'paid') { $payBadge = 'success'; }
                            elseif (strtolower($pay) === 'failed') { $payBadge = 'danger'; }
                            elseif (strtolower($pay) === 'pending') { $payBadge = 'warning'; }
                        ?>
                        <span class="badge text-bg-<?= $payBadge ?>"><?= htmlspecialchars($pay) ?></span>
                    </div>
                    <div><strong>Placed:</strong> <?= htmlspecialchars(date('d M Y, h:i A', strtotime($order['created_at']))) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Update Order Status</h5>
                    <form id="statusForm" method="post" class="d-flex gap-2 align-items-stretch">
                        <?php $choices = ['Placed','Packed','Shipped','Delivered','Completed','Cancelled']; ?>
                        <select id="orderStatus" name="order_status" class="form-select" required>
                            <?php foreach ($choices as $c): ?>
                            <option value="<?= $c ?>" <?= ($order['order_status'] ?? 'Placed')===$c ? 'selected':'' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="button" id="saveBtn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal">
                            <span class="btn-text">Save</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['updated']) && $_GET['updated'] == '1'): ?>
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
        <div id="updateToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    Order status updated successfully.
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Confirm Status Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to change order status to
                    <strong id="selectedStatusText"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirmSubmit" class="btn btn-primary">Yes, Update</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    const statusSelect = document.getElementById('orderStatus');
    const selectedText = document.getElementById('selectedStatusText');
    const confirmBtn = document.getElementById('confirmSubmit');
    const saveBtn = document.getElementById('saveBtn');
    const form = document.getElementById('statusForm');
    const spinner = saveBtn ? saveBtn.querySelector('.spinner-border') : null;
    const btnText = saveBtn ? saveBtn.querySelector('.btn-text') : null;

    function updateSelectedText(){ if (selectedText && statusSelect) { selectedText.textContent = statusSelect.value; } }
    if (statusSelect) { statusSelect.addEventListener('change', updateSelectedText); updateSelectedText(); }

    if (confirmBtn && form) {
        confirmBtn.addEventListener('click', function(){
            if (spinner && btnText) { spinner.classList.remove('d-none'); btnText.classList.add('d-none'); }
            confirmBtn.setAttribute('disabled', 'disabled');
            saveBtn.setAttribute('disabled', 'disabled');
            form.submit();
        });
    }

    const toastEl = document.getElementById('updateToast');
    if (toastEl) { new bootstrap.Toast(toastEl, {delay: 2500}).show(); }
})();
</script>
</body>
</html>


