<?php
// Authentication check for all pages
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../auth/login.php');
        exit();
    }
}

// Role-based access control
function checkRole($allowed_roles) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
        header('Location: ../index.php');
        exit();
    }
}

// Check if page is accessed by correct role
function requireRole($role) {
    checkAuth();
    if ($_SESSION['role'] !== $role) {
        header('Location: ../index.php');
        exit();
    }
}
?>