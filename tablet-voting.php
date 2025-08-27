<?php
require_once 'config/config.php';

// Get all positions and candidates
try {
    $stmt = $db->prepare("
        SELECT DISTINCT position 
        FROM candidates 
        ORDER BY 
            CASE position
                WHEN 'President' THEN 1
                WHEN 'Vice President' THEN 2
                WHEN 'Secretary' THEN 3
                WHEN 'Treasurer' THEN 4
                WHEN 'Auditor' THEN 5
                WHEN 'Business Manager' THEN 6
                WHEN 'P.I.O' THEN 7
                ELSE 8
            END
    ");
    $stmt->execute();
    $positions = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Get all candidates grouped by position
    $candidates = [];
    foreach ($positions as $position) {
        $stmt = $db->prepare("
            SELECT c.*, p.name as partylist_name, p.logo as partylist_logo
            FROM candidates c
            JOIN partylists p ON c.partylist_id = p.id
            WHERE c.position = ?
            ORDER BY p.name, c.name
        ");
        $stmt->execute([$position]);
        $candidates[$position] = $stmt->fetchAll();
    }
    
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SSLG Election 2025 - Voting Tablet</title>
  <link rel="stylesheet" href="public/styles/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* Tablet-optimized styles */
    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      font-size: 1.1rem;
      user-select: none; /* Prevent text selection on tablets */
    }
    
    .voting-header {
      background: linear-gradient(135deg, rgba(139, 0, 0, 0.95), rgba(139, 0, 0, 0.9));
      color: white;
      padding: 1.5rem;
      text-align: center;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }
    
    .voting-container {
      max-width: 1000px;
      margin: 0 auto;
      padding: 2rem;
    }
    
    .position-section {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 2rem;
      margin: 2rem 0;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border-left: 6px solid #8b0000;
    }
    
    .position-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: #8b0000;
      margin-bottom: 1.5rem;
      text-align: center;
      border-bottom: 2px solid rgba(139, 0, 0, 0.2);
      padding-bottom: 1rem;
    }
    
    .candidates-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }
    
    .candidate-card {
      background: rgba(255, 255, 255, 0.9);
      border: 3px solid transparent;
      border-radius: 15px;
      padding: 1.5rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      min-height: 280px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    
    .candidate-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    .candidate-card.selected {
      border-color: #8b0000;
      background: linear-gradient(135deg, rgba(139, 0, 0, 0.05), rgba(255, 215, 0, 0.05));
      transform: translateY(-8px);
      box-shadow: 0 15px 40px rgba(139, 0, 0, 0.2);
    }
    
    .candidate-card.selected::before {
      content: '✓';
      position: absolute;
      top: 10px;
      right: 15px;
      background: #8b0000;
      color: white;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 1.2rem;
    }
    
    .candidate-photo {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      margin: 0 auto 1rem;
      border: 3px solid #ffd700;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    .candidate-name {
      font-size: 1.2rem;
      font-weight: 700;
      color: #8b0000;
      margin-bottom: 0.5rem;
    }
    
    .candidate-partylist {
      font-size: 0.9rem;
      color: #666;
      font-style: italic;
      margin-bottom: 0.5rem;
    }
    
    .candidate-achievements {
      font-size: 0.85rem;
      color: #555;
      line-height: 1.4;
      flex-grow: 1;
    }
    
    .submit-section {
      background: linear-gradient(135deg, rgba(139, 0, 0, 0.05), rgba(255, 215, 0, 0.05));
      border-radius: 20px;
      padding: 3rem;
      text-align: center;
      margin: 3rem 0;
      border: 2px solid rgba(139, 0, 0, 0.1);
    }
    
    .submit-btn {
      background: linear-gradient(135deg, #8b0000, #a30000);
      color: white;
      border: none;
      padding: 1.5rem 4rem;
      font-size: 1.3rem;
      font-weight: 700;
      border-radius: 50px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(139, 0, 0, 0.3);
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    
    .submit-btn:hover:not(:disabled) {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(139, 0, 0, 0.4);
    }
    
    .submit-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }
    
    .vote-summary {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      padding: 2rem;
      margin: 2rem 0;
      border-left: 4px solid #ffd700;
    }
    
    .vote-count {
      font-size: 1.1rem;
      color: #8b0000;
      font-weight: 600;
      margin-bottom: 1rem;
    }
    
    .back-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      background: rgba(255, 255, 255, 0.9);
      color: #8b0000;
      padding: 10px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 600;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }
    
    .back-btn:hover {
      background: white;
      transform: translateY(-2px);
    }
    
    /* Mobile/tablet specific adjustments */
    @media (max-width: 768px) {
      .voting-container {
        padding: 0.5rem;
      }
      
      .voting-header {
        padding: 1rem 0.5rem;
      }
      
      .voting-header h1 {
        font-size: 1.5rem;
      }
      
      .candidates-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
      
      .candidate-card {
        min-height: 250px;
        padding: 1rem;
      }
      
      .candidate-photo {
        width: 80px;
        height: 80px;
      }
      
      .submit-btn {
        padding: 1rem 2rem;
        font-size: 1rem;
        width: 100%;
        max-width: 300px;
        margin: 0 auto;
        display: block;
      }
      
      .back-btn {
        position: relative;
        top: auto;
        left: auto;
        margin: 1rem auto;
        display: block;
        width: fit-content;
      }
      
      .position-section {
        padding: 1.5rem 1rem;
        margin: 1rem 0;
      }
      
      .position-title {
        font-size: 1.4rem;
      }
      
      .vote-summary {
        padding: 1rem;
      }
      
      .submit-section {
        padding: 2rem 1rem;
      }
    }
    
    @media (max-width: 480px) {
      .voting-header h1 {
        font-size: 1.3rem;
        line-height: 1.2;
      }
      
      .voting-header p {
        font-size: 1rem;
      }
      
      .candidate-card {
        min-height: 220px;
        padding: 0.75rem;
      }
      
      .candidate-photo {
        width: 70px;
        height: 70px;
      }
      
      .candidate-name {
        font-size: 1rem;
      }
      
      .candidate-partylist {
        font-size: 0.8rem;
      }
      
      .candidate-achievements {
        font-size: 0.75rem;
      }
      
      .position-title {
        font-size: 1.2rem;
      }
      
      .submit-btn {
        padding: 1rem 1.5rem;
        font-size: 0.9rem;
      }
    }
    
    /* Landscape mobile optimizations */
    @media (max-height: 500px) and (orientation: landscape) {
      .voting-header {
        padding: 0.5rem;
      }
      
      .voting-header h1 {
        font-size: 1.2rem;
        margin-bottom: 0.25rem;
      }
      
      .voting-header p {
        font-size: 0.9rem;
        margin: 0;
      }
      
      .voting-container {
        padding: 0.5rem;
      }
      
      .position-section {
        padding: 1rem 0.5rem;
        margin: 0.5rem 0;
      }
      
      .candidates-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.5rem;
      }
      
      .candidate-card {
        min-height: 180px;
        padding: 0.5rem;
      }
    }
    
    /* Touch improvements */
    @media (hover: none) and (pointer: coarse) {
      .candidate-card {
        transform: none;
      }
      
      .candidate-card:active {
        transform: scale(0.98);
        transition: transform 0.1s ease;
      }
      
      .submit-btn:active {
        transform: scale(0.98);
      }
    }
  </style>
