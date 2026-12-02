<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

$role = ($_GET['role'] ?? 'teacher') === 'student' ? 'student' : 'teacher';

$stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE role = ? LIMIT 1');
$stmt->execute([$role]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    die('No ' . $role . ' found in the users table.');
}

$_SESSION['user'] = $row;
header('Location: ' . $role . '_dashboard.php');
exit;