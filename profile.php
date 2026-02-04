<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
// Flash message handling
$saveMessage = '';
if (isset($_SESSION['flash']) && is_string($_SESSION['flash'])) {
  $saveMessage = $_SESSION['flash'];
  unset($_SESSION['flash']);
}
// DB connection (include simple db file)
require_once __DIR__ . '/db.php';
// Helper to convert order/payment status into step number for UI
if (!function_exists('status_step')) {
  function status_step($paymentStatus, $orderStatus) {
    $s = strtolower((string)$orderStatus);
    if ($s === 'cancelled') return 0;
    if ($s === 'placed') return 1;
    if ($s === 'packed') return 2;
    if ($s === 'shipped') return 3;
    if ($s === 'delivered' || $s === 'completed') return 4;
    return 1;
  }
}
// Handle avatar upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
  $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
  if (!is_dir($uploadDir)) {
    $mk = @mkdir($uploadDir, 0775, true);
    if (!$mk) {
      $saveMessage = 'Failed to create upload directory: ' . $uploadDir;
    }
  }

  $file = $_FILES['avatar'];
  if ($file['error'] === UPLOAD_ERR_OK) {
    $allowedMime = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = null;
    if (class_exists('finfo')) {
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($file['tmp_name']);
    }
    if (!$mime) {
      // Fallback by extension if fileinfo not available
      $extGuess = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
      $map = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
      $mime = $map[$extGuess] ?? '';
    }
    if (isset($allowedMime[$mime]) && $file['size'] <= 5 * 1024 * 1024) { // 5MB limit
      $ext = $allowedMime[$mime];
      $safeUserId = preg_replace('/[^a-zA-Z0-9_-]/', '_', (string)$_SESSION['user_id']);
      $filename = 'avatar_' . $safeUserId . '.' . $ext;
      $destPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;
      if (is_uploaded_file($file['tmp_name']) && move_uploaded_file($file['tmp_name'], $destPath)) {
        // Build web path relative to this script
        $webPath = 'uploads/avatars/' . $filename;
        $_SESSION['avatar_path'] = $webPath;
        if ($db) {
          if ($stmt = $db->prepare("UPDATE users SET avatar_path = ? WHERE id = ?")) {
            $stmt->bind_param('si', $webPath, $_SESSION['user_id']);
            $stmt->execute();
            $stmt->close();
          }
        }
        if (empty($saveMessage)) { $_SESSION['flash'] = 'Profile photo uploaded.'; }
        header('Location: profile.php');
        exit;
      } else {
        $saveMessage = 'Failed to move uploaded file. Check folder permissions on uploads/avatars.';
      }
    } else {
      if ($file['size'] > 5 * 1024 * 1024) {
        $saveMessage = 'Image too large (max 5MB).';
      } else {
        $saveMessage = 'Unsupported image type.';
      }
    }
  } else {
    $saveMessage = 'Upload error code: ' . (string)$file['error'];
  }
}
// Determine email (avatar finalized after DB load below)
$userEmail = isset($_SESSION['email']) ? $_SESSION['email'] : 'N/A';
$isEdit = (isset($_GET['edit']) && $_GET['edit'] == '1');
// Handle save profile (mobile number)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_profile') {
  $phoneInput = isset($_POST['phone']) ? trim($_POST['phone']) : '';
  $addressInput = isset($_POST['address']) ? trim($_POST['address']) : '';
  $pincodeInput = isset($_POST['pincode']) ? trim($_POST['pincode']) : '';

  $errors = [];
  // Basic validation: allow digits, +, - and spaces, length 7-20
  if (!($phoneInput !== '' && preg_match('/^[0-9+\-\s]{7,20}$/', $phoneInput))) {
    $errors[] = 'Invalid mobile number';
  }
  // Address: at least 5 chars
  if (!(strlen($addressInput) >= 5)) {
    $errors[] = 'Invalid address';
  }
  // Indian PIN code: 6 digits, not starting with 0
  if (!preg_match('/^[1-9][0-9]{5}$/', $pincodeInput)) {
    $errors[] = 'Invalid pincode';
  }

  if (empty($errors)) {
    $_SESSION['phone'] = $phoneInput;
    $_SESSION['address'] = $addressInput;
    $_SESSION['pincode'] = $pincodeInput;
    $saveMessage = 'Profile saved successfully.';
    if ($db) {
      if ($stmt = $db->prepare("UPDATE users SET phone = ?, address = ?, pincode = ? WHERE id = ?")) {
        $stmt->bind_param('sssi', $phoneInput, $addressInput, $pincodeInput, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
      }
    }
    // Redirect to view mode after successful save to prevent accidental edits/resubmits
    header('Location: profile.php');
    exit;
  } else {
    $saveMessage = implode(', ', $errors) . '.';
    // Keep edit mode on validation errors
    $isEdit = true;
  }
}
$userPhone = isset($_SESSION['phone']) ? $_SESSION['phone'] : '';
$userAddress = isset($_SESSION['address']) ? $_SESSION['address'] : '';
$userPincode = isset($_SESSION['pincode']) ? $_SESSION['pincode'] : '';
// Load latest user data from `users` table with robust fallbacks (by id, then email, username, phone)
try {
  $mysqli = null;
  if (isset($db) && $db instanceof mysqli) { $mysqli = $db; }
  if (!$mysqli && isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) { $mysqli = $GLOBALS['conn']; }
  if (!$mysqli && isset($GLOBALS['con']) && $GLOBALS['con'] instanceof mysqli) { $mysqli = $GLOBALS['con']; }
  if ($mysqli) {
    $selectors = [];
    if (!empty($_SESSION['user_id'])) { $selectors[] = ['sql' => 'id = ?', 'type' => 'i', 'val' => $_SESSION['user_id']]; }
    if (!empty($_SESSION['email'])) { $selectors[] = ['sql' => 'email = ?', 'type' => 's', 'val' => $_SESSION['email']]; }
    if (!empty($_SESSION['username'])) { $selectors[] = ['sql' => 'username = ?', 'type' => 's', 'val' => $_SESSION['username']]; }
    if (!empty($_SESSION['phone'])) { $selectors[] = ['sql' => 'phone = ?', 'type' => 's', 'val' => $_SESSION['phone']]; }

    $row = null;
    foreach ($selectors as $sel) {
      $sql = "SELECT id, username, email, avatar_path, phone, address, pincode FROM `users` WHERE {$sel['sql']} LIMIT 1";
      $stmt = @$mysqli->prepare($sql);
      if (!$stmt) { continue; }
      $stmt->bind_param($sel['type'], $sel['val']);
      if (@$stmt->execute()) {
        $res = @$stmt->get_result();
        if ($res) { $row = $res->fetch_assoc(); }
      }
      $stmt->close();
      if ($row) { break; }
    }

    if ($row) {
      if (!empty($row['username'])) { $_SESSION['username'] = $row['username']; }
      if (!empty($row['email'])) { $_SESSION['email'] = $row['email']; $userEmail = $row['email']; }
      if (!empty($row['avatar_path'])) { $_SESSION['avatar_path'] = $row['avatar_path']; }
      if (!empty($row['phone'])) { $_SESSION['phone'] = trim((string)$row['phone']); $userPhone = $_SESSION['phone']; }
      if (!empty($row['address'])) { $_SESSION['address'] = trim((string)$row['address']); $userAddress = $_SESSION['address']; }
      if (!empty($row['pincode'])) { $_SESSION['pincode'] = trim((string)$row['pincode']); $userPincode = $_SESSION['pincode']; }
    }
  }
} catch (Throwable $e) {
  // ignore
}
// Finalize avatar after potential DB load so it never reverts accidentally
$avatarPath = (isset($_SESSION['avatar_path']) && $_SESSION['avatar_path'] !== '') ? $_SESSION['avatar_path'] : 'default-avatar.png';
// Cache-bust avatar image by appending filemtime/version
$avatarFsPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($avatarPath, '/'));
$avatarVersion = is_file($avatarFsPath) ? (string)@filemtime($avatarFsPath) : (string)time();
$avatarSrc = $avatarPath . '?v=' . rawurlencode($avatarVersion);
// Orders (for Activity tab). Try session first else load from DB
// Match my_orders.php logic: find user phone/name from session
$profileCtx = $_SESSION['user'] ?? ($_SESSION['customer'] ?? []);
$sessionPhone = trim($profileCtx['phone'] ?? ($profileCtx['mobile'] ?? ''));
$sessionName = trim($profileCtx['name'] ?? ($profileCtx['fullname'] ?? ($profileCtx['full_name'] ?? '')));
if ($sessionPhone === '' || $sessionName === '') {
  $last = $_SESSION['last_order'] ?? [];
  if ($sessionPhone === '') { $sessionPhone = trim($last['phone'] ?? ''); }
  if ($sessionName === '') { $sessionName = trim($last['name'] ?? ''); }
}
// Cookie fallback to mirror my_orders.php behavior
if ($sessionPhone === '' || $sessionName === '') {
  if ($sessionPhone === '' && isset($_COOKIE['user_phone'])) { $sessionPhone = trim($_COOKIE['user_phone']); }
  if ($sessionName === '' && isset($_COOKIE['user_name'])) { $sessionName = trim($_COOKIE['user_name']); }
}

