<?php
require_once 'config/config.php';

// Check if partylist is logged in
if (!isset($_SESSION['partylist_id'])) {
    redirect('partylist-login.php');
}

$partylistId = $_SESSION['partylist_id'];

// Get partylist info
try {
    $stmt = $db->prepare("SELECT name, logo FROM partylist_accounts WHERE id = ?");
    $stmt->execute([$partylistId]);
    $partylistInfo = $stmt->fetch();
    
    if (!$partylistInfo) {
        redirect('partylist-login.php');
    }
    
    // Get candidates for this partylist
    $stmt = $db->prepare("SELECT * FROM candidates WHERE partylist_id = ?");
    $stmt->execute([$partylistId]);
    $candidates = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Partylist Dashboard</title>
  <link rel="stylesheet" href="public/styles/style.css" />
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #fdfdfd;
      color: #222;
      /* Mobile improvements */
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    header {
      background-color: maroon;
      color: white;
      padding: 1rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
      /* Mobile responsive header */
      min-height: 80px;
    }
    
    .header-info {
      display: flex;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
      flex: 1;
    }
      justify-content: space-between;
    }

    .logo-title {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .logo-title img {
      height: 60px;
      width: 60px;
      object-fit: cover;
      border-radius: 50%;
      background-color: #fff;
      border: 2px solid gold;
    }

    main {
      padding: 2rem;
    }

    .partylist-info {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 2rem;
    }

    .partylist-info img {
      height: 80px;
      width: 80px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid gold;
      background: #fff;
    }

    .partylist-name {
      font-size: 1.5rem;
      font-weight: bold;
      color: maroon;
    }

    .section {
      margin-top: 2rem;
      padding: 1rem;
      background: #fff;
      border: 1px solid #ccc;
      border-left: 5px solid maroon;
      border-radius: 0.5rem;
    }

    input, select, textarea {
      width: 100%;
      padding: 0.6rem;
      margin-top: 0.4rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 0.3rem;
      font-size: 1rem;
    }

    button {
      background-color: maroon;
      color: white;
      border: none;
      padding: 0.6rem 1.2rem;
      font-size: 1rem;
      border-radius: 0.4rem;
      cursor: pointer;
    }

    button:hover {
      background-color: #b30000;
    }

    .candidate-card {
      display: flex;
      align-items: center;
      gap: 1rem;
      padding: 1rem;
      border: 1px solid #ccc;
      border-radius: 0.5rem;
      margin-bottom: 1rem;
    }

    .candidate-photo {
      height: 60px;
      width: 60px;
      object-fit: cover;
      border-radius: 50%;
      background: #f0f0f0;
    }

    .delete-btn {
      background-color: #dc3545;
      margin-left: auto;
    }

    .delete-btn:hover {
      background-color: #c82333;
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
    
    /* Mobile responsive styles */
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        text-align: center;
        padding: 1rem 0.5rem;
      }
      
      .header-info {
        justify-content: center;
        margin-bottom: 1rem;
      }
      
      #partylistLogo {
        width: 60px;
        height: 60px;
      }
      
      h1 {
        font-size: 1.3rem;
        margin: 0;
      }
      
      main {
        padding: 1rem 0.5rem;
      }
      
      .section {
        margin-top: 1rem;
        padding: 1rem 0.5rem;
      }
      
      .candidate-card {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
      }
      
      .candidate-photo {
        width: 80px;
        height: 80px;
        margin: 0 auto;
      }
      
      .candidate-details {
        flex: none;
        width: 100%;
      }
      
      .candidate-actions {
        width: 100%;
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        flex-wrap: wrap;
      }
      
      .candidate-actions button {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
      }
      
      input, select, textarea {
        font-size: 16px; /* Prevent zoom on iOS */
        padding: 0.8rem;
      }
      
      button {
        padding: 0.8rem 1.5rem;
        font-size: 1rem;
        min-height: 48px;
      }
    }
    
    @media (max-width: 480px) {
      header {
        padding: 0.75rem 0.25rem;
      }
      
      #partylistLogo {
        width: 50px;
        height: 50px;
      }
      
      h1 {
        font-size: 1.1rem;
      }
      
      .section h2 {
        font-size: 1.2rem;
      }
      
      .candidate-card {
        padding: 0.75rem;
      }
      
      .candidate-photo {
        width: 70px;
        height: 70px;
      }
      
      .candidate-actions button {
        padding: 0.6rem 0.8rem;
        font-size: 0.8rem;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="header-info">
      <img src="<?php echo htmlspecialchars($partylistInfo['logo'] ?: 'public/images/default.png'); ?>" alt="Partylist Logo" id="partylistLogo" />
      <h1 id="partylistName"><?php echo htmlspecialchars($partylistInfo['name']); ?></h1>
    </div>
    <button class="logout-btn" onclick="logout()">Logout</button>
  </header>

  <main>
    <!-- Logo Upload Section -->
    <div class="section">
      <h3>Update Partylist Logo</h3>
      <form id="logoForm" enctype="multipart/form-data">
        <input type="file" id="logoUpload" name="logo" accept="image/*" />
        <button type="submit">Upload Logo</button>
      </form>
    </div>

    <!-- Add Candidate Section -->
    <div class="section">
      <h3>Add Candidate</h3>
      <form id="candidateForm" enctype="multipart/form-data">
        <input type="text" id="candidateName" name="name" placeholder="Candidate Name" required />
        <input type="text" id="candidatePosition" name="position" placeholder="Position" required />
        <textarea id="candidateAchievements" name="achievements" placeholder="Achievements" rows="3"></textarea>
        <input type="file" id="candidatePhoto" name="photo" accept="image/*" />
        <input type="hidden" name="partylist_id" value="<?php echo $partylistId; ?>" />
        <button type="submit">Add Candidate</button>
      </form>
    </div>

    <!-- Candidates List -->
    <div class="section">
      <h3>Current Candidates</h3>
      <div id="candidatesList">
        <?php if (empty($candidates)): ?>
          <p>No candidates yet.</p>
        <?php else: ?>
          <?php foreach ($candidates as $candidate): ?>
            <div class="candidate-card">
              <img src="<?php echo htmlspecialchars($candidate['photo'] ?: 'public/images/default.png'); ?>" 
                   alt="<?php echo htmlspecialchars($candidate['name']); ?>" class="candidate-photo" />
              <div>
                <strong><?php echo htmlspecialchars($candidate['name']); ?></strong><br>
                <em><?php echo htmlspecialchars($candidate['position']); ?></em><br>
                <small><?php echo htmlspecialchars($candidate['achievements']); ?></small>
              </div>
              <button class="delete-btn" onclick="deleteCandidate(<?php echo $candidate['id']; ?>)">Delete</button>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <script>
    function logout() {
      window.location.href = "logout.php?type=partylist";
    }

    // Handle logo upload
    document.getElementById("logoForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const formData = new FormData();
      const fileInput = document.getElementById("logoUpload");
      
      if (!fileInput.files[0]) {
        alert("Please select a logo file.");
        return;
      }

      formData.append("logo", fileInput.files[0]);

      const res = await fetch(`api/upload-logo.php?id=<?php echo $partylistId; ?>`, {
        method: "POST",
        body: formData
      });

      const result = await res.json();
      if (result.success) {
        alert("Logo updated!");
        document.getElementById("partylistLogo").src = result.logoPath + `?t=${Date.now()}`;
      } else {
        alert("Failed to upload logo: " + result.message);
      }
    });

    // Handle candidate form
    document.getElementById("candidateForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);

      const res = await fetch("api/add-candidate.php", {
        method: "POST",
        body: formData
      });

      const result = await res.json();
      if (result.success) {
        alert("Candidate added!");
        window.location.reload();
      } else {
        alert("Failed to add candidate: " + result.message);
      }
    });

    // Delete candidate
    async function deleteCandidate(candidateId) {
      if (!confirm("Are you sure you want to delete this candidate?")) return;

      const res = await fetch(`api/delete-candidate.php?id=${candidateId}`, {
        method: "DELETE"
      });

      const result = await res.json();
      if (result.success) {
        alert("Candidate deleted!");
        window.location.reload();
      } else {
        alert("Failed to delete candidate: " + result.message);
      }
    }
  </script>
</body>
</html>
