<?php
session_start();
include_once __DIR__ . '/db.php';

// Uses existing DB connection from included db.php (expects $conn or $con)
function save_order_db($order) {
    $mysqli = null;
    if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
    if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }
    if (!$mysqli) { return false; }

    // Ensure order_status column exists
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

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += ($item['price'] * $item['quantity']);
}

$profile = $_SESSION['user'] ?? ($_SESSION['customer'] ?? []);
$profileName = trim($profile['name'] ?? ($profile['fullname'] ?? ($profile['full_name'] ?? '')));
$profilePhone = trim($profile['phone'] ?? ($profile['mobile'] ?? ''));
$profileAddress = trim($profile['address'] ?? '');
$profileCity = trim($profile['city'] ?? '');
$profilePincode = trim($profile['pincode'] ?? ($profile['postal_code'] ?? ''));

// If header shows username from session, prefer that for name
$sessionUsername = trim($_SESSION['username'] ?? '');
if ($profileName === '' && $sessionUsername !== '') { $profileName = $sessionUsername; }

// Attempt to auto-fill from database for the logged-in user if session lacks values
try {
    $mysqli = null;
    if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
    if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }
    if ($mysqli) {
        // First, prefer strict fetch from `users` table by session id
        if (!empty($_SESSION['user_id'])) {
            $stmt = @$mysqli->prepare("SELECT username, phone, address, pincode FROM `users` WHERE id = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('i', $_SESSION['user_id']);
                if (@$stmt->execute()) {
                    $res = @$stmt->get_result();
                    if ($res && ($urow = $res->fetch_assoc())) {
                        if ($profileName === '' && !empty($urow['username'])) { $profileName = trim($urow['username']); }
                        if ($profilePhone === '' && !empty($urow['phone'])) { $profilePhone = trim($urow['phone']); }
                        if ($profileAddress === '' && !empty($urow['address'])) { $profileAddress = trim($urow['address']); }
                        if ($profilePincode === '' && !empty($urow['pincode'])) { $profilePincode = trim($urow['pincode']); }
                    }
                }
                $stmt->close();
            }
        }
        // Prefer explicit fetch from `user` table by session id/email
        $explicitRow = null;
        $explicitCols = "fullname, full_name, name, username, user_name, first_name, last_name, phone, mobile, contact, address, addr, city, pincode, postal_code, zip";
        // Find a user id from common session locations
        $uid = null;
        foreach (['user_id','id','uid'] as $k) {
            if ($uid === null && isset($_SESSION[$k]) && $_SESSION[$k] !== '') { $uid = $_SESSION[$k]; }
            if ($uid === null && isset($profile[$k]) && $profile[$k] !== '') { $uid = $profile[$k]; }
        }
        if ($uid === null && isset($_SESSION['user']) && is_array($_SESSION['user'])) {
            foreach (['id','user_id','uid'] as $k) { if ($uid === null && !empty($_SESSION['user'][$k])) { $uid = $_SESSION['user'][$k]; } }
        }
        if ($uid !== null) {
            $stmt = @$mysqli->prepare("SELECT $explicitCols FROM `user` WHERE id = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('s', $uid);
                if (@$stmt->execute()) {
                    $res = @$stmt->get_result();
                    if ($res) { $explicitRow = $res->fetch_assoc(); }
                }
                $stmt->close();
            }
        }
        if (!$explicitRow && !empty($_SESSION['user']['email'])) {
            $em = $_SESSION['user']['email'];
            $stmt = @$mysqli->prepare("SELECT $explicitCols FROM `user` WHERE email = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('s', $em);
                if (@$stmt->execute()) {
                    $res = @$stmt->get_result();
                    if ($res) { $explicitRow = $res->fetch_assoc(); }
                }
                $stmt->close();
            }
        }
        if ($explicitRow) {
            $dbName = '';
            foreach (['fullname','full_name','name','username','user_name'] as $nk) {
                if (!empty($explicitRow[$nk])) { $dbName = trim($explicitRow[$nk]); break; }
            }
            if ($dbName === '') {
                $first = trim((string)($explicitRow['first_name'] ?? ''));
                $last = trim((string)($explicitRow['last_name'] ?? ''));
                $dbName = trim(($first . ' ' . $last));
            }
            if ($profileName === '' && $dbName !== '') { $profileName = $dbName; }
            if ($profilePhone === '' && !empty($explicitRow['phone'])) { $profilePhone = trim($explicitRow['phone']); }
            if ($profilePhone === '' && !empty($explicitRow['mobile'])) { $profilePhone = trim($explicitRow['mobile']); }
            if ($profilePhone === '' && !empty($explicitRow['contact'])) { $profilePhone = trim($explicitRow['contact']); }
            if ($profileAddress === '' && !empty($explicitRow['address'])) { $profileAddress = trim($explicitRow['address']); }
            if ($profileAddress === '' && !empty($explicitRow['addr'])) { $profileAddress = trim($explicitRow['addr']); }
            if ($profileCity === '' && !empty($explicitRow['city'])) { $profileCity = trim($explicitRow['city']); }
            if ($profilePincode === '' && !empty($explicitRow['pincode'])) { $profilePincode = trim($explicitRow['pincode']); }
            if ($profilePincode === '' && !empty($explicitRow['postal_code'])) { $profilePincode = trim($explicitRow['postal_code']); }
            if ($profilePincode === '' && !empty($explicitRow['zip'])) { $profilePincode = trim($explicitRow['zip']); }
        }

        $candidateIds = [];
        $candidateEmails = [];
        $candidatePhones = [];

        // Collect identifiers from common session keys
        $sidKeys = ['id','user_id','uid'];
        foreach ($sidKeys as $k) {
            if (isset($_SESSION[$k]) && $_SESSION[$k] !== '') { $candidateIds[] = $_SESSION[$k]; }
            if (isset($profile[$k]) && $profile[$k] !== '') { $candidateIds[] = $profile[$k]; }
        }
        // Also nested session objects
        foreach (['user','customer','auth'] as $objKey) {
            if (!empty($_SESSION[$objKey]) && is_array($_SESSION[$objKey])) {
                foreach ($sidKeys as $k) {
                    if (!empty($_SESSION[$objKey][$k])) { $candidateIds[] = $_SESSION[$objKey][$k]; }
                }
                if (!empty($_SESSION[$objKey]['email'])) { $candidateEmails[] = $_SESSION[$objKey]['email']; }
                foreach (['phone','mobile','contact'] as $k) {
                    if (!empty($_SESSION[$objKey][$k])) { $candidatePhones[] = $_SESSION[$objKey][$k]; }
                }
            }
        }
        $emailKeys = ['email','user_email'];
        foreach ($emailKeys as $k) {
            if (!empty($_SESSION[$k])) { $candidateEmails[] = $_SESSION[$k]; }
            if (!empty($profile[$k])) { $candidateEmails[] = $profile[$k]; }
        }
        $phoneKeys = ['phone','mobile','contact'];
        foreach ($phoneKeys as $k) {
            if (!empty($_SESSION[$k])) { $candidatePhones[] = $_SESSION[$k]; }
            if (!empty($profile[$k])) { $candidatePhones[] = $profile[$k]; }
        }

        // Query helpers
        $tables = ['users','user','customers','customer','register','tbl_users'];
        $cols = "fullname, full_name, name, username, user_name, first_name, last_name, phone, mobile, contact, address, addr, city, pincode, postal_code, zip";

        $row = null;

        // Search by id first
        foreach ($tables as $tbl) {
            if (!empty($candidateIds)) {
                $stmt = @$mysqli->prepare("SELECT $cols FROM `$tbl` WHERE id = ? LIMIT 1");
                if ($stmt) {
                    foreach ($candidateIds as $idv) {
                        $stmt->bind_param('s', $idv);
                        if (@$stmt->execute()) {
                            $res = @$stmt->get_result();
                            if ($res && ($r = $res->fetch_assoc())) { $row = $r; }
                        }
                        if ($row) { break; }
                    }
                    $stmt->close();
                }
            }
            if ($row) { break; }
        }

        // If not found, search by email
        if (!$row && !empty($candidateEmails)) {
            foreach ($tables as $tbl) {
                $stmt = @$mysqli->prepare("SELECT $cols FROM `$tbl` WHERE email = ? LIMIT 1");
                if ($stmt) {
                    foreach ($candidateEmails as $em) {
                        $stmt->bind_param('s', $em);
                        if (@$stmt->execute()) {
                            $res = @$stmt->get_result();
                            if ($res && ($r = $res->fetch_assoc())) { $row = $r; }
                        }
                        if ($row) { break; }
                    }
                    $stmt->close();
                }
                if ($row) { break; }
            }
        }

        // If not found, search by phone
        if (!$row && !empty($candidatePhones)) {
            foreach ($tables as $tbl) {
                $stmt = @$mysqli->prepare("SELECT $cols FROM `$tbl` WHERE phone = ? OR mobile = ? OR contact = ? LIMIT 1");
                if ($stmt) {
                    foreach ($candidatePhones as $ph) {
                        $stmt->bind_param('sss', $ph, $ph, $ph);
                        if (@$stmt->execute()) {
                            $res = @$stmt->get_result();
                            if ($res && ($r = $res->fetch_assoc())) { $row = $r; }
                        }
                        if ($row) { break; }
                    }
                    $stmt->close();
                }
                if ($row) { break; }
            }
        }

        if ($row) {
            // Build name robustly
            $dbName = '';
            foreach (['fullname','full_name','name','username','user_name'] as $nk) {
                if (!empty($row[$nk])) { $dbName = trim($row[$nk]); break; }
            }
            if ($dbName === '') {
                $first = trim((string)($row['first_name'] ?? ''));
                $last = trim((string)($row['last_name'] ?? ''));
                $dbName = trim(($first . ' ' . $last));
            }

            if ($profileName === '' && $dbName !== '') { $profileName = $dbName; }
            if ($profilePhone === '' && !empty($row['phone'])) { $profilePhone = trim($row['phone']); }
            if ($profilePhone === '' && !empty($row['mobile'])) { $profilePhone = trim($row['mobile']); }
            if ($profilePhone === '' && !empty($row['contact'])) { $profilePhone = trim($row['contact']); }
            if ($profileAddress === '' && !empty($row['address'])) { $profileAddress = trim($row['address']); }
            if ($profileAddress === '' && !empty($row['addr'])) { $profileAddress = trim($row['addr']); }
            if ($profileCity === '' && !empty($row['city'])) { $profileCity = trim($row['city']); }
            if ($profilePincode === '' && !empty($row['pincode'])) { $profilePincode = trim($row['pincode']); }
            if ($profilePincode === '' && !empty($row['postal_code'])) { $profilePincode = trim($row['postal_code']); }
            if ($profilePincode === '' && !empty($row['zip'])) { $profilePincode = trim($row['zip']); }
        }
    }
} catch (Throwable $e) {
    // Silently ignore DB autofill errors
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $inputName = trim($_POST['name'] ?? '');
    $inputPhone = trim($_POST['phone'] ?? '');
    $inputAddress = trim($_POST['address'] ?? '');
    $inputCity = trim($_POST['city'] ?? '');
    $inputPincode = trim($_POST['pincode'] ?? '');

    // Resolve final values: POST overrides profile; if both empty -> error
    $name = $inputName !== '' ? $inputName : $profileName;
    $phone = $inputPhone !== '' ? $inputPhone : $profilePhone;
    $address = $inputAddress !== '' ? $inputAddress : $profileAddress;
    $city = $inputCity !== '' ? $inputCity : $profileCity;
    $pincode = $inputPincode !== '' ? $inputPincode : $profilePincode;

    $paymentMethod = $_POST['payment_method'] ?? '';

    if ($name === '') { $errors['name'] = 'Name is required'; }
    if ($phone === '') { $errors['phone'] = 'Phone is required'; }
    if ($address === '') { $errors['address'] = 'Address is required'; }
    // City is optional; do not require
    if ($pincode === '') { $errors['pincode'] = 'Pincode is required'; }
    if ($paymentMethod === '') { $errors['payment_method'] = 'Please select a payment method'; }

    if (empty($cart)) {
        $errors['cart'] = 'Your cart is empty.';
    }

    if (!$errors) {
        // Save pending order in session; finalize based on payment flow
        $_SESSION['pending_order'] = [
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'pincode' => $pincode,
            'total' => $total,
            'items' => $cart,
            'payment_method' => $paymentMethod,
        ];

        if ($paymentMethod === 'cod') {
            // Place order immediately for COD
            $orderId = 'ORD' . date('YmdHis');
            $_SESSION['last_order'] = array_merge($_SESSION['pending_order'], [
                'order_id' => $orderId,
                'payment_status' => 'Cash on Delivery',
                'order_status' => 'Placed',
            ]);
            // Save to DB using existing connection
            @save_order_db($_SESSION['last_order']);
            unset($_SESSION['pending_order']);
            unset($_SESSION['cart']);
            $success = true;
        } else if ($paymentMethod === 'qr') {
            // Place order and mark as QR Payment (no external gateway)
            $orderId = 'ORD' . date('YmdHis');
            $_SESSION['last_order'] = array_merge($_SESSION['pending_order'], [
                'order_id' => $orderId,
                'payment_status' => 'QR Payment',
                'order_status' => 'Placed',
            ]);
            @save_order_db($_SESSION['last_order']);
            unset($_SESSION['pending_order']);
            unset($_SESSION['cart']);
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        .order-summary th, .order-summary td { vertical-align: middle; }
        .pm-option { cursor: pointer; }
        .pm-option.active { border-color: #0d6efd !important; background: #f1f6ff; }
        .pm-icon { font-size: 1.1rem; margin-right: .5rem; }
    </style>
    <script>
        // Client-side guard for empty cart navigation
        document.addEventListener('DOMContentLoaded', function () {
            var empty = <?php echo empty($cart) && !$success ? 'true' : 'false'; ?>;
            if (empty) {
                // Allow visiting success page after order
            }

            // Toggle active style on payment options
            var radios = document.querySelectorAll('input[name="payment_method"]');
            function updateActive() {
                document.querySelectorAll('.pm-option').forEach(function(lbl){ lbl.classList.remove('active'); });
                var checked = document.querySelector('input[name="payment_method"]:checked');
                if (checked) {
                    var label = document.querySelector('label[for="' + checked.id + '"]');
                    if (label) { label.classList.add('active'); }
                }
                var qrSection = document.getElementById('qrSection');
                if (qrSection) {
                    qrSection.style.display = (checked && checked.value === 'qr') ? 'block' : 'none';
                }
            }
            radios.forEach(function(r){ r.addEventListener('change', updateActive); });
            updateActive();
        });
    </script>
    </head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="m-0">Checkout</h2>
        <a href="cart.php" class="btn btn-outline-secondary">⬅️ Back to Cart</a>
    </div>

    <?php if ($success): ?>
        <?php $order = $_SESSION['last_order'] ?? null; ?>
        <div class="alert alert-success">Thank you! Your order has been placed.</div>
        <?php if ($order): ?>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title mb-3">Order Confirmation</h5>
                <p class="mb-1"><strong>Order ID:</strong> <?= htmlspecialchars($order['order_id']) ?></p>
                <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($order['name']) ?></p>
                <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                <p class="mb-1"><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?><?php if (!empty($order['city'])): ?>, <?= htmlspecialchars($order['city']) ?><?php endif; ?> - <?= htmlspecialchars($order['pincode']) ?></p>
                <p class="mb-0"><strong>Total:</strong> ₹<?= number_format($order['total'], 2) ?></p>
            </div>
        </div>
        <div class="text-end">
            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
        </div>
        <?php endif; ?>
    <?php else: ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">Please fix the errors below.</div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Shipping Information</h5>
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" value="<?= htmlspecialchars(($_POST['name'] ?? '') !== '' ? $_POST['name'] : $profileName) ?>" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" readonly>
                            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= $errors['name'] ?></div><?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars(($_POST['phone'] ?? '') !== '' ? $_POST['phone'] : $profilePhone) ?>" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>">
                            <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= $errors['phone'] ?></div><?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>" rows="3"><?= htmlspecialchars(($_POST['address'] ?? '') !== '' ? $_POST['address'] : $profileAddress) ?></textarea>
                            <?php if (isset($errors['address'])): ?><div class="invalid-feedback"><?= $errors['address'] ?></div><?php endif; ?>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="pincode" value="<?= htmlspecialchars(($_POST['pincode'] ?? '') !== '' ? $_POST['pincode'] : $profilePincode) ?>" class="form-control <?= isset($errors['pincode']) ? 'is-invalid' : '' ?>">
                                <?php if (isset($errors['pincode'])): ?><div class="invalid-feedback"><?= $errors['pincode'] ?></div><?php endif; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Payment Method</label>
                            <div class="row g-2">
                                <div class="col-12 col-md-6">
                                    <label class="form-check border rounded p-3 d-flex align-items-center gap-2 pm-option <?= (($_POST['payment_method'] ?? '') === 'cod') ? 'active' : '' ?>" for="pm_cod">
                                        <input class="form-check-input" type="radio" name="payment_method" id="pm_cod" value="cod" <?= (($_POST['payment_method'] ?? '') === 'cod') ? 'checked' : '' ?>>
                                        <span class="d-flex align-items-center"><i class="bi bi-cash-coin pm-icon"></i>Cash on Delivery</span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-check border rounded p-3 d-flex align-items-center gap-2 pm-option <?= (($_POST['payment_method'] ?? '') === 'qr') ? 'active' : '' ?>" for="pm_qr">
                                        <input class="form-check-input" type="radio" name="payment_method" id="pm_qr" value="qr" <?= (($_POST['payment_method'] ?? '') === 'qr') ? 'checked' : '' ?>>
                                        <span class="d-flex align-items-center"><i class="bi bi-qr-code pm-icon"></i>QR Code</span>
                                    </label>
                                </div>
                            </div>
                            <?php if (isset($errors['payment_method'])): ?><div class="text-danger small mt-1"><?= $errors['payment_method'] ?></div><?php endif; ?>
                        </div>
                        <?php
                        // QR image path (SERVER filesystem) used only for file_exists() check below.
                        // Set this to the absolute path of your QR image on the server.
                        // Example if your image is at /uploads/qr.png (relative to this file):
                        //   $qrPath = __DIR__ . '/uploads/qr.png';
                        // IMPORTANT: Keep this in sync with the <img src="..."> web path right below.
                        $qrPath = __DIR__ . '/img/QR MCA.jpg';
                        ?>
                        <div class="mb-3" id="qrSection" style="display: <?= (($_POST['payment_method'] ?? '') === 'qr') ? 'block' : 'none' ?>;">
                            <label class="form-label">Scan to Pay</label>
                            <?php if (file_exists($qrPath)): ?>
                                <div class="text-center">
                                    <!-- Web path (URL) to the same QR image. Update this to match the $qrPath above, e.g., "uploads/qr.png". -->
                                    <img src="img/QR MCA.JPG" alt="QR Code" style="max-width:220px;height:auto" class="img-fluid border rounded p-2 bg-white">
                                </div>
                                <div class="form-text text-center">Scan QR to pay. You can still place order after selecting this option.</div>
                            <?php else: ?>
                                <div class="alert alert-info">Place your QR image at <code>uploads/qr.png</code> to show it here.</div>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" name="place_order" class="btn btn-success" <?= empty($cart) ? 'disabled' : '' ?>>Place Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm order-summary">
                <div class="card-body">
                    <h5 class="card-title mb-3">Order Summary</h5>
                    <?php if (empty($cart)): ?>
                        <div class="alert alert-warning mb-0">Your cart is empty.</div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="uploads/<?= $item['image'] ?>" width="40" height="40" style="object-fit:cover" alt="">
                                                <div>
                                                    <div class="fw-semibold small"><?= htmlspecialchars($item['name']) ?></div>
                                                    <div class="text-muted small">Size: <?= htmlspecialchars($item['size']) ?> | Color: <?= htmlspecialchars($item['color']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end"><?= (int)$item['quantity'] ?></td>
                                        <td class="text-end">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="table-light">
                                    <td class="text-end fw-bold" colspan="2">Total</td>
                                    <td class="text-end fw-bold">₹<?= number_format($total, 2) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php endif; ?>
</div>
</body>
</html>


