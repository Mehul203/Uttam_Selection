<?php
session_start();
require 'vendor/autoload.php';
require 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$page = $_GET['step'] ?? 'email';

// Step 1: Send OTP to Email
if ($page === 'email' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email address.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            $_SESSION['error'] = "Email not registered.";
        } else {
            $otp = rand(100000, 999999);
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_otp'] = $otp;
            $_SESSION['reset_otp_expire'] = time() + 300;

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'uttamselection08@gmail.com';
                $mail->Password = 'xlbu ubcu dnmh pybl'; // App password
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('uttamselection08@gmail.com', 'Uttam Selection Team');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset OTP';
                $mail->Body = "Your OTP for password reset is <strong>$otp</strong>. It is valid for 5 minutes.";

                $mail->send();
                header('Location: forgot_password.php?step=verify');
                exit;
            } catch (Exception $e) {
                $_SESSION['error'] = "Failed to send OTP: " . $mail->ErrorInfo;
            }
        }
    }
}

// Step 2: Verify OTP or Resend OTP
if ($page === 'verify') {
    // Handle Resend
    if (isset($_GET['resend']) && isset($_SESSION['reset_email'])) {
        $otp = rand(100000, 999999);
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['reset_otp_expire'] = time() + 300;

        $email = $_SESSION['reset_email'];
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'uttamselection08@gmail.com';
            $mail->Password = 'xlbu ubcu dnmh pybl';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('Uttamselection08@gmail.com', 'Uttam Selection Team');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Resent OTP - Password Reset';
            $mail->Body = "Your new OTP is <strong>$otp</strong>. It is valid for 5 minutes.";

            $mail->send();
            $_SESSION['success'] = "OTP resent successfully.";
            header('Location: forgot_password.php?step=verify');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = "Failed to resend OTP: " . $mail->ErrorInfo;
        }
    }

    // Handle OTP Verification
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $entered = $_POST['otp'];
        if (time() > $_SESSION['reset_otp_expire']) {
            $_SESSION['error'] = "OTP expired.";
            header('Location: forgot_password.php?step=email');
            exit;
        } elseif ($entered == $_SESSION['reset_otp']) {
            $_SESSION['reset_verified'] = true;
            header('Location: forgot_password.php?step=reset');
            exit;
        } else {
            $_SESSION['error'] = "Invalid OTP.";
        }
    }
}

// Step 3: Reset Password
if ($page === 'reset' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['reset_verified']) || $_SESSION['reset_verified'] !== true) {
        echo "Access denied.";
        exit;
    }

    $email = $_SESSION['reset_email'];
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if (empty($password) || empty($confirm)) {
        $_SESSION['error'] = "All fields required.";
    } elseif ($password !== $confirm) {
        $_SESSION['error'] = "Passwords do not match.";
    } else {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed, $email);
        $stmt->execute();

        $_SESSION['success'] = "Password reset successful. Please login.";
        session_destroy();
        header("Location: login.php");
        exit;
    }
}

// FORM UI
function renderForm($step) {
    $error = $_SESSION['error'] ?? '';
    $success = $_SESSION['success'] ?? '';
    unset($_SESSION['error'], $_SESSION['success']);

   echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            width: 100%;
            max-width: 350px;
            padding: 20px;
        }
        .form-box {
            background: #fff;
            border: 1px solid #dbdbdb;
            padding: 30px;
            border-radius: 8px;
        }
        .form-box h2 {
            text-align: center;
            margin-bottom: 15px;
        }
        .form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form button {
            width: 100%;
            padding: 10px;
            background: #0095f6;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        .success {
            color: green;
            text-align: center;
            margin-bottom: 10px;
        }
        .resend {
            text-align: center;
            margin-top: 10px;
        }
        .resend a {
            color: #0095f6;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>';


    echo '<div class="container"><div class="form-box">';
    if ($error) echo "<div class='error'>$error</div>";
    if ($success) echo "<div class='success'>$success</div>";

    echo '<form method="POST" class="form">';
    if ($step === 'email') {
        echo '<h2>Reset Password</h2>
              <input type="email" name="email" placeholder="Enter your email" required>
              <button type="submit">Send OTP</button>';
    } elseif ($step === 'verify') {
        echo '<h2>Enter OTP</h2>
              <input type="text" name="otp" placeholder="Enter OTP" required>
              <button type="submit">Verify</button>
              <div class="resend"><a href="forgot_password.php?step=verify&resend=true">Resend OTP</a></div>';
    } elseif ($step === 'reset') {
        echo '<h2>New Password</h2>
              <input type="password" name="password" placeholder="New Password" required>
              <input type="password" name="confirm" placeholder="Confirm Password" required>
              <button type="submit">Reset Password</button>';
    }
    echo '</form></div></div></body></html>';
}

renderForm($page);
