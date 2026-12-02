<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/../config/database.php';

function app_url($page = '')
{
    $root = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
    $docRoot = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $base = '';

    if ($docRoot !== '' && strncasecmp($root, $docRoot, strlen($docRoot)) === 0) {
        $base = substr($root, strlen($docRoot));
    }

    return rtrim($base, '/') . '/' . ltrim($page, '/');
}

function redirect_to($page)
{
    header('Location: ' . app_url($page));
    exit;
}

function flash_error($message)
{
    $_SESSION['error'] = $message;
}

function flash_success($message)
{
    $_SESSION['success'] = $message;
}

function dashboard_for_role($role)
{
    return $role === 'teacher' ? 'teacher_dashboard.php' : 'student_dashboard.php';
}

function current_user()
{
    global $pdo;
    static $cache = null;

    if (empty($_SESSION['user_id'])) {
        return null;
    }

    if ($cache !== null && (int) $cache['id'] === (int) $_SESSION['user_id']) {
        return $cache;
    }

    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        unset($_SESSION['user_id'], $_SESSION['role'], $_SESSION['name']);
        return null;
    }

    $_SESSION['role'] = $user['role'];
    $cache = $user;

    return $user;
}

function require_login()
{
    if (!current_user()) {
        flash_error('Please log in to continue.');
        redirect_to('login.php');
    }
}

function require_role($role)
{
    require_login();
    $user = current_user();

    if ($user['role'] !== $role) {
        flash_error('You do not have permission to open that page.');
        redirect_to(dashboard_for_role($user['role']));
    }
}

function parse_deadline($value)
{
    $value = trim((string) $value);
    $formats = ['Y-m-d\TH:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i:s', 'Y-m-d H:i'];

    foreach ($formats as $format) {
        $date = DateTime::createFromFormat($format, $value);
        $errors = DateTime::getLastErrors();
        $clean = $errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0);

        if ($date !== false && $clean) {
            return $date->format('Y-m-d H:i:s');
        }
    }

    return null;
}