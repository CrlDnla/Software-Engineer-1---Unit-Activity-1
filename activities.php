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

$activities = [];
$items = [];
$counts = ['all' => 0, 'pending' => 0, 'submitted' => 0, 'graded' => 0];
$editing = null;
$editDue = '';
$filter = 'all';
$loadError = '';

try {
    if ($isTeacher) {
        $stmt = $pdo->prepare(
            'SELECT a.id, a.title, a.description, a.due_date, a.created_at,
                    COUNT(s.id) AS submission_count,
                    COALESCE(SUM(s.grade IS NOT NULL), 0) AS graded_count
             FROM activities a
             LEFT JOIN submissions s ON s.activity_id = a.id
             WHERE a.teacher_id = ?
             GROUP BY a.id, a.title, a.description, a.due_date, a.created_at
             ORDER BY a.due_date DESC'
        );
        $stmt->execute([$user['id']]);
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $editId = (int) ($_GET['edit'] ?? 0);
        if ($editId > 0) {
            foreach ($activities as $row) {
                if ((int) $row['id'] === $editId) {
                    $editing = $row;
                    break;
                }
            }
            if ($editing && !empty($editing['due_date'])) {
                $editDue = date('Y-m-d\TH:i', strtotime($editing['due_date']));
            }
        }
    } else {
        $stmt = $pdo->prepare(
            'SELECT a.id, a.title, a.description, a.due_date,
                    t.name AS teacher_name,
                    s.id AS submission_id, s.submitted_at, s.grade, s.feedback
             FROM activities a
             LEFT JOIN users t ON t.id = a.teacher_id
             LEFT JOIN submissions s ON s.activity_id = a.id AND s.student_id = ?
             ORDER BY a.due_date ASC'
        );
        $stmt->execute([$user['id']]);
        $studentRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $filter = $_GET['filter'] ?? 'all';
        if (!in_array($filter, ['all', 'pending', 'submitted', 'graded'], true)) {
            $filter = 'all';
        }

        foreach ($studentRows as $row) {
            if ($row['submission_id'] === null) {
                $state = 'pending';
            } elseif ($row['grade'] !== null && $row['grade'] !== '') {
                $state = 'graded';
            } else {
                $state = 'submitted';
            }
            $row['state'] = $state;
            $counts['all']++;
            $counts[$state]++;
            if ($filter === 'all' || $filter === $state) {
                $items[] = $row;
            }
        }
    }
} catch (PDOException $e) {
    $loadError = 'Could not load activities. Please check the database connection and tables.';
}

$pageTitle = $isTeacher ? 'Manage Activities' : 'My Activities';
$activePage = 'activities';

include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/activities.css">

<?php render_flash(); ?>
<?php if ($loadError !== ''): ?>
    <div class="alert alert-error"><span><?= e($loadError) ?></span></div>
<?php endif; ?>

<?php if ($isTeacher): ?>

<section class="card" id="activityForm">
    <div class="card-header">
        <h3><?= $editing ? 'Edit Activity' : 'Create New Activity' ?></h3>
        <?php if ($editing): ?>
            <a class="btn btn-outline btn-sm" href="activities.php">Cancel editing</a>
        <?php endif; ?>
    </div>

    <form action="<?= $editing ? 'actions/update_activity.php' : 'actions/create_activity.php' ?>" method="post" class="form">
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="200" placeholder="Example: Activity 1 - HTML Basics" value="<?= $editing ? e($editing['title']) : '' ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" placeholder="Explain what the students need to do" required><?= $editing ? e($editing['description']) : '' ?></textarea>
        </div>

        <div class="form-group form-group-narrow">
            <label for="due_date">Deadline</label>
            <input type="datetime-local" id="due_date" name="due_date" value="<?= e($editDue) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary"><?= $editing ? 'Save Changes' : 'Create Activity' ?></button>
    </form>
</section>

