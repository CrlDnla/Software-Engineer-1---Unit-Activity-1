<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/auth.php';

$user = function_exists('current_user') ? current_user() : null;

if ($user) {
    $target = ($user['role'] ?? '') === 'teacher' ? 'teacher_dashboard.php' : 'student_dashboard.php';
    header('Location: ' . $target);
    exit;
}

header('Location: login.php');
exit;