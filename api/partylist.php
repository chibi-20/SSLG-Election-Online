<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

// Get partylist ID from URL parameter
$partylistId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$partylistId) {
    jsonResponse(['error' => 'Partylist ID required'], 400);
}

try {
    $stmt = $db->prepare("SELECT name, logo FROM partylist_accounts WHERE id = ?");
    $stmt->execute([$partylistId]);
    $row = $stmt->fetch();

    if (!$row) {
        jsonResponse(['error' => 'Not found'], 404);
    }

    jsonResponse($row);

} catch (PDOException $e) {
    jsonResponse(['error' => 'Database error'], 500);
}
?>
