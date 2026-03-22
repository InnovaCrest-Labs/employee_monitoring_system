<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkAuth();

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user data
$query = "SELECT * FROM users WHERE id = $user_id";
$user = mysqli_fetch_assoc(mysqli_query($conn, $query));

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $department = sanitize($_POST['department']);
    $position = sanitize($_POST['position']);
    
    // Check if email is taken by another user
    $check = "SELECT id FROM users WHERE email = '$email' AND id != $user_id";
    $check_result = mysqli_query($conn, $check);
    
    if(mysqli_num_rows($check_result) > 0) {
        $error = "Email already exists for another user";
    } else {
        $update = "UPDATE users SET 
                   first_name = '$first_name',
                   last_name = '$last_name',
                   email = '$email',
                   phone = '$phone',
                   department = '$department',
                   position = '$position'
                   WHERE id = $user_id";
        
        if(mysqli_query($conn, $update)) {
            // Update password if provided
            if(!empty($_POST['current_password']) && !empty($_POST['new_password'])) {
                $password_check = "SELECT password FROM users WHERE id = $user_id";
                $current = mysqli_fetch_assoc(mysqli_query($conn, $password_check));
                
                if(password_verify($_POST['current_password'], $current['password'])) {
                    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                    mysqli_query($conn, "UPDATE users SET password = '$new_password' WHERE id = $user_id");
                    $success = "Profile updated successfully. Password changed.";
                } else {
                    $error = "Current password is incorrect";
                }
            } else {
                $success = "Profile updated successfully";
            }
            
            // Update session name
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            
            // Refresh user data
            $user = mysqli_fetch_assoc(mysqli_query($conn, $query));
        } else {
            $error = "Error updating profile: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <h2>My Profile</h2>
                
                <?php if($error): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <div class="profile-container">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <img src="../assets/images/default-avatar.png" alt="Avatar">
                        </div>
                        <div class="profile-info">
                            <h3><?php echo $user['first_name'] . ' ' . $user['last_name']; ?></h3>
                            <p><?php echo ucfirst($user['role']); ?></p>
                            <p><?php echo $user['employee_id']; ?></p>
                        </div>
                    </div>
                    
                    <form method="POST" action="" class="profile-form">
                        <h3>Personal Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name *</label>
                                <input type="text" name="first_name" required value="<?php echo $user['first_name']; ?>">
                            </div>
                            <div class="form-group">
                                <label>Last Name *</label>
                                <input type="text" name="last_name" required value="<?php echo $user['last_name']; ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="email" required value="<?php echo $user['email']; ?>">
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" value="<?php echo $user['phone']; ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Department</label>
                                <input type="text" name="department" value="<?php echo $user['department']; ?>">
                            </div>
                            <div class="form-group">
                                <label>Position</label>
                                <input type="text" name="position" value="<?php echo $user['position']; ?>">
                            </div>
                        </div>
                        
                        <h3>Change Password</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Current Password</label>
                                <input type="password" name="current_password">
                            </div>
                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" name="new_password">
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        .profile-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }