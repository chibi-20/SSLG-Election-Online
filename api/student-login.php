<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['lrn'])) {
    jsonResponse(['success' => false, 'message' => 'LRN required']);
}

$lrn = sanitizeInput($input['lrn']);

try {
    $stmt = $db->prepare("SELECT * FROM students WHERE lrn = ?");
    $stmt->execute([$lrn]);
    $row = $stmt->fetch();

    if (!$row) {
        jsonResponse(['success' => false, 'message' => 'LRN not found.']);
    }

    $_SESSION['student_lrn'] = $row['lrn'];
    $_SESSION['student_name'] = $row['name'];
    
    jsonResponse(['success' => true, 'studentName' => $row['name']]);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'message' => 'Database error'], 500);
}
?>
