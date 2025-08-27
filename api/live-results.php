<?php
require_once '../config/config.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

try {
    // Get total vote statistics
    $totalVotesStmt = $db->prepare("SELECT COUNT(*) as total_votes FROM votes");
    $totalVotesStmt->execute();
    $totalVotes = $totalVotesStmt->fetch()['total_votes'];
    
    // Get unique voters count
    $totalVotersStmt = $db->prepare("SELECT COUNT(DISTINCT voter_id) as total_voters FROM votes");
    $totalVotersStmt->execute();
    $totalVoters = $totalVotersStmt->fetch()['total_voters'];
    
    // Get results by position
    $resultsByPosition = [];
    $positionsStmt = $db->prepare("SELECT DISTINCT position FROM candidates ORDER BY position");
    $positionsStmt->execute();
    $positions = $positionsStmt->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($positions as $position) {
        $resultsStmt = $db->prepare("
            SELECT 
                c.name as candidate_name,
                c.id as candidate_id,
                p.name as partylist_name,
                p.logo as partylist_logo,
                COUNT(v.id) as vote_count,
                ROUND((COUNT(v.id) * 100.0 / NULLIF(total_position_votes.total, 0)), 2) as percentage
            FROM candidates c
            LEFT JOIN partylists p ON c.partylist_id = p.id
            LEFT JOIN votes v ON c.id = v.candidate_id
            CROSS JOIN (
                SELECT COUNT(*) as total 
                FROM votes v2 
                JOIN candidates c2 ON v2.candidate_id = c2.id 
                WHERE c2.position = ?
            ) as total_position_votes
            WHERE c.position = ?
            GROUP BY c.id, c.name, p.name, p.logo, total_position_votes.total
            ORDER BY vote_count DESC, c.name ASC
        ");
        $resultsStmt->execute([$position, $position]);
        $positionResults = $resultsStmt->fetchAll();
        
        $resultsByPosition[$position] = $positionResults;
    }
    
    // Get recent voting activity (last 10 votes)
    $recentVotesStmt = $db->prepare("
        SELECT 
            c.name as candidate_name,
            c.position,
            p.name as partylist_name,
            v.voted_at
        FROM votes v
        JOIN candidates c ON v.candidate_id = c.id
        JOIN partylists p ON c.partylist_id = p.id
        ORDER BY v.voted_at DESC
        LIMIT 10
    ");
    $recentVotesStmt->execute();
    $recentVotes = $recentVotesStmt->fetchAll();
    
    // Get vote counts by partylist
    $partylistVotesStmt = $db->prepare("
        SELECT 
            p.name as partylist_name,
            p.logo as partylist_logo,
            COUNT(v.id) as total_votes
        FROM partylists p
        LEFT JOIN candidates c ON p.id = c.partylist_id
        LEFT JOIN votes v ON c.id = v.candidate_id
        GROUP BY p.id, p.name, p.logo
        ORDER BY total_votes DESC
    ");
    $partylistVotesStmt->execute();
    $partylistVotes = $partylistVotesStmt->fetchAll();
    
    // Get last update timestamp
    $lastUpdateStmt = $db->prepare("SELECT MAX(voted_at) as last_vote FROM votes");
    $lastUpdateStmt->execute();
    $lastUpdate = $lastUpdateStmt->fetch()['last_vote'];
    
    jsonResponse([
        'success' => true,
        'timestamp' => date('Y-m-d H:i:s'),
        'total_votes' => $totalVotes,
        'total_voters' => $totalVoters,
        'last_update' => $lastUpdate,
        'results_by_position' => $resultsByPosition,
        'recent_votes' => $recentVotes,
        'partylist_votes' => $partylistVotes,
        'positions' => $positions
    ]);
    
} catch (Exception $e) {
    error_log('Results API error: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Error retrieving results'], 500);
}
?>
