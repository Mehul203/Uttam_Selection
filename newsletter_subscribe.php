<?php
// Include your existing database configuration file
try {
    include_once 'db.php'; // or whatever your database file is named
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database file not found. Please check if db.php exists.']);
    exit;
}

// Check if $pdo variable exists
if (!isset($pdo)) {
    echo json_encode(['success' => false, 'message' => 'Database connection variable not found. Please check your db.php file.']);
    exit;
}

// Test database connection and table
try {
    $test = $pdo->query("SELECT 1 FROM subscribers LIMIT 1");
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Subscribers table not found. Please create the table first.']);
    exit;
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
        exit;
    }
    
    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM subscribers WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'This email is already subscribed to our newsletter.']);
            exit;
        }
        
        // Insert new subscriber
        $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
        $stmt->execute([$email]);
        
        echo json_encode(['success' => true, 'message' => 'Thank you for subscribing to our newsletter!']);
        
    } catch(PDOException $e) {
        // Log the actual error for debugging (you can check error logs)
        error_log("Newsletter subscription error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error occurred. Please try again later.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>
