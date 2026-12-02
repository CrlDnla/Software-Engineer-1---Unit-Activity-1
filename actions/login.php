<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('login.php');
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$chosenRole = $_POST['role'] ?? 'student';

if (!in_array($chosenRole, ['student', 'teacher'], true)) {
    $chosenRole = 'student';
}

$backToLogin = 'login.php?role=' . $chosenRole;

if ($email === '' || $password === '') {
    flash_error('Please enter your email and password.');
    redirect_to($backToLogin);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash_error('Please enter a valid email address.');
    redirect_to($backToLogin);
}

try {
    $stmt = $pdo->prepare('SELECT id, name, password, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    flash_error('Something went wrong. Please try again.');
    redirect_to($backToLogin);
}

if (!$user || !password_verify($password, $user['password'])) {
    flash_error('Incorrect email or password.');
    redirect_to($backToLogin);
}

if ($user['role'] !== $chosenRole) {
    $actual = $user['role'] === 'teacher' ? 'Teacher' : 'Student';
    flash_error('This is a ' . $actual . ' account. Please choose "' . $actual . '" and try again.');
    redirect_to('login.php?role=' . $user['role']);
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['name'] = $user['name'];

redirect_to(dashboard_for_role($user['role']));
