<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SSLG Voting - Student Login</title>
  <link rel="stylesheet" href="public/styles/style.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: maroon;
      color: white;
      padding: 1rem 2rem;
      text-align: center;
    }

    .logo {
      height: 60px;
      margin-bottom: 0.5rem;
    }

    main {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 70vh;
    }

    .login-box {
      background: white;
      padding: 2rem;
      border-radius: 0.5rem;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      max-width: 400px;
      width: 100%;
    }

    input {
      width: 100%;
      padding: 0.8rem;
      margin-top: 1rem;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 0.3rem;
    }

    button {
      width: 100%;
      padding: 0.8rem;
      margin-top: 1.5rem;
      background-color: gold;
      color: maroon;
      font-weight: bold;
      border: none;
      border-radius: 0.4rem;
      cursor: pointer;
    }

    .error-msg {
      color: red;
      text-align: center;
      margin-top: 1rem;
    }
  </style>
</head>
<body>
  <header>
    <img src="public/images/school-logo.png" alt="School Logo" class="logo" />
    <h1>Student Login</h1>
    <p>Enter your LRN to vote</p>
  </header>

  <main>
    <div class="login-box">
      <form id="studentLoginForm">
        <input type="text" id="lrn" placeholder="Enter your LRN" required />
        <button type="submit">Login</button>
        <p id="loginError" class="error-msg"></p>
      </form>
    </div>
  </main>

  <script>
    document.getElementById("studentLoginForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const lrn = document.getElementById("lrn").value;

      const res = await fetch("api/student-login.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ lrn })
      });

      const result = await res.json();
      if (result.success) {
        localStorage.setItem("studentName", result.studentName);
        window.location.href = "student-voting.php";
      } else {
        document.getElementById("loginError").textContent = result.message;
      }
    });
  </script>
</body>
</html>
