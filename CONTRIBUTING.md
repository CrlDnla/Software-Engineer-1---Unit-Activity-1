# Contributing Guide

## Team member assignments

| Role | Responsibility | Branch | GitHub account |
|---|---|---|---|
| Frontend Developer 1 | Login, registration, dashboards, profile, navigation | `feature/frontend-auth-dashboard-profile` | (add username) |
| Frontend Developer 2 | Activities, submissions, monitoring, grading pages | `feature/frontend-activities-submissions` | (add username) |
| Backend Developer 1 | Database, authentication, activity processing | `feature/backend-auth-dashboard-activities` | (add username) |
| Backend Developer 2 | File upload, submissions, grading, feedback | `feature/backend-submissions-monitoring-feedback` | (add username) |

Project leads review every pull request.

## Branch naming
Use `feature/<area>-<what-it-does>`, all lowercase, with dashes.

Examples:
- `feature/frontend-activities-submissions`
- `feature/backend-submissions-monitoring-feedback`

For small fixes use `fix/<short-description>`, for example `fix/login-role-picker`.

Never work directly on `main`.

## Commit messages
Start with a verb, keep it short, and say what changed.

Good examples:
- `Add database schema, connection, and authentication helpers`
- `Add role selector to login page`
- `Fix grade validation on submissions page`

Avoid messages like `update`, `changes`, or `Add files via upload`.

## Who edits which files
Only edit the files assigned to your role. If you need a change in someone else's file, tell that developer or open a small pull request that explains why.

Shared files and owners:
- `config/database.php`, `includes/auth.php`, `database/schema.sql`: Backend Dev 1
- `includes/header.php`, `includes/footer.php`, `assets/css/auth-dashboard.css`: Frontend Dev 1
- `assets/css/activities.css`: Frontend Dev 2

## Pull request guidelines
1. Open the pull request from your feature branch into `main`.
2. Use a clear title, like `Add backend: database, authentication, and activity processing`.
3. In the description, say what you built and what your files depend on.
4. Add the project leads and teammates as reviewers.
5. Before asking for review, open the **Files changed** tab and check:
   - File paths start at the project root (no extra folder like `taskhub/`).
   - No test-only files such as `fake_login.php` or `uploads/.htaccess`.
   - No files that belong to another developer.
6. Test your work locally in XAMPP first.

## Merging guidelines
- At least one reviewer should approve before merging.
- You cannot approve your own pull request.
- Merge in this order so nothing breaks:
  1. Backend Dev 1 (database and authentication)
  2. Frontend Dev 1 (layout, header, footer, dashboards)
  3. Frontend Dev 2 (activities and submissions pages)
  4. Backend Dev 2 (upload and grading)
- If two branches change the same file, talk to each other and resolve the conflict together.
- After merging, pull the latest `main` before starting new work.
