<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    jsonResponse(['success' => false, 'message' => 'Admin access required'], 403);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['name']) || !isset($input['username']) || !isset($input['password'])) {
    jsonResponse(['success' => false, 'message' => 'Name, username and password required']);
}

$name = sanitizeInput($input['name']);
$username = sanitizeInput($input['username']);
$password = $input['password'];

try {
    // Check if username already exists
    $stmt = $db->prepare("SELECT id FROM partylist_accounts WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->fetch()) {
        jsonResponse(['success' => false, 'message' => 'Username already taken.']);
    }

    // Hash password and insert new partylist account
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("INSERT INTO partylist_accounts (name, username, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $username, $hashedPassword]);

    jsonResponse(['success' => true]);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'message' => 'Database error'], 500);
}
?>
