<?php
$pdo = new PDO('mysql:host=localhost;dbname=student_task_system;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);