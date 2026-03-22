<?php
require_once '../config/database.php';

if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../auth/login.php');
}

// Handle employee deletion
if (isset($_GET['delete'])) {
    $id = sanitize($_GET['delete']);
    
    // Check if user exists and is not admin
    $check_query = "SELECT role FROM users WHERE id = $id";
    $check_result = mysqli_query($conn, $check_query);
    $user = mysqli_fetch_assoc($check_result);
    
    if ($user && $user['role'] != 'admin') {
        $query = "DELETE FROM users WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            logActivity($_SESSION['user_id'], 'Delete Employee', "Deleted user ID: $id (Role: {$user['role']})");
            $_SESSION['success'] = "User deleted successfully";
        } else {
            $_SESSION['error'] = "Error deleting user";
        }
    } else {
        $_SESSION['error'] = "Cannot delete admin users";
    }
    redirect('employees.php');
}

// Get all employees and managers (excluding admins)
$query = "SELECT * FROM users WHERE role IN ('employee', 'manager') ORDER BY created_at DESC";
$employees = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Employees</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <h2>Manage Employees</h2>
                    <a href="add_employee.php" class="btn-primary">Add New Employee</a>
                </div>
                
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($emp = mysqli_fetch_assoc($employees)): ?>
                        <tr>
                            <td><?php echo $emp['employee_id']; ?></td>
                            <td><?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?></td>
                            <td><?php echo $emp['email']; ?></td>
                            <td><?php echo $emp['department'] ?? 'N/A'; ?></td>
                            <td><?php echo $emp['position'] ?? 'N/A'; ?></td>
                            <td>
                                <span class="badge <?php echo $emp['role'] == 'manager' ? 'badge-warning' : 'badge-success'; ?>">
                                    <?php echo ucfirst($emp['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo $emp['is_active'] ? 'badge-success' : 'badge-danger'; ?>">
                                    <?php echo $emp['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_employee.php?id=<?php echo $emp['id']; ?>" class="btn-sm btn-edit">Edit</a>
                                <a href="?delete=<?php echo $emp['id']; ?>" class="btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete <?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?>? This action cannot be undone.')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>