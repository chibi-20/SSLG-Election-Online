<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SSLG Election 2025 | Jacobo Z. Gonzales Memorial National High School</title>
  <link rel="stylesheet" href="public/styles/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <header>
    <img src="public/images/school-logo.png" alt="School Logo" class="logo" />
    <h1>🗳️ SSLG Election 2025</h1>
    <p class="tagline">✨ Empowering Student Leaders • Building Tomorrow Together</p>
  </header>

  <main class="homepage-main">
    <div class="homepage-buttons">
      <a href="candidates.php" class="home-btn card">
        <div style="text-align: center;">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">👥</div>
          <strong>Meet the Candidates</strong>
          <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem; opacity: 0.8;">Discover the future leaders</p>
        </div>
      </a>
      
      <a href="#results" class="home-btn card">
        <div style="text-align: center;">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">📊</div>
          <strong>Live Results</strong>
          <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem; opacity: 0.8;">Real-time election updates</p>
        </div>
      </a>
    </div>

    <section id="results" class="results-section">
      <h2>📈 Live Election Results</h2>
      
      <!-- Vote Statistics -->
      <div id="voteStats" class="vote-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 2rem 0;">
        <div class="stats-card">
          <div class="stats-number" id="totalVotes">0</div>
          <div class="stats-label">Total Votes</div>
        </div>
        <div class="stats-card">
          <div class="stats-number" id="totalVoters">0</div>
          <div class="stats-label">Total Voters</div>
        </div>
        <div class="stats-card">
          <div class="stats-number" id="lastUpdate">--</div>
          <div class="stats-label">Last Update</div>
        </div>
      </div>
      
      <!-- Position Results -->
      <div id="positionResults" style="margin: 2rem 0;">
        <div id="noResultsMessage" style="text-align: center; color: #666; font-style: italic; margin: 2rem 0;">
          <p>🚀 Real-time updates will appear here once voting begins!</p>
          <p>Check back during election day for live results.</p>
        </div>
      </div>
      
      <!-- Charts Container -->
      <div style="margin: 2rem 0;">
        <canvas id="resultsChart" style="max-height: 400px; width: 100%;"></canvas>
      </div>
      
      <!-- Recent Activity -->
      <div id="recentActivity" style="margin: 2rem 0;">
        <h3 style="color: #8b0000; margin-bottom: 1rem;">🔔 Recent Voting Activity</h3>
        <div id="recentVotesList" style="max-height: 200px; overflow-y: auto; background: rgba(255,255,255,0.9); border-radius: 10px; padding: 1rem;">
          <p style="text-align: center; color: #666;">No recent activity</p>
        </div>
      </div>
      
      <!-- Auto-refresh indicator -->
      <div style="text-align: center; margin-top: 1rem; font-size: 0.9rem; color: #666;">
        <span id="refreshIndicator">🔄 Auto-refreshing every 5 seconds...</span>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Jacobo Z. Gonzales Memorial National High School</p>
    <div style="margin-top: 20px; text-align: center; display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
      <a href="admin-login.php" style="font-size: 0.9rem; padding: 0.5rem 1rem; border-radius: 20px; background: rgba(255,255,255,0.1); text-decoration: none; color: #ffd700; transition: all 0.3s ease;">
        🔐 Admin Portal
      </a>
      <a href="partylist-login.php" style="font-size: 0.9rem; padding: 0.5rem 1rem; border-radius: 20px; background: rgba(255,255,255,0.1); text-decoration: none; color: #ffd700; transition: all 0.3s ease;">
        🏛️ Partylist Portal
      </a>
    </div>
  </footer>

  <script>
    let resultsChart = null;
    let refreshInterval = null;
    
    // Hidden voting access for school staff (Ctrl+Alt+V)
    document.addEventListener('keydown', (e) => {
      if (e.ctrlKey && e.altKey && e.key === 'v') {
        if (confirm('🗳️ Open voting tablet interface?\n\nThis should only be used by authorized school staff during the election.')) {
          window.open('tablet-voting.php', '_blank');
        }
      }
    });
    
    // Real-time results functionality
    async function fetchResults() {
      try {
        const response = await fetch('api/live-results.php');
        const data = await response.json();
        
        if (data.success) {
          updateVoteStats(data);
          updatePositionResults(data);
          updateChart(data);
          updateRecentActivity(data);
          updateRefreshIndicator(true);
        } else {
          console.error('Failed to fetch results:', data.message);
          updateRefreshIndicator(false);
        }
      } catch (error) {
        console.error('Error fetching results:', error);
        updateRefreshIndicator(false);
      }
    }
    
    function updateVoteStats(data) {
      document.getElementById('totalVotes').textContent = data.total_votes || 0;
      document.getElementById('totalVoters').textContent = data.total_voters || 0;
      
      const lastUpdate = data.last_update ? 
        new Date(data.last_update).toLocaleString() : 
        'No votes yet';
      document.getElementById('lastUpdate').textContent = lastUpdate;
    }
    
    function updatePositionResults(data) {
      const container = document.getElementById('positionResults');
      const noResultsMsg = document.getElementById('noResultsMessage');
      
      if (data.total_votes === 0) {
        noResultsMsg.style.display = 'block';
        container.innerHTML = '<div id="noResultsMessage" style="text-align: center; color: #666; font-style: italic; margin: 2rem 0;"><p>🚀 Real-time updates will appear here once voting begins!</p><p>Check back during election day for live results.</p></div>';
        return;
      }
      
      noResultsMsg.style.display = 'none';
      
      let html = '';
      Object.entries(data.results_by_position).forEach(([position, candidates]) => {
        if (candidates.length > 0) {
          html += `
            <div class="position-results" style="margin: 2rem 0; background: rgba(255,255,255,0.95); border-radius: 15px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
              <h3 style="color: #8b0000; margin-bottom: 1.5rem; border-bottom: 2px solid rgba(139,0,0,0.2); padding-bottom: 0.5rem;">
                ${getPositionEmoji(position)} ${position}
              </h3>
              <div style="display: grid; gap: 1rem;">
          `;
          
          candidates.forEach((candidate, index) => {
            const isLeading = index === 0 && candidate.vote_count > 0;
            const barWidth = candidates[0]?.vote_count > 0 ? 
              (candidate.vote_count / candidates[0].vote_count) * 100 : 0;
              
            html += `
              <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: ${isLeading ? 'linear-gradient(135deg, rgba(255,215,0,0.1), rgba(139,0,0,0.05))' : 'rgba(255,255,255,0.8)'}; border-radius: 10px; border-left: 4px solid ${isLeading ? '#ffd700' : '#ddd'};">
                <div style="flex: 1;">
                  <div style="font-weight: 600; color: #8b0000; font-size: 1.1rem;">${candidate.candidate_name}</div>
                  <div style="color: #666; font-size: 0.9rem;">${candidate.partylist_name}</div>
                </div>
                <div style="text-align: right; min-width: 80px;">
                  <div style="font-weight: 700; font-size: 1.2rem; color: #8b0000;">${candidate.vote_count}</div>
                  <div style="font-size: 0.8rem; color: #666;">${candidate.percentage || 0}%</div>
                </div>
                <div style="width: 100px; height: 8px; background: #f0f0f0; border-radius: 4px; overflow: hidden;">
                  <div style="width: ${barWidth}%; height: 100%; background: ${isLeading ? 'linear-gradient(90deg, #ffd700, #8b0000)' : '#8b0000'}; border-radius: 4px; transition: width 0.5s ease;"></div>
                </div>
              </div>
            `;
          });
          
          html += '</div></div>';
        }
      });
      
      container.innerHTML = html;
    }
    
    function updateChart(data) {
      const ctx = document.getElementById('resultsChart').getContext('2d');
      
      if (data.total_votes === 0) {
        if (resultsChart) {
          resultsChart.destroy();
          resultsChart = null;
        }
        return;
      }
      
      // Prepare chart data
      const chartData = {
        labels: [],
        datasets: [{
          label: 'Votes',
          data: [],
          backgroundColor: [],
          borderColor: [],
          borderWidth: 2
        }]
      };
      
      const colors = [
        '#8b0000', '#ffd700', '#4a90e2', '#50c878', '#ff6b6b', 
        '#9b59b6', '#f39c12', '#2ecc71', '#e74c3c', '#3498db'
      ];
      
      data.partylist_votes.forEach((partylist, index) => {
        if (partylist.total_votes > 0) {
          chartData.labels.push(partylist.partylist_name);
          chartData.datasets[0].data.push(partylist.total_votes);
          chartData.datasets[0].backgroundColor.push(colors[index % colors.length] + '80');
          chartData.datasets[0].borderColor.push(colors[index % colors.length]);
        }
      });
      
      if (resultsChart) {
        resultsChart.data = chartData;
        resultsChart.update('active');
      } else {
        resultsChart = new Chart(ctx, {
          type: 'doughnut',
          data: chartData,
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                position: 'bottom',
                labels: {
                  usePointStyle: true,
                  padding: 20,
                  font: {
                    size: 12
                  }
                }
              },
              tooltip: {
                callbacks: {
                  label: function(context) {
                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                    return `${context.label}: ${context.parsed} votes (${percentage}%)`;
                  }
                }
              }
            },
            animation: {
              animateRotate: true,
              duration: 1000
            }
          }
        });
      }
    }
    
    function updateRecentActivity(data) {
      const container = document.getElementById('recentVotesList');
      
      if (!data.recent_votes || data.recent_votes.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #666;">No recent activity</p>';
        return;
      }
      
      let html = '';
      data.recent_votes.forEach(vote => {
        const timeAgo = getTimeAgo(vote.voted_at);
        html += `
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">
            <div>
              <span style="font-weight: 600; color: #8b0000;">${vote.candidate_name}</span>
              <span style="color: #666;"> for ${vote.position}</span>
              <br>
              <small style="color: #999;">${vote.partylist_name}</small>
            </div>
            <small style="color: #666;">${timeAgo}</small>
          </div>
        `;
      });
      
      container.innerHTML = html;
    }
    
    function updateRefreshIndicator(success) {
      const indicator = document.getElementById('refreshIndicator');
      const now = new Date().toLocaleTimeString();
      
      if (success) {
        indicator.textContent = `🔄 Last updated: ${now} • Auto-refreshing...`;
        indicator.style.color = '#28a745';
      } else {
        indicator.textContent = `❌ Update failed at ${now} • Retrying...`;
        indicator.style.color = '#dc3545';
      }
    }
    
    function getPositionEmoji(position) {
      const emojis = {
        'President': '👑',
        'Vice President': '🥈',
        'Secretary': '📝',
        'Treasurer': '💰',
        'Auditor': '🔍',
        'Business Manager': '💼',
        'P.I.O': '📢'
      };
      return emojis[position] || '🏛️';
    }
    
    function getTimeAgo(dateString) {
      const now = new Date();
      const voteTime = new Date(dateString);
      const diffInSeconds = Math.floor((now - voteTime) / 1000);
      
      if (diffInSeconds < 60) return 'Just now';
      if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)}m ago`;
      if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)}h ago`;
      return voteTime.toLocaleDateString();
    }
    
    // Initialize and start auto-refresh
    document.addEventListener('DOMContentLoaded', () => {
      const resultsSection = document.querySelector('.results-section');
      resultsSection.style.opacity = '0';
      resultsSection.style.transform = 'translateY(20px)';
      
      setTimeout(() => {
        resultsSection.style.transition = 'all 0.8s ease';
        resultsSection.style.opacity = '1';
        resultsSection.style.transform = 'translateY(0)';
        
        // Start real-time updates
        fetchResults(); // Initial load
        refreshInterval = setInterval(fetchResults, 5000); // Update every 5 seconds
      }, 500);
    });
    
    // Cleanup on page unload
    window.addEventListener('beforeunload', () => {
      if (refreshInterval) {
        clearInterval(refreshInterval);
      }
    });
  </script>
</body>
</html>
