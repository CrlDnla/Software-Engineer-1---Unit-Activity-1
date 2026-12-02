# Features

Developer roles:
- **Frontend Dev 1**: Authentication, Dashboards and Profile pages
- **Frontend Dev 2**: Activities and Submissions pages
- **Backend Dev 1**: Database, Authentication and Activities processing
- **Backend Dev 2**: Submissions, Monitoring and Feedback processing

| Feature | Short description | Assigned developer |
|---|---|---|
| Database setup | Creates the `student_task_system` database with users, activities, and submissions tables | Backend Dev 1 |
| Database connection | Shared PDO connection (`$pdo`) with a clear error if it fails | Backend Dev 1 |
| Login | Users log in with email and password, and choose Student or Teacher | Frontend Dev 1 (page), Backend Dev 1 (processing) |
| Registration | Students create their own account. Teacher accounts cannot be self-registered | Frontend Dev 1 (page), Backend Dev 1 (processing) |
| Logout | Ends the session and returns to login | Frontend Dev 1 (link), Backend Dev 1 (processing) |
| Role-based access | Teacher-only and student-only pages are protected | Backend Dev 1 |
| Demo teacher | Script that creates a teacher account with a hashed password | Backend Dev 1 |
| Teacher dashboard | Shows activity counts and recent student submissions | Frontend Dev 1 |
| Student dashboard | Shows assigned activities, status, grades, and feedback | Frontend Dev 1 |
| Profile page | Shows the logged-in user's information | Frontend Dev 1 |
| Navigation and layout | Sidebar, top bar, shared header and footer, blue and white design | Frontend Dev 1 |
| Activity management | Teacher creates, edits, and deletes activities | Frontend Dev 2 (page), Backend Dev 1 (processing) |
| Activity list for students | Students see activities with deadlines and filter by Pending, Submitted, Graded | Frontend Dev 2 |
| Activity details | Shows the full instructions, deadline, and the student's own submission | Frontend Dev 2 |
| Student submission | Student uploads a file for an activity and can resubmit | Frontend Dev 2 (form), Backend Dev 2 (processing) |
| File upload checks | Checks file type, real content, size (5 MB), and gives files safe random names | Backend Dev 2 |
| Submission monitoring | Teacher sees every submission, the file, the date, and who has not submitted | Frontend Dev 2 |
| Grading | Teacher enters a grade from 0 to 100 | Frontend Dev 2 (form), Backend Dev 2 (processing) |
| Feedback | Teacher writes a comment the student can read | Frontend Dev 2 (form), Backend Dev 2 (processing) |
| Status tracking | Pending, Submitted, and Graded labels | Backend Dev 2, Frontend Dev 2 |
