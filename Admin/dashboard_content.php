<?php
session_start();

// Agar login nahi hai to login page bheje
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php"); 
    exit();
}
?>

<?php
// Turn off strict mysqli exceptions in this script to avoid fatals on missing tables
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

// Establish database connection (uses existing $conn if already defined elsewhere)
if (!isset($conn) || !($conn instanceof mysqli)) {
    $dbHost = 'localhost';
    $dbUser = 'root';
    $dbPass = '';
    $dbName = 'uttam_db'; // Change if your DB name differs

    $conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);
}

// Configure table and column names to match your schema
$tableUsers = 'users';
$tableProducts = 'products';
$tableOrders = 'orders';
$tableOrdersPrimary = 'order_name';
$tableCategories = 'categories';
$orderStatusColumn = 'status';

$totalUsers = 0;
$totalProducts = 0;
$totalOrders = 0;
$completedOrders = 0;
$cancelledOrders = 0;
$totalCategories = 0;
$returnOrders = 0;

if ($conn && !$conn->connect_error) {
    // Helper: check if a table exists in the current database
    $tableExists = function ($tableName) use ($conn) {
        $safe = $conn->real_escape_string($tableName);
        $result = $conn->query("SHOW TABLES LIKE '" . $safe . "'");
        return ($result && $result->num_rows > 0);
    };

    // Helper to run COUNT(*) safely
    $runCount = function ($sql) use ($conn) {
        try {
            $result = $conn->query($sql);
            if ($result && $row = $result->fetch_row()) {
                return (int)$row[0];
            }
        } catch (Throwable $e) {
            // Swallow query errors for dashboard summary
        }
        return 0;
    };

    // Users
    if ($tableExists($tableUsers)) {
        $totalUsers = $runCount("SELECT COUNT(*) FROM `" . $tableUsers . "`");
    }

    // Products
    if ($tableExists($tableProducts)) {
        $totalProducts = $runCount("SELECT COUNT(*) FROM `" . $tableProducts . "`");
    }

    // Orders (total / completed / cancelled)
    if ($tableExists($tableOrdersPrimary)) {
        // Use site's primary orders table: order_name
        $totalOrders = $runCount("SELECT COUNT(*) FROM `" . $tableOrdersPrimary . "`");
        $completedOrders = $runCount(
            "SELECT COUNT(*) FROM `" . $tableOrdersPrimary . "` WHERE LOWER(order_status) IN ('completed','delivered')"
        );
        $cancelledOrders = $runCount(
            "SELECT COUNT(*) FROM `" . $tableOrdersPrimary . "` WHERE LOWER(payment_status) IN ('cancelled','canceled') OR LOWER(order_status) IN ('cancelled','canceled')"
        );
    } elseif ($tableExists($tableOrders)) {
        // Fallback: generic orders table if present
        $totalOrders = $runCount("SELECT COUNT(*) FROM `" . $tableOrders . "`");
        $completedOrders = $runCount(
            "SELECT COUNT(*) FROM `" . $tableOrders . "` WHERE `" . $orderStatusColumn . "` IN ('completed','delivered','Completed','Delivered')"
        );
        $cancelledOrders = $runCount(
            "SELECT COUNT(*) FROM `" . $tableOrders . "` WHERE `" . $orderStatusColumn . "` IN ('cancelled','canceled','Cancelled','Canceled')"
        );
    }

    // Return Orders (from primary orders table used in site: `order_name`)
    if ($tableExists('order_name')) {
        $returnOrders = $runCount(
            "SELECT COUNT(*) FROM `order_name` WHERE (return_status IS NOT NULL AND return_status <> '') OR (return_reason IS NOT NULL AND return_reason <> '') OR LOWER(order_status) IN ('returned','return requested','return approved','return rejected') OR LOWER(payment_status) IN ('returned','refunded')"
        );
    }

    // Categories
    if ($tableExists($tableCategories)) {
        $totalCategories = $runCount("SELECT COUNT(*) FROM `" . $tableCategories . "`");
    }
}
// Blogs
$totalBlog = 0;
if ($conn && $conn->query("SHOW TABLES LIKE 'blogs'")->num_rows > 0) {
    $totalBlog = (int)$conn->query("SELECT COUNT(*) AS total FROM blogs")->fetch_assoc()['total'];
}

