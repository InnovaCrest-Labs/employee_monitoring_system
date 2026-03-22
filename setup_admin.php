<?php
require_once 'config/database.php';

// Check if admin already exists
$check = "SELECT id FROM users WHERE role = 'admin'";
$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) == 0) {
    $employee_id = 'ADMIN001';
    $first_name = 'System';
    $last_name = 'Administrator';
    $email = 'admin@employeemonitor.com';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $role = 'admin';
    
    $query = "INSERT INTO users (employee_id, first_name, last_name, email, password, role, is_active) 
              VALUES ('$employee_id', '$first_name', '$last_name', '$email', '$password', '$role', 1)";
    
    if(mysqli_query($conn, $query)) {
        echo "<h2 style='color:green;'>✅ Admin user created successfully!</h2>";
        echo "<p>Email: admin@employeemonitor.com</p>";
        echo "<p>Password: admin123</p>";
    } else {
        echo "<h2 style='color:red;'>❌ Error: " . mysqli_error($conn) . "</h2>";
    }
} else {
    echo "<h2>⚠️ Admin user already exists!</h2>";
}
echo "<p><a href='auth/login.php'>Click here to login</a></p>";
?>