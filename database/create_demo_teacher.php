<?php
if (PHP_SAPI !== 'cli') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
        http_response_code(403);
        exit('This script can only be run on the local machine.');
    }
    header('Content-Type: text/plain; charset=utf-8');
}

require_once __DIR__ . '/../config/database.php';

$name = 'Demo Teacher';
$email = 'teacher@demo.com';
$password = 'Teacher123!';

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);

if ($stmt->fetch()) {
    echo "The demo teacher already exists.\n";
    echo "Email: $email\n";
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
$stmt->execute([$name, $email, $hash, 'teacher']);

echo "Demo teacher created.\n";
echo "Email: $email\n";
echo "Password: $password\n";
echo "Delete or ignore this file once your teacher account is set up.\n";