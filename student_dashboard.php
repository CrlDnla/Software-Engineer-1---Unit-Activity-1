<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

require_role('student');

$user = current_user();
$studentId = $user['id'];

$activities = [];
$loadError = '';

try {
    $stmt = $pdo->prepare(
        'SELECT a.id, a.title, a.description, a.due_date,
                t.name AS teacher_name,
                s.id AS submission_id, s.status, s.grade, s.feedback, s.submitted_at
         FROM activities a
         LEFT JOIN users t ON t.id = a.teacher_id
         LEFT JOIN submissions s ON s.activity_id = a.id AND s.student_id = ?
         ORDER BY a.due_date ASC'
    );
    $stmt->execute([$studentId]);
    $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $loadError = 'Could not load your activities. Please check the database connection and tables.';
}

$totalActivities = count($activities);
$submittedCount = 0;
$gradedCount = 0;

foreach ($activities as $item) {
    if ($item['submission_id'] !== null) {
        $submittedCount++;
        if ($item['grade'] !== null && $item['grade'] !== '') {
            $gradedCount++;
        }
    }
}

$missingCount = $totalActivities - $submittedCount;

$pageTitle = 'Student Dashboard';
$activePage = 'dashboard';

include __DIR__ . '/includes/header.php';
?>
<section class="welcome-banner">
    <div>
        <h2>Hi, <?= e($user['name']) ?> 👋</h2>
        <p>Check your activities, submission status, and grades below.</p>
    </div>
    <span class="role-pill role-student">Student</span>
</section>

<?php render_flash(); ?>
<?php if ($loadError !== ''): ?>
    <div class="alert alert-error"><span><?= e($loadError) ?></span></div>
<?php endif; ?>

<section class="stat-grid">
    <article class="card stat-card">
        <span class="stat-icon">📘</span>
        <div>
            <p class="stat-label">Assigned Activities</p>
            <p class="stat-value"><?= $totalActivities ?></p>
        </div>
    </article>
    <article class="card stat-card">
        <span class="stat-icon">✅</span>
        <div>
            <p class="stat-label">Submitted</p>
            <p class="stat-value"><?= $submittedCount ?></p>
        </div>
    </article>
    <article class="card stat-card">
        <span class="stat-icon">📝</span>
        <div>
            <p class="stat-label">Not Yet Submitted</p>
            <p class="stat-value"><?= $missingCount ?></p>
        </div>
    </article>
    <article class="card stat-card">
        <span class="stat-icon">🏅</span>
        <div>
            <p class="stat-label">Graded</p>
            <p class="stat-value"><?= $gradedCount ?></p>
        </div>
    </article>
</section>

<section class="card">
    <div class="card-header">
        <h3>My Activities</h3>
    </div>
    <?php if ($totalActivities === 0): ?>
        <p class="empty-state">No activities have been posted yet. Check back soon.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Grade</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activities as $item): ?>
                        <?php
                        if ($item['submission_id'] === null) {
                            $isOverdue = !empty($item['due_date']) && strtotime($item['due_date']) < time();
                            $statusLabel = $isOverdue ? 'Overdue' : 'Not submitted';
                        } else {
                            $statusLabel = ucfirst($item['status'] ?: 'submitted');
                        }
                        $hasGrade = $item['grade'] !== null && $item['grade'] !== '';
                        ?>
                        <tr>
                            <td data-label="Activity">
                                <strong><?= e($item['title']) ?></strong>
                                <?php if (!empty($item['teacher_name'])): ?>
                                    <small class="cell-sub">By <?= e($item['teacher_name']) ?></small>
                                <?php endif; ?>
                                <?php if (!empty($item['description'])): ?>
                                    <small class="cell-sub"><?= e(mb_strimwidth($item['description'], 0, 90, '...')) ?></small>
                                <?php endif; ?>
                            </td>
                            <td data-label="Due Date"><?= format_date($item['due_date'], true) ?></td>
                            <td data-label="Status">
                                <span class="badge <?= badge_class($statusLabel) ?>"><?= e($statusLabel) ?></span>
                                <?php if (!empty($item['submitted_at'])): ?>
                                    <small class="cell-sub">Sent <?= format_date($item['submitted_at'], true) ?></small>
                                <?php endif; ?>
                            </td>
                            <td data-label="Grade"><?= $hasGrade ? '<strong>' . e($item['grade']) . '</strong>' : '—' ?></td>
                            <td data-label="Feedback"><?= !empty($item['feedback']) ? e($item['feedback']) : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>