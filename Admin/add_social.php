<?php
include 'db.php'; // Database connection

// ======================
// Handle Add / Update Link
// ======================
if (isset($_POST['save_link'])) {
    $platform = $_POST['platform'];
    $username = trim($_POST['username']);

    // Generate URL
    if ($platform == 'instagram') $url = "https://instagram.com/" . $username;
    elseif ($platform == 'telegram') $url = "https://t.me/" . $username;
    elseif ($platform == 'email') $url = $username;

    // Check if platform already exists
    $stmt = $conn->prepare("SELECT id FROM social_links WHERE platform=? LIMIT 1");
    $stmt->bind_param("s", $platform);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id);
        $stmt->fetch();
        $stmt->close();

        // Update existing
        $update = $conn->prepare("UPDATE social_links SET url=? WHERE id=?");
        $update->bind_param("si", $url, $id);
        $update->execute();
        $update->close();
        $msg = "✅ Link updated successfully!";
    } else {
        $stmt->close();
        // Insert new
        $insert = $conn->prepare("INSERT INTO social_links (platform, url) VALUES (?, ?)");
        $insert->bind_param("ss", $platform, $url);
        $insert->execute();
        $insert->close();
        $msg = "✅ Link added successfully!";
    }
}

// ======================
// Handle Delete
// ======================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM social_links WHERE id=$id");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// ======================
// Fetch Links for Admin Table & Footer
// ======================
$links = [];
$result = $conn->query("SELECT * FROM social_links ORDER BY platform ASC");
while ($row = $result->fetch_assoc()) {
    $links[$row['platform']] = $row; // store entire row to get id
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Social Links</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<style>
body { padding: 20px; background: #f8f9fa; }
.card { box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: 0; }
.social-icons a { font-size: 28px; margin-right: 20px; transition: transform 0.2s; color:#333; }
.social-icons a:hover { transform: scale(1.15); color:#0d6efd; }

/* Medium screens */
@media (max-width: 992px) {
    h2 { font-size: 1.5rem; }
}

/* Small screens */
@media (max-width: 768px) {
    body { padding: 12px; }
    .card { padding: 12px; }
    .social-icons a { font-size: 22px; margin-right: 12px; }
    .table { font-size: 0.95rem; }
}

/* Extra small screens */
@media (max-width: 576px) {
    h2 { font-size: 1.25rem; }
    .btn { width: 100%; }
    .table th, .table td { white-space: nowrap; }
}
</style>
</head>
<body>
<div class="container">

    <h2 class="mb-4">Manage Social Links </h2>

    <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <!-- Admin Form -->
    <div class="card mb-4 p-3">
        <form method="POST" class="row g-3">
            <div class="col-md-3">
                <select name="platform" class="form-select" required>
                    <option value="">Select Platform</option>
                    <option value="instagram">Instagram</option>
                    <option value="telegram">Telegram</option>
                    <option value="email">Email</option>
                </select>
            </div>
            <div class="col-md-6">
                <input type="text" name="username" class="form-control" placeholder="Enter username or email" required>
            </div>
            <div class="col-md-3">
                <button type="submit" name="save_link" class="btn btn-primary w-100">Save Link</button>
            </div>
        </form>
    </div>

    <!-- Admin Table -->
    <div class="card p-3 mb-4">
        <h5>Current Social Links</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Platform</th>
                        <th>Username / URL</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($links as $platform => $row):
                    $display = $row['url'];
                    if($platform=='instagram') $display = str_replace('https://instagram.com/','',$display);
                    if($platform=='telegram') $display = str_replace('https://t.me/','',$display);
                ?>
                    <tr>
                        <td><?= ucfirst($platform) ?></td>
                        <td><?= htmlspecialchars($display) ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this link?')">Delete</a>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Edit <?= ucfirst($platform) ?> Link</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <form method="POST">
                                <input type="hidden" name="platform" value="<?= $platform ?>">
                                <div class="mb-3">
                                    <label>Username / Email</label>
                                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($display) ?>" required>
                                </div>
                                <button type="submit" name="save_link" class="btn btn-primary">Save Changes</button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>

                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer Display -->
    <div class="card p-3 mb-4">
        <h5>Social Icons Preview</h5>
        <div class="social-icons">
            <a href="<?= isset($links['instagram']) ? htmlspecialchars($links['instagram']['url']) : 'https://instagram.com/yourusername' ?>" target="_blank" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="mailto:<?= isset($links['email']) ? htmlspecialchars($links['email']['url']) : 'yourmail@example.com' ?>" aria-label="Email">
                <i class="fas fa-envelope"></i>
            </a>
            <a href="<?= isset($links['telegram']) ? htmlspecialchars($links['telegram']['url']) : 'https://t.me/yourusername' ?>" target="_blank" aria-label="Telegram">
                <i class="fab fa-telegram"></i>
            </a>
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
