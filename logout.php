<?php
require_once 'config/config.php';

$type = $_GET['type'] ?? '';

if ($type === 'admin') {
    unset($_SESSION['admin_logged_in']);
    redirect('admin-login.php');
} elseif ($type === 'partylist') {
    unset($_SESSION['partylist_id']);
    redirect('partylist-login.php');
} elseif ($type === 'student') {
    unset($_SESSION['student_lrn']);
    unset($_SESSION['student_name']);
    redirect('student-login.php');
} else {
    session_destroy();
    redirect('index.php');
}
?>
