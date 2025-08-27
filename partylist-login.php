<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Partylist Login - SSLG 2025</title>
  <link rel="stylesheet" href="public/styles/style.css" />
  <style>
    .home-btn {
      margin-top: 2rem;
      background-color: white;
      color: maroon;
      font-weight: bold;
      border: 2px solid maroon;
      padding: 0.6rem 1.2rem;
      border-radius: 0.3rem;
      cursor: pointer;
    }

    .home-btn:hover {
      background-color: maroon;
      color: white;
    }

    .home-button-container {
      display: flex;
      justify-content: center;
      margin-bottom: 2rem;
    }
  </style>
</head>
<body>
  <header>
    <img src="public/images/school-logo.png" alt="School Logo" class="logo" />
    <h1>Partylist Login</h1>
  </header>

  <main class="login-main">
    <form id="loginForm" class="login-form">
      <label for="username">Username:</label>
      <input type="text" id="username" required />

      <label for="password">Password:</label>
      <input type="password" id="password" required />

      <button type="submit">Login</button>
      <p id="loginError" class="error-msg"></p>
    </form>
  </main>

  <!-- ✅ Bottom Home Button -->
  <div class="home-button-container">
   <button class="home-btn" onclick="window.location.href='index.php'">← Back to Home</button>
  </div>

  <script>
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const username = document.getElementById('username').value;
      const password = document.getElementById('password').value;

      const response = await fetch('api/partylist-login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username, password })
      });

      const result = await response.json();
      if (result.success) {
        localStorage.setItem("partylistId", result.partylistId);
        window.location.href = "partylist-dashboard.php";
      } else {
        document.getElementById('loginError').textContent = result.message;
      }
    });
  </script>
</body>
</html>
