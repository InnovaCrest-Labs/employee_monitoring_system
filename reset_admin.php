<?php
require_once 'config/database.php';

echo "<h2>Admin Password Reset Tool</h2>";

// First, check if admin exists
$check = "SELECT id, email FROM users WHERE role = 'admin'";
$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
    
    // Update password to 'admin123'
    $new_password = password_hash('admin123', PASSWORD_DEFAULT);
    $update = "UPDATE users SET password = '$new_password' WHERE role = 'admin'";
    
    if(mysqli_query($conn, $update)) {
        echo "<p style='color:green;'>✅ Admin password has been reset successfully!</p>";
        echo "<p><strong>Email:</strong> " . $admin['email'] . "</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
    } else {
        echo "<p style='color:red;'>❌ Error resetting password: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p>⚠️ No admin user found. Creating new admin...</p>";
    
    // Create new admin
    $employee_id = 'ADMIN001';
    $first_name = 'System';
    $last_name = 'Admin';
    $email = 'admin@employeemonitor.com';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    
    $insert = "INSERT INTO users (employee_id, first_name, last_name, email, password, role, is_active) 
               VALUES ('$employee_id', '$first_name', '$last_name', '$email', '$password', 'admin', 1)";
    
    if(mysqli_query($conn, $insert)) {
        echo "<p style='color:green;'>✅ New admin user created!</p>";
        echo "<p><strong>Email:</strong> admin@employeemonitor.com</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . mysqli_error($conn) . "</p>";
    }
}

echo "<p><a href='auth/login.php'>Click here to login →</a></p>";
?>