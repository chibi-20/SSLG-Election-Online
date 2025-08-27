<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

try {
    $stmt = $db->prepare("SELECT id, name, logo FROM partylist_accounts");
    $stmt->execute();
    $rows = $stmt->fetchAll();

    jsonResponse($rows);

} catch (PDOException $e) {
    jsonResponse(['error' => 'Database error'], 500);
}
?>
