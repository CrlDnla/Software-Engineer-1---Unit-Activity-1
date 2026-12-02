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

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$dueDate = parse_deadline($_POST['due_date'] ?? '');
$backToForm = 'activities.php?edit=' . $id . '#activityForm';

if ($title === '' || mb_strlen($title) > 200) {
    flash_error('Title is required and must be 200 characters or fewer.');
    redirect_to($backToForm);
}

if ($description === '' || mb_strlen($description) > 5000) {
    flash_error('Description is required and must be 5000 characters or fewer.');
    redirect_to($backToForm);
}

if ($dueDate === null) {
    flash_error('Please choose a valid deadline.');
    redirect_to($backToForm);
}

try {
    $stmt = $pdo->prepare('SELECT id FROM activities WHERE id = ? AND teacher_id = ?');
    $stmt->execute([$id, $user['id']]);

    if (!$stmt->fetch()) {
        flash_error('You can only edit your own activities.');
        redirect_to('activities.php');
    }

    $stmt = $pdo->prepare('UPDATE activities SET title = ?, description = ?, due_date = ? WHERE id = ? AND teacher_id = ?');
    $stmt->execute([$title, $description, $dueDate, $id, $user['id']]);
} catch (PDOException $e) {
    flash_error('Could not update the activity. Please try again.');
    redirect_to($backToForm);
}

flash_success('Activity updated successfully.');
redirect_to('activities.php');