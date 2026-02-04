<?php
session_start();
// Reuse root db connection
include_once __DIR__ . '/../db.php';

// Resolve mysqli connection from common globals
$mysqli = null;
if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }
if (!$mysqli) { die('Database connection not available.'); }

// Ensure return columns exist before referencing
$cols = [];
if ($result = $mysqli->query("SHOW COLUMNS FROM `order_name`")) {
    while ($row = $result->fetch_assoc()) { $cols[strtolower($row['Field'])] = true; }
    $result->close();
}
if (!isset($cols['return_status'])) { $mysqli->query("ALTER TABLE `order_name` ADD COLUMN `return_status` VARCHAR(50) NULL AFTER `order_status`"); }
if (!isset($cols['return_reason'])) { $mysqli->query("ALTER TABLE `order_name` ADD COLUMN `return_reason` VARCHAR(255) NULL AFTER `return_status`"); }
if (!isset($cols['return_admin_note'])) { $mysqli->query("ALTER TABLE `order_name` ADD COLUMN `return_admin_note` VARCHAR(255) NULL AFTER `return_reason`"); }

// Handle admin action to update return status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_return'])) {
    $orderId = trim($_POST['order_id'] ?? '');
    $newStatus = trim($_POST['new_status'] ?? '');
    $adminNote = trim($_POST['admin_note'] ?? '');
    if ($orderId !== '' && in_array($newStatus, ['Approved','Rejected','Requested'], true)) {
        $stmt = $mysqli->prepare("UPDATE `order_name` SET return_status=?, return_admin_note=? WHERE order_id=?");
        if ($stmt) {
            $stmt->bind_param('sss', $newStatus, $adminNote, $orderId);
            $stmt->execute();
            $stmt->close();
        }
    }
    header('Location: return_orders.php');
    exit;
}

// Filters
$filterStatus = isset($_GET['status']) ? trim($_GET['status']) : '';

$where = [];
$params = [];
$types = '';

// Show rows with any return signal: explicit return_status/reason or legacy order/payment values
$where[] = "((return_status IS NOT NULL AND return_status <> '') OR (return_reason IS NOT NULL AND return_reason <> '') OR LOWER(order_status) IN ('returned','return requested','return approved','return rejected') OR LOWER(payment_status) IN ('returned','refunded'))";

if ($filterStatus !== '') {
    $where[] = "return_status = ?";
    $types .= 's';
    $params[] = $filterStatus;
}
$dateFrom = '';
$dateTo = '';

$sql = "SELECT id, order_id, name, phone, total, order_status, payment_status, return_status, return_reason, return_admin_note, created_at FROM `order_name`";
if (!empty($where)) { $sql .= ' WHERE ' . implode(' AND ', $where); }
$sql .= ' ORDER BY id DESC';

$orders = [];
$stmt = $mysqli->prepare($sql);
if ($stmt) {
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) { $orders[] = $row; }
    }
    $stmt->close();
}
// If filtering by status, we will compute a derived status and filter in PHP
function derive_return_status($row) {
    $rs = trim($row['return_status'] ?? '');
    if ($rs !== '') { return $rs; }
    $os = strtolower(trim($row['order_status'] ?? ''));
    $ps = strtolower(trim($row['payment_status'] ?? ''));
    if ($os === 'return requested') return 'Requested';
    if ($os === 'return approved') return 'Approved';
    if ($os === 'return rejected') return 'Rejected';
    if ($os === 'returned') return 'Approved';
    if ($ps === 'returned' || $ps === 'refunded') return 'Approved';
    return 'Requested';
}

if ($filterStatus !== '') {
    $orders = array_values(array_filter($orders, function($r) use ($filterStatus) {
        return derive_return_status($r) === $filterStatus;
    }));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Return Orders - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h3 class="m-0">Return Orders</h3>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-secondary btn-sm">Dashboard</a>
            <a href="orders.php" class="btn btn-outline-secondary btn-sm">All Orders</a>
        </div>
    </div>

    <form class="row g-2 align-items-end mb-3" method="get">
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <div class="d-flex gap-2">
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="Requested" <?= $filterStatus==='Requested'?'selected':'' ?>>Requested</option>
                    <option value="Approved" <?= $filterStatus==='Approved'?'selected':'' ?>>Approved</option>
                    <option value="Rejected" <?= $filterStatus==='Rejected'?'selected':'' ?>>Rejected</option>
                </select>
                <button class="btn btn-primary" type="submit">Apply</button>
                <a class="btn btn-outline-secondary" href="return_orders.php">Reset</a>
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Placed</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Total</th>
                            <th>Order Status</th>
                            <th>Return Status</th>
                            <th>Reason</th>
                            <th>Admin Note</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No return orders found.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($orders as $o): ?>
                        <tr>
                            <td class="text-nowrap small"><?= htmlspecialchars(date('d M Y, h:i A', strtotime($o['created_at']))) ?></td>
                            <td><a href="order_details.php?id=<?= urlencode($o['order_id']) ?>" class="text-decoration-none"><?= htmlspecialchars($o['order_id']) ?></a></td>
                            <td><?= htmlspecialchars($o['name']) ?></td>
                            <td><?= htmlspecialchars($o['phone']) ?></td>
                            <td>₹<?= number_format((float)$o['total'], 2) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($o['order_status']) ?></span></td>
                            <td>
                                <?php $dstatus = derive_return_status($o); $rs = strtolower($dstatus); ?>
                                <?php if ($rs==='approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php elseif ($rs==='rejected'): ?>
                                    <span class="badge bg-danger">Rejected</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Requested</span>
                                <?php endif; ?>
                            </td>
                            <td class="small" style="max-width: 240px;"><?= htmlspecialchars($o['return_reason'] ?? '') ?></td>
                            <td class="small" style="max-width: 240px;"><?= htmlspecialchars($o['return_admin_note'] ?? '') ?></td>
                            <td>
                                <form method="post" class="d-flex gap-2 justify-content-end">
                                    <input type="hidden" name="update_return" value="1">
                                    <input type="hidden" name="order_id" value="<?= htmlspecialchars($o['order_id']) ?>">
                                    <select name="new_status" class="form-select form-select-sm" style="width: 130px;">
                                        <?php $current = derive_return_status($o); ?>
                                        <option value="Requested" <?= $current==='Requested'?'selected':'' ?>>Requested</option>
                                        <option value="Approved" <?= $current==='Approved'?'selected':'' ?>>Approve</option>
                                        <option value="Rejected" <?= $current==='Rejected'?'selected':'' ?>>Reject</option>
                                    </select>
                                    <input type="text" name="admin_note" class="form-control form-control-sm" placeholder="Admin note" value="<?= htmlspecialchars($o['return_admin_note'] ?? '') ?>" style="width: 180px;">
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


