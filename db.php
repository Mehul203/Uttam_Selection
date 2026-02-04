<?php
// Simple database connection file
// Update credentials if needed
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'uttam_db';

// MySQLi connection (existing)
$db = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($db && $db->connect_errno) {
  // You can log this error to a file if needed
  $db = null;
}
// Backward-compat alias so files using $conn continue to work
if (!isset($conn)) {
  $conn = $db;
}

// PDO connection (for newsletter subscription)
try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    $pdo = null;
}
?>
 
