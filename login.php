<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $username, $hashed_password);
            $stmt->fetch();
            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                $_SESSION['success'] = "Login successful!";
                header("Location: index.php");
                exit;
            } else {
                $_SESSION['error'] = "Incorrect password.";
            }
        } else {
            $_SESSION['error'] = "User not found.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Uttam Selection - Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  <style>
  * {
      box-sizing: border-box;
  }

  body { 
      background: linear-gradient(135deg, #74ABE2, #5563DE, #9B59B6); 
      background-size: 400% 400%;
      animation: gradientShift 8s ease infinite;
      display: flex; justify-content: center; align-items: center; 
      height: 100vh; padding: 10px; overflow: hidden;
      margin: 0;
      font-family: 'Poppins', sans-serif;
  }

  @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
  }

  .container {
      width: 100%; max-width: 380px;
      animation: containerFadeIn 1s ease-out;
  }

  @keyframes containerFadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
  }

  .form-box {
      background: rgba(255, 255, 255, 0.95); 
      backdrop-filter: blur(10px);
      padding: 40px 30px; 
      border-radius: 20px; 
      box-shadow: 0 15px 35px rgba(0,0,0,0.1), 0 5px 15px rgba(0,0,0,0.07);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transform: translateY(50px);
      opacity: 0;
      animation: formSlideUp 1.2s ease-out 0.3s forwards;
  }

  @keyframes formSlideUp {
      to { 
          transform: translateY(0); 
          opacity: 1; 
      }
  }

  .logo { 
      text-align: center; 
      margin-bottom: 30px;
      animation: logoBounce 1.5s ease-out 0.8s both;
  }

  @keyframes logoBounce {
      0% { transform: scale(0.3); opacity: 0; }
      50% { transform: scale(1.05); }
      70% { transform: scale(0.9); }
      100% { transform: scale(1); opacity: 1; }
  }

  .logo-text { 
      font-size: 28px; 
      font-weight: 700; 
      font-family: 'Poppins', sans-serif; 
      color: linear-gradient(45deg, #667eea, #764ba2);; 
      letter-spacing: 1px; 
      text-transform: uppercase; 
      text-decoration: none;
      display: inline-block;
      transition: all 0.3s ease;
  }

  .logo-text:hover {
      transform: scale(1.05);
      text-shadow: 0 0 20px rgba(0, 123, 255, 0.5);
  }

  .logo-text span { 
      font-weight: 600; 
      color: linear-gradient(45deg, #667eea, #764ba2);;
      animation: colorShift 3s ease-in-out infinite;
  }

  @keyframes colorShift {
      0%, 100% { color:linear-gradient(45deg, #667eea, #764ba2);; }
      50% { color: linear-gradient(45deg, #667eea, #764ba2);; }
  }

  .form {
      animation: formElementsSlide 1s ease-out 1.2s both;
  }

  @keyframes formElementsSlide {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
  }

  .form input {
      width: 100%; 
      padding: 15px 20px; 
      margin-bottom: 20px;
      border: 2px solid #e1e8ed; 
      border-radius: 12px; 
      background: rgba(255, 255, 255, 0.8); 
      font-size: 15px; 
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      animation: inputSlideIn 0.6s ease-out both;
  }

  .form input:nth-child(1) { animation-delay: 1.4s; }
  .form input:nth-child(2) { animation-delay: 1.6s; }

  @keyframes inputSlideIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
  }

  .form input:focus { 
      border-color: #5563DE; 
      outline: none; 
      background: #fff; 
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(85, 99, 222, 0.15);
  }

  .form input::placeholder {
      transition: all 0.3s ease;
  }

  .form input:focus::placeholder {
      transform: translateY(-20px);
      opacity: 0;
  }

  .form button {
      width: 100%; 
      padding: 15px; 
      background: linear-gradient(135deg, #5563DE, #4450b5);
      color: white; 
      border: none; 
      border-radius: 12px; 
      font-weight: 600; 
      cursor: pointer; 
      font-size: 16px; 
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      animation: buttonSlideIn 0.6s ease-out 1.8s both;
  }

  @keyframes buttonSlideIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
  }

  .form button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
  }

  .form button:hover::before {
      left: 100%;
  }

  .form button:hover { 
      background: linear-gradient(135deg, #4450b5, #3a4299);
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(85, 99, 222, 0.3);
  }

  .form button:active {
      transform: translateY(0);
      box-shadow: 0 5px 15px rgba(85, 99, 222, 0.2);
  }

  .forgot { 
      display: block; 
      text-align: center; 
      color: #5563DE; 
      font-size: 13px; 
      margin-top: 15px; 
      text-decoration: none;
      transition: all 0.3s ease;
      animation: linkFadeIn 0.6s ease-out 2s both;
  }

  @keyframes linkFadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
  }

  .forgot:hover {
      color: #4450b5;
      transform: translateY(-1px);
  }

  .signup-box { 
      text-align: center; 
      margin-top: 25px; 
      font-size: 14px;
      animation: signupFadeIn 0.6s ease-out 2.2s both;
  }

  @keyframes signupFadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
  }

  .signup-box a { 
      color: #5563DE; 
      text-decoration: none; 
      font-weight: 600;
      transition: all 0.3s ease;
  }

  .signup-box a:hover {
      color: #4450b5;
      text-decoration: underline;
  }

  .error { 
      color: #e74c3c; 
      text-align: center; 
      margin-bottom: 15px; 
      font-size: 14px;
      padding: 10px;
      background: rgba(231, 76, 60, 0.1);
      border-radius: 8px;
      border-left: 4px solid #e74c3c;
      animation: errorSlideIn 0.5s ease-out;
  }

  @keyframes errorSlideIn {
      from { opacity: 0; transform: translateX(-20px); }
      to { opacity: 1; transform: translateX(0); }
  }

  .success { 
      color: #27ae60; 
      text-align: center; 
      margin-bottom: 15px; 
      font-size: 14px;
      padding: 10px;
      background: rgba(39, 174, 96, 0.1);
      border-radius: 8px;
      border-left: 4px solid #27ae60;
      animation: successSlideIn 0.5s ease-out;
  }

  @keyframes successSlideIn {
      from { opacity: 0; transform: translateX(20px); }
      to { opacity: 1; transform: translateX(0); }
  }

  /* Loading animation for button */
  .form button.loading {
      pointer-events: none;
      opacity: 0.7;
  }

  .form button.loading::after {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      top: 50%;
      left: 50%;
      margin-left: -10px;
      margin-top: -10px;
      border: 2px solid #ffffff;
      border-radius: 50%;
      border-top-color: transparent;
      animation: spin 1s linear infinite;
  }

  @keyframes spin {
      to { transform: rotate(360deg); }
  }

  /* Responsive */
  @media (max-width: 480px) {
      .form-box { padding: 30px 20px; }
      .logo-text { font-size: 24px; }
      .form input, .form button { font-size: 14px; padding: 12px; }
  }

  /* Floating particles animation */
  .particles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
  }

  .particle {
      position: absolute;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      animation: float 6s ease-in-out infinite;
  }

  @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.7; }
      50% { transform: translateY(-20px) rotate(180deg); opacity: 1; }
  }

  
