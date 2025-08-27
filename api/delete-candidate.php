<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

// Get candidate ID from URL parameter
$candidateId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$candidateId) {
    jsonResponse(['error' => 'Candidate ID required'], 400);
}

// Check if user is logged in as partylist or admin
if (!isset($_SESSION['partylist_id']) && !isset($_SESSION['admin_logged_in'])) {
    jsonResponse(['error' => 'Access denied'], 403);
}

try {
    // Get candidate info including photo path
    $stmt = $db->prepare("SELECT photo, partylist_id FROM candidates WHERE id = ?");
    $stmt->execute([$candidateId]);
    $candidate = $stmt->fetch();

    if (!$candidate) {
        jsonResponse(['error' => 'Candidate not found'], 404);
    }

    // If partylist user, ensure they can only delete candidates from their own account
    if (isset($_SESSION['partylist_id']) && $_SESSION['partylist_id'] != $candidate['partylist_id']) {
        jsonResponse(['error' => 'Access denied'], 403);
    }

    // Delete photo file if exists
    if ($candidate['photo']) {
        $filePath = UPLOAD_PATH . ltrim($candidate['photo'], '/');
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Delete candidate from database
    $stmt = $db->prepare("DELETE FROM candidates WHERE id = ?");
    $stmt->execute([$candidateId]);

    jsonResponse(['success' => true]);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'message' => 'Database error'], 500);
}
?>
