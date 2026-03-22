<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['manager']);

$manager_id = $_SESSION['user_id'];

// Get manager's department
$manager_query = "SELECT department FROM users WHERE id = $manager_id";
$manager = mysqli_fetch_assoc(mysqli_query($conn, $manager_query));
$department = $manager['department'];

// Get date range
$start_date = isset($_GET['start_date']) ? sanitize($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? sanitize($_GET['end_date']) : date('Y-m-d');

// Get team attendance
$attendance_query = "SELECT u.id, u.first_name, u.last_name, u.employee_id,
                     COUNT(a.id) as days_present,
                     SUM(a.total_hours) as total_hours,
                     SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late_days
                     FROM users u
                     LEFT JOIN attendance a ON u.id = a.user_id 
                     AND a.date BETWEEN '$start_date' AND '$end_date'
                     WHERE u.department = '$department' AND u.role = 'employee'
                     GROUP BY u.id
                     ORDER BY u.first_name ASC";
$attendance = mysqli_query($conn, $attendance_query);

// Get daily attendance details
$daily_query = "SELECT a.*, u.first_name, u.last_name, u.employee_id
                FROM attendance a
                JOIN users u ON a.user_id = u.id
                WHERE u.department = '$department'
                AND a.date BETWEEN '$start_date' AND '$end_date'
                ORDER BY a.date DESC, u.first_name ASC";
$daily_attendance = mysqli_query($conn, $daily_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Attendance - Manager</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <h2>Team Attendance Report</h2>
                
                <form method="GET" class="filter-form" style="margin-bottom: 30px;">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn-primary">Filter</button>
                        </div>
                    </div>
                </form>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-info">
                            <h3><?php echo mysqli_num_rows($attendance); ?></h3>
                            <p>Team Members</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📅</div>
                        <div class="stat-info">
                            <h3><?php 
                                $total_days = (strtotime($end_date) - strtotime($start_date)) / (60*60*24) + 1;
                                echo $total_days;
                            ?></h3>
                            <p>Days Tracked</p>
                        </div>
                    </div>
                </div>
                
                <h3>Attendance Summary by Employee</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Days Present</th>
                            <th>Late Days</th>
                            <th>Total Hours</th>
                            <th>Attendance Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($emp = mysqli_fetch_assoc($attendance)): 
                            $rate = ($emp['days_present'] / $total_days) * 100;
                        ?>
                        <tr>
                            <td><?php echo $emp['employee_id']; ?></td>
                            <td><?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?></td>
                            <td><?php echo $emp['days_present']; ?> / <?php echo $total_days; ?></td>
                            <td><?php echo $emp['late_days']; ?></td>
                            <td><?php echo number_format($emp['total_hours'] ?? 0, 1); ?> hrs</td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress" style="width: <?php echo $rate; ?>%"></div>
                                    <span><?php echo number_format($rate, 1); ?>%</span>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <h3 style="margin-top: 30px;">Daily Attendance Details</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Employee</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($record = mysqli_fetch_assoc($daily_attendance)): ?>
                        <tr>
                            <td><?php echo date('Y-m-d', strtotime($record['date'])); ?></td>
                            <td><?php echo $record['first_name'] . ' ' . $record['last_name']; ?></td>
                            <td><?php echo $record['login_time'] ?? '--'; ?></td>
                            <td><?php echo $record['logout_time'] ?? '--'; ?></td>
                            <td><?php echo $record['total_hours'] ? number_format($record['total_hours'], 1) : '--'; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $record['status']; ?>">
                                    <?php echo ucfirst($record['status']); ?>
                                </span>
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