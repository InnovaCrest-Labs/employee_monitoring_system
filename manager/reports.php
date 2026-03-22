<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['manager']);

if(!isset($_GET['user_id'])) {
    header('Location: team.php');
    exit();
}

$employee_id = sanitize($_GET['user_id']);
$manager_id = $_SESSION['user_id'];

// Verify employee is in manager's team
$manager_query = "SELECT department FROM users WHERE id = $manager_id";
$manager = mysqli_fetch_assoc(mysqli_query($conn, $manager_query));

$employee_query = "SELECT * FROM users WHERE id = $employee_id AND role = 'employee' AND department = '{$manager['department']}'";
$employee = mysqli_fetch_assoc(mysqli_query($conn, $employee_query));

if(!$employee) {
    header('Location: team.php');
    exit();
}

// Get date range
$start_date = isset($_GET['start_date']) ? sanitize($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? sanitize($_GET['end_date']) : date('Y-m-d');

// Get employee attendance
$attendance_query = "SELECT COUNT(*) as total_days,
                            SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                            SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days,
                            SUM(total_hours) as total_hours
                     FROM attendance 
                     WHERE user_id = $employee_id 
                     AND date BETWEEN '$start_date' AND '$end_date'";
$attendance_summary = mysqli_fetch_assoc(mysqli_query($conn, $attendance_query));

// Get employee tasks
$tasks_query = "SELECT COUNT(*) as total_tasks,
                       SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_tasks,
                       AVG(time_spent) as avg_time
                FROM tasks 
                WHERE assigned_to = $employee_id
                AND created_at BETWEEN '$start_date' AND '$end_date'";
$tasks_summary = mysqli_fetch_assoc(mysqli_query($conn, $tasks_query));

// Get detailed attendance
$attendance_details = mysqli_query($conn, "SELECT * FROM attendance 
                                           WHERE user_id = $employee_id 
                                           AND date BETWEEN '$start_date' AND '$end_date'
                                           ORDER BY date DESC");

// Get detailed tasks
$tasks_details = mysqli_query($conn, "SELECT * FROM tasks 
                                      WHERE assigned_to = $employee_id
                                      AND created_at BETWEEN '$start_date' AND '$end_date'
                                      ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Report</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <h2>Report: <?php echo $employee['first_name'] . ' ' . $employee['last_name']; ?></h2>
                    <a href="team.php" class="btn-secondary">Back to Team</a>
                </div>
                
                <form method="GET" class="filter-form" style="margin-bottom: 20px;">
                    <input type="hidden" name="user_id" value="<?php echo $employee_id; ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        <div class="form-group" style="margin-top: 25px;">
                            <button type="submit" class="btn-primary">Filter</button>
                        </div>
                    </div>
                </form>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">📅</div>
                        <div class="stat-info">
                            <h3><?php echo $attendance_summary['total_days'] ?? 0; ?></h3>
                            <p>Days Present</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">⏰</div>
                        <div class="stat-info">
                            <h3><?php echo number_format($attendance_summary['total_hours'] ?? 0, 1); ?></h3>
                            <p>Total Hours</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">📋</div>
                        <div class="stat-info">
                            <h3><?php echo $tasks_summary['total_tasks'] ?? 0; ?></h3>
                            <p>Tasks Assigned</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">✅</div>
                        <div class="stat-info">
                            <h3><?php echo $tasks_summary['completed_tasks'] ?? 0; ?></h3>
                            <p>Tasks Completed</p>
                        </div>
                    </div>
                </div>
                
                <h3>Attendance Details</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($attendance_details) > 0): ?>
                            <?php while($record = mysqli_fetch_assoc($attendance_details)): ?>
                            <tr>
                                <td><?php echo $record['date']; ?></td>
                                <td><?php echo $record['login_time'] ?? '--:--'; ?></td>
                                <td><?php echo $record['logout_time'] ?? '--:--'; ?></td>
                                <td><?php echo $record['total_hours'] ? number_format($record['total_hours'], 2) : '--'; ?></td>
                                <td><span class="badge badge-<?php echo $record['status']; ?>"><?php echo ucfirst($record['status']); ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align: center;">No attendance records found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <h3 style="margin-top: 30px;">Task Details</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Task Title</th>
                            <th>Project</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($tasks_details) > 0): ?>
                            <?php while($task = mysqli_fetch_assoc($tasks_details)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($task['title']); ?></td>
                                <td><?php echo $task['project_name'] ?? '--'; ?></td>
                                <td><span class="badge badge-<?php echo $task['priority']; ?>"><?php echo ucfirst($task['priority']); ?></span></td>
                                <td><span class="badge badge-<?php echo $task['status']; ?>"><?php echo ucfirst($task['status']); ?></span></td>
                                <td><?php echo $task['due_date'] ?? '--'; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align: center;">No tasks found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>