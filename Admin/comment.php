<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php'; // database connection

// Handle Approve/Reject/Delete Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] == 'approve') {
        $conn->query("UPDATE comments SET status='approved' WHERE id=$id");
    } elseif ($_GET['action'] == 'reject') {
        $conn->query("UPDATE comments SET status='rejected' WHERE id=$id");
    } elseif ($_GET['action'] == 'delete') {
        $conn->query("DELETE FROM comments WHERE id=$id");
    }
    header("Location: comment.php");
    exit();
}

// Fetch Comments from your table
$result = $conn->query("SELECT * FROM comments ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <!-- Custom Styles -->
    <style>
        body {
            background: #f8f9fa;
        }
        h2 {
            font-weight: 600;
            color: #343a40;
        }
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        .table th, .table td {
            vertical-align: middle;
            font-size: 14px;
        }
        .btn-sm {
            margin: 2px 0;
        }
        /* Media Queries */
        @media (max-width: 768px) {
            h2 {
                font-size: 1.5rem;
                text-align: center;
            }
            .table th, .table td {
                font-size: 12px;
                white-space: nowrap;
            }
        }
        @media (max-width: 576px) {
            .table-container {
                padding: 10px;
            }
            .table th, .table td {
                font-size: 11px;
            }
            .btn-sm {
                padding: 2px 5px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h2 class="mb-3"> Blog Comments</h2>
        <span class="badge bg-primary fs-6"><?= $result->num_rows ?> Total Comments</span>
    </div>

    <div class="table-container">
        <table class="table table-bordered table-hover table-striped">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Blog ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Comment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['blog_id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td class="text-start"><?= nl2br(htmlspecialchars($row['comment'])) ?></td>
                            <td>
                                <?php if ($row['status'] == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php elseif ($row['status'] == 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Rejected</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></td>
                            <td>
                                <?php if ($row['status'] != 'approved'): ?>
                                    <a href="?action=approve&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Approve</a>
                                <?php endif; ?>
                                <?php if ($row['status'] != 'rejected'): ?>
                                    <a href="?action=reject&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Reject</a>
                                <?php endif; ?>
                                <a href="?action=delete&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this comment?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">No comments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
