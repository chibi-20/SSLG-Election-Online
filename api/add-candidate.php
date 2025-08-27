<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

// Check if user is logged in as partylist or admin
if (!isset($_SESSION['partylist_id']) && !isset($_SESSION['admin_logged_in'])) {
    jsonResponse(['error' => 'Access denied'], 403);
}

$name = isset($_POST['name']) ? sanitizeInput($_POST['name']) : '';
$position = isset($_POST['position']) ? sanitizeInput($_POST['position']) : '';
$achievements = isset($_POST['achievements']) ? sanitizeInput($_POST['achievements']) : '';
$partylist_id = isset($_POST['partylist_id']) ? (int)$_POST['partylist_id'] : 0;

if (!$name || !$position || !$partylist_id) {
    jsonResponse(['success' => false, 'message' => 'Name, position, and partylist_id are required']);
}

// If partylist user, ensure they can only add candidates for their own account
if (isset($_SESSION['partylist_id']) && $_SESSION['partylist_id'] != $partylist_id) {
    jsonResponse(['error' => 'Access denied'], 403);
}

$photoPath = null;

// Handle photo upload if provided
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $fileExtension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $fileName = "cand_" . time() . ".{$fileExtension}";
    
    $photoPath = uploadFile($_FILES['photo'], CANDIDATE_PHOTOS_PATH, $fileName);
    
    if (!$photoPath) {
        jsonResponse(['success' => false, 'message' => 'Failed to upload photo']);
    }
    
    $photoPath = '/' . $photoPath;
}

try {
    $stmt = $db->prepare("INSERT INTO candidates (name, position, achievements, photo, partylist_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $position, $achievements, $photoPath, $partylist_id]);

    jsonResponse(['success' => true]);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'message' => 'Database error'], 500);
}
?>
