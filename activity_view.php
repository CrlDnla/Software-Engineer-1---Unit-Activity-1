<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

require_login();

$user = current_user();
$isTeacher = ($user['role'] ?? '') === 'teacher';

require_role($isTeacher ? 'teacher' : 'student');

if (!function_exists('grade_text')) {
    function grade_text($grade)
    {
        if ($grade === null || $grade === '') {
            return '—';
        }
        $text = rtrim(rtrim(number_format((float) $grade, 2, '.', ''), '0'), '.');
        return $text === '' ? '0' : $text;
    }
}

$activityId = (int) ($_GET['id'] ?? 0);
$activity = null;
$submission = null;
$stats = ['total' => 0, 'graded' => 0];
$loadError = '';

try {
    $stmt = $pdo->prepare(
        'SELECT a.id, a.teacher_id, a.title, a.description, a.due_date, a.created_at,
                t.name AS teacher_name
         FROM activities a
         LEFT JOIN users t ON t.id = a.teacher_id
         WHERE a.id = ?'
    );
    $stmt->execute([$activityId]);
    $activity = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($activity && $isTeacher && (int) $activity['teacher_id'] !== (int) $user['id']) {
        $activity = null;
    }

    if ($activity && $isTeacher) {
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) AS total, COALESCE(SUM(grade IS NOT NULL), 0) AS graded
             FROM submissions WHERE activity_id = ?'
        );
        $stmt->execute([$activityId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total'] = (int) $row['total'];
        $stats['graded'] = (int) $row['graded'];
    } elseif ($activity) {
        $stmt = $pdo->prepare(
            'SELECT id, file_path, submitted_at, status, grade, feedback
             FROM submissions
             WHERE activity_id = ? AND student_id = ?
             LIMIT 1'
        );
        $stmt->execute([$activityId, $user['id']]);
        $submission = $stmt->fetch(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    $loadError = 'Could not load this activity. Please check the database connection and tables.';
}

if (!$activity && $loadError === '') {
    $_SESSION['error'] = 'That activity could not be found.';
    header('Location: activities.php');
    exit;
}

$isPastDue = $activity && !empty($activity['due_date']) && strtotime($activity['due_date']) < time();

$state = 'pending';
if ($submission) {
    $state = ($submission['grade'] !== null && $submission['grade'] !== '') ? 'graded' : 'submitted';
}

$pageTitle = 'Activity Details';
$activePage = 'activities';

include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/activities.css">

<?php render_flash(); ?>
<?php if ($loadError !== ''): ?>
    <div class="alert alert-error"><span><?= e($loadError) ?></span></div>
<?php endif; ?>

<?php if ($activity): ?>

<div class="page-back">
    <a class="link" href="activities.php">&larr; Back to activities</a>
</div>

<section class="detail-grid">
    <article class="card">
        <div class="activity-badges">
            <?php if (!$isTeacher): ?>
                <span class="badge <?= badge_class($state) ?>"><?= e(ucfirst($state)) ?></span>
            <?php endif; ?>
            <?php if ($isPastDue): ?>
                <span class="badge badge-danger">Past deadline</span>
            <?php endif; ?>
        </div>

        <h2 class="detail-title"><?= e($activity['title']) ?></h2>

        <ul class="meta-list">
            <li><span>Posted by</span><strong><?= e($activity['teacher_name'] ?? 'Unknown') ?></strong></li>
            <li><span>Deadline</span><strong><?= format_date($activity['due_date'], true) ?></strong></li>
            <li><span>Created</span><strong><?= format_date($activity['created_at']) ?></strong></li>
        </ul>

        <h3 class="detail-subtitle">Instructions</h3>
        <p class="detail-description"><?= nl2br(e($activity['description'])) ?></p>
    </article>

    <?php if ($isTeacher): ?>
        <aside class="card side-card">
            <div class="card-header">
                <h3>Submission Summary</h3>
            </div>
            <div class="mini-stats">
                <div class="mini-stat">
                    <span class="mini-stat-value"><?= $stats['total'] ?></span>
                    <span class="mini-stat-label">Submitted</span>
                </div>
                <div class="mini-stat">
                    <span class="mini-stat-value"><?= $stats['graded'] ?></span>
                    <span class="mini-stat-label">Graded</span>
                </div>
                <div class="mini-stat">
                    <span class="mini-stat-value"><?= max(0, $stats['total'] - $stats['graded']) ?></span>
                    <span class="mini-stat-label">Needs grading</span>
                </div>
            </div>
            <div class="stack-buttons">
                <a class="btn btn-primary btn-block" href="submissions.php?activity_id=<?= (int) $activity['id'] ?>">View Submissions</a>
                <a class="btn btn-outline btn-block" href="activities.php?edit=<?= (int) $activity['id'] ?>#activityForm">Edit Activity</a>
            </div>
        </aside>
    <?php else: ?>
        <aside class="card side-card">
            <div class="card-header">
                <h3>Your Submission</h3>
            </div>

            <?php if ($submission): ?>
                <ul class="meta-list">
                    <li><span>Status</span><strong><span class="badge <?= badge_class($state) ?>"><?= e(ucfirst($state)) ?></span></strong></li>
                    <li><span>Submitted on</span><strong><?= format_date($submission['submitted_at'], true) ?></strong></li>
                    <li>
                        <span>File</span>
                        <strong>
                            <?php if (!empty($submission['file_path'])): ?>
                                <a class="link" href="<?= e($submission['file_path']) ?>" target="_blank" rel="noopener">Open file</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </strong>
                    </li>
                </ul>

                <?php if ($state === 'graded'): ?>
                    <div class="grade-box">
                        <span class="grade-box-label">Your grade</span>
                        <span class="grade-box-value"><?= e(grade_text($submission['grade'])) ?></span>
                    </div>
                    <p class="feedback-text">
                        <strong>Teacher feedback:</strong>
                        <?= !empty($submission['feedback']) ? e($submission['feedback']) : 'No feedback was written.' ?>
                    </p>
                <?php else: ?>
                    <p class="notice">Your work was received. Your teacher has not graded it yet.</p>
                <?php endif; ?>
            <?php else: ?>
                <?php if ($isPastDue): ?>
                    <p class="notice notice-warning">The deadline has passed. You can still try to submit, but it may be marked late.</p>
                <?php endif; ?>

                <form action="actions/submit_activity.php" method="post" enctype="multipart/form-data" class="form">
                    <input type="hidden" name="activity_id" value="<?= (int) $activity['id'] ?>">

                    <div class="form-group">
                        <label for="submission_file">Choose your file</label>
                        <input type="file" id="submission_file" name="submission_file" required>
                        <small class="field-hint">Upload one file only. Ask your teacher which file types are allowed.</small>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Submit Work</button>
                </form>
            <?php endif; ?>
        </aside>
    <?php endif; ?>
</section>

<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>