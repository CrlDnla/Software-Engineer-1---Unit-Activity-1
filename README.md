# Student Task and Submission Management System

## What is this?
A simple web system for a classroom. Teachers post activities and check what students submitted. Students see their tasks, upload their work, and read the grade and feedback from the teacher.

## Objectives
- Help teachers manage classroom activities in one place.
- Help students keep track of what they need to pass and when.
- Let students submit their work online instead of on paper or chat.
- Let teachers monitor who has submitted and give grades and feedback.
- Keep the interface simple so anyone can use it without training.

## Features
- Login with a role choice (Student or Teacher)
- Student registration (student accounts only)
- Teacher dashboard with activity counts and recent submissions
- Student dashboard with tasks, status, and grades
- Teacher can create, edit, and delete activities
- Student can view activity details and upload a file (PDF, DOC, DOCX, TXT, JPG, JPEG, PNG, max 5 MB)
- Student can resubmit work
- Teacher can see all submissions, who has not submitted yet, and filter by status
- Teacher can give a grade and feedback
- Profile page for both roles
- Status labels: Pending, Submitted, Graded

See `FEATURES.md` for the full list and who built what.

## Technologies used
- PHP (plain PHP, no framework)
- MySQL with PDO
- HTML, CSS, JavaScript
- XAMPP (Apache + MySQL) for local running
- Git and GitHub for teamwork

## How to run the system

### 1. Install XAMPP
Download XAMPP from apachefriends.org and install it. Open the XAMPP Control Panel and click **Start** on **Apache** and **MySQL**.

### 2. Get the project
Put the project folder inside `C:\xampp\htdocs\`. Example: `C:\xampp\htdocs\taskhub`.

### 3. Create the database
1. Open `http://localhost/phpmyadmin`.
2. Click the **SQL** tab.
3. Open `database/schema.sql`, copy everything, paste it, and click **Go**.
4. You should see a database called `student_task_system` with three tables: `users`, `activities`, `submissions`.

### 4. Create the demo teacher
Open this in your browser:

`http://localhost/taskhub/database/create_demo_teacher.php`

It should say "Demo teacher created."

| Role | Email | Password |
|---|---|---|
| Teacher | teacher@demo.com | Teacher123! |

Students register themselves at `register.php`. There is no teacher registration on purpose.

### 5. Open the system
Go to `http://localhost/taskhub/login.php`.

If your folder has a different name, change `taskhub` in the link.

### Notes
- The `uploads/` folder stores the files students submit. It is created automatically if missing.
- Database settings are in `config/database.php` (default XAMPP: user `root`, no password).
