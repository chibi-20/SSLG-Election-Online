<?php
require_once '../config/config.php';

header('Content-Type: application/json');

try {
    // Get total votes count
    $totalVotesStmt = $db->prepare("SELECT COUNT(*) as total_votes FROM votes");
    $totalVotesStmt->execute();
    $totalVotes = $totalVotesStmt->fetch()['total_votes'];
    
    // Get unique voters count
    $totalVotersStmt = $db->prepare("SELECT COUNT(DISTINCT voter_id) as total_voters FROM votes");
    $totalVotersStmt->execute();
    $totalVoters = $totalVotersStmt->fetch()['total_voters'];
    
    // Get last vote timestamp
    $lastVoteStmt = $db->prepare("SELECT voted_at FROM votes ORDER BY voted_at DESC LIMIT 1");
    $lastVoteStmt->execute();
    $lastVoteResult = $lastVoteStmt->fetch();
    $lastVote = $lastVoteResult ? date('M j, Y g:i A', strtotime($lastVoteResult['voted_at'])) : null;
    
    // Get votes by position
    $votesByPositionStmt = $db->prepare("
        SELECT position, COUNT(*) as vote_count 
        FROM votes 
        GROUP BY position 
        ORDER BY position
    ");
    $votesByPositionStmt->execute();
    $votesByPosition = $votesByPositionStmt->fetchAll();
    
    jsonResponse([
        'success' => true,
        'total_votes' => $totalVotes,
        'total_voters' => $totalVoters,
        'last_vote' => $lastVote,
        'votes_by_position' => $votesByPosition
    ]);
    
} catch (Exception $e) {
    error_log('Vote stats error: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Error retrieving vote statistics'], 500);
}
?>
