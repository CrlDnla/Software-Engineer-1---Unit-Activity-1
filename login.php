<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/auth.php';

$existingUser = function_exists('current_user') ? current_user() : null;

if ($existingUser) {
    $target = ($existingUser['role'] ?? '') === 'teacher' ? 'teacher_dashboard.php' : 'student_dashboard.php';
    header('Location: ' . $target);
    exit;
}

$pageTitle = 'Login';
$activePage = 'login';
$isGuestPage = true;

include __DIR__ . '/includes/header.php';
?>
<section class="auth-card-wrap">
    <div class="auth-hero">
        <span class="brand-mark brand-mark-lg">ST</span>
        <h1>Student Task and Submission Management System</h1>
        <p>Post activities, submit your work, and track grades in one clean place.</p>
        <ul class="hero-points">
            <li>Teachers create activities and review submissions</li>
            <li>Students see deadlines, status, and grades</li>
            <li>Simple, fast, and easy to use</li>
        </ul>
    </div>

    <div class="auth-panel">
        <h2>Welcome back</h2>
        <p class="muted">Log in to continue to your dashboard.</p>

        <?php render_flash(); ?>

        <form action="actions/login.php" method="post" class="form" id="loginForm">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-with-button">
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <button type="button" class="toggle-password" data-target="password">Show</button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Log In</button>
        </form>

        <p class="auth-switch">No account yet? <a href="register.php">Register as a student</a></p>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>