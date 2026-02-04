<?php
include 'db.php';

if (isset($_GET['query'])) {
    $search = mysqli_real_escape_string($conn, $_GET['query']);

    $sql = "SELECT * FROM products 
            WHERE name LIKE '%$search%' 
            OR description LIKE '%$search%' 
            OR color LIKE '%$search%' 
            OR size LIKE '%$search%'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div style='border:1px solid #ddd; padding:10px; margin-bottom:10px; display:flex; align-items:center; gap:10px;'>";
            echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' style='width:80px; height:80px; object-fit:cover;'>";
            echo "<div>";
            echo "<strong>" . htmlspecialchars($row['name']) . "</strong><br>";
            echo "₹" . htmlspecialchars($row['price']) . "<br>";
            echo "Color: " . htmlspecialchars($row['color']);
            echo "</div></div>";
        }
    } else {
        echo "<p>No products found.</p>";
    }
}
?>
