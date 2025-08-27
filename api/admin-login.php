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

// Admin credentials (you may want to move this to a config file or database)
$masterUsername = "307901";
$masterPassword = "ilovejacobo";

if ($username === $masterUsername && $password === $masterPassword) {
    $_SESSION['admin_logged_in'] = true;
    jsonResponse(['success' => true]);
} else {
    jsonResponse(['success' => false, 'message' => 'Invalid admin credentials.']);
}
?>