<section class="card">
    <div class="card-header">
        <h3>My Activities</h3>
        <a class="btn btn-outline btn-sm" href="submissions.php">View all submissions</a>
    </div>

    <?php if (count($activities) === 0): ?>
        <p class="empty-state">You have not created any activities yet. Use the form above to make your first one.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Deadline</th>
                        <th>Submissions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activities as $act): ?>
                        <tr>
                            <td data-label="Activity">
                                <strong><?= e($act['title']) ?></strong>
                                <?php if (!empty($act['description'])): ?>
                                    <small class="cell-sub"><?= e(mb_strimwidth($act['description'], 0, 100, '...')) ?></small>
                                <?php endif; ?>
                            </td>
                            <td data-label="Deadline"><?= format_date($act['due_date'], true) ?></td>
                            <td data-label="Submissions">
                                <span class="badge badge-info"><?= (int) $act['submission_count'] ?> submitted</span>
                                <small class="cell-sub"><?= (int) $act['graded_count'] ?> graded</small>
                            </td>
                            <td data-label="Actions">
                                <div class="btn-row">
                                    <a class="btn btn-outline btn-sm" href="activity_view.php?id=<?= (int) $act['id'] ?>">View</a>
                                    <a class="btn btn-outline btn-sm" href="submissions.php?activity_id=<?= (int) $act['id'] ?>">Submissions</a>
                                    <a class="btn btn-outline btn-sm" href="activities.php?edit=<?= (int) $act['id'] ?>#activityForm">Edit</a>
                                    <form action="actions/delete_activity.php" method="post" class="inline-form" onsubmit="return confirm('Delete this activity and all of its submissions?');">
                                        <input type="hidden" name="id" value="<?= (int) $act['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php else: ?>

<section class="filter-tabs">
    <a class="tab <?= $filter === 'all' ? 'active' : '' ?>" href="activities.php">All (<?= $counts['all'] ?>)</a>
    <a class="tab <?= $filter === 'pending' ? 'active' : '' ?>" href="activities.php?filter=pending">Pending (<?= $counts['pending'] ?>)</a>
    <a class="tab <?= $filter === 'submitted' ? 'active' : '' ?>" href="activities.php?filter=submitted">Submitted (<?= $counts['submitted'] ?>)</a>
    <a class="tab <?= $filter === 'graded' ? 'active' : '' ?>" href="activities.php?filter=graded">Graded (<?= $counts['graded'] ?>)</a>
</section>

<?php if (count($items) === 0): ?>
    <p class="empty-state">
        <?= $counts['all'] === 0 ? 'No activities have been posted yet. Check back soon.' : 'No activities match this filter.' ?>
    </p>
<?php else: ?>
    <section class="activity-grid">
        <?php foreach ($items as $item): ?>
            <?php $isOverdue = $item['state'] === 'pending' && !empty($item['due_date']) && strtotime($item['due_date']) < time(); ?>
            <article class="card activity-card">
                <div class="activity-badges">
                    <span class="badge <?= badge_class($item['state']) ?>"><?= e(ucfirst($item['state'])) ?></span>
                    <?php if ($isOverdue): ?>
                        <span class="badge badge-danger">Overdue</span>
                    <?php endif; ?>
                </div>

                <h3><?= e($item['title']) ?></h3>
                <?php if (!empty($item['teacher_name'])): ?>
                    <p class="activity-teacher">Posted by <?= e($item['teacher_name']) ?></p>
                <?php endif; ?>
                <?php if (!empty($item['description'])): ?>
                    <p class="activity-desc"><?= e(mb_strimwidth($item['description'], 0, 140, '...')) ?></p>
                <?php endif; ?>

                <ul class="meta-list">
                    <li><span>Deadline</span><strong><?= format_date($item['due_date'], true) ?></strong></li>
                    <?php if ($item['submission_id'] !== null): ?>
                        <li><span>Submitted</span><strong><?= format_date($item['submitted_at'], true) ?></strong></li>
                    <?php endif; ?>
                </ul>

                <?php if ($item['state'] === 'graded'): ?>
                    <div class="grade-box">
                        <span class="grade-box-label">Grade</span>
                        <span class="grade-box-value"><?= e(grade_text($item['grade'])) ?></span>
                    </div>
                    <?php if (!empty($item['feedback'])): ?>
                        <p class="feedback-text"><strong>Feedback:</strong> <?= e($item['feedback']) ?></p>
                    <?php endif; ?>
                <?php endif; ?>

                <a class="btn btn-primary btn-block" href="activity_view.php?id=<?= (int) $item['id'] ?>">
                    <?= $item['state'] === 'pending' ? 'Open and Submit' : 'View Details' ?>
                </a>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>