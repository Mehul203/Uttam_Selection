<?php
session_start();

// Agar login nahi hai to login page bheje
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php"); 
    exit();
}
?>

<?php
require 'db.php';

// ---------------- AJAX: Fetch Single User (JSON) ----------------
	if (isset($_GET['action']) && $_GET['action'] === 'fetch' && isset($_GET['id']) && ctype_digit($_GET['id'])) {
	$user_id = (int)$_GET['id'];
	$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
	if ($stmt) {
		$stmt->bind_param("i", $user_id);
		$stmt->execute();
		$result = $stmt->get_result();
		$user = $result->fetch_assoc();
		header('Content-Type: application/json');
		echo json_encode([
			'success' => (bool)$user,
			'data' => $user
		]);
		exit();
	}
	header('Content-Type: application/json');
	echo json_encode(['success' => false]);
	exit();
}

// ---------------- AJAX: Search Users (JSON) ----------------
if (isset($_GET['action']) && $_GET['action'] === 'search') {
    $q = isset($_GET['q']) ? trim($_GET['q']) : '';
    $items = [];
    if ($q === '') {
        $res = $conn->query("SELECT id, username FROM users ORDER BY id DESC LIMIT 100");
        if ($res) {
            while ($row = $res->fetch_assoc()) { $items[] = $row; }
        }
    } else {
        $isNum = ctype_digit($q);
        $sql = "SELECT id, username FROM users WHERE ";
        $params = [];
        $types = '';
        $clauses = [];
        if ($isNum) { $clauses[] = "id = ?"; $types .= 'i'; $params[] = (int)$q; }
        $clauses[] = "username LIKE ?"; $types .= 's'; $params[] = "%$q%";
        $clauses[] = "email LIKE ?"; $types .= 's'; $params[] = "%$q%";
        $clauses[] = "pin LIKE ?"; $types .= 's'; $params[] = "%$q%";
        $sql .= implode(' OR ', $clauses) . " ORDER BY id DESC LIMIT 100";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) { $items[] = $row; }
        }
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'items' => $items]);
    exit();
}

