<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('activities.php');
}

if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    flash_error('The file is too large. The maximum size is 5 MB.');
    redirect_to('activities.php');
}

$studentId = (int) $_SESSION['user_id'];
$activityId = filter_var($_POST['activity_id'] ?? '', FILTER_VALIDATE_INT);

if (!$activityId || $activityId < 1) {
    flash_error('Invalid activity.');
    redirect_to('activities.php');
}

$backPage = 'activity_view.php?id=' . $activityId;
$maxSize = 5 * 1024 * 1024;

$allowedTypes = [
    'pdf' => ['application/pdf'],
    'doc' => ['application/msword', 'application/CDFV2', 'application/x-ole-storage', 'application/vnd.ms-office'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
    'txt' => ['text/plain'],
    'jpg' => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png' => ['image/png'],
];

function upload_error_message($code)
{
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return 'The file is too large. The maximum size is 5 MB.';
        case UPLOAD_ERR_PARTIAL:
            return 'The file was only partly uploaded. Please try again.';
        case UPLOAD_ERR_NO_FILE:
            return 'Please choose a file to upload.';
        default:
            return 'The file could not be uploaded. Please try again.';
    }
}

try {
    $stmt = $pdo->prepare('SELECT id FROM activities WHERE id = ?');
    $stmt->execute([$activityId]);

    if (!$stmt->fetch()) {
        flash_error('That activity could not be found.');
        redirect_to('activities.php');
    }
} catch (PDOException $e) {
    flash_error('Something went wrong. Please try again.');
    redirect_to('activities.php');
}

if (!isset($_FILES['submission_file']) || !is_array($_FILES['submission_file']) || is_array($_FILES['submission_file']['error'])) {
    flash_error('Please choose a file to upload.');
    redirect_to($backPage);
}

$file = $_FILES['submission_file'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    flash_error(upload_error_message($file['error']));
    redirect_to($backPage);
}

if (!is_uploaded_file($file['tmp_name'])) {
    flash_error('The file could not be uploaded. Please try again.');
    redirect_to($backPage);
}

if ($file['size'] <= 0) {
    flash_error('The file is empty.');
    redirect_to($backPage);
}

if ($file['size'] > $maxSize) {
    flash_error('The file is too large. The maximum size is 5 MB.');
    redirect_to($backPage);
}

$originalName = (string) $file['name'];
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if (preg_match('/\.(php\d?|phtml|phar|exe|bat|cmd|sh|js|jar|cgi|pl|py)(\.|$)/i', $originalName)) {
    flash_error('That file type is not allowed.');
    redirect_to($backPage);
}

if (!isset($allowedTypes[$extension])) {
    flash_error('Only PDF, DOC, DOCX, TXT, JPG, JPEG, and PNG files are allowed.');
    redirect_to($backPage);
}

if (!class_exists('finfo')) {
    flash_error('File checking is not available on this server. Please tell your teacher.');
    redirect_to($backPage);
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$detectedType = $finfo->file($file['tmp_name']);

if (!in_array($detectedType, $allowedTypes[$extension], true)) {
    flash_error('The file content does not match its type. Please upload a real ' . strtoupper($extension) . ' file.');
    redirect_to($backPage);
}

if ($extension === 'docx' && $detectedType === 'application/zip' && class_exists('ZipArchive')) {
    $zip = new ZipArchive();
    $isDocx = $zip->open($file['tmp_name']) === true && $zip->locateName('word/document.xml') !== false;
    if ($zip->status === ZipArchive::ER_OK) {
        $zip->close();
    }
    if (!$isDocx) {
        flash_error('The file content does not match its type. Please upload a real DOCX file.');
        redirect_to($backPage);
    }
}

$uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';

if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    flash_error('The upload folder could not be created. Please tell your teacher.');
    redirect_to($backPage);
}

$htaccessPath = $uploadDir . DIRECTORY_SEPARATOR . '.htaccess';
if (!file_exists($htaccessPath)) {
    $rules = "Options -Indexes\n<FilesMatch \"\\.(php|phtml|php3|php4|php5|phar|cgi|pl|py|exe|sh|bat)$\">\n    Require all denied\n</FilesMatch>\n";
    @file_put_contents($htaccessPath, $rules);
}

$newName = bin2hex(random_bytes(16)) . '.' . $extension;
$targetPath = $uploadDir . DIRECTORY_SEPARATOR . $newName;
$relativePath = 'uploads/' . $newName;

if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    flash_error('The file could not be saved. Please try again.');
    redirect_to($backPage);
}

try {
    $stmt = $pdo->prepare('SELECT id, file_path FROM submissions WHERE activity_id = ? AND student_id = ?');
    $stmt->execute([$activityId, $studentId]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare(
            "UPDATE submissions
             SET file_path = ?, submitted_at = NOW(), status = 'submitted', grade = NULL, feedback = NULL
             WHERE id = ? AND student_id = ?"
        );
        $stmt->execute([$relativePath, $existing['id'], $studentId]);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO submissions (activity_id, student_id, file_path, submitted_at, status)
             VALUES (?, ?, ?, NOW(), 'submitted')"
        );
        $stmt->execute([$activityId, $studentId, $relativePath]);
    }
} catch (PDOException $e) {
    @unlink($targetPath);
    flash_error('Your file was uploaded but could not be saved. Please try again.');
    redirect_to($backPage);
}

if ($existing && !empty($existing['file_path']) && preg_match('/^uploads\/[A-Za-z0-9._-]+$/', $existing['file_path'])) {
    $oldPath = $uploadDir . DIRECTORY_SEPARATOR . basename($existing['file_path']);
    if (is_file($oldPath)) {
        @unlink($oldPath);
    }
}

flash_success($existing ? 'Your work was resubmitted.' : 'Your work was submitted successfully.');
redirect_to($backPage);