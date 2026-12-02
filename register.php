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

$pageTitle = 'Student Registration';
$activePage = 'register';
$isGuestPage = true;

include __DIR__ . '/includes/header.php';
?>
<section class="auth-card-wrap">
    <div class="auth-hero">
        <span class="brand-mark brand-mark-lg">ST</span>
        <h1>Join as a student</h1>
        <p>Create your account to view activities, upload submissions, and check your grades.</p>
        <ul class="hero-points">
            <li>Free student account</li>
            <li>See every activity and its deadline</li>
            <li>Read teacher feedback anytime</li>
        </ul>
    </div>

    <div class="auth-panel">
        <h2>Create your account</h2>
        <p class="muted">Student accounts only. Teacher accounts are set up by the admin.</p>

        <?php render_flash(); ?>
        <div class="alert alert-error is-hidden" id="clientError" role="alert"></div>

        <form action="actions/register.php" method="post" class="form" id="registerForm">
            <div class="form-group">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" placeholder="Juan Dela Cruz" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-with-button">
                    <input type="password" id="password" name="password" placeholder="At least 6 characters" minlength="6" required>
                    <button type="button" class="toggle-password" data-target="password">Show</button>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm password</label>
                <div class="input-with-button">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Type your password again" minlength="6" required>
                    <button type="button" class="toggle-password" data-target="confirm_password">Show</button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>

        <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>