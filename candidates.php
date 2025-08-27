<?php
require_once 'config/config.php';

// Get all partylists with their candidates
try {
    $stmt = $db->prepare("
        SELECT p.id, p.name, p.logo, 
               c.id as candidate_id, c.name as candidate_name, c.position, c.achievements, c.photo
        FROM partylist_accounts p
        LEFT JOIN candidates c ON p.id = c.partylist_id
        ORDER BY p.name, c.position, c.name
    ");
    $stmt->execute();
    $results = $stmt->fetchAll();
    
    // Group results by partylist
    $partylists = [];
    foreach ($results as $row) {
        $partylistId = $row['id'];
        
        if (!isset($partylists[$partylistId])) {
            $partylists[$partylistId] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'logo' => $row['logo'],
                'candidates' => []
            ];
        }
        
        if ($row['candidate_id']) {
            $partylists[$partylistId]['candidates'][] = [
                'id' => $row['candidate_id'],
                'name' => $row['candidate_name'],
                'position' => $row['position'],
                'achievements' => $row['achievements'],
                'photo' => $row['photo']
            ];
        }
    }
    
} catch (PDOException $e) {
    $partylists = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Meet the Candidates | SSLG Election 2025</title>
  <link rel="stylesheet" href="public/styles/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    .fade-in {
      animation: fadeInUp 0.6s ease-out forwards;
      opacity: 0;
      transform: translateY(20px);
    }
    
    .fade-in:nth-child(1) { animation-delay: 0.1s; }
    .fade-in:nth-child(2) { animation-delay: 0.2s; }
    .fade-in:nth-child(3) { animation-delay: 0.3s; }
    .fade-in:nth-child(4) { animation-delay: 0.4s; }
    
    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .stats-card {
      background: linear-gradient(135deg, rgba(139, 0, 0, 0.05), rgba(255, 215, 0, 0.05));
      border-radius: 15px;
      padding: 1.5rem;
      text-align: center;
      margin: 1rem 0;
      border: 2px solid rgba(139, 0, 0, 0.1);
    }
    
    .stats-number {
      font-size: 2rem;
      font-weight: 700;
      color: #8b0000;
      margin-bottom: 0.5rem;
    }
  </style>
</head>
<body>
  <header>
    <img src="public/images/school-logo.png" alt="School Logo" class="logo" />
    <h1>👥 Meet the Candidates</h1>
    <p class="tagline">✨ Future Leaders • Grouped by Partylist</p>
    <div style="margin-top: 1rem;">
      <a href="index.php" class="btn-secondary">🏠 Back to Home</a>
    </div>
  </header>

  <main>
    <div class="stats-card fade-in">
      <div class="stats-number"><?php echo count($partylists); ?></div>
      <div>Registered Partylists</div>
    </div>

    <div id="partylist-container">
      <?php if (empty($partylists)): ?>
        <div class="card" style="text-align: center; padding: 4rem;">
          <div style="font-size: 4rem; margin-bottom: 1rem;">🗳️</div>
          <h2 style="color: #666;">No Candidates Yet</h2>
          <p style="color: #999; font-size: 1.1rem;">
            Candidates will appear here once partylists register their nominees.
          </p>
          <div style="margin-top: 2rem;">
            <a href="index.php" class="home-btn">
              � Return to Homepage
            </a>
          </div>
        </div>
      <?php else: ?>
        <?php $delay = 0; foreach ($partylists as $partylist): $delay += 0.1; ?>
          <div class="partylist-section fade-in" style="animation-delay: <?php echo $delay; ?>s;">
            <div class="partylist-header">
              <img src="<?php echo htmlspecialchars($partylist['logo'] ?: 'public/images/default.png'); ?>" 
                   alt="<?php echo htmlspecialchars($partylist['name']); ?>" class="partylist-logo" />
              <div>
                <h2 class="partylist-name">
                  🏛️ <?php echo htmlspecialchars($partylist['name']); ?>
                </h2>
                <div class="stats-card" style="display: inline-block; margin: 0; padding: 0.5rem 1rem;">
                  <strong><?php echo count($partylist['candidates']); ?></strong> Candidates
                </div>
              </div>
            </div>
            
            <?php if (empty($partylist['candidates'])): ?>
              <div style="text-align: center; padding: 3rem; background: rgba(139,0,0,0.02); border-radius: 15px; border: 2px dashed rgba(139,0,0,0.1);">
                <div style="font-size: 2rem; margin-bottom: 1rem;">👤</div>
                <p style="color: #666; font-style: italic; margin: 0;">
                  This partylist hasn't registered any candidates yet.
                </p>
              </div>
            <?php else: ?>
              <div class="candidates-grid">
                <?php foreach ($partylist['candidates'] as $candidate): ?>
                  <div class="candidate-card">
                    <img src="<?php echo htmlspecialchars($candidate['photo'] ?: 'public/images/default.png'); ?>" 
                         alt="<?php echo htmlspecialchars($candidate['name']); ?>" class="candidate-photo" />
                    
                    <div>
                      <div class="candidate-name">
                        <?php echo htmlspecialchars($candidate['name']); ?>
                      </div>
                      
                      <div class="candidate-position">
                        🎯 <?php echo htmlspecialchars($candidate['position']); ?>
                      </div>
                      
                      <?php if ($candidate['achievements']): ?>
                        <div class="candidate-achievements">
                          <strong>🏆 Achievements:</strong><br>
                          <?php echo nl2br(htmlspecialchars($candidate['achievements'])); ?>
                        </div>
                      <?php endif; ?>
                    </div>
                    
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(139,0,0,0.1); font-size: 0.8rem; color: #666;">
                      <em>Running under <?php echo htmlspecialchars($partylist['name']); ?></em>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Jacobo Z. Gonzales Memorial National High School</p>
    <p style="margin-top: 0.5rem; font-size: 0.9rem; opacity: 0.8;">
      🌟 Empowering Student Leadership • Building Tomorrow Together
    </p>
  </footer>

  <script>
    // Add stagger animation to candidates
    document.addEventListener('DOMContentLoaded', () => {
      const candidateCards = document.querySelectorAll('.candidate-card');
      candidateCards.forEach((card, index) => {
        card.style.animation = `fadeInUp 0.6s ease-out ${0.1 * index}s forwards`;
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
      });
    });
  </script>
</body>
</html>
