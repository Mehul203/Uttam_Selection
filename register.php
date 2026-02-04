<?php
session_start();
require 'vendor/autoload.php';
require 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$page = $_GET['step'] ?? 'email';

// Step 1: Send OTP
if ($page === 'email' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email address.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $_SESSION['error'] = "This email is already registered. Please log in.";
        } else {
            $otp = rand(100000, 999999);
            $_SESSION['reg_email'] = $email;
            $_SESSION['reg_otp'] = $otp;
            $_SESSION['reg_otp_expire'] = time() + 300;

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'uttamselection08@gmail.com';
                $mail->Password = 'xlbu ubcu dnmh pybl';
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('uttamselection08@gmail.com', 'Uttam Selection Team');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Your Uttam Selection OTP Code';
                $mail->Body = "Your OTP is <strong>$otp</strong>. It is valid for 5 minutes.";

                $mail->send();
                header('Location: ?step=verify');
                exit;
            } catch (Exception $e) {
                $_SESSION['error'] = "Failed to send OTP: " . $mail->ErrorInfo;
            }
        }
    }
}

// Step 1.5: Resend OTP
if ($page === 'verify' && isset($_GET['resend']) && isset($_SESSION['reg_email'])) {
    $otp = rand(100000, 999999);
    $_SESSION['reg_otp'] = $otp;
    $_SESSION['reg_otp_expire'] = time() + 300;
    $email = $_SESSION['reg_email'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'uttamselection08@gmail.com';
        $mail->Password = 'xlbu ubcu dnmh pybl';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('uttamselection08@gmail.com', 'Uttam Selection Team');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Resent OTP - Uttam Selection Signup';
        $mail->Body = "Your new OTP is <strong>$otp</strong>. It is valid for 5 minutes.";

        $mail->send();
        $_SESSION['success'] = "OTP resent successfully.";
        header('Location: ?step=verify');
        exit;
    } catch (Exception $e) {
        $_SESSION['error'] = "Failed to resend OTP: " . $mail->ErrorInfo;
    }
}

// Step 2: Verify OTP
if ($page === 'verify' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered = $_POST['otp'];
    $now = time();
    if ($now > $_SESSION['reg_otp_expire']) {
        $_SESSION['error'] = "OTP expired. Try again.";
        header('Location: ?step=email');
        exit;
    } elseif ($entered == $_SESSION['reg_otp']) {
        $_SESSION['verified'] = true;
        header('Location: ?step=create');
        exit;
    } else {
        $_SESSION['error'] = "Incorrect OTP.";
    }
}

// Step 3: Final Signup
if ($page === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['verified']) || $_SESSION['verified'] !== true) {
        echo "Access denied. Please verify your email.";
        exit;
    }

    $email = $_SESSION['reg_email'];
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if (empty($username) || empty($password) || empty($confirm)) {
        $_SESSION['error'] = "All fields are required.";
    } elseif ($password !== $confirm) {
        $_SESSION['error'] = "Passwords do not match.";
    } else {
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $checkEmail->store_result();

        $checkUsername = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $checkUsername->bind_param("s", $username);
        $checkUsername->execute();
        $checkUsername->store_result();

        if ($checkEmail->num_rows > 0) {
            $_SESSION['error'] = "Email already registered.";
        } elseif ($checkUsername->num_rows > 0) {
            $_SESSION['error'] = "Username already taken.";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed);
            $stmt->execute();
            $_SESSION['success'] = "Account created! Please log in.";
            session_destroy();
            header("Location: login.php");
            exit;
        }
    }
}