// Comments
$totalComment = 0;
if ($conn && $conn->query("SHOW TABLES LIKE 'comments'")->num_rows > 0) {
    $totalComment = (int)$conn->query("SELECT COUNT(*) AS total FROM comments")->fetch_assoc()['total'];
}

// Contact Messages
$totalContact = 0;
if ($conn && $conn->query("SHOW TABLES LIKE 'contact'")->num_rows > 0) {
    $totalContact = (int)$conn->query("SELECT COUNT(*) AS total FROM contact")->fetch_assoc()['total'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

.dashboard-title {
    margin-top: 30px;
    margin-bottom: 40px;
    color: #343a40;
    font-weight: 600;
    text-align: center;
}

.card-box {
    border-radius: 15px;
    padding: 25px;
    color: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.3s ease-in-out;
}

.card-box:hover {
    transform: translateY(-5px);
}

.card-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.bg-users { background: #20c997; }
.bg-products { background: #007bff; }
.bg-orders { background: #fd7e14; }
.bg-completed { background: #28a745; }
.bg-cancelled { background: #dc3545; }
.bg-categories { background: #6f42c1; }
.bg-returns { background: #ffc107; }
.bg-blog { background: #6610f2; } 
.bg-contact { background: #ffc107; } /* Yellow / Gold */
.bg-comment { background: #fd7e14; }    /* Orange for Comments */
.bg-contact { background: #20c997; }    /* Green for Contact Messages */



@media(max-width: 576px) {
    .card-box {
        padding: 20px;
    }
    .card-icon {
        font-size: 2rem;
    }
}
</style>
</head>
<body>

<div class="container">
    <h2 class="dashboard-title">📊 Admin Dashboard - Overview</h2>

    <div class="row g-4">
        <!-- Users -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
            <div class="card-box bg-users text-center">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <h5>Total Users</h5>
                <h3><?php echo number_format($totalUsers); ?></h3>
            </div>
        </div>

        <!-- Products -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
            <div class="card-box bg-products text-center">
                <div class="card-icon"><i class="fas fa-box-open"></i></div>
                <h5>Total Products</h5>
                <h3><?php echo number_format($totalProducts); ?></h3>
            </div>
        </div>

        <!-- Orders -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
            <div class="card-box bg-orders text-center">
                <div class="card-icon"><i class="fas fa-shopping-cart"></i></div>
                <h5>Total Orders</h5>
                <h3><?php echo number_format($totalOrders); ?></h3>
            </div>
        </div>

        <!-- Completed Orders -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
            <div class="card-box bg-completed text-center">
                <div class="card-icon"><i class="fas fa-check-circle"></i></div>
                <h5>Completed Orders</h5>
                <h3><?php echo number_format($completedOrders); ?></h3>
            </div>
        </div>

        <!-- Cancelled Orders -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
            <div class="card-box bg-cancelled text-center">
                <div class="card-icon"><i class="fas fa-times-circle"></i></div>
                <h5>Cancelled Orders</h5>
                <h3><?php echo number_format($cancelledOrders); ?></h3>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
            <div class="card-box bg-categories text-center">
                <div class="card-icon"><i class="fas fa-tags"></i></div>
                <h5>Categories</h5>
                <h3><?php echo number_format($totalCategories); ?></h3>
            </div>
        </div>

        <!-- Return Orders -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
            <div class="card-box bg-returns text-center">
                <div class="card-icon"><i class="fas fa-undo"></i></div>
                <h5>Return Orders</h5>
                <h3><?php echo number_format($returnOrders); ?></h3>
            </div>
        </div>
            <!-- Blogs -->
    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
        <div class="card-box bg-blog text-center">
            <div class="card-icon"><i class="fas fa-blog"></i></div>
            <h5>Blogs</h5>
            <h3><?= $totalBlog ?></h3>
        </div>
    </div>
    <!-- Comments -->
<div class="col-12 col-sm-6 col-lg-4 col-xl-2">
    <div class="card-box bg-comment text-center">
        <div class="card-icon"><i class="fas fa-comments"></i></div>
        <h5>Comments</h5>
        <h3><?= $totalComment ?></h3>
    </div>
</div>

<!-- Contact Messages -->
<div class="col-12 col-sm-6 col-lg-4 col-xl-2">
    <div class="card-box bg-contact text-center">
        <div class="card-icon"><i class="fas fa-envelope"></i></div>
        <h5>Contact</h5>
        <h3><?= $totalContact ?></h3>
    </div>
</div>

    </div>
</div>

</body>
</html>
