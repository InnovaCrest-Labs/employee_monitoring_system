<?php
session_start();

// Redirect if logged in
if(isset($_SESSION['user_id'])) {
    switch($_SESSION['role']) {
        case 'admin':
            header('Location: admin/dashboard.php');
            break;
        case 'manager':
            header('Location: manager/dashboard.php');
            break;
        default:
            header('Location: employee/dashboard.php');
    }
    exit();
}

// If not logged in, redirect to login
header('Location: auth/login.php');
exit();
?>