<?php
require_once 'config/config.php';

// Check if student is logged in
if (!isset($_SESSION['student_lrn'])) {
    redirect('student-login.php');
}

$studentName = $_SESSION['student_name'];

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
            JOIN partylist_accounts p ON c.partylist_id = p.id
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
  <title>SSLG 2025 - Vote Now</title>
  <link rel="stylesheet" href="public/styles/style.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fdfdfd;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: maroon;
      color: white;
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .logo {
      height: 55px;
    }

    main {
      padding: 2rem;
      max-width: 800px;
      margin: auto;
    }

    h2 {
      color: maroon;
      border-bottom: 2px solid gold;
      padding-bottom: 0.3rem;
    }

    .position-section {
      margin-top: 2rem;
    }

    .candidates-list {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-top: 1rem;
    }

    .candidate-card {
      background: white;
      border: 2px solid #ddd;
      border-radius: 0.5rem;
      padding: 1rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s;
      min-width: 180px;
      position: relative;
    }

    .candidate-card:hover {
      border-color: gold;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .candidate-card.selected {
      border-color: maroon;
      background-color: #fff5f5;
    }

    .candidate-photo {
      height: 80px;
      width: 80px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 0.5rem;
      border: 2px solid gold;
      background: #f0f0f0;
    }

    .candidate-name {
      font-weight: bold;
      color: maroon;
      margin-bottom: 0.3rem;
    }

    .partylist-name {
      font-size: 0.8rem;
      color: #666;
      font-style: italic;
    }

    .submit-section {
      margin-top: 3rem;
      text-align: center;
      padding: 2rem;
      background: #f9f9f9;
      border-radius: 0.5rem;
    }

    .submit-btn {
      background-color: maroon;
      color: white;
      padding: 1rem 2rem;
      font-size: 1.2rem;
      font-weight: bold;
      border: none;
      border-radius: 0.5rem;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .submit-btn:hover {
      background-color: #b30000;
    }

    .submit-btn:disabled {
      background-color: #ccc;
      cursor: not-allowed;
    }

    .logout-btn {
      background-color: white;
      color: maroon;
      font-weight: bold;
      padding: 0.4rem 0.9rem;
      font-size: 0.9rem;
      border: 2px solid gold;
      border-radius: 0.4rem;
      cursor: pointer;
    }

    .logout-btn:hover {
      background-color: gold;
      color: maroon;
    }

    .student-info {
      background: #fff;
      padding: 1rem;
      border-radius: 0.5rem;
      margin-bottom: 2rem;
      border-left: 4px solid maroon;
    }
  </style>
</head>
<body>
  <header>
    <div style="display: flex; align-items: center; gap: 1rem;">
      <img src="public/images/school-logo.png" alt="School Logo" class="logo" />
      <h1>SSLG 2025 Voting</h1>
    </div>
    <button class="logout-btn" onclick="logout()">Logout</button>
  </header>

  <main>
    <div class="student-info">
      <h3 style="margin: 0; color: maroon;">Welcome, <?php echo htmlspecialchars($studentName); ?>!</h3>
      <p style="margin: 0.5rem 0 0 0; color: #666;">Please select one candidate for each position.</p>
    </div>

    <form id="ballotForm">
      <?php foreach ($positions as $position): ?>
        <div class="position-section">
          <h2><?php echo htmlspecialchars($position); ?></h2>
          <div class="candidates-list">
            <?php foreach ($candidates[$position] as $candidate): ?>
              <div class="candidate-card" onclick="selectCandidate('<?php echo $position; ?>', <?php echo $candidate['id']; ?>, this)">
                <img src="<?php echo htmlspecialchars($candidate['photo'] ?: 'public/images/default.png'); ?>" 
                     alt="<?php echo htmlspecialchars($candidate['name']); ?>" class="candidate-photo" />
                <div class="candidate-name"><?php echo htmlspecialchars($candidate['name']); ?></div>
                <div class="partylist-name"><?php echo htmlspecialchars($candidate['partylist_name']); ?></div>
                <input type="radio" name="<?php echo htmlspecialchars($position); ?>" value="<?php echo $candidate['id']; ?>" style="display: none;" />
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <div class="submit-section">
        <button type="submit" class="submit-btn" id="submitBtn">Submit My Vote</button>
        <p style="color: #666; margin-top: 1rem;">
          Make sure you have selected candidates for all positions before submitting.
        </p>
      </div>
    </form>
  </main>

  <script>
    const selectedVotes = {};
    
    function selectCandidate(position, candidateId, cardElement) {
      // Remove selection from other cards in this position
      const positionCards = cardElement.parentElement.querySelectorAll('.candidate-card');
      positionCards.forEach(card => card.classList.remove('selected'));
      
      // Select this card
      cardElement.classList.add('selected');
      
      // Update the hidden radio button
      const radio = cardElement.querySelector('input[type="radio"]');
      radio.checked = true;
      
      // Track the selection
      selectedVotes[position] = candidateId;
      
      // Check if all positions are filled
      updateSubmitButton();
    }
    
    function updateSubmitButton() {
      const requiredPositions = <?php echo json_encode($positions); ?>;
      const submitBtn = document.getElementById('submitBtn');
      
      const allSelected = requiredPositions.every(position => selectedVotes[position]);
      submitBtn.disabled = !allSelected;
      
      if (allSelected) {
        submitBtn.textContent = 'Submit My Vote';
      } else {
        submitBtn.textContent = `Select candidates for all positions (${Object.keys(selectedVotes).length}/${requiredPositions.length})`;
      }
    }
    
    function logout() {
      window.location.href = "logout.php?type=student";
    }
    
    document.getElementById('ballotForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      
      if (!confirm('Are you sure you want to submit your vote? This action cannot be undone.')) {
        return;
      }
      
      const formData = new FormData(e.target);
      const votes = {};
      
      for (let [position, candidateId] of formData.entries()) {
        votes[position] = candidateId;
      }
      
      try {
        const response = await fetch('api/submit-vote.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ votes })
        });
        
        const result = await response.json();
        
        if (result.success) {
          alert('Thank you for voting! Your vote has been submitted successfully.');
          window.location.href = 'index.php';
        } else {
          alert('Error submitting vote: ' + result.message);
        }
      } catch (error) {
        alert('Error submitting vote. Please try again.');
      }
    });
    
    // Initialize submit button state
    updateSubmitButton();
  </script>
</body>
</html>
