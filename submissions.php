<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

require_role('teacher');

$user = current_user();

if (!function_exists('grade_text')) {
    function grade_text($grade)
    {
        if ($grade === null || $grade === '') {
            return '';
        }
        $text = rtrim(rtrim(number_format((float) $grade, 2, '.', ''), '0'), '.');
        return $text === '' ? '0' : $text;
    }
}

$selectedActivity = (int) ($_GET['activity_id'] ?? 0);
$show = $_GET['show'] ?? 'all';
if (!in_array($show, ['all', 'ungraded', 'graded'], true)) {
    $show = 'all';
}

$teacherActivities = [];
$submissions = [];
$missingStudents = [];
$selectedTitle = '';
$loadError = '';

try {
    $stmt = $pdo->prepare('SELECT id, title FROM activities WHERE teacher_id = ? ORDER BY due_date DESC');
    $stmt->execute([$user['id']]);
    $teacherActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $validSelected = false;
    foreach ($teacherActivities as $act) {
        if ((int) $act['id'] === $selectedActivity) {
            $validSelected = true;
            $selectedTitle = $act['title'];
            break;
        }
    }
    if (!$validSelected) {
        $selectedActivity = 0;
    }

    $sql = 'SELECT s.id, s.activity_id, s.file_path, s.submitted_at, s.status, s.grade, s.feedback,
                   u.name AS student_name, u.email AS student_email,
                   a.title AS activity_title
            FROM submissions s
            INNER JOIN activities a ON a.id = s.activity_id
            INNER JOIN users u ON u.id = s.student_id
            WHERE a.teacher_id = ?';
    $params = [$user['id']];

    if ($selectedActivity > 0) {
        $sql .= ' AND a.id = ?';
        $params[] = $selectedActivity;
    }
    if ($show === 'ungraded') {
        $sql .= ' AND s.grade IS NULL';
    } elseif ($show === 'graded') {
        $sql .= ' AND s.grade IS NOT NULL';
    }
    $sql .= ' ORDER BY s.submitted_at DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($selectedActivity > 0) {
        $stmt = $pdo->prepare(
            "SELECT u.id, u.name
             FROM users u
             WHERE u.role = 'student'
               AND u.id NOT IN (SELECT student_id FROM submissions WHERE activity_id = ?)
             ORDER BY u.name ASC"
        );
        $stmt->execute([$selectedActivity]);
        $missingStudents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    $loadError = 'Could not load submissions. Please check the database connection and tables.';
}

$pageTitle = 'Student Submissions';
$activePage = 'submissions';

include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/activities.css">

<?php render_flash(); ?>
<?php if ($loadError !== ''): ?>
    <div class="alert alert-error"><span><?= e($loadError) ?></span></div>
<?php endif; ?>

<section class="card">
    <form action="submissions.php" method="get" class="filter-bar">
        <div class="form-group">
            <label for="activity_id">Activity</label>
            <select id="activity_id" name="activity_id">
                <option value="0">All activities</option>
                <?php foreach ($teacherActivities as $act): ?>
                    <option value="<?= (int) $act['id'] ?>" <?= (int) $act['id'] === $selectedActivity ? 'selected' : '' ?>>
                        <?= e($act['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="show">Show</label>
            <select id="show" name="show">
                <option value="all" <?= $show === 'all' ? 'selected' : '' ?>>All submissions</option>
                <option value="ungraded" <?= $show === 'ungraded' ? 'selected' : '' ?>>Needs grading</option>
                <option value="graded" <?= $show === 'graded' ? 'selected' : '' ?>>Already graded</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Apply</button>
    </form>
</section>

<?php if ($selectedActivity > 0 && count($missingStudents) > 0): ?>
    <section class="card">
        <div class="card-header">
            <h3>Not yet submitted for "<?= e($selectedTitle) ?>"</h3>
            <span class="badge badge-warning"><?= count($missingStudents) ?> student<?= count($missingStudents) === 1 ? '' : 's' ?></span>
        </div>
        <ul class="missing-list">
            <?php foreach ($missingStudents as $missing): ?>
                <li><?= e($missing['name']) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php if (count($submissions) === 0): ?>
    <p class="empty-state">No submissions found<?= $selectedActivity > 0 ? ' for this activity' : '' ?>.</p>
<?php else: ?>
    <section class="submission-list">
        <?php foreach ($submissions as $sub): ?>
            <?php
            $hasGrade = $sub['grade'] !== null && $sub['grade'] !== '';
            $state = $hasGrade ? 'graded' : 'submitted';
            ?>
            <article class="card submission-card">
                <div class="submission-head">
                    <div>
                        <h3><?= e($sub['student_name']) ?></h3>
                        <small class="muted"><?= e($sub['student_email']) ?></small>
                    </div>
                    <span class="badge <?= badge_class($state) ?>"><?= e(ucfirst($state)) ?></span>
                </div>

                <ul class="meta-list">
                    <li><span>Activity</span><strong><?= e($sub['activity_title']) ?></strong></li>
                    <li><span>Submitted</span><strong><?= format_date($sub['submitted_at'], true) ?></strong></li>
                    <li>
                        <span>File</span>
                        <strong>
                            <?php if (!empty($sub['file_path'])): ?>
                                <a class="link" href="<?= e($sub['file_path']) ?>" target="_blank" rel="noopener">Open file</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </strong>
                    </li>
                </ul>

                <form action="actions/grade_submission.php" method="post" class="grade-form">
                    <input type="hidden" name="submission_id" value="<?= (int) $sub['id'] ?>">
                    <input type="hidden" name="activity_id" value="<?= (int) $sub['activity_id'] ?>">

                    <div class="grade-form-grid">
                        <div class="form-group">
                            <label for="grade_<?= (int) $sub['id'] ?>">Grade (0 to 100)</label>
                            <input type="number" id="grade_<?= (int) $sub['id'] ?>" name="grade" min="0" max="100" step="0.01" value="<?= e(grade_text($sub['grade'])) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="feedback_<?= (int) $sub['id'] ?>">Feedback</label>
                            <textarea id="feedback_<?= (int) $sub['id'] ?>" name="feedback" rows="3" placeholder="Write a short comment for the student"><?= e($sub['feedback'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm"><?= $hasGrade ? 'Update Grade' : 'Save Grade' ?></button>
                </form>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>