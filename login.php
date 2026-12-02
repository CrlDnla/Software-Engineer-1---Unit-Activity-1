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

$selectedRole = ($_GET['role'] ?? 'student') === 'teacher' ? 'teacher' : 'student';

include __DIR__ . '/includes/header.php';
?>
<style>
    .role-picker {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.6rem;
        margin-bottom: 1.2rem;
    }

    .role-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .role-option span {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.15rem;
        padding: 0.75rem 0.5rem;
        border: 2px solid var(--border);
        border-radius: 12px;
        background: var(--white);
        color: var(--blue-900);
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
    }

    .role-option small {
        font-weight: 400;
        font-size: 0.75rem;
        color: var(--muted);
    }

    .role-option span:hover {
        border-color: var(--blue-200);
    }

    .role-option input:checked + span {
        border-color: var(--blue-600);
        background: var(--blue-50);
        color: var(--blue-700);
    }

    .role-option input:focus-visible + span {
        box-shadow: 0 0 0 3px var(--blue-100);
    }
</style>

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
        <p class="muted">Choose your role, then log in to continue.</p>

        <?php render_flash(); ?>

        <form action="actions/login.php" method="post" class="form" id="loginForm">
            <div class="role-picker">
                <label class="role-option">
                    <input type="radio" name="role" value="student" <?= $selectedRole === 'student' ? 'checked' : '' ?>>
                    <span>🎓 Student <small>View and submit work</small></span>
                </label>
                <label class="role-option">
                    <input type="radio" name="role" value="teacher" <?= $selectedRole === 'teacher' ? 'checked' : '' ?>>
                    <span>👩‍🏫 Teacher <small>Manage and grade</small></span>
                </label>
            </div>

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
        <p class="auth-switch">Teacher accounts are created by the admin.</p>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
