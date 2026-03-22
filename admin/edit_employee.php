<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['admin']);

if(!isset($_GET['id'])) {
    redirect('employees.php');
}

$employee_id = sanitize($_GET['id']);
$error = '';
$success = '';

// Get employee data
$query = "SELECT * FROM users WHERE id = $employee_id";
$result = mysqli_query($conn, $query);
$employee = mysqli_fetch_assoc($result);

if(!$employee) {
    redirect('employees.php');
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $department = sanitize($_POST['department']);
    $position = sanitize($_POST['position']);
    $phone = sanitize($_POST['phone']);
    $role = sanitize($_POST['role']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Check if email is taken by another user
    $check = "SELECT id FROM users WHERE email = '$email' AND id != $employee_id";
    $check_result = mysqli_query($conn, $check);
    
    if(mysqli_num_rows($check_result) > 0) {
        $error = "Email already exists for another user";
    } else {
        $update = "UPDATE users SET 
                   first_name = '$first_name',
                   last_name = '$last_name',
                   email = '$email',
                   department = '$department',
                   position = '$position',
                   phone = '$phone',
                   role = '$role',
                   is_active = $is_active
                   WHERE id = $employee_id";
        
        if(mysqli_query($conn, $update)) {
            // Update password if provided
            if(!empty($_POST['new_password'])) {
                $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                mysqli_query($conn, "UPDATE users SET password = '$new_password' WHERE id = $employee_id");
            }
            
            logActivity($_SESSION['user_id'], 'Update Employee', "Updated employee: $first_name $last_name");
            $success = "Employee updated successfully";
            
            // Refresh employee data
            $result = mysqli_query($conn, $query);
            $employee = mysqli_fetch_assoc($result);
        } else {
            $error = "Error updating employee: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <h2>Edit Employee</h2>
                    <a href="employees.php" class="btn-secondary">Back to List</a>
                </div>
                
                <?php if($error): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" class="form-horizontal">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Employee ID</label>
                            <input type="text" value="<?php echo $employee['employee_id']; ?>" disabled>
                            <small>Employee ID cannot be changed</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Role *</label>
                            <select name="role" required>
                                <option value="employee" <?php echo $employee['role'] == 'employee' ? 'selected' : ''; ?>>Employee</option>
                                <option value="manager" <?php echo $employee['role'] == 'manager' ? 'selected' : ''; ?>>Manager</option>
                                <option value="admin" <?php echo $employee['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name *</label>
                            <input type="text" name="first_name" required value="<?php echo $employee['first_name']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Last Name *</label>
                            <input type="text" name="last_name" required value="<?php echo $employee['last_name']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" required value="<?php echo $employee['email']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" value="<?php echo $employee['phone']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Department</label>
                            <input type="text" name="department" value="<?php echo $employee['department']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Position</label>
                            <input type="text" name="position" value="<?php echo $employee['position']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>New Password (leave blank to keep current)</label>
                            <input type="password" name="new_password">
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" <?php echo $employee['is_active'] ? 'checked' : ''; ?>>
                                Active Account
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Update Employee</button>
                        <a href="employees.php" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>