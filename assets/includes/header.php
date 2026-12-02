<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('format_date')) {
    function format_date($value, $withTime = false)
    {
        if (empty($value)) {
            return '—';
        }
        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return e($value);
        }
        return date($withTime ? 'M j, Y g:i A' : 'M j, Y', $timestamp);
    }
}

if (!function_exists('badge_class')) {
    function badge_class($status)
    {
        $status = strtolower(trim((string) $status));
        switch ($status) {
            case 'graded':
            case 'approved':
            case 'completed':
                return 'badge-success';
            case 'pending':
            case 'under review':
                return 'badge-warning';
            case 'late':
            case 'overdue':
            case 'rejected':
                return 'badge-danger';
            case 'not submitted':
                return 'badge-muted';
            default:
                return 'badge-info';
        }
    }
}

$pageTitle = $pageTitle ?? 'Student Task System';
$activePage = $activePage ?? '';
$isGuestPage = $isGuestPage ?? false;

$flashError = $_SESSION['error'] ?? ($_GET['error'] ?? '');
$flashSuccess = $_SESSION['success'] ?? ($_GET['success'] ?? '');
unset($_SESSION['error'], $_SESSION['success']);

if (is_array($flashError)) {
    $flashError = implode(' ', $flashError);
}
if (is_array($flashSuccess)) {
    $flashSuccess = implode(' ', $flashSuccess);
}

if (!function_exists('render_flash')) {
    function render_flash()
    {
        global $flashError, $flashSuccess;
        if (!empty($flashError)) {
            echo '<div class="alert alert-error" role="alert"><span>' . e($flashError) . '</span><button type="button" class="alert-close" aria-label="Dismiss">&times;</button></div>';
        }
        if (!empty($flashSuccess)) {
            echo '<div class="alert alert-success" role="status"><span>' . e($flashSuccess) . '</span><button type="button" class="alert-close" aria-label="Dismiss">&times;</button></div>';
        }
    }
}

$currentUser = null;
if (!$isGuestPage && function_exists('current_user')) {
    $currentUser = current_user();
}

$userName = $currentUser['name'] ?? 'Guest';
$userRole = $currentUser['role'] ?? '';
$dashboardLink = $userRole === 'teacher' ? 'teacher_dashboard.php' : 'student_dashboard.php';
$userInitial = strtoupper(substr($userName, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Student Task System</title>
    <link rel="stylesheet" href="assets/css/auth-dashboard.css">
</head>
<body class="<?= $isGuestPage ? 'auth-body' : 'app-body' ?>">
<?php if ($isGuestPage): ?>
<main class="auth-page">
<?php else: ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="sidebar-brand" href="<?= e($dashboardLink) ?>">
            <span class="brand-mark">ST</span>
            <span class="brand-text">Task System</span>
        </a>

        <div class="sidebar-user">
            <span class="avatar"><?= e($userInitial) ?></span>
            <div class="sidebar-user-info">
                <strong><?= e($userName) ?></strong>
                <span class="role-pill role-<?= e($userRole) ?>"><?= e(ucfirst($userRole)) ?></span>
            </div>
        </div>

        <nav class="sidebar-nav" aria-label="Main navigation">
            <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= e($dashboardLink) ?>">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
            <a class="nav-link <?= $activePage === 'activities' ? 'active' : '' ?>" href="activities.php">
                <span class="nav-icon">📘</span> Activities
            </a>
            <?php if ($userRole === 'teacher'): ?>
            <a class="nav-link <?= $activePage === 'submissions' ? 'active' : '' ?>" href="submissions.php">
                <span class="nav-icon">📥</span> Submissions
            </a>
            <?php endif; ?>
            <a class="nav-link <?= $activePage === 'profile' ? 'active' : '' ?>" href="profile.php">
                <span class="nav-icon">👤</span> My Profile
            </a>
        </nav>

        <a class="nav-link nav-logout" href="actions/logout.php">
            <span class="nav-icon">🚪</span> Logout
        </a>
    </aside>

    <div class="app-main">
        <header class="topbar">
            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open menu">&#9776;</button>
            <h1 class="topbar-title"><?= e($pageTitle) ?></h1>
            <div class="topbar-user">
                <span class="avatar avatar-sm"><?= e($userInitial) ?></span>
                <div class="topbar-user-text">
                    <strong><?= e($userName) ?></strong>
                    <small><?= e(ucfirst($userRole)) ?></small>
                </div>
            </div>
        </header>
        <main class="content">
<?php endif; ?>
