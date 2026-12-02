<?php
require_once __DIR__ . '/../includes/auth.php';

require_role('teacher');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('activities.php');
}

$user = current_user();

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$dueDate = parse_deadline($_POST['due_date'] ?? '');

if ($title === '' || mb_strlen($title) > 200) {
    flash_error('Title is required and must be 200 characters or fewer.');
    redirect_to('activities.php');
}

if ($description === '' || mb_strlen($description) > 5000) {
    flash_error('Description is required and must be 5000 characters or fewer.');
    redirect_to('activities.php');
}

if ($dueDate === null) {
    flash_error('Please choose a valid deadline.');
    redirect_to('activities.php');
}

try {
    $stmt = $pdo->prepare('INSERT INTO activities (teacher_id, title, description, due_date) VALUES (?, ?, ?, ?)');
    $stmt->execute([$user['id'], $title, $description, $dueDate]);
} catch (PDOException $e) {
    flash_error('Could not create the activity. Please try again.');
    redirect_to('activities.php');
}

flash_success('Activity created successfully.');
redirect_to('activities.php');