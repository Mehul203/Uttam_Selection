<?php
include 'db.php'; // ✅ Database connection include

// Insert notification jab page load ho (test ke liye)
if (isset($_GET['add'])) {
    $msg = $conn->real_escape_string("New project has been added!");
    $conn->query("INSERT INTO notifications (message) VALUES ('$msg')");
    echo "<p>Notification added!</p>";
}

// AJAX: Get notifications
if (isset($_GET['action']) && $_GET['action'] === "get_notifications") {
    header("Content-Type: application/json");
    $result = $conn->query("SELECT * FROM notifications WHERE is_read = 0 ORDER BY created_at DESC");
    $notifications = [];
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
    echo json_encode($notifications);
    exit;
}

// AJAX: Mark notifications as read
if (isset($_GET['action']) && $_GET['action'] === "mark_read") {
    $conn->query("UPDATE notifications SET is_read = 1 WHERE is_read = 0");
    echo "OK";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Notification Example</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container text-center py-5">
        <h2 class="mb-4">🔔 Welcome to My Website</h2>
        <a href="?add=1" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Add Notification (Test)
        </a>
    </div>

    <script>
    // ✅ Ask for permission first time
    if ("Notification" in window && Notification.permission === "default") {
        Notification.requestPermission().then(permission => {
            console.log("Notification permission:", permission);
        });
    }

    function showSystemNotification(message) {
        if ("Notification" in window && Notification.permission === "granted") {
            new Notification("🔔 New Notification", {
                body: message,
                icon: "https://cdn-icons-png.flaticon.com/512/3602/3602145.png" // optional icon
            });
            // System automatically plays default sound 🔊
        }
    }

    function fetchNotifications() {
        fetch('?action=get_notifications')
        .then(res => res.json())
        .then(data => {
            if (data.length > 0) {
                data.forEach(n => showSystemNotification(n.message));
                fetch('?action=mark_read');
            }
        })
        .catch(err => console.error(err));
    }

    // Auto check every 5 seconds
    setInterval(fetchNotifications, 5000);
    </script>
</body>
</html>
