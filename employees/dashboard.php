<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check authentication and role
checkAuth();
if ($_SESSION['role'] !== 'employee') {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Get user info
$user_result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($user_result);

// Check attendance
$att_result = mysqli_query($conn, "SELECT * FROM attendance WHERE user_id = $user_id AND date = '$today'");
$attendance = mysqli_fetch_assoc($att_result);

// Clock in
if(isset($_POST['clock_in']) && !$attendance) {
    $time = date('H:i:s');
    mysqli_query($conn, "INSERT INTO attendance (user_id, date, login_time) VALUES ($user_id, '$today', '$time')");
    header('Location: dashboard.php');
    exit();
}

// Clock out
if(isset($_POST['clock_out']) && $attendance && !$attendance['logout_time']) {
    $time = date('H:i:s');
    $login_seconds = strtotime($attendance['login_time']);
    $logout_seconds = strtotime($time);
    $hours = round(($logout_seconds - $login_seconds) / 3600, 2);
    mysqli_query($conn, "UPDATE attendance SET logout_time = '$time', total_hours = $hours WHERE id = {$attendance['id']}");
    header('Location: dashboard.php');
    exit();
}

// Get tasks
$tasks = mysqli_query($conn, "SELECT * FROM tasks WHERE assigned_to = $user_id ORDER BY due_date ASC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 20px; }
        .container { padding: 20px; max-width: 1200px; margin: 0 auto; }
        .card { background: white; padding: 20px; margin-bottom: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-clockin { background: #27ae60; color: white; }
        .btn-clockout { background: #e74c3c; color: white; }
        .btn-logout { background: #95a5a6; color: white; text-decoration: none; display: inline-block; }
        .stats { display: flex; gap: 20px; margin-bottom: 20px; }
        .stat { background: white; padding: 20px; border-radius: 5px; flex: 1; text-align: center; }
        .stat h3 { font-size: 32px; margin: 0; color: #2c3e50; }
        .task { border-bottom: 1px solid #eee; padding: 10px 0; }
        .sidebar { width: 250px; background: #2c3e50; color: white; position: fixed; height: 100%; }
        .sidebar a { display: block; padding: 15px 20px; color: white; text-decoration: none; }
        .sidebar a:hover { background: #1a2632; }
        .content { margin-left: 250px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2 style="padding: 20px;">EWMS</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="tasks.php">My Tasks</a>
        <a href="attendance.php">Attendance</a>
        <a href="leave.php">Leave Request</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
    
    <div class="content">
        <div class="header">
            <h1>Welcome, <?php echo $user['first_name'] . ' ' . $user['last_name']; ?>!</h1>
        </div>
        
        <div class="container">
            <div class="card">
                <h2>Attendance</h2>
                <?php if(!$attendance): ?>
                    <form method="POST">
                        <button type="submit" name="clock_in" class="btn btn-clockin">Clock In</button>
                    </form>
                <?php elseif(!$attendance['logout_time']): ?>
                    <p>Clocked in at: <?php echo $attendance['login_time']; ?></p>
                    <form method="POST">
                        <button type="submit" name="clock_out" class="btn btn-clockout">Clock Out</button>
                    </form>
                <?php else: ?>
                    <p>✅ Completed: <?php echo $attendance['date']; ?> - <?php echo $attendance['total_hours']; ?> hours</p>
                <?php endif; ?>
            </div>
            
            <div class="stats">
                <div class="stat">
                    <h3><?php echo mysqli_num_rows($tasks); ?></h3>
                    <p>Active Tasks</p>
                </div>
                <div class="stat">
                    <h3>--</h3>
                    <p>Hours This Month</p>
                </div>
                <div class="stat">
                    <h3>12</h3>
                    <p>Leave Days Left</p>
                </div>
            </div>
            
            <div class="card">
                <h2>My Tasks</h2>
                <?php if(mysqli_num_rows($tasks) > 0): ?>
                    <?php while($task = mysqli_fetch_assoc($tasks)): ?>
                        <div class="task">
                            <strong><?php echo $task['title']; ?></strong>
                            <p><?php echo $task['description']; ?></p>
                            <small>Due: <?php echo $task['due_date'] ?? 'No deadline'; ?></small>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No tasks assigned yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>