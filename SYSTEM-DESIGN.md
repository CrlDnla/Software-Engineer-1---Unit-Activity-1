# System Design

## User roles

**Teacher**
- Logs in with an account created by the admin (demo script).
- Creates, edits, and deletes their own activities.
- Sees student submissions, grades them, and writes feedback.

**Student**
- Registers their own account.
- Sees all activities posted by teachers.
- Uploads work and can replace it.
- Sees status, grade, and feedback.

A student cannot open teacher pages, and a teacher cannot open student pages.

## Basic workflow

1. Teacher logs in and creates an activity (title, description, deadline).
2. Student registers or logs in and sees the new activity as **Pending**.
3. Student opens the activity and uploads a file. Status becomes **Submitted**.
4. Teacher opens the Submissions page, opens the file, and enters a grade and feedback.
5. Status becomes **Graded**. The student sees the grade and feedback on their dashboard and activities page.

## Main modules

| Module | Pages and files |
|---|---|
| Authentication | `login.php`, `register.php`, `actions/login.php`, `actions/register.php`, `actions/logout.php`, `includes/auth.php` |
| Dashboards | `teacher_dashboard.php`, `student_dashboard.php` |
| Profile | `profile.php` |
| Activities | `activities.php`, `activity_view.php`, `actions/create_activity.php`, `actions/update_activity.php`, `actions/delete_activity.php` |
| Submissions | `actions/submit_activity.php`, `uploads/` |
| Monitoring and grading | `submissions.php`, `actions/grade_submission.php` |
| Shared layout | `includes/header.php`, `includes/footer.php`, `assets/css/`, `assets/js/main.js` |
| Database | `config/database.php`, `database/schema.sql` |

## How the system works (no API)
The system uses normal PHP pages and forms. Each form sends data to an action file, the action file saves it in MySQL and redirects back to a page. Login state is kept with PHP sessions (`$_SESSION['user_id']` and `$_SESSION['role']`).

## Database tables

Database name: `student_task_system`

**users**
| Column | Notes |
|---|---|
| id | Primary key |
| name | Full name |
| email | Unique |
| password | Hashed with `password_hash()` |
| role | `teacher` or `student` |
| created_at | Date created |

**activities**
| Column | Notes |
|---|---|
| id | Primary key |
| teacher_id | Links to `users.id` |
| title | Activity title |
| description | Instructions |
| due_date | Deadline |
| created_at | Date created |

**submissions**
| Column | Notes |
|---|---|
| id | Primary key |
| activity_id | Links to `activities.id` |
| student_id | Links to `users.id` |
| file_path | Saved file, like `uploads/abc123.pdf` |
| submitted_at | Date submitted |
| status | `submitted` or `graded` |
| grade | 0 to 100, empty until graded |
| feedback | Teacher comment |

A student can only have one submission per activity.

## Relationships
- One teacher has many activities.
- One activity has many submissions.
- One student has many submissions.
- Deleting an activity also deletes its submission records.
