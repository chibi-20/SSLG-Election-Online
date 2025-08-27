<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

try {
    // Get vote counts by position
    $stmt = $db->prepare("
        SELECT 
            c.position,
            c.name as candidate_name,
            p.name as partylist_name,
            COUNT(v.id) as vote_count
        FROM candidates c
        LEFT JOIN votes v ON c.id = v.candidate_id
        LEFT JOIN partylist_accounts p ON c.partylist_id = p.id
        GROUP BY c.id, c.position, c.name, p.name
        ORDER BY c.position, vote_count DESC
    ");
    $stmt->execute();
    $results = $stmt->fetchAll();
    
    // Group by position
    $resultsByPosition = [];
    foreach ($results as $result) {
        $position = $result['position'];
        if (!isset($resultsByPosition[$position])) {
            $resultsByPosition[$position] = [];
        }
        $resultsByPosition[$position][] = [
            'candidate_name' => $result['candidate_name'],
            'partylist_name' => $result['partylist_name'],
            'vote_count' => (int)$result['vote_count']
        ];
    }
    
    // Get total votes cast
    $stmt = $db->prepare("SELECT COUNT(DISTINCT student_lrn) as total_voters FROM votes");
    $stmt->execute();
    $totalVoters = $stmt->fetchColumn();
    
    jsonResponse([
        'success' => true,
        'results' => $resultsByPosition,
        'total_voters' => (int)$totalVoters
    ]);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'message' => 'Database error'], 500);
}
?>