// ---------------- Delete Specific User ----------------
if (isset($_GET['delete_id']) && ctype_digit($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id']; 
    if ($delete_id > 0) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if($stmt->execute()){
            $_SESSION['success'] = "User deleted successfully.";
        } else {
            $_SESSION['error'] = "Failed to delete user.";
        }
    } else {
        $_SESSION['error'] = "Invalid user ID.";
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
} elseif (isset($_GET['delete_id'])) {
    $_SESSION['error'] = "Invalid user ID.";
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// ---------------- Fetch Users ----------------
// For sidebar: load only IDs to keep list lightweight
$idsResult = $conn->query("SELECT id FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #74ABE2, #5563DE);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 20px;
}
.container {
    max-width: 900px;
    background: #fff;
    padding: 25px 20px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}
h2 { color: #5563DE; margin-bottom: 20px; }
.table th, .table td { vertical-align: middle; text-align: center; }
.btn-delete { background-color: #dc3545; color: #fff; }
.btn-delete:hover { background-color: #b02a37; }
.alert { text-align: center; }

/* Sidebar and details */
.sidebar-list { max-height: 60vh; overflow: auto; }
.list-group-item { cursor: pointer; }
.details-value { font-weight: 600; }
.user-photo { max-width: 150px; max-height: 150px; border-radius: 8px; object-fit: cover; border: 1px solid #eee; }

/* Responsive */
@media (max-width: 768px){
    .container { padding: 20px 15px; }
    .table { font-size: 14px; }
    h2 { font-size: 22px; }
}
@media (max-width: 480px){
    .container { padding: 15px 10px; }
    h2 { font-size: 20px; }
    .table { font-size: 12px; }
    .btn { font-size: 12px; padding: 6px 10px; }
}
</style>
</head>
<body>
<div class="container">

    <h2 class="text-center">Manage Users</h2>

    <?php
    if(isset($_SESSION['success'])) { echo "<div class='alert alert-success'>".$_SESSION['success']."</div>"; unset($_SESSION['success']); }
    if(isset($_SESSION['error'])) { echo "<div class='alert alert-danger'>".$_SESSION['error']."</div>"; unset($_SESSION['error']); }
    ?>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="mb-2">
                <input type="text" id="searchInput" class="form-control" placeholder="Search by ID, username, email, pin...">
            </div>
            <ul id="userList" class="list-group sidebar-list">
                <?php if ($idsResult && $idsResult->num_rows > 0): ?>
                    <?php while($idRow = $idsResult->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center" data-id="<?= $idRow['id'] ?>">
                            <span>#<?= $idRow['id'] ?></span>
                            <span class="badge text-bg-primary">View</span>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li class="list-group-item">No users found.</li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">User Details</div>
                <div class="card-body" id="detailsPanel">
                    <p class="text-muted mb-0">Select a user ID from the left to view details.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    const list = document.getElementById('userList');
    const details = document.getElementById('detailsPanel');
    const searchInput = document.getElementById('searchInput');

    function renderDetails(user){
        if(!user){
            details.innerHTML = '<p class="text-danger mb-0">User not found.</p>';
            return;
        }
        const esc = (s) => (s===null||s===undefined) ? '' : String(s)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\"/g,'&quot;').replace(/'/g,'&#039;');
        const hiddenKeys = new Set(['password', 'reset_token', 'verification_token']);
        const photoKeyRegex = /(pic|photo|image|avatar|profile)/i;
        const imgExtRegex = /\.(jpg|jpeg|png|gif|webp|svg)$/i;
        const basePrefix = '../';
        const avatarsDir = 'uploads/avatars/';
        function buildImageSrc(val){
            let v = String(val || '').trim();
            if (!v) return '';
            if (/^https?:\/\//i.test(v)) return v; // absolute URL
            if (v.startsWith('/')) return v; // site-absolute
            if (v.startsWith('uploads/')) return basePrefix + v; // relative to web root
            if (v.includes('uploads/avatars')) {
                return v.startsWith('uploads/') ? basePrefix + v : v;
            }
            // assume filename only
            return basePrefix + avatarsDir + v;
        }
        const rows = Object.keys(user)
            .filter(key => !hiddenKeys.has(String(key).toLowerCase()))
            .filter(key => {
                const v = user[key];
                return !(v === null || v === undefined || String(v).trim() === '');
            })
            .map(key => {
                const raw = user[key];
                const label = esc(key);
                const valueStr = String(raw);
                const isPhoto = photoKeyRegex.test(key) || imgExtRegex.test(valueStr);
                if (isPhoto) {
                    const src = esc(buildImageSrc(valueStr));
                    return `<div class=\"mb-2\"><span class=\"text-muted\">${label}:</span><br><img class=\"user-photo\" src=\"${src}\" alt=\"${label}\"></div>`;
                }
                return `<div><span class=\"text-muted\">${label}:</span> <span class=\"details-value\">${esc(raw)}</span></div>`;
            }).join('');
        details.innerHTML = `
            <div class=\"mb-3\">${rows}</div>
            <div class=\"d-flex gap-2\">
                <a class=\"btn btn-sm btn-outline-danger\" href=\"?delete_id=${encodeURIComponent(user.id)}\" onclick=\"return confirm('Delete user #' + user.id + '?')\">Delete User</a>
            </div>
        `;
    }

    function fetchUser(id){
        details.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"></div></div>';
        fetch(`?action=fetch&id=${encodeURIComponent(id)}`, { headers: { 'Accept': 'application/json' }})
            .then(r => r.json())
            .then(data => {
                if (data && data.success) {
                    renderDetails(data.data);
                } else {
                    renderDetails(null);
                }
            })
            .catch(() => renderDetails(null));
    }

    if (list) {
        list.addEventListener('click', function(e){
            const item = e.target.closest('.list-group-item');
            if (!item || !list.contains(item)) return;
            [...list.querySelectorAll('.list-group-item.active')].forEach(el => el.classList.remove('active'));
            item.classList.add('active');
            const id = item.getAttribute('data-id');
            if (id) fetchUser(id);
        });
    }

    // Render sidebar list items
    function renderList(items){
        if (!list) return;
        if (!items || items.length === 0) {
            list.innerHTML = '<li class="list-group-item">No users found.</li>';
            return;
        }
        list.innerHTML = items.map(it => `
            <li class="list-group-item d-flex justify-content-between align-items-center" data-id="${String(it.id)}"> 
                <span>#${String(it.id)}${it.username ? ' - ' + String(it.username).replace(/</g,'&lt;').replace(/>/g,'&gt;') : ''}</span>
                <span class="badge text-bg-primary">View</span>
            </li>
        `).join('');
    }

    let searchTimer = null;
    function doSearch(q){
        const url = `?action=search&q=${encodeURIComponent(q)}`;
        fetch(url, { headers: { 'Accept': 'application/json' }})
            .then(r => r.json())
            .then(data => { if (data && data.success) renderList(data.items); })
            .catch(() => {});
    }

    if (searchInput) {
        searchInput.addEventListener('input', function(){
            const q = this.value.trim();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => doSearch(q), 250);
        });
        searchInput.addEventListener('keydown', function(e){
            if (e.key === 'Enter') {
                e.preventDefault();
                const q = this.value.trim();
                clearTimeout(searchTimer);
                doSearch(q);
            }
        });
        // initial server-side list load
        doSearch('');
    }
})();
</script>
</body>
</html>
