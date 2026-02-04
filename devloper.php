<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Developer Profile</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-color: #667eea;
      --secondary-color: #764ba2;
      --accent-color: #f093fb;
      --text-dark: #2d3748;
      --text-light: #718096;
      --bg-light: #f7fafc;
      --shadow-light: 0 4px 6px rgba(0, 0, 0, 0.05);
      --shadow-medium: 0 10px 25px rgba(0, 0, 0, 0.1);
      --shadow-heavy: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
      min-height: 100vh;
      padding: 20px 0;
      position: relative;
      overflow-x: hidden;
    }

    /* Animated background elements */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
      opacity: 0.3;
      z-index: -1;
      animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(1deg); }
    }

    .main-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
    }

    .profile-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 30px;
      box-shadow: var(--shadow-heavy);
      padding: 0;
      max-width: 900px;
      width: 100%;
      margin: 0 auto;
      overflow: hidden;
      position: relative;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .profile-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
    }

    .profile-header {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      padding: 40px 30px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .profile-header::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .profile-image {
      width: 200px;
      height: 250px;
      border-radius: 15px;
      object-fit: cover;
      margin: 0 auto 25px;
      border: 6px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      transition: all 0.4s ease;
      position: relative;
      z-index: 2;
    }

    .profile-image:hover {
      transform: scale(1.05) rotate(2deg);
      border-color: rgba(255, 255, 255, 0.6);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
    }

    .profile-name {
      font-size: 2.5rem;
      font-weight: 800;
      color: white;
      margin-bottom: 10px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
      position: relative;
      z-index: 2;
    }

    .profile-title {
      font-size: 1.3rem;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 20px;
      position: relative;
      z-index: 2;
    }

    .profile-description {
      color: rgba(255, 255, 255, 0.95);
      font-size: 1.1rem;
      line-height: 1.8;
      max-width: 600px;
      margin: 0 auto;
      position: relative;
      z-index: 2;
    }

    .profile-body {
      padding: 40px 30px;
    }

    .social-links {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin: 30px 0;
      flex-wrap: wrap;
    }

    .social-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      text-decoration: none;
      font-size: 1.5rem;
      transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: var(--shadow-light);
      position: relative;
      overflow: hidden;
    }

    .social-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.5s;
    }

    .social-link:hover::before {
      left: 100%;
    }

    .social-link:hover {
      transform: translateY(-5px) scale(1.1);
      box-shadow: var(--shadow-medium);
    }

    .social-link.github:hover { background: linear-gradient(135deg, #333, #000); }
    .social-link.linkedin:hover { background: linear-gradient(135deg, #0077b5, #005885); }
    .social-link.instagram:hover { background: linear-gradient(135deg, #e4405f, #c13584); }
    .social-link.email:hover { background: linear-gradient(135deg, #ea4335, #d33b2c); }
    .social-link.whatsapp:hover { background: linear-gradient(135deg, #25d366, #128c7e); }

    .info-section {
      background: var(--bg-light);
      border-radius: 20px;
      padding: 30px;
      margin-top: 30px;
      box-shadow: var(--shadow-light);
      transition: all 0.3s ease;
    }

    .info-section:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-medium);
    }

    .info-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 25px;
      text-align: center;
      position: relative;
    }

    .info-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 3px;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      border-radius: 2px;
    }

    .info-list {
      list-style: none;
      padding: 0;
    }

    .info-item {
      display: flex;
      align-items: center;
      padding: 15px 0;
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      position: relative;
    }

    .info-item:last-child {
      border-bottom: none;
    }

    .info-item:hover {
      background: rgba(102, 126, 234, 0.05);
      padding-left: 15px;
      border-radius: 10px;
    }

    .info-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      margin-right: 15px;
      font-size: 1rem;
      flex-shrink: 0;
    }

    .info-text {
      flex: 1;
      font-size: 1rem;
      color: var(--text-dark);
      font-weight: 500;
    }

    .info-label {
      font-weight: 600;
      color: var(--text-dark);
    }

    .info-value {
      color: var(--text-light);
      margin-left: 5px;
    }

    /* Enhanced Bootstrap Media Queries */
    @media (max-width: 1200px) {
      .main-container {
        padding: 15px;
      }
      .profile-card {
        max-width: 800px;
      }
      .profile-name {
        font-size: 2.2rem;
      }
    }

    @media (max-width: 992px) {
      .main-container {
        padding: 10px;
      }
      .profile-card {
        max-width: 700px;
      }
      .profile-header {
        padding: 30px 25px;
      }
      .profile-body {
        padding: 30px 25px;
      }
      .profile-image {
        width: 160px;
        height: 160px;
      }
      .profile-name {
        font-size: 2rem;
      }
      .profile-title {
        font-size: 1.2rem;
      }
      .social-links {
        gap: 15px;
      }
      .social-link {
        width: 55px;
        height: 55px;
        font-size: 1.3rem;
      }
    }

    @media (max-width: 768px) {
      .main-container {
        padding: 10px;
        min-height: 100vh;
        align-items: flex-start;
        padding-top: 20px;
      }
      .profile-card {
        border-radius: 25px;
      }
      .profile-header {
        padding: 25px 20px;
      }
      .profile-body {
        padding: 25px 20px;
      }
      .profile-image {
        width: 140px;
        height: 140px;
        border-width: 4px;
      }
      .profile-name {
        font-size: 1.8rem;
      }
      .profile-title {
        font-size: 1.1rem;
      }
      .profile-description {
        font-size: 1rem;
      }
      .social-links {
        gap: 12px;
        margin: 25px 0;
      }
      .social-link {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
      }
      .info-section {
        padding: 25px 20px;
        margin-top: 25px;
      }
      .info-title {
        font-size: 1.6rem;
      }
      .info-item {
        padding: 12px 0;
      }
      .info-icon {
        width: 35px;
        height: 35px;
        font-size: 0.9rem;
      }
      .info-text {
        font-size: 0.95rem;
      }
    }

    @media (max-width: 576px) {
      .main-container {
        padding: 5px;
        padding-top: 10px;
      }
      .profile-card {
        border-radius: 20px;
      }
      .profile-header {
        padding: 20px 15px;
      }
      .profile-body {
        padding: 20px 15px;
      }
      .profile-image {
        width: 120px;
        height: 120px;
        border-width: 3px;
      }
      .profile-name {
        font-size: 1.6rem;
      }
      .profile-title {
        font-size: 1rem;
      }
      .profile-description {
        font-size: 0.95rem;
        line-height: 1.6;
      }
      .social-links {
        gap: 10px;
        margin: 20px 0;
      }
      .social-link {
        width: 45px;
        height: 45px;
        font-size: 1.1rem;
      }
      .info-section {
        padding: 20px 15px;
        margin-top: 20px;
        border-radius: 15px;
      }
      .info-title {
        font-size: 1.4rem;
      }
      .info-item {
        padding: 10px 0;
        flex-direction: column;
        text-align: center;
      }
      .info-icon {
        width: 30px;
        height: 30px;
        font-size: 0.8rem;
        margin-right: 0;
        margin-bottom: 8px;
      }
      .info-text {
        font-size: 0.9rem;
      }
    }

    @media (max-width: 400px) {
      .main-container {
        padding: 5px;
        padding-top: 5px;
      }
      .profile-header {
        padding: 15px 10px;
      }
      .profile-body {
        padding: 15px 10px;
      }
      .profile-image {
        width: 100px;
        height: 100px;
      }
      .profile-name {
        font-size: 1.4rem;
      }
      .profile-title {
        font-size: 0.95rem;
      }
      .profile-description {
        font-size: 0.9rem;
      }
      .social-links {
        gap: 8px;
      }
      .social-link {
        width: 40px;
        height: 40px;
        font-size: 1rem;
      }
      .info-section {
        padding: 15px 10px;
      }
      .info-title {
        font-size: 1.2rem;
      }
    }

    /* Animation for page load */
    .profile-card {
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

    /* Smooth scrolling */
    html {
      scroll-behavior: smooth;
    }

    /* Focus styles for accessibility */
    .social-link:focus,
    .info-item:focus {
      outline: 2px solid var(--primary-color);
      outline-offset: 2px;
    }
  </style>
</head>
<body>
  <div class="main-container">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12">
          <div class="profile-card">
            <div class="profile-header">
              <img src="images/Mehul Profil Pic.jpg" alt="Developer Photo" class="profile-image">
              <h1 class="profile-name">Mehul Solanki</h1>
              <h2 class="profile-title">Full Stack Developer</h2>
              <p class="profile-description">
                Passionate about building modern web and mobile applications.  
                Skilled in PHP, Laravel, JavaScript, , and SQL.  
                Loves creating projects that help students and businesses grow.
              </p>
            </div>

            <div class="profile-body">
              <div class="social-links">
                <a href="https://github.com/Mehul203" target="_blank" class="social-link github" aria-label="GitHub">
                  <i class="fab fa-github"></i>
                </a>
                <a href="https://linkedin.com/in/solanki-mehul203" target="_blank" class="social-link linkedin" aria-label="LinkedIn">
                  <i class="fab fa-linkedin"></i>
                </a>
                <a href="https://instagram.com/m_b.solanki203" target="_blank" class="social-link instagram" aria-label="Instagram">
                  <i class="fab fa-instagram"></i>
                </a>
                <a href="mailto:smehul54321@gmail.com" class="social-link email" aria-label="Email">
                  <i class="fa fa-envelope"></i>
                </a>
                <a href="https://wa.me/919512149013" target="_blank" class="social-link whatsapp" aria-label="WhatsApp">
                  <i class="fab fa-whatsapp"></i>
                </a>
              </div>

              <div class="info-section">
                <h3 class="info-title">Developer Information</h3>
                <ul class="info-list">
                  <li class="info-item">
                    <div class="info-icon">
                      <i class="fa fa-envelope"></i>
                    </div>
                    <div class="info-text">
                      <span class="info-label">Email:</span>
                      <span class="info-value">smehul54321@gmail.com</span>
                    </div>
                  </li>
                  <li class="info-item">
                    <div class="info-icon">
                      <i class="fa fa-phone"></i>
                    </div>
                    <div class="info-text">
                      <span class="info-label">Phone:</span>
                      <span class="info-value">+91 95121 49013</span>
                    </div>
                  </li>
                  <li class="info-item">
                    <div class="info-icon">
                      <i class="fa fa-map-marker-alt"></i>
                    </div>
                    <div class="info-text">
                      <span class="info-label">Location:</span>
                      <span class="info-value">Pipardi-2, Palitana, Bhavnagar</span>
                    </div>
                  </li>
                  <li class="info-item">
                    <div class="info-icon">
                      <i class="fa fa-briefcase"></i>
                    </div>
                    <div class="info-text">
                      <span class="info-label">Experience:</span>
                      <span class="info-value">6+ Months</span>
                    </div>
                  </li>
                  <li class="info-item">
                    <div class="info-icon">
                      <i class="fa fa-code"></i>
                    </div>
                    <div class="info-text">
                      <span class="info-label">Specialization:</span>
                      <span class="info-value">Web Development, PHP, Laravel, Python, HTML, CSS, JavaScript, MySQL</span>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Custom JavaScript for enhanced interactions -->
  <script>
    // Add smooth animations on scroll
    document.addEventListener('DOMContentLoaded', function() {
      // Add intersection observer for animations
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, observerOptions);

      // Observe info items
      document.querySelectorAll('.info-item').forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'all 0.6s ease';
        observer.observe(item);
      });

      // Add click effects to social links
      document.querySelectorAll('.social-link').forEach(link => {
        link.addEventListener('click', function(e) {
          // Create ripple effect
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
      });
    });

    // Add CSS for ripple effect
    const style = document.createElement('style');
    style.textContent = `
      .social-link {
        position: relative;
        overflow: hidden;
      }
      .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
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
    document.head.appendChild(style);
  </script>
</body>
</html>