<?php
require_once '../config/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

try {
    // Check if votes were submitted
    if (!isset($_POST['votes']) || empty($_POST['votes'])) {
        jsonResponse(['success' => false, 'message' => 'No votes submitted']);
    }
    
    $votes = $_POST['votes'];
    $voterId = 'tablet_' . time() . '_' . rand(1000, 9999); // Generate unique voter ID for tablet voting
    
    // Begin transaction
    $db->beginTransaction();
    
    $stmt = $db->prepare("INSERT INTO votes (student_id, candidate_id, position, voted_at) VALUES (?, ?, ?, datetime('now'))");
    
    foreach ($votes as $voteJson) {
        $vote = json_decode($voteJson, true);
        
        if (!$vote || !isset($vote['position']) || !isset($vote['candidate_id'])) {
            $db->rollback();
            jsonResponse(['success' => false, 'message' => 'Invalid vote data']);
        }
        
        // Verify candidate exists
        $checkStmt = $db->prepare("SELECT id FROM candidates WHERE id = ? AND position = ?");
        $checkStmt->execute([$vote['candidate_id'], $vote['position']]);
        
        if (!$checkStmt->fetch()) {
            $db->rollback();
            jsonResponse(['success' => false, 'message' => 'Invalid candidate or position']);
        }
        
        // Insert vote
        $result = $stmt->execute([
            $voterId,
            $vote['candidate_id'],
            $vote['position']
        ]);
        
        if (!$result) {
            $db->rollback();
            jsonResponse(['success' => false, 'message' => 'Failed to record vote']);
        }
    }
    
    // Commit transaction
    $db->commit();
    
    // Get total vote count for confirmation
    $totalVotesStmt = $db->prepare("SELECT COUNT(DISTINCT student_id) as total_voters FROM votes");
    $totalVotesStmt->execute();
    $totalVoters = $totalVotesStmt->fetch()['total_voters'];
    
    jsonResponse([
        'success' => true, 
        'message' => 'Vote submitted successfully',
        'voter_id' => $voterId,
        'total_voters' => $totalVoters
    ]);
    
} catch (PDOException $e) {
    if ($db->inTransaction()) {
        $db->rollback();
    }
    error_log('Voting error: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Database error occurred'], 500);
} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollback();
    }
    error_log('Voting error: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'An error occurred while processing your vote'], 500);
}
?>
