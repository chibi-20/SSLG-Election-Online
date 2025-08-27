<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['username']) || !isset($input['password'])) {
    jsonResponse(['success' => false, 'message' => 'Username and password required']);
}

$username = sanitizeInput($input['username']);
$password = $input['password'];

try {
    $stmt = $db->prepare("SELECT * FROM partylist_accounts WHERE username = ?");
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    if (!$row) {
        jsonResponse(['success' => false, 'message' => 'Account not found.']);
    }

    if (!password_verify($password, $row['password'])) {
        jsonResponse(['success' => false, 'message' => 'Incorrect password.']);
    }

    $_SESSION['partylist_id'] = $row['id'];
    jsonResponse(['success' => true, 'partylistId' => $row['id']]);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'message' => 'Database error'], 500);
}
?>
