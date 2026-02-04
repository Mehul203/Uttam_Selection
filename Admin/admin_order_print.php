<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit();
}

include_once __DIR__ . '/../db.php';

$mysqli = null;
if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }
if (!$mysqli) { die('Database connection not available.'); }

$orderId = $_GET['id'] ?? '';
if ($orderId === '') { die('Order ID missing'); }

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
    <title>Print Label - <?= htmlspecialchars($order['order_id']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .label-sheet { margin: 0; box-shadow: none; page-break-inside: avoid; }
        }
        body { background: #fff; }
        .label-sheet {
            max-width: 720px;
            margin: 16px auto;
            padding: 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .label-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e5e5e5;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .order-id {
            font-size: 18px;
            font-weight: 600;
        }
        .section-title { font-weight: 600; font-size: 14px; margin-bottom: 6px; }
        .value { font-size: 14px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
    </style>
    <script>
        function autoPrint(){
            setTimeout(function(){ window.print(); }, 300);
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body onload="autoPrint()">
    <div class="container-fluid">
        <div class="no-print d-flex justify-content-between align-items-center py-2">
            <div>
                <a class="btn btn-outline-secondary btn-sm" href="admin_order_detail.php?id=<?= urlencode($order['order_id']) ?>"><i class="bi bi-arrow-left"></i> Back</a>
            </div>
            <div>
                <button class="btn btn-primary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
            </div>
        </div>
    </div>

    <div class="label-sheet">
        <div class="label-header">
            <div>
                <div class="order-id">Order #<?= htmlspecialchars($order['order_id']) ?></div>
                <div class="small text-muted">Placed: <?= htmlspecialchars(date('d M Y, h:i A', strtotime($order['created_at']))) ?></div>
            </div>
            <div class="text-end">
                <div class="small text-muted">Status</div>
                <div class="fw-semibold"><?= htmlspecialchars($order['order_status'] ?? 'Placed') ?></div>
            </div>
        </div>

        <div class="grid">
            <div>
                <div class="section-title">Ship To</div>
                <div class="value fw-semibold"><?= htmlspecialchars($order['name']) ?></div>
                <div class="value"><?= nl2br(htmlspecialchars($order['address'])) ?></div>
                <div class="value"><?= htmlspecialchars($order['city']) ?> - <?= htmlspecialchars($order['pincode']) ?></div>
                <div class="value">Phone: <?= htmlspecialchars($order['phone']) ?></div>
            </div>
            <div>
                <div class="section-title">Order Info</div>
                <div class="value">Payment: <span class="fw-semibold"><?= htmlspecialchars($order['payment_method'] ?? '-') ?></span> (<?= htmlspecialchars($order['payment_status'] ?? 'Pending') ?>)</div>
                <div class="value">Amount: <span class="fw-semibold">₹<?= number_format((float)$order['total'], 2) ?></span></div>
                <div class="value mono">Pincode: <?= htmlspecialchars($order['pincode']) ?></div>
                <div class="value mono">Phone: <?= htmlspecialchars($order['phone']) ?></div>
            </div>
        </div>

        <div class="mt-3 d-flex align-items-center justify-content-center">
            <div class="small text-muted">Uttam Selection</div>
        </div>
    </div>
</body>
</html>


