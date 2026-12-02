<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_role($role) {
    require_login();
    if (current_user()['role'] !== $role) {
        header('Location: login.php');
        exit;
    }
}