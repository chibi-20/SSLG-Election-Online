<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

// Get partylist ID from URL parameter
$partylistId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$partylistId) {
    jsonResponse(['error' => 'Partylist ID required'], 400);
}

// Check if partylist is logged in or admin access
if (!isset($_SESSION['partylist_id']) && !isset($_SESSION['admin_logged_in'])) {
    jsonResponse(['error' => 'Access denied'], 403);
}

// If partylist user, ensure they can only upload for their own account
if (isset($_SESSION['partylist_id']) && $_SESSION['partylist_id'] != $partylistId) {
    jsonResponse(['error' => 'Access denied'], 403);
}

if (!isset($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
    jsonResponse(['success' => false, 'message' => 'Logo file required']);
}

try {
    // Generate filename
    $fileExtension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
    $fileName = "partylist_{$partylistId}.{$fileExtension}";
    
    // Upload file
    $logoPath = uploadFile($_FILES['logo'], PARTYLIST_LOGOS_PATH, $fileName);
    
    if (!$logoPath) {
        jsonResponse(['success' => false, 'message' => 'Failed to upload logo']);
    }

    // Update database
    $stmt = $db->prepare("UPDATE partylist_accounts SET logo = ? WHERE id = ?");
    $stmt->execute(['/' . $logoPath, $partylistId]);

    jsonResponse(['success' => true, 'logoPath' => '/' . $logoPath]);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'message' => 'Database error'], 500);
}
?>