</style>


</head>
<body>
  <!-- Floating particles -->
  <div class="particles" id="particles"></div>
  
  <div class="container">
    <div class="form-box">
      <div class="logo">
        <a href="index.php" class="logo-text">UTTAM <span>SELECTION</span></a>
      </div>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
      <?php endif; ?>

      <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <form method="POST" class="form">
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Log In</button>
        <a href="forgot_password.php" class="forgot">Forgot password?</a>
      </form>

      <div class="signup-box">
        Don't have an account? <a href="register.php">Sign up</a>
      </div>
    </div>
  </div>

  <script>
    // Create floating particles
    function createParticles() {
      const particlesContainer = document.getElementById('particles');
      const particleCount = 15;
      
      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        
        // Random size between 2px and 6px
        const size = Math.random() * 4 + 2;
        particle.style.width = size + 'px';
        particle.style.height = size + 'px';
        
        // Random position
        particle.style.left = Math.random() * 100 + '%';
        particle.style.top = Math.random() * 100 + '%';
        
        // Random animation delay
        particle.style.animationDelay = Math.random() * 6 + 's';
        particle.style.animationDuration = (Math.random() * 4 + 4) + 's';
        
        particlesContainer.appendChild(particle);
      }
    }

    // Add loading animation to login button
    function addLoadingAnimation() {
      const form = document.querySelector('.form');
      const submitButton = form.querySelector('button[type="submit"]');
      
      form.addEventListener('submit', function(e) {
        submitButton.classList.add('loading');
        submitButton.textContent = '';
      });
    }

    // Add input focus animations
    function addInputAnimations() {
      const inputs = document.querySelectorAll('.form input');
      
      inputs.forEach(input => {
        input.addEventListener('focus', function() {
          this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
          if (!this.value) {
            this.parentElement.classList.remove('focused');
          }
        });
      });
    }

    // Add ripple effect to button
    function addRippleEffect() {
      const button = document.querySelector('.form button');
      
      button.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => {
          ripple.remove();
        }, 600);
      });
    }

    // Add CSS for ripple effect
    const rippleCSS = `
      .form button {
        position: relative;
        overflow: hidden;
      }
      
      .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        pointer-events: none;
      }
      
      @keyframes ripple-animation {
        to {
          transform: scale(4);
          opacity: 0;
        }
      }
    `;
    
    const style = document.createElement('style');
    style.textContent = rippleCSS;
    document.head.appendChild(style);

    // Initialize all animations when page loads
    document.addEventListener('DOMContentLoaded', function() {
      createParticles();
      addLoadingAnimation();
      addInputAnimations();
      addRippleEffect();
      
      // Add entrance animation to error/success messages
      const messages = document.querySelectorAll('.error, .success');
      messages.forEach((message, index) => {
        message.style.animationDelay = (index * 0.1) + 's';
      });
    });

    // Add keyboard navigation enhancement
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
        const inputs = Array.from(document.querySelectorAll('.form input'));
        const currentIndex = inputs.indexOf(e.target);
        
        if (currentIndex < inputs.length - 1) {
          e.preventDefault();
          inputs[currentIndex + 1].focus();
        }
      }
    });
  </script>
</body>
</html>
