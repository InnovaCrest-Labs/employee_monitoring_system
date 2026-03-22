<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['admin']);

if(!isset($_GET['id'])) {
    redirect('employees.php');
}

$employee_id = sanitize($_GET['id']);

// Check if user exists and is not admin
$check_query = "SELECT id, role, first_name, last_name FROM users WHERE id = $employee_id";
$check_result = mysqli_query($conn, $check_query);
$user = mysqli_fetch_assoc($check_result);

if (!$user) {
    $_SESSION['error'] = "Employee not found";
    redirect('employees.php');
}

if ($user['role'] === 'admin') {
    $_SESSION['error'] = "Cannot delete admin users";
    redirect('employees.php');
}

// Delete user and related data
$conn->begin_transaction();

try {
    // Delete attendance records
    mysqli_query($conn, "DELETE FROM attendance WHERE user_id = $employee_id");
    
    // Delete task assignments
    mysqli_query($conn, "DELETE FROM tasks WHERE assigned_to = $employee_id");
    
    // Delete task progress
    mysqli_query($conn, "DELETE FROM task_progress WHERE user_id = $employee_id");
    
    // Delete leave requests
    mysqli_query($conn, "DELETE FROM leave_requests WHERE user_id = $employee_id");
    
    // Delete activity logs
    mysqli_query($conn, "DELETE FROM activity_logs WHERE user_id = $employee_id");
    
    // Delete user
    $delete_query = "DELETE FROM users WHERE id = $employee_id";
    mysqli_query($conn, $delete_query);
    
    // Log the deletion
    logActivity($_SESSION['user_id'], 'Delete Employee', "Deleted employee: {$user['first_name']} {$user['last_name']} (ID: {$user['role']})");
    
    $conn->commit();
    $_SESSION['success'] = "Employee '{$user['first_name']} {$user['last_name']}' deleted successfully";
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = "Error deleting employee: " . $e->getMessage();
}

redirect('employees.php');
?>
