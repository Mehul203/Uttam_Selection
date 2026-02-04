<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body, html {
    margin: 0;
    padding: 0;
    height: 100%;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
    background: #f0f2f5;
}

/* Sidebar */
.sidebar {
    height: 100%;
    background: linear-gradient(180deg, #212529, #343a40);
    color: white;
    padding-top: 20px;
    width: 220px;
    overflow-y: auto;
    transition: all 0.3s ease;
    z-index: 1100;
    text-align: center;
    position: fixed;
    left: 0;
    top: 0;
}
.sidebar .admin-title {
    font-size: 1.5rem;
    font-weight: bold;
    margin-bottom: 20px;
    text-transform: uppercase;
}
.sidebar .admin-title span:first-child {
    color: #0d6efd; /* Blue */
}
.sidebar .admin-title span:last-child {
    color: #fd7e14; /* Orange */
}
.sidebar a {
    color: #fff;
    text-decoration: none;
    display: block;
    padding: 12px 20px;
    margin-bottom: 6px;
    border-radius: 5px;
    transition: 0.3s;
}
.sidebar a:hover,
.sidebar a.active {
    background-color: #0d6efd;
    color: #fff;
}
.sidebar a.logout-link {
    background-color: #dc3545;
    margin-top: 10px;
}
.sidebar a.logout-link:hover {
    background-color: #c82333;
}
.nav-icon {
    margin-right: 10px;
}

/* Mobile toggle button */
.mobile-toggle {
    display: none;
    position: fixed;
    top: 50%;
    left: 0;
    transform: translateY(-50%);
    z-index: 1200;
    background: #0d6efd;
    color: #fff;
    padding: 12px;
    border-radius: 0 5px 5px 0;
    cursor: pointer;
}
.mobile-toggle:hover {
    background: #0b5ed7;
}

/* Overlay for mobile */
.overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1050;
}

/* Main Content */
.main-content {
    margin-left: 220px;
    padding: 0;
    height: 100vh;
}
iframe {
    width: 100%;
    height: 100vh;
    border: none;
    background: #fdfdfd;
}

/* Responsive */
@media(max-width: 991px) {
    .sidebar {
        left: -100%;
        width: 100%;
        height: 100%;
    }
    .sidebar.show {
        left: 0;
    }
    .main-content {
        margin-left: 0;
    }
    .mobile-toggle {
        display: block;
    }
    .overlay.show {
        display: block;
    }
}
</style>
</head>
<body>

<!-- Mobile toggle button -->
<div class="mobile-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars fa-lg"></i>
</div>

<!-- Overlay -->
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="admin-title">
        <span>Uttam</span> <span>Selection</span>
    </div>

    <nav class="mt-3">
        <ul class="nav flex-column">
            <li class="nav-item"><a href="#" class="nav-link active" data-section="dashboard" onclick="showSection('dashboard', event)"><i class="nav-icon fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="add_product" onclick="showSection('add_product', event)"><i class="nav-icon fas fa-plus"></i> Add Product</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="manage_product" onclick="showSection('manage_product', event)"><i class="nav-icon fas fa-folder-open"></i> Manage Product</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="add_category" onclick="showSection('add_category', event)"><i class="nav-icon fas fa-tags"></i> Add Category</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="users" onclick="showSection('users', event)"><i class="nav-icon fas fa-users"></i> Users</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="orders" onclick="showSection('orders', event)"><i class="nav-icon fas fa-shopping-cart"></i> Orders</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="return_orders" onclick="showSection('return_orders', event)"><i class="nav-icon fas fa-undo"></i> Return Orders</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="social_links" onclick="showSection('social_links', event)"><i class="nav-icon fas fa-share-alt"></i> Social Links</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="blog_add" onclick="showSection('blog_add', event)"><i class="nav-icon fas fa-blog"></i> Blog</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="comments" onclick="showSection('comments', event)"><i class="nav-icon fas fa-comments"></i> Comments</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="contact" onclick="showSection('contact', event)"><i class="nav-icon fas fa-envelope"></i> Contact Messages</a></li>
            <li class="nav-item"><a href="#" class="nav-link" data-section="settings" onclick="showSection('settings', event)"><i class="nav-icon fas fa-cogs"></i> Settings</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link logout-link"><i class="nav-icon fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    <iframe id="main-frame" src="dashboard_content.php"></iframe>
</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('overlay').classList.toggle('show');
}

function showSection(sectionId, event){
    event.preventDefault();
    const links = document.querySelectorAll('.sidebar a[data-section]');
    links.forEach(link => link.classList.remove('active'));
    links.forEach(link => { if(link.dataset.section === sectionId) link.classList.add('active'); });

    let url = '';
    switch(sectionId){
        case 'dashboard': url = 'dashboard_content.php'; break;
        case 'add_product': url = 'add_product.php'; break;
        case 'manage_product': url = 'manage_products.php'; break;
        case 'add_category': url = 'add category.php'; break;
        case 'users': url = 'user.php'; break;
        case 'orders': url = 'admin_orders.php'; break;
        case 'return_orders': url = 'return_orders.php'; break;
        case 'social_links': url = 'add_social.php'; break;
        case 'blog_add': url = 'blog_add.php'; break;
        case 'comments': url = 'comment.php'; break;
        case 'contact': url = 'contact_messages.php'; break;
        case 'settings': url = 'edit_profile.php'; break;
        default: url = 'dashboard_content.php';
    }
    document.getElementById('main-frame').src = url;

    if(window.innerWidth < 992){
        toggleSidebar();
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
