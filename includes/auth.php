<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['role']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function is_user() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

function require_login($role = null) {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
    if ($role && $_SESSION['role'] !== $role) {
        die("Unauthorized access!");
    }
}
?>
