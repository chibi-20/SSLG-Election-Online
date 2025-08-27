<?php
session_start();

// Base configuration
define('BASE_URL', '/');
define('UPLOAD_PATH', __DIR__ . '/../public/');
define('CANDIDATE_PHOTOS_PATH', 'candidate-photos/');
define('PARTYLIST_LOGOS_PATH', 'partylist-logos/');

// Database configuration
require_once __DIR__ . '/database.php';

// Helper functions
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateFile($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'jfif']) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    return in_array($fileExtension, $allowedTypes);
}

function uploadFile($file, $uploadDir, $fileName = null) {
    if (!validateFile($file)) {
        return false;
    }
    
    if (!$fileName) {
        $fileName = time() . '_' . $file['name'];
    }
    
    $uploadPath = UPLOAD_PATH . $uploadDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $uploadDir . $fileName;
    }
    
    return false;
}

// Create database instance
$database = new Database();
$db = $database->getConnection();
?>
