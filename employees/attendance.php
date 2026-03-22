<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkAuth();

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Get attendance history
$history_query = "SELECT * FROM attendance 
                  WHERE user_id = $user_id 
                  ORDER BY date DESC 
                  LIMIT 30";
$history = mysqli_query($conn, $history_query);

// Get attendance summary
$summary_query = "SELECT 
                    COUNT(*) as total_days,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days,
                    SUM(total_hours) as total_hours
                  FROM attendance 
                  WHERE user_id = $user_id 
                  AND date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
$summary = mysqli_fetch_assoc(mysqli_query($conn, $summary_query));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <h2>Attendance Record</h2>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">📅</div>
                        <div class="stat-info">
                            <h3><?php echo $summary['total_days'] ?? 0; ?></h3>
                            <p>Total Days</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">✅</div>
                        <div class="stat-info">
                            <h3><?php echo $summary['present_days'] ?? 0; ?></h3>
                            <p>Present Days</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">⏰</div>
                        <div class="stat-info">
                            <h3><?php echo $summary['late_days'] ?? 0; ?></h3>
                            <p>Late Days</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">⌛</div>
                        <div class="stat-info">
                            <h3><?php echo number_format($summary['total_hours'] ?? 0, 1); ?></h3>
                            <p>Total Hours</p>
                        </div>
                    </div>
                </div>
                
                <div class="attendance-history">
                    <h3>Attendance History (Last 30 Days)</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Clock In</th>
                                <th>Clock Out</th>
                                <th>Total Hours</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($record = mysqli_fetch_assoc($history)): ?>
                            <tr>
                                <td><?php echo date('Y-m-d', strtotime($record['date'])); ?></td>
                                <td><?php echo $record['login_time'] ?? '--:--'; ?></td>
                                <td><?php echo $record['logout_time'] ?? '--:--'; ?></td>
                                <td><?php echo $record['total_hours'] ? number_format($record['total_hours'], 2) : '--'; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $record['status']; ?>">
                                        <?php echo ucfirst($record['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $record['notes'] ?? '--'; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>