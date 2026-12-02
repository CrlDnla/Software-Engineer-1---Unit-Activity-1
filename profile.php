<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

require_login();

$user = current_user();
$userId = $user['id'];

$profile = null;
$summary = [];
$loadError = '';

try {
    $stmt = $pdo->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($profile && $profile['role'] === 'teacher') {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM activities WHERE teacher_id = ?');
        $stmt->execute([$userId]);
        $summary['Activities created'] = (int) $stmt->fetchColumn();

        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM submissions s
             INNER JOIN activities a ON a.id = s.activity_id
             WHERE a.teacher_id = ?'
        );
        $stmt->execute([$userId]);
        $summary['Submissions received'] = (int) $stmt->fetchColumn();
    } elseif ($profile) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM submissions WHERE student_id = ?');
        $stmt->execute([$userId]);
        $summary['Submissions made'] = (int) $stmt->fetchColumn();

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM submissions WHERE student_id = ? AND grade IS NOT NULL');
        $stmt->execute([$userId]);
        $summary['Graded submissions'] = (int) $stmt->fetchColumn();
    }
} catch (PDOException $e) {
    $loadError = 'Could not load your profile. Please check the database connection and tables.';
}

if (!$profile) {
    $profile = [
        'name' => $user['name'] ?? '',
        'email' => $user['email'] ?? '',
        'role' => $user['role'] ?? '',
        'created_at' => null,
    ];
}

$pageTitle = 'My Profile';
$activePage = 'profile';
$dashboardTarget = $profile['role'] === 'teacher' ? 'teacher_dashboard.php' : 'student_dashboard.php';

include __DIR__ . '/includes/header.php';
?>
<?php render_flash(); ?>
<?php if ($loadError !== ''): ?>
    <div class="alert alert-error"><span><?= e($loadError) ?></span></div>
<?php endif; ?>

<section class="profile-grid">
    <article class="card profile-card">
        <span class="avatar avatar-lg"><?= e(strtoupper(substr($profile['name'], 0, 1))) ?></span>
        <h2><?= e($profile['name']) ?></h2>
        <span class="role-pill role-<?= e($profile['role']) ?>"><?= e(ucfirst($profile['role'])) ?></span>
        <a class="btn btn-outline btn-block" href="<?= e($dashboardTarget) ?>">Back to Dashboard</a>
    </article>

    <article class="card">
        <div class="card-header">
            <h3>Account Information</h3>
        </div>
        <dl class="info-list">
            <div class="info-row">
                <dt>Full name</dt>
                <dd><?= e($profile['name']) ?></dd>
            </div>
            <div class="info-row">
                <dt>Email address</dt>
                <dd><?= e($profile['email']) ?></dd>
            </div>
            <div class="info-row">
                <dt>Role</dt>
                <dd><?= e(ucfirst($profile['role'])) ?></dd>
            </div>
            <div class="info-row">
                <dt>Member since</dt>
                <dd><?= format_date($profile['created_at']) ?></dd>
            </div>
        </dl>

        <?php if (count($summary) > 0): ?>
            <div class="card-header card-header-spaced">
                <h3>Activity Summary</h3>
            </div>
            <div class="mini-stats">
                <?php foreach ($summary as $label => $value): ?>
                    <div class="mini-stat">
                        <span class="mini-stat-value"><?= $value ?></span>
                        <span class="mini-stat-label"><?= e($label) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </article>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>