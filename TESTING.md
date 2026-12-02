# Testing

Tested locally on XAMPP (Apache + MySQL) in a browser.

How to read the Actual Result column:
- Rows marked **Pass** were confirmed during development.
- Rows marked **Not yet tested** still need to be run. Fill in the Actual Result and change the last column to Pass or Fail after testing.

## Test cases

| # | Feature | Test scenario | Expected result | Actual result | Pass / Fail |
|---|---|---|---|---|---|
| 1 | Database | Run `database/schema.sql` in phpMyAdmin | Database `student_task_system` with `users`, `activities`, `submissions` is created | All three tables appeared in phpMyAdmin | Pass |
| 2 | Login page | Open `login.php` | Blue login page with email, password, and role choice | Page loaded correctly | Pass |
| 3 | Registration page | Open `register.php` | Registration form shows | Page loaded correctly | Pass |
| 4 | Registration | Register a new student with valid details | Account is created, redirected to login with a success message | Not yet tested | |
| 5 | Registration | Register again with the same email | Red message that the email is already registered | Not yet tested | |
| 6 | Registration | Enter two different passwords | Passwords do not match message | Not yet tested | |
| 7 | Demo teacher | Open `database/create_demo_teacher.php` | Teacher account is created, shows credentials | Not yet tested | |
| 8 | Login | Student logs in with correct details and Student selected | Goes to student dashboard | Not yet tested | |
| 9 | Login | Student logs in with Teacher selected | Message that this is a Student account | Not yet tested | |
| 10 | Login | Wrong password | Incorrect email or password message | Not yet tested | |
| 11 | Login | Teacher logs in with `teacher@demo.com` and Teacher selected | Goes to teacher dashboard | Not yet tested | |
| 12 | Access control | Student opens `teacher_dashboard.php` | Redirected away with a permission message | Not yet tested | |
| 13 | Access control | Open `activities.php` while logged out | Redirected to login | Not yet tested | |
| 14 | Student dashboard | Log in as student with sample data | Cards show activity counts, table shows status, grade, and feedback | Dashboard showed correct counts, Overdue / Graded / Pending labels, grade 95 and feedback | Pass |
| 15 | Teacher dashboard | Log in as teacher with submissions | Shows activity counts and recent submissions | Not yet tested | |
| 16 | Profile | Open `profile.php` | Shows name, email, role, member since | Not yet tested | |
| 17 | Create activity | Teacher fills in title, description, deadline | Activity appears in the table with a success message | Not yet tested | |
| 18 | Edit activity | Teacher clicks Edit and saves changes | Changes appear in the table | Not yet tested | |
| 19 | Delete activity | Teacher clicks Delete and confirms | Activity is removed | Not yet tested | |
| 20 | Activity list | Student opens Activities and uses the filter tabs | Cards show correct status, filters change the list | Not yet tested | |
| 21 | Submit work | Student uploads a small PDF | Success message, status becomes Submitted, file appears in `uploads/` | Not yet tested | |
| 22 | Resubmit | Student uploads a new file for the same activity | Old file is replaced, status is Submitted again | Not yet tested | |
| 23 | File checks | Upload a file over 5 MB | Error message about file size | Not yet tested | |
| 24 | File checks | Upload a `.exe` or `.php` file | File is rejected | Not yet tested | |
| 25 | File checks | Rename a text file to `.pdf` and upload | File is rejected because the content does not match | Not yet tested | |
| 26 | Monitoring | Teacher opens Submissions | Sees student name, date, file link, and who has not submitted | Not yet tested | |
| 27 | Grading | Teacher enters grade 88 and feedback, then saves | Success message, status becomes Graded | Not yet tested | |
| 28 | Grading | Grade value above 100 (edited in the browser) | Server rejects it | Not yet tested | |
| 29 | Grading | Teacher tries to grade another teacher's submission | Blocked with an error message | Not yet tested | |
| 30 | Student result | Student opens Activities after grading | Sees the grade and feedback | Not yet tested | |
| 31 | Logout | Click Logout | Returns to login, protected pages are blocked | Not yet tested | |
| 32 | Responsive | Resize the browser to phone width | Sidebar becomes a menu button, tables become cards | Not yet tested | |
