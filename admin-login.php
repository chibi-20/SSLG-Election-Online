<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Portal | SSLG Election 2025</title>
  <link rel="stylesheet" href="public/styles/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <img src="public/images/school-logo.png" alt="School Logo" class="logo" />
    <h1>🔐 Admin Portal</h1>
    <p class="tagline">Secure Election Management System</p>
  </header>

  <main class="login-main">
    <div class="login-box">
      <div style="text-align: center; margin-bottom: 2rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">👨‍💼</div>
        <h2 style="margin: 0; color: #8b0000;">Master Administrator</h2>
        <p style="color: #666; margin: 0.5rem 0 0 0;">Enter your credentials to access the control panel</p>
      </div>
      
      <form id="adminLoginForm">
        <div style="position: relative;">
          <input type="text" id="username" placeholder="👤 Administrator Username" required 
                 style="padding-left: 3rem;" />
        </div>
        
        <div style="position: relative;">
          <input type="password" id="password" placeholder="🔑 Password" required 
                 style="padding-left: 3rem;" />
        </div>
        
        <button type="submit" style="width: 100%; margin-top: 1rem;">
          🚀 Access Admin Panel
        </button>
        
        <div id="loginError" class="error-msg" style="display: none;"></div>
      </form>
      
      <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(139,0,0,0.1);">
        <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">Need to go back?</p>
        <a href="index.php" class="btn-secondary">
          🏠 Return to Homepage
        </a>
      </div>
    </div>
  </main>

  <script>
    document.getElementById("adminLoginForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      
      const submitBtn = e.target.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;
      const errorDiv = document.getElementById("loginError");
      
      // Show loading state
      submitBtn.innerHTML = '⏳ Authenticating...';
      submitBtn.disabled = true;
      errorDiv.style.display = 'none';
      
      const username = document.getElementById("username").value;
      const password = document.getElementById("password").value;

      try {
        const res = await fetch("api/admin-login.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ username, password })
        });

        const result = await res.json();
        
        if (result.success) {
          submitBtn.innerHTML = '✅ Access Granted!';
          submitBtn.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
          
          setTimeout(() => {
            window.location.href = "admin-dashboard.php";
          }, 1000);
        } else {
          throw new Error(result.message);
        }
      } catch (error) {
        errorDiv.textContent = '❌ ' + (error.message || 'Login failed. Please try again.');
        errorDiv.style.display = 'block';
        
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        // Shake animation for error
        document.querySelector('.login-box').style.animation = 'shake 0.5s ease-in-out';
        setTimeout(() => {
          document.querySelector('.login-box').style.animation = '';
        }, 500);
      }
    });
    
    // Add shake animation
    const style = document.createElement('style');
    style.textContent = `
      @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
      }
    `;
    document.head.appendChild(style);
  </script>
</body>
</html>