</head>
<body>
  <a href="index.php" class="back-btn">← Back to Home</a>
  
  <div class="voting-header">
    <h1>🗳️ SSLG Election 2025 - Voting Tablet</h1>
    <p style="margin: 0; font-size: 1.1rem; opacity: 0.9;">Select one candidate for each position</p>
  </div>

  <div class="voting-container">
    <form id="votingForm">
      <?php if (empty($candidates)): ?>
        <div class="position-section">
          <h2 style="text-align: center; color: #666;">No candidates available yet</h2>
          <p style="text-align: center;">Please wait for candidates to be added by the admin.</p>
        </div>
      <?php else: ?>
        <?php foreach ($positions as $position): ?>
          <?php if (!empty($candidates[$position])): ?>
            <div class="position-section">
              <h2 class="position-title">
                <?php 
                $positionEmojis = [
                    'President' => '👑',
                    'Vice President' => '🥈',
                    'Secretary' => '📝',
                    'Treasurer' => '💰',
                    'Auditor' => '🔍',
                    'Business Manager' => '💼',
                    'P.I.O' => '📢'
                ];
                echo ($positionEmojis[$position] ?? '🏛️') . ' ' . $position;
                ?>
              </h2>
              
              <div class="candidates-grid">
                <?php foreach ($candidates[$position] as $candidate): ?>
                  <div class="candidate-card" 
                       data-position="<?php echo htmlspecialchars($position); ?>" 
                       data-candidate-id="<?php echo $candidate['id']; ?>">
                    
                    <div>
                      <?php 
                      $photoPath = !empty($candidate['photo']) ? 
                          'public/candidate-photos/' . $candidate['photo'] : 
                          'public/images/default-candidate.jpg';
                      ?>
                      <img src="<?php echo $photoPath; ?>" 
                           alt="<?php echo htmlspecialchars($candidate['name']); ?>" 
                           class="candidate-photo"
                           onerror="this.src='public/images/default-candidate.jpg'">
                      
                      <div class="candidate-name"><?php echo htmlspecialchars($candidate['name']); ?></div>
                      <div class="candidate-partylist"><?php echo htmlspecialchars($candidate['partylist_name']); ?></div>
                    </div>
                    
                    <?php if (!empty($candidate['achievements'])): ?>
                      <div class="candidate-achievements">
                        <?php echo htmlspecialchars($candidate['achievements']); ?>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
        
        <div class="vote-summary">
          <div class="vote-count" id="voteCount">Selected: 0 of <?php echo count($positions); ?> positions</div>
          <div style="font-size: 0.9rem; color: #666;">
            Please make sure to vote for all positions before submitting.
          </div>
        </div>
        
        <div class="submit-section">
          <h3 style="color: #8b0000; margin-bottom: 1.5rem;">Ready to submit your vote?</h3>
          <p style="color: #666; margin-bottom: 2rem;">
            Once you submit, your choices cannot be changed. Please review your selections above.
          </p>
          <button type="submit" class="submit-btn" id="submitBtn" disabled>
            🗳️ Submit My Vote
          </button>
        </div>
      <?php endif; ?>
    </form>
  </div>

  <script>
    let selectedVotes = {};
    const totalPositions = <?php echo count($positions); ?>;
    
    // Handle candidate card clicks
    document.querySelectorAll('.candidate-card').forEach(card => {
      card.addEventListener('click', function() {
        const position = this.dataset.position;
        const candidateId = this.dataset.candidateId;
        
        // Remove selection from other cards in this position
        document.querySelectorAll(`[data-position="${position}"]`).forEach(c => {
          c.classList.remove('selected');
        });
        
        // Select this card
        this.classList.add('selected');
        selectedVotes[position] = candidateId;
        
        updateVoteCount();
      });
    });
    
    function updateVoteCount() {
      const selectedCount = Object.keys(selectedVotes).length;
      const voteCountEl = document.getElementById('voteCount');
      const submitBtn = document.getElementById('submitBtn');
      
      voteCountEl.textContent = `Selected: ${selectedCount} of ${totalPositions} positions`;
      
      if (selectedCount === totalPositions) {
        submitBtn.disabled = false;
        voteCountEl.style.color = '#28a745';
      } else {
        submitBtn.disabled = true;
        voteCountEl.style.color = '#8b0000';
      }
    }
    
    // Handle form submission
    document.getElementById('votingForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      if (Object.keys(selectedVotes).length !== totalPositions) {
        alert('Please select a candidate for each position before submitting.');
        return;
      }
      
      if (!confirm('Are you sure you want to submit your vote? This cannot be undone.')) {
        return;
      }
      
      const formData = new FormData();
      Object.entries(selectedVotes).forEach(([position, candidateId]) => {
        formData.append('votes[]', JSON.stringify({
          position: position,
          candidate_id: candidateId
        }));
      });
      
      // Submit votes
      fetch('api/submit-tablet-vote.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('✅ Your vote has been successfully submitted! Thank you for participating.');
          // Reset form for next voter
          selectedVotes = {};
          document.querySelectorAll('.candidate-card').forEach(card => {
            card.classList.remove('selected');
          });
          updateVoteCount();
          window.scrollTo(0, 0);
        } else {
          alert('❌ Error submitting vote: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('❌ Network error. Please check your connection and try again.');
      });
    });
    
    // Initial update
    updateVoteCount();
  </script>
</body>
</html>
