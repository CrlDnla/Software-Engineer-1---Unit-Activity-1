<?php
require_once __DIR__ . '/../includes/auth.php';

require_role('teacher');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('activities.php');
}

$user = current_user();

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    flash_error('Invalid activity.');
    redirect_to('activities.php');
}

try {
    $stmt = $pdo->prepare('SELECT id FROM activities WHERE id = ? AND teacher_id = ?');
    $stmt->execute([$id, $user['id']]);

    if (!$stmt->fetch()) {
        flash_error('You can only delete your own activities.');
        redirect_to('activities.php');
    }

    $stmt = $pdo->prepare('DELETE FROM activities WHERE id = ? AND teacher_id = ?');
    $stmt->execute([$id, $user['id']]);
} catch (PDOException $e) {
    flash_error('Could not delete the activity. Please try again.');
    redirect_to('activities.php');
}

flash_success('Activity deleted.');
redirect_to('activities.php');