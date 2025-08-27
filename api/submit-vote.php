<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

// Check if student is logged in
if (!isset($_SESSION['student_lrn'])) {
    jsonResponse(['success' => false, 'message' => 'Not logged in'], 401);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['votes']) || empty($input['votes'])) {
    jsonResponse(['success' => false, 'message' => 'Votes data required']);
}

$studentLrn = $_SESSION['student_lrn'];
$votes = $input['votes'];

try {
    // Check if student has already voted
    $stmt = $db->prepare("SELECT COUNT(*) FROM votes WHERE student_lrn = ?");
    $stmt->execute([$studentLrn]);
    
    if ($stmt->fetchColumn() > 0) {
        jsonResponse(['success' => false, 'message' => 'You have already voted']);
    }
    
    // Begin transaction
    $db->beginTransaction();
    
    // Insert votes
    $stmt = $db->prepare("INSERT INTO votes (student_lrn, candidate_id, position, voted_at) VALUES (?, ?, ?, ?)");
    $votedAt = date('Y-m-d H:i:s');
    
    foreach ($votes as $position => $candidateId) {
        $stmt->execute([$studentLrn, (int)$candidateId, $position, $votedAt]);
    }
    
    // Commit transaction
    $db->commit();
    
    // Clear student session
    unset($_SESSION['student_lrn']);
    unset($_SESSION['student_name']);
    
    jsonResponse(['success' => true, 'message' => 'Vote submitted successfully']);

} catch (PDOException $e) {
    // Rollback transaction on error
    $db->rollBack();
    jsonResponse(['success' => false, 'message' => 'Database error'], 500);
}
?>