// UI
function getForm($step)
{
    $error = $_SESSION['error'] ?? '';
    $success = $_SESSION['success'] ?? '';
    unset($_SESSION['error'], $_SESSION['success']);

    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>Uttam Selection - Sign Up</title>';
    
    // Bootstrap 5 CDN
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>';
    
    // Font Awesome for icons
    echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';
    
    // Google Fonts
    echo '<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">';
    
    echo '<style>
* { 
    box-sizing: border-box; 
    margin: 0; 
    padding: 0; 
    font-family: "Poppins", "Segoe UI", sans-serif; 
}

body { 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    background-attachment: fixed;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow-x: hidden;
}

/* Animated background particles */
body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url("data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\'%3E%3Ccircle cx=\'30\' cy=\'30\' r=\'2\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    animation: float 20s ease-in-out infinite;
    z-index: -1;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.main-container {
    width: 100%;
    max-width: 450px;
    animation: slideInUp 0.8s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-box {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 40px 35px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.form-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}

.form-box::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.form-box:hover::before {
    left: 100%;
}

.logo { 
    text-align: center; 
    margin-bottom: 35px; 
    animation: fadeInDown 1s ease-out 0.2s both;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.logo-text {
    font-size: 28px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    display: inline-block;
    padding: 12px 20px;
    border-radius: 15px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.logo-text::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    border-radius: 2px;
}

.form {
    animation: fadeInUp 1s ease-out 0.4s both;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form .form-control {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 15px 20px;
    font-size: 16px;
    background: rgba(255, 255, 255, 0.8);
    transition: all 0.3s ease;
    margin-bottom: 20px;
    position: relative;
}

.form .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    background: rgba(255, 255, 255, 1);
    transform: translateY(-2px);
}

.form .form-control::placeholder {
    color: #6c757d;
    font-weight: 400;
}

/* Custom input group styling */
.input-group {
    position: relative;
    margin-bottom: 20px;
}

.input-group-text {
    background: linear-gradient(45deg, #667eea, #764ba2);
    border: 2px solid #e9ecef;
    border-right: none;
    color: white;
    font-weight: 500;
    padding: 15px 18px;
    border-radius: 12px 0 0 12px;
    transition: all 0.3s ease;
}

.input-group .form-control {
    border-left: none;
    border-radius: 0 12px 12px 0;
    margin-bottom: 0;
}

.input-group .form-control:focus {
    border-left: none;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.input-group .form-control:focus + .input-group-text,
.input-group:focus-within .input-group-text {
    background: linear-gradient(45deg, #5a6fd8, #6a4190);
    border-color: #667eea;
}

.input-group.focused .input-group-text {
    background: linear-gradient(45deg, #5a6fd8, #6a4190);
    transform: scale(1.02);
}

.btn-primary {
    background: linear-gradient(45deg, #667eea, #764ba2);
    border: none;
    border-radius: 12px;
    padding: 15px 30px;
    font-weight: 600;
    font-size: 16px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    width: 100%;
    margin-top: 10px;
}

.btn-primary:hover {
    background: linear-gradient(45deg, #5a6fd8, #6a4190);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.btn-primary:active {
    transform: translateY(0);
}

.btn-primary::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-primary:hover::before {
    left: 100%;
}

.signup-box { 
    text-align: center; 
    margin-top: 25px; 
    font-size: 15px;
    animation: fadeIn 1s ease-out 0.6s both;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.signup-box a { 
    color: #667eea; 
    text-decoration: none; 
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
}

.signup-box a:hover {
    color: #764ba2;
    text-decoration: none;
}

.signup-box a::after {
    content: "";
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    transition: width 0.3s ease;
}

.signup-box a:hover::after {
    width: 100%;
}

.alert {
    border-radius: 12px;
    border: none;
    padding: 15px 20px;
    margin-bottom: 20px;
    animation: slideInDown 0.5s ease-out;
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-danger {
    background: linear-gradient(45deg, #ff6b6b, #ee5a52);
    color: white;
}

.alert-success {
    background: linear-gradient(45deg, #51cf66, #40c057);
    color: white;
}

.resend { 
    text-align: center; 
    margin-top: 15px;
    animation: fadeIn 1s ease-out 0.8s both;
}

.resend a { 
    color: #667eea; 
    text-decoration: none; 
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
}

.resend a:hover {
    color: #764ba2;
    text-decoration: none;
}

.resend a::after {
    content: "";
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 1px;
    background: #667eea;
    transition: width 0.3s ease;
}

.resend a:hover::after {
    width: 100%;
}

/* Loading animation */
.loading {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: #fff;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Enhanced Responsive Design */
@media (max-width: 768px) {
    .main-container {
        max-width: 400px;
        padding: 0 15px;
    }
    
    .form-box {
        padding: 35px 25px;
        border-radius: 15px;
    }
    
    .logo-text {
        font-size: 24px;
        letter-spacing: 1px;
    }
    
    .form .form-control {
        padding: 12px 18px;
        font-size: 15px;
    }
    
    .btn-primary {
        padding: 12px 25px;
        font-size: 15px;
    }
}

@media (max-width: 576px) {
    body {
        padding: 15px;
    }
    
    .main-container {
        max-width: 100%;
    }
    
    .form-box {
        padding: 30px 20px;
        border-radius: 12px;
    }
    
    .logo-text {
        font-size: 22px;
        padding: 10px 15px;
    }
    
    .form .form-control {
        padding: 12px 15px;
        font-size: 14px;
        margin-bottom: 15px;
    }
    
    .btn-primary {
        padding: 12px 20px;
        font-size: 14px;
    }
    
    .signup-box {
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .form-box {
        padding: 25px 15px;
    }
    
    .logo-text {
        font-size: 20px;
        letter-spacing: 0.5px;
    }
    
    .form .form-control {
        padding: 10px 12px;
        font-size: 13px;
    }
    
    .btn-primary {
        padding: 10px 15px;
        font-size: 13px;
    }
    
    .signup-box {
        font-size: 13px;
    }
}

@media (max-width: 360px) {
    .form-box {
        padding: 20px 12px;
    }
    
    .logo-text {
        font-size: 18px;
    }
    
    .form .form-control {
        padding: 8px 10px;
        font-size: 12px;
    }
    
    .btn-primary {
        padding: 8px 12px;
        font-size: 12px;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .form-box {
        background: rgba(30, 30, 30, 0.95);
        border-color: rgba(255, 255, 255, 0.1);
    }
    
    .form .form-control {
        background: rgba(40, 40, 40, 0.8);
        border-color: #444;
        color: #fff;
    }
    
    .form .form-control:focus {
        background: rgba(40, 40, 40, 1);
        border-color: #667eea;
    }
    
    .form .form-control::placeholder {
        color: #aaa;
    }
}

/* High contrast mode */
@media (prefers-contrast: high) {
    .form-box {
        border: 2px solid #000;
    }
    
    .form .form-control {
        border: 2px solid #000;
    }
    
    .btn-primary {
        border: 2px solid #000;
    }
}

/* Reduced motion */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
    
    body::before {
        animation: none;
    }
}
</style>';


    echo '<div class="main-container">
        <div class="form-box">
            <div class="logo">
                <h1 class="logo-text">
                    <i class="fas fa-star me-2"></i>UTTAM <span>SELECTION</span>
                </h1>
            </div>';
    
    if ($error) echo "<div class='alert alert-danger' role='alert'><i class='fas fa-exclamation-triangle me-2'></i>$error</div>";
    if ($success) echo "<div class='alert alert-success' role='alert'><i class='fas fa-check-circle me-2'></i>$success</div>";

    echo '<form method="POST" class="form" id="registerForm">';
    if ($step === 'email') {
        echo '<div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email address" required />
                </div>
              </div>';
        echo '<button type="submit" class="btn btn-primary" id="submitBtn">
                <span class="btn-text">Send OTP</span>
                <span class="loading d-none"><i class="fas fa-spinner fa-spin"></i> Sending...</span>
              </button>';
    } elseif ($step === 'verify') {
        echo '<div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                    <input type="text" name="otp" class="form-control" placeholder="Enter 6-digit OTP" maxlength="6" required />
                </div>
              </div>';
        echo '<button type="submit" class="btn btn-primary" id="submitBtn">
                <span class="btn-text">Verify OTP</span>
                <span class="loading d-none"><i class="fas fa-spinner fa-spin"></i> Verifying...</span>
              </button>';
        echo '<div class="resend">
                <a href="?step=verify&resend=true" class="text-decoration-none">
                    <i class="fas fa-redo me-1"></i>Resend OTP
                </a>
              </div>';
    } elseif ($step === 'create') {
        echo '<div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Choose a username" required />
                </div>
              </div>';
        echo '<div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Create a password" required />
                </div>
              </div>';
        echo '<div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="confirm" class="form-control" placeholder="Confirm your password" required />
                </div>
              </div>';
        echo '<button type="submit" class="btn btn-primary" id="submitBtn">
                <span class="btn-text">Create Account</span>
                <span class="loading d-none"><i class="fas fa-spinner fa-spin"></i> Creating...</span>
              </button>';
    }
    echo '</form>';
    echo '<div class="signup-box">
            Already have an account? 
            <a href="login.php" class="text-decoration-none">
                <i class="fas fa-sign-in-alt me-1"></i>Log in
            </a>
          </div>';
    echo '</div></div>';
    
    // Add JavaScript for enhanced interactions
    echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("registerForm");
        const submitBtn = document.getElementById("submitBtn");
        const btnText = submitBtn.querySelector(".btn-text");
        const loading = submitBtn.querySelector(".loading");
        
        if (form && submitBtn) {
            form.addEventListener("submit", function() {
                btnText.classList.add("d-none");
                loading.classList.remove("d-none");
                submitBtn.disabled = true;
            });
        }
        
        // Add input focus animations
        const inputs = document.querySelectorAll(".form-control");
        inputs.forEach(input => {
            input.addEventListener("focus", function() {
                this.parentElement.classList.add("focused");
            });
            
            input.addEventListener("blur", function() {
                if (!this.value) {
                    this.parentElement.classList.remove("focused");
                }
            });
        });
        
        // Add input group focus animations
        const inputGroups = document.querySelectorAll(".input-group");
        inputGroups.forEach(group => {
            const input = group.querySelector(".form-control");
            if (input) {
                input.addEventListener("focus", function() {
                    group.classList.add("focused");
                });
                
                input.addEventListener("blur", function() {
                    group.classList.remove("focused");
                });
            }
        });
        
        // OTP input formatting
        const otpInput = document.querySelector("input[name=\'otp\']");
        if (otpInput) {
            otpInput.addEventListener("input", function() {
                this.value = this.value.replace(/[^0-9]/g, "");
            });
        }
        
        // Password strength indicator
        const passwordInput = document.querySelector("input[name=\'password\']");
        if (passwordInput) {
            passwordInput.addEventListener("input", function() {
                const strength = getPasswordStrength(this.value);
                updatePasswordStrength(strength);
            });
        }
    });
    
    function getPasswordStrength(password) {
        let strength = 0;
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        return strength;
    }
    
    function updatePasswordStrength(strength) {
        // This could be enhanced with a visual strength indicator
        console.log("Password strength:", strength);
    }
    </script>';
    
    echo '</body></html>';
}

getForm($page);
