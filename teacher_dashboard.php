<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

require_role('teacher');

$user = current_user();
$teacherId = $user['id'];

$stats = [
    'activities' => 0,
    'submissions' => 0,
    'graded' => 0,
    'students' => 0,
];
$recentSubmissions = [];
$myActivities = [];
$loadError = '';

try {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM activities WHERE teacher_id = ?');
    $stmt->execute([$teacherId]);
    $stats['activities'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS total, COALESCE(SUM(s.grade IS NOT NULL), 0) AS graded
         FROM submissions s
         INNER JOIN activities a ON a.id = s.activity_id
         WHERE a.teacher_id = ?'
    );
    $stmt->execute([$teacherId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['submissions'] = (int) $row['total'];
    $stats['graded'] = (int) $row['graded'];

    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'");
    $stats['students'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare(
        'SELECT s.id, s.file_path, s.submitted_at, s.status, s.grade,
                u.name AS student_name, a.title AS activity_title
         FROM submissions s
         INNER JOIN activities a ON a.id = s.activity_id
         INNER JOIN users u ON u.id = s.student_id
         WHERE a.teacher_id = ?
         ORDER BY s.submitted_at DESC
         LIMIT 8'
    );
    $stmt->execute([$teacherId]);
    $recentSubmissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare(
        'SELECT a.id, a.title, a.due_date, COUNT(s.id) AS submission_count
         FROM activities a
         LEFT JOIN submissions s ON s.activity_id = a.id
         WHERE a.teacher_id = ?
         GROUP BY a.id, a.title, a.due_date
         ORDER BY a.due_date ASC
         LIMIT 5'
    );
    $stmt->execute([$teacherId]);
    $myActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $loadError = 'Could not load dashboard data. Please check the database connection and tables.';
}

$awaiting = max(0, $stats['submissions'] - $stats['graded']);

$pageTitle = 'Teacher Dashboard';
$activePage = 'dashboard';

include __DIR__ . '/includes/header.php';
?>
<section class="welcome-banner">
    <div>
        <h2>Hello, <?= e($user['name']) ?> 👋</h2>
        <p>Here is what is happening with your activities today.</p>
    </div>
    <span class="role-pill role-teacher">Teacher</span>
</section>

<?php render_flash(); ?>
<?php if ($loadError !== ''): ?>
    <div class="alert alert-error"><span><?= e($loadError) ?></span></div>
<?php endif; ?>

<section class="stat-grid">
    <article class="card stat-card">
        <span class="stat-icon">📘</span>
        <div>
            <p class="stat-label">My Activities</p>
            <p class="stat-value"><?= $stats['activities'] ?></p>
        </div>
    </article>
    <article class="card stat-card">
        <span class="stat-icon">📥</span>
        <div>
            <p class="stat-label">Total Submissions</p>
            <p class="stat-value"><?= $stats['submissions'] ?></p>
        </div>
    </article>
    <article class="card stat-card">
        <span class="stat-icon">⏳</span>
        <div>
            <p class="stat-label">Awaiting Grade</p>
            <p class="stat-value"><?= $awaiting ?></p>
        </div>
    </article>
    <article class="card stat-card">
        <span class="stat-icon">🎓</span>
        <div>
            <p class="stat-label">Registered Students</p>
            <p class="stat-value"><?= $stats['students'] ?></p>
        </div>
    </article>
</section>

<section class="card">
    <div class="card-header">
        <h3>Recent Student Submissions</h3>
    </div>
    <?php if (count($recentSubmissions) === 0): ?>
        <p class="empty-state">No submissions yet. They will show up here once students start submitting.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Activity</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Grade</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentSubmissions as $sub): ?>
                        <tr>
                            <td data-label="Student"><?= e($sub['student_name']) ?></td>
                            <td data-label="Activity"><?= e($sub['activity_title']) ?></td>
                            <td data-label="Submitted"><?= format_date($sub['submitted_at'], true) ?></td>
                            <td data-label="Status">
                                <span class="badge <?= badge_class($sub['status']) ?>"><?= e(ucfirst($sub['status'] ?: 'submitted')) ?></span>
                            </td>
                            <td data-label="Grade"><?= ($sub['grade'] !== null && $sub['grade'] !== '') ? e($sub['grade']) : '—' ?></td>
                            <td data-label="File">
                                <?php if (!empty($sub['file_path'])): ?>
                                    <a class="link" href="<?= e($sub['file_path']) ?>" target="_blank" rel="noopener">View file</a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="card">
    <div class="card-header">
        <h3>My Activities</h3>
    </div>
    <?php if (count($myActivities) === 0): ?>
        <p class="empty-state">You have not created any activities yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Due Date</th>
                        <th>Submissions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($myActivities as $act): ?>
                        <tr>
                            <td data-label="Title"><?= e($act['title']) ?></td>
                            <td data-label="Due Date"><?= format_date($act['due_date'], true) ?></td>
                            <td data-label="Submissions"><span class="badge badge-info"><?= (int) $act['submission_count'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>