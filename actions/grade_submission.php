<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('teacher');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('submissions.php');
}

$teacherId = (int) $_SESSION['user_id'];
$submissionId = filter_var($_POST['submission_id'] ?? '', FILTER_VALIDATE_INT);
$gradeInput = trim((string) ($_POST['grade'] ?? ''));
$feedback = trim((string) ($_POST['feedback'] ?? ''));

if (!$submissionId || $submissionId < 1) {
    flash_error('Invalid submission.');
    redirect_to('submissions.php');
}

try {
    $stmt = $pdo->prepare(
        'SELECT s.id, s.activity_id
         FROM submissions s
         INNER JOIN activities a ON a.id = s.activity_id
         WHERE s.id = ? AND a.teacher_id = ?'
    );
    $stmt->execute([$submissionId, $teacherId]);
    $submission = $stmt->fetch();
} catch (PDOException $e) {
    flash_error('Something went wrong. Please try again.');
    redirect_to('submissions.php');
}

if (!$submission) {
    flash_error('You can only grade submissions for your own activities.');
    redirect_to('submissions.php');
}

$backPage = 'submissions.php?activity_id=' . (int) $submission['activity_id'];

if (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $gradeInput)) {
    flash_error('Grade must be a number from 0 to 100, with up to 2 decimal places.');
    redirect_to($backPage);
}

$grade = (float) $gradeInput;

if ($grade < 0 || $grade > 100) {
    flash_error('Grade must be between 0 and 100.');
    redirect_to($backPage);
}

if (mb_strlen($feedback) > 2000) {
    flash_error('Feedback must be 2000 characters or fewer.');
    redirect_to($backPage);
}

$feedbackValue = $feedback === '' ? null : $feedback;

try {
    $stmt = $pdo->prepare("UPDATE submissions SET grade = ?, feedback = ?, status = 'graded' WHERE id = ?");
    $stmt->execute([$grade, $feedbackValue, $submission['id']]);
} catch (PDOException $e) {
    flash_error('Could not save the grade. Please try again.');
    redirect_to($backPage);
}

flash_success('Grade and feedback saved.');
redirect_to($backPage);