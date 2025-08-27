<?php
require_once 'config/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    redirect('admin-login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard | SSLG Election 2025</title>
  <link rel="stylesheet" href="public/styles/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    .admin-dashboard {
      min-height: 100vh;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      font-family: 'Inter', sans-serif;
    }

    .dashboard-header {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .dashboard-header .left-section {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .dashboard-header .logo {
      height: 50px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .dashboard-header h1 {
      color: white;
      margin: 0;
      font-weight: 600;
      font-size: clamp(1.2rem, 3vw, 1.8rem);
    }

    .admin-badge {
      background: linear-gradient(135deg, #ff6b6b, #ee5a24);
      color: white;
      padding: 0.3rem 0.8rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
      margin-left: 0.5rem;
    }

    .logout-btn {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: white;
      padding: 0.5rem 1.2rem;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
    }

    .logout-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: translateY(-2px);
    }

    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem;
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
      margin-bottom: 2rem;
    }

    .dashboard-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 2rem;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: all 0.3s ease;
    }

    .dashboard-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .card-header {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      margin-bottom: 1.5rem;
    }

    .card-icon {
      font-size: 2rem;
      background: linear-gradient(135deg, #8b0000, #ff6b6b);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .card-title {
      font-size: 1.4rem;
      font-weight: 600;
      color: #333;
      margin: 0;
    }

    .form-group {
      margin-bottom: 1.2rem;
    }

    .form-label {
      display: block;
      font-weight: 500;
      color: #555;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
    }

    .form-input {
      width: 100%;
      padding: 0.8rem 1rem;
      border: 2px solid #e1e8ed;
      border-radius: 10px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.8);
      box-sizing: border-box;
    }

    .form-input:focus {
      outline: none;
      border-color: #8b0000;
      box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
    }

    .btn-primary {
      background: linear-gradient(135deg, #8b0000, #a30000);
      color: white;
      border: none;
      padding: 1rem 2rem;
      border-radius: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      width: 100%;
      font-size: 1rem;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(139, 0, 0, 0.3);
    }

    .management-buttons {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1rem;
    }

    .management-btn {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      padding: 1rem 1.5rem;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      font-size: 1rem;
    }

    .btn-success {
      background: linear-gradient(135deg, #28a745, #20c997);
      color: white;
    }

    .btn-info {
      background: linear-gradient(135deg, #17a2b8, #007bff);
      color: white;
    }

    .btn-purple {
      background: linear-gradient(135deg, #6f42c1, #8e44ad);
      color: white;
    }

    .btn-warning {
      background: linear-gradient(135deg, #ffc107, #fd7e14);
      color: #333;
    }

    .management-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .stats-container {
      margin-top: 1rem;
      padding: 1.5rem;
      background: linear-gradient(135deg, rgba(139, 0, 0, 0.05), rgba(255, 215, 0, 0.05));
      border-radius: 12px;
      border-left: 4px solid #8b0000;
      display: none;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 1rem;
      margin-bottom: 1rem;
    }

    .stat-item {
      text-align: center;
    }

    .stat-number {
      font-size: 1.8rem;
      font-weight: 700;
      color: #8b0000;
      margin-bottom: 0.2rem;
    }

    .stat-label {
      font-size: 0.8rem;
      color: #666;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .message {
      margin-top: 1rem;
      padding: 0.8rem 1rem;
      border-radius: 8px;
      font-weight: 500;
      display: none;
    }

    .success-msg {
      background: rgba(40, 167, 69, 0.1);
      color: #28a745;
      border-left: 4px solid #28a745;
    }

    .error-msg {
      background: rgba(220, 53, 69, 0.1);
      color: #dc3545;
      border-left: 4px solid #dc3545;
    }

    @media (max-width: 768px) {
      .dashboard-grid {
        grid-template-columns: 1fr;
      }
      
      .dashboard-header {
        padding: 1rem;
      }
      
      .dashboard-container {
        padding: 1rem;
      }
    }
  </style>
</head>
<body class="admin-dashboard">
  <header class="dashboard-header">
    <div class="left-section">
      <img src="public/images/school-logo.png" alt="School Logo" class="logo" />
      <div>
        <h1>Admin Dashboard <span class="admin-badge">MASTER</span></h1>
      </div>
    </div>
    <button class="logout-btn" onclick="logout()">
      🚪 Logout
    </button>
  </header>

  <div class="dashboard-container">
    <div class="dashboard-grid">
      
      <!-- Partylist Management Card -->
      <div class="dashboard-card">
        <div class="card-header">
          <div class="card-icon">🏛️</div>
          <h2 class="card-title">Create Partylist Account</h2>
        </div>
        
        <form id="createPartylistForm">
          <div class="form-group">
            <label class="form-label" for="name">Partylist Name</label>
            <input type="text" id="name" class="form-input" placeholder="Enter partylist name" required />
          </div>

          <div class="form-group">
            <label class="form-label" for="username">Username</label>
            <input type="text" id="username" class="form-input" placeholder="Enter username" required />
          </div>

          <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" class="form-input" placeholder="Enter secure password" required />
          </div>

          <button type="submit" class="btn-primary">
            ✨ Create Account
          </button>
          
          <div id="formMessage" class="message"></div>
        </form>
      </div>
      
      <!-- Election Management Card -->
      <div class="dashboard-card">
        <div class="card-header">
          <div class="card-icon">🗳️</div>
          <h2 class="card-title">Election Management</h2>
        </div>
        
        <div class="management-buttons">
          <a href="tablet-voting.php" target="_blank" class="management-btn btn-success">
            📱 Open Voting Tablet
          </a>
          <button onclick="openVotingWindow()" class="management-btn btn-info">
            🖥️ Launch Fullscreen Voting
          </button>
          <a href="candidates.php" target="_blank" class="management-btn btn-purple">
            👥 View All Candidates
          </a>
          <button onclick="getVoteStats()" class="management-btn btn-warning">
            📊 Check Vote Count
          </button>
        </div>
        
        <div id="voteStats" class="stats-container">
          <!-- Vote statistics will appear here -->
        </div>
      </div>
      
    </div>
  </div>

  <script>
    function logout() {
      // Add loading state
      const logoutBtn = document.querySelector('.logout-btn');
      logoutBtn.innerHTML = '⏳ Logging out...';
      logoutBtn.style.pointerEvents = 'none';
      
      // Clear PHP session by redirecting to logout script
      setTimeout(() => {
        window.location.href = "logout.php?type=admin";
      }, 500);
    }
    
    function openVotingWindow() {
      // Open voting in fullscreen mode for tablets
      const votingWindow = window.open('tablet-voting.php', 'voting', 'fullscreen=yes,scrollbars=yes');
      if (!votingWindow) {
        alert('❌ Please allow popups and try again, or use the "Open Voting Tablet" link instead.');
      }
    }
    
    async function getVoteStats() {
      const statsBtn = event.target;
      const originalText = statsBtn.innerHTML;
      statsBtn.innerHTML = '⏳ Loading...';
      statsBtn.disabled = true;
      
      try {
        const response = await fetch('api/vote-stats.php');
        const stats = await response.json();
        
        const statsDiv = document.getElementById('voteStats');
        if (stats.success) {
          statsDiv.innerHTML = `
            <div class="stats-grid">
              <div class="stat-item">
                <div class="stat-number">${stats.total_votes || 0}</div>
                <div class="stat-label">Total Votes</div>
              </div>
              <div class="stat-item">
                <div class="stat-number">${stats.total_voters || 0}</div>
                <div class="stat-label">Unique Voters</div>
              </div>
              <div class="stat-item">
                <div class="stat-number">${stats.positions_count || 0}</div>
                <div class="stat-label">Positions</div>
              </div>
            </div>
            <div style="padding: 1rem; background: rgba(255,255,255,0.5); border-radius: 8px; margin-top: 1rem;">
              <strong>📅 Last Vote:</strong> ${stats.last_vote || 'No votes yet'}<br>
              <strong>🕒 Updated:</strong> ${new Date().toLocaleString()}
            </div>
          `;
          statsDiv.style.display = 'block';
          
          // Animate the stats
          setTimeout(() => {
            const statNumbers = statsDiv.querySelectorAll('.stat-number');
            statNumbers.forEach(num => {
              num.style.animation = 'countUp 0.6s ease-out';
            });
          }, 100);
          
        } else {
          statsDiv.innerHTML = '<div style="color: #dc3545; text-align: center; padding: 1rem;">❌ Error loading vote statistics</div>';
          statsDiv.style.display = 'block';
        }
      } catch (error) {
        console.error('Error:', error);
        const statsDiv = document.getElementById('voteStats');
        statsDiv.innerHTML = '<div style="color: #dc3545; text-align: center; padding: 1rem;">❌ Network error loading statistics</div>';
        statsDiv.style.display = 'block';
      } finally {
        statsBtn.innerHTML = originalText;
        statsBtn.disabled = false;
      }
    }

    document.getElementById("createPartylistForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      
      const submitBtn = e.target.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;
      const messageDiv = document.getElementById("formMessage");
      
      // Show loading state
      submitBtn.innerHTML = '⏳ Creating Account...';
      submitBtn.disabled = true;
      messageDiv.style.display = 'none';
      
      const name = document.getElementById("name").value;
      const username = document.getElementById("username").value;
      const password = document.getElementById("password").value;

      try {
        const res = await fetch("api/create-partylist.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ name, username, password })
        });

        const result = await res.json();

        if (result.success) {
          messageDiv.innerHTML = "✅ Partylist account created successfully!";
          messageDiv.className = "message success-msg";
          messageDiv.style.display = 'block';
          document.getElementById("createPartylistForm").reset();
          
          submitBtn.innerHTML = '✅ Account Created!';
          submitBtn.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
          
          setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.style.background = '';
            submitBtn.disabled = false;
          }, 2000);
        } else {
          throw new Error(result.message);
        }
      } catch (error) {
        messageDiv.innerHTML = "❌ " + (error.message || 'Failed to create account');
        messageDiv.className = "message error-msg";
        messageDiv.style.display = 'block';
        
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        // Shake animation for error
        document.querySelector('.dashboard-card').style.animation = 'shake 0.5s ease-in-out';
        setTimeout(() => {
          document.querySelector('.dashboard-card').style.animation = '';
        }, 500);
      }
    });
    
    // Add shake animation for errors
    const style = document.createElement('style');
    style.textContent = `
      @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
      }
      
      @keyframes countUp {
        from {
          transform: scale(0.8);
          opacity: 0;
        }
        to {
          transform: scale(1);
          opacity: 1;
        }
      }
    `;
    document.head.appendChild(style);
  </script>
</body>
</html>