$orders = isset($_SESSION['orders']) && is_array($_SESSION['orders']) ? $_SESSION['orders'] : [];
$ordersLoadError = '';
if ($db && (empty($orders))) {
  try {
    if ($sessionPhone !== '' && $sessionName !== '') {
      $stmt = $db->prepare("SELECT order_id, total, payment_method, payment_status, order_status, return_status, return_reason, created_at, address, city, pincode FROM `order_name` WHERE phone=? OR name=? ORDER BY id DESC");
      if ($stmt) { $stmt->bind_param('ss', $sessionPhone, $sessionName); }
    } elseif ($sessionPhone !== '') {
      $stmt = $db->prepare("SELECT order_id, total, payment_method, payment_status, order_status, return_status, return_reason, created_at, address, city, pincode FROM `order_name` WHERE phone=? ORDER BY id DESC");
      if ($stmt) { $stmt->bind_param('s', $sessionPhone); }
    } else {
      $stmt = $db->prepare("SELECT order_id, total, payment_method, payment_status, order_status, return_status, return_reason, created_at, address, city, pincode FROM `order_name` WHERE name=? ORDER BY id DESC");
      if ($stmt) { $stmt->bind_param('s', $sessionName); }
    }
    if ($stmt && $stmt->execute()) {
      $result = $stmt->get_result();
      $loaded = [];
      while ($row = $result->fetch_assoc()) { $loaded[] = $row; }
      if (!empty($loaded)) { $orders = $loaded; }
      $stmt->close();
    }
  } catch (Throwable $e) {
    $ordersLoadError = 'Orders could not be loaded. Please verify phone/name fields in `order_name` table.';
  }
}
$completedOrders = array_values(array_filter($orders, function($o){
  if (!is_array($o)) return false;
  if (!isset($o['status'])) return false;
  $status = strtolower((string)$o['status']);
  return in_array($status, ['completed','delivered']);
}));
$totalOrders = is_array($orders) ? count($orders) : 0;
$cancelledOrders = array_values(array_filter($orders, function($o){
  if (!is_array($o)) return false;
  if (!isset($o['status'])) return false;
  $status = strtolower((string)$o['status']);
  return in_array($status, ['cancelled','canceled']);
}));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Profile</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body {
      background: #f8f9fa;
    }
    .profile-wrapper {
      max-width: 1100px;
      margin: 40px auto;
      padding: 0 16px;
    }
    .profile-header {
      background: linear-gradient(135deg, #6f42c1, #6610f2);
      color: #fff;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }
    .avatar {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid rgba(255,255,255,0.6);
      background: #fff;
    }
    .profile-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 20px;
      margin-top: 20px;
    }
    .card-soft {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      padding: 18px;
    }
    .quick-actions .btn {
      margin: 4px 6px 4px 0;
    }
    .stat {
      border-radius: 12px;
      background: #f3f0ff;
      padding: 14px;
      text-align: center;
    }
    .stat h5 {
      margin: 0;
      font-weight: 700;
      color: #5a28d6;
    }
    .stat p {
      margin: 4px 0 0 0;
      color: #6c757d;
      font-size: 14px;
    }
    /* Media Queries */
    @media (min-width: 576px) {
      .profile-grid {
        grid-template-columns: 280px 1fr;
      }
    }
    @media (min-width: 992px) {
      .profile-header {
        padding: 28px 32px;
      }
      .avatar {
        width: 128px;
        height: 128px;
      }
    }
    .stepper {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 8px;
    }
    .step {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .step .dot {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      margin-bottom: 6px;
    }
    .step.done .dot {
      background: #28a745;
      color: #fff;
    }
    .step.pending .dot {
      background: #e9ecef;
      color: #6c757d;
    }
    .step .label {
      font-size: 12px;
      color: #6c757d;
    }
  </style>
</head>
<body>
  <div class="profile-wrapper">
    <div class="profile-header d-flex align-items-center justify-content-between flex-wrap">
      <div class="d-flex align-items-center gap-3">
        <img id="avatarPreview" class="avatar" src="<?= htmlspecialchars($avatarSrc) ?>" alt="User Avatar">
        <div>
          <h3 class="mb-1"><?= htmlspecialchars($_SESSION['username']) ?></h3>
          <div class="text-white-50 small">User ID: <?= htmlspecialchars($_SESSION['user_id']) ?></div>
          <div class="text-white-50 small">Email: <?= htmlspecialchars($userEmail) ?></div>
          <?php if ($saveMessage): ?>
          <div class="small mt-1 bg-white bg-opacity-25 px-2 py-1 rounded-2">
            <?= htmlspecialchars($saveMessage) ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="quick-actions mt-3 mt-sm-0">
        <form id="avatarForm" class="d-inline" method="post" enctype="multipart/form-data">
          <label class="btn btn-light text-primary mb-0 me-1">
            Change Photo
            <input type="file" name="avatar" accept="image/*" class="d-none" id="avatarInput">
          </label>
          <button type="submit" class="btn btn-outline-light">Upload</button>
        </form>
        <?php if (!$isEdit): ?>
        <a href="profile.php?edit=1" class="btn btn-light text-primary">Edit Profile</a>
        <?php else: ?>
        <a href="profile.php" class="btn btn-outline-light">Cancel</a>
        <?php endif; ?>
        <a href="my_orders.php" class="btn btn-outline-light">My Orders</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
      </div>
    </div>

    <div class="profile-grid">
      <!-- Left column -->
      <div class="card-soft">
        <h5 class="mb-3">Profile Overview</h5>
        <div class="row g-2">
          <div class="col-6">
            <div class="stat">
              <h5><?= htmlspecialchars((string)$totalOrders) ?></h5>
              <p>Total Orders</p>
            </div>
          </div>
          <div class="col-6">
            <div class="stat">
              <h5><?= htmlspecialchars((string)count($cancelledOrders)) ?></h5>
              <p>Cancelled</p>
            </div>
          </div>
          <div class="col-6">
            <div class="stat">
              <h5>2</h5>
              <p>Addresses</p>
            </div>
          </div>
          <div class="col-6">
            <div class="stat">
              <h5>5</h5>
              <p>Reviews</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right column -->
      <div class="card-soft">
        <ul class="nav nav-tabs" id="profileTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">Details</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">Activity</button>
          </li>
        </ul>
        <div class="tab-content pt-3" id="profileTabContent">
          <div class="tab-pane fade show active" id="details" role="tabpanel">
            <form method="post" class="row g-3">
              <?php if ($isEdit): ?>
              <input type="hidden" name="action" value="save_profile">
              <?php endif; ?>
              <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['username']) ?>" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">User ID</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user_id']) ?>" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($userEmail) ?>" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Mobile Number</label>
                <input type="text" <?= $isEdit ? 'name="phone"' : '' ?> class="form-control" value="<?= htmlspecialchars($userPhone) ?>" <?= $isEdit ? '' : 'readonly' ?>>
              </div>
              <div class="col-12">
                <label class="form-label">Address</label>
                <textarea <?= $isEdit ? 'name="address"' : '' ?> class="form-control" rows="2" <?= $isEdit ? '' : 'readonly' ?>><?= htmlspecialchars($userAddress) ?></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Pincode</label>
                <input type="text" <?= $isEdit ? 'name="pincode"' : '' ?> class="form-control" value="<?= htmlspecialchars($userPincode) ?>" <?= $isEdit ? '' : 'readonly' ?>>
              </div>
              <?php if ($isEdit): ?>
              <div class="col-12">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="profile.php" class="btn btn-outline-secondary ms-2">Cancel</a>
              </div>
              <?php endif; ?>
            </form>
          </div>
          <div class="tab-pane fade" id="activity" role="tabpanel">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h6 class="mb-0">Your Orders</h6>
              <a href="my_orders.php" class="btn btn-sm btn-outline-primary">View all</a>
            </div>
            <?php if (!empty($ordersLoadError)): ?>
              <div class="alert alert-warning py-2"><?= htmlspecialchars($ordersLoadError) ?></div>
            <?php endif; ?>
            <?php if (count($orders) === 0): ?>
              <div class="text-muted">No orders yet.</div>
            <?php else: ?>
            <div class="vstack gap-3">
              <?php foreach ($orders as $order): ?>
                <?php $step = status_step($order['payment_status'] ?? '', $order['order_status'] ?? 'Placed'); ?>
                <div class="card shadow-sm">
                  <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                      <div>
                        <div class="fw-semibold">Order ID: <?= htmlspecialchars($order['order_id'] ?? ($order['id'] ?? '')) ?></div>
                        <?php if (!empty($order['created_at'])): ?>
                        <div class="text-muted small">Placed: <?= htmlspecialchars(date('d M Y, h:i A', strtotime($order['created_at']))) ?></div>
                        <?php endif; ?>
                      </div>
                      <div class="text-end">
                        <?php if (isset($order['total'])): ?>
                        <div class="h5 m-0">₹<?= number_format((float)$order['total'], 2) ?></div>
                        <?php endif; ?>
                        <span class="badge bg-secondary badge-status"><?= htmlspecialchars($order['order_status'] ?? 'Placed') ?></span>
                        <?php if (!empty($order['return_status'])): ?>
                          <span class="badge bg-warning text-dark">Return <?= htmlspecialchars($order['return_status']) ?></span>
                        <?php endif; ?>
                      </div>
                    </div>

                    <?php if (strtolower((string)($order['payment_status'] ?? '')) !== 'cancelled'): ?>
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
                        <?php if (!empty($order['address'])): ?>
                        <div class="text-muted small">
                          Delivery Address: <?= htmlspecialchars($order['address']) ?><?php if(!empty($order['city'])): ?>, <?= htmlspecialchars($order['city']) ?><?php endif; ?><?php if(!empty($order['pincode'])): ?> - <?= htmlspecialchars($order['pincode']) ?><?php endif; ?>
                        </div>
                        <?php endif; ?>
                      </div>
                      <div class="col-md-4">
                        <div class="d-flex gap-2 justify-content-md-end">
                          <?php $ps = strtolower((string)($order['payment_status'] ?? '')); ?>
                          <?php if (!in_array($ps, ['delivered','cancelled'])): ?>
                            <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#cancelModal" data-order="<?= htmlspecialchars($order['order_id'] ?? ($order['id'] ?? '')) ?>">Cancel Order</button>
                          <?php endif; ?>
                          <a class="btn btn-outline-secondary btn-sm" href="order_details.php?id=<?= urlencode((string)($order['order_id'] ?? ($order['id'] ?? ''))) ?>">Details</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const input = document.getElementById('avatarInput');
    const preview = document.getElementById('avatarPreview');
    const avatarForm = document.getElementById('avatarForm');
    if (input && preview) {
      input.addEventListener('change', function(e) {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function(ev) {
          preview.src = ev.target.result;
        };
        reader.readAsDataURL(file);
        if (avatarForm) {
          setTimeout(function(){ avatarForm.submit(); }, 50);
        }
      });
    }
  </script>
  <script>
    const cancelModal = document.getElementById('cancelModal');
    if (cancelModal) {
      cancelModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const orderId = button ? button.getAttribute('data-order') : '';
        const input = document.getElementById('cancelOrderId');
        if (input) input.value = orderId;
      });
    }
  </script>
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
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-danger">Cancel Order</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
