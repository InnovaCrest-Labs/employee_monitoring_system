<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'employee_monitoring_db');

if(!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

echo "<h2>Database Connected Successfully!</h2>";

// Check users table
$result = mysqli_query($conn, "SELECT * FROM users");
if(mysqli_num_rows($result) > 0) {
    echo "<h3>Users in Database:</h3>";
    echo "<ul>";
    while($row = mysqli_fetch_assoc($result)) {
        echo "<li>" . $row['email'] . " - " . $row['role'] . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>No users found in database!</p>";
}

// Create admin if no users exist
if(mysqli_num_rows($result) == 0) {
    $hashed = password_hash('admin123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (employee_id, first_name, last_name, email, password, role, is_active) 
                         VALUES ('ADMIN001', 'System', 'Admin', 'admin@employeemonitor.com', '$hashed', 'admin', 1)");
    echo "<p style='color:green'>✅ Admin user created! Refresh to see.</p>";
}
?>