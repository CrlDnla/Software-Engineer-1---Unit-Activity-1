<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('register.php');
}

$name = trim($_POST['name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($name === '' || $email === '' || $password === '' || $confirm === '') {
    flash_error('Please fill in all fields.');
    redirect_to('register.php');
}

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    flash_error('Name must be between 2 and 100 characters.');
    redirect_to('register.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    flash_error('Please enter a valid email address.');
    redirect_to('register.php');
}

if (strlen($password) < 6) {
    flash_error('Password must be at least 6 characters.');
    redirect_to('register.php');
}

if ($password !== $confirm) {
    flash_error('Passwords do not match.');
    redirect_to('register.php');
}

try {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        flash_error('That email is already registered. Try logging in instead.');
        redirect_to('register.php');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, $hash, 'student']);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        flash_error('That email is already registered. Try logging in instead.');
    } else {
        flash_error('Could not create your account. Please try again.');
    }
    redirect_to('register.php');
}

flash_success('Account created! You can now log in.');
redirect_to('login.php');