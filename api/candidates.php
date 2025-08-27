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
    $stmt = $db->prepare("SELECT * FROM candidates WHERE partylist_id = ?");
    $stmt->execute([$partylistId]);
    $rows = $stmt->fetchAll();

    jsonResponse($rows);

} catch (PDOException $e) {
    jsonResponse(['error' => 'Database error'], 500);
}
?>
