<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['manager']);

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    redirect('dashboard.php');
}

$leave_id = sanitize($_GET['id']);
$status = sanitize($_GET['status']);
$manager_id = $_SESSION['user_id'];

// Validate status
if (!in_array($status, ['approved', 'rejected'])) {
    redirect('dashboard.php');
}

// Get leave request
$leave_query = "SELECT lr.*, u.department 
                FROM leave_requests lr 
                JOIN users u ON lr.user_id = u.id 
                WHERE lr.id = $leave_id";
$leave = mysqli_fetch_assoc(mysqli_query($conn, $leave_query));

if (!$leave) {
    $_SESSION['error'] = "Leave request not found";
    redirect('dashboard.php');
}

// Verify manager's authority (check if employee is in manager's department)
$manager_query = "SELECT department FROM users WHERE id = $manager_id";
$manager = mysqli_fetch_assoc(mysqli_query($conn, $manager_query));

if ($leave['department'] !== $manager['department']) {
    $_SESSION['error'] = "You don't have permission to process this leave request";
    redirect('dashboard.php');
}

// Update leave request
$update_query = "UPDATE leave_requests 
                 SET status = '$status', 
                     reviewed_by = $manager_id,
                     review_comments = 'Approved by manager'
                 WHERE id = $leave_id";

if (mysqli_query($conn, $update_query)) {
    logActivity($manager_id, 'Process Leave Request', "Leave request $leave_id marked as $status");
    $_SESSION['success'] = "Leave request " . ucfirst($status) . " successfully";
} else {
    $_SESSION['error'] = "Error processing leave request: " . mysqli_error($conn);
}

redirect('dashboard.php');
?>
