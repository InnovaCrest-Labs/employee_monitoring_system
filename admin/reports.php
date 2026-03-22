<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['admin']);

$start_date = isset($_GET['start_date']) ? sanitize($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? sanitize($_GET['end_date']) : date('Y-m-d');
$report_type = isset($_GET['report_type']) ? sanitize($_GET['report_type']) : 'attendance';

// Get data for charts
$chart_data = [];

if($report_type == 'attendance') {
    // Get daily attendance data for chart
    $daily_query = "SELECT date, COUNT(*) as count 
                    FROM attendance 
                    WHERE date BETWEEN '$start_date' AND '$end_date'
                    GROUP BY date";
    $daily_result = mysqli_query($conn, $daily_query);
    while($row = mysqli_fetch_assoc($daily_result)) {
        $chart_data['dates'][] = $row['date'];
        $chart_data['counts'][] = $row['count'];
    }
    
    $report_query = "SELECT u.first_name, u.last_name, u.employee_id, u.department,
                     COUNT(a.id) as days_present,
                     SUM(a.total_hours) as total_hours
                     FROM users u
                     LEFT JOIN attendance a ON u.id = a.user_id 
                     AND a.date BETWEEN '$start_date' AND '$end_date'
                     WHERE u.role = 'employee'
                     GROUP BY u.id";
} elseif($report_type == 'tasks') {
    // Get task completion data for chart
    $status_query = "SELECT status, COUNT(*) as count FROM tasks GROUP BY status";
    $status_result = mysqli_query($conn, $status_query);
    while($row = mysqli_fetch_assoc($status_result)) {
        $chart_data['statuses'][] = ucfirst($row['status']);
        $chart_data['task_counts'][] = $row['count'];
    }
    
    $report_query = "SELECT u.first_name, u.last_name, u.employee_id,
                     COUNT(t.id) as total_tasks,
                     SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) as completed_tasks,
                     AVG(CASE WHEN t.status = 'completed' AND t.completion_date IS NOT NULL 
                         AND t.start_date IS NOT NULL 
                         THEN DATEDIFF(t.completion_date, t.start_date) ELSE NULL END) as avg_completion_days
                     FROM users u
                     LEFT JOIN tasks t ON u.id = t.assigned_to
                     AND t.created_at BETWEEN '$start_date' AND '$end_date'
                     WHERE u.role = 'employee'
                     GROUP BY u.id";
} else {
    $report_query = "SELECT lr.*, u.first_name, u.last_name, u.employee_id
                     FROM leave_requests lr
                     JOIN users u ON lr.user_id = u.id
                     WHERE lr.created_at BETWEEN '$start_date' AND '$end_date'
                     ORDER BY lr.created_at DESC";
}

$report_data = mysqli_query($conn, $report_query);

// Export functionality
if(isset($_GET['export'])) {
    $export_type = sanitize($_GET['export']);
    $filename = "report_{$report_type}_{$start_date}_{$end_date}.csv";
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    if($report_type == 'attendance') {
        fputcsv($output, ['Employee Name', 'Employee ID', 'Department', 'Days Present', 'Total Hours']);
        while($row = mysqli_fetch_assoc($report_data)) {
            fputcsv($output, [
                $row['first_name'] . ' ' . $row['last_name'],
                $row['employee_id'],
                $row['department'],
                $row['days_present'],
                $row['total_hours']
            ]);
        }
    } elseif($report_type == 'tasks') {
        fputcsv($output, ['Employee Name', 'Employee ID', 'Total Tasks', 'Completed Tasks', 'Completion Rate', 'Avg Days']);
        while($row = mysqli_fetch_assoc($report_data)) {
            $rate = $row['total_tasks'] > 0 ? ($row['completed_tasks'] / $row['total_tasks']) * 100 : 0;
            fputcsv($output, [
                $row['first_name'] . ' ' . $row['last_name'],
                $row['employee_id'],
                $row['total_tasks'],
                $row['completed_tasks'],
                number_format($rate, 1) . '%',
                $row['avg_completion_days'] ? number_format($row['avg_completion_days'], 1) . ' days' : 'N/A'
            ]);
        }
    }
    
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <h2>Reports & Analytics</h2>
                
                <form method="GET" class="filter-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Report Type</label>
                            <select name="report_type">
                                <option value="attendance" <?php echo $report_type == 'attendance' ? 'selected' : ''; ?>>Attendance Report</option>
                                <option value="tasks" <?php echo $report_type == 'tasks' ? 'selected' : ''; ?>>Task Performance Report</option>
                                <option value="leave" <?php echo $report_type == 'leave' ? 'selected' : ''; ?>>Leave Report</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn-primary">Generate Report</button>
                            <a href="?<?php echo $_SERVER['QUERY_STRING']; ?>&export=csv" class="btn-secondary">Export CSV</a>
                        </div>
                    </div>
                </form>
                
                <?php if(!empty($chart_data)): ?>
                <div class="chart-container">
                    <h3>Visual Analytics</h3>
                    <canvas id="reportChart" style="max-height: 400px;"></canvas>
                </div>
                <?php endif; ?>
                
                <div class="report-table">
                    <h3>Report Results</h3>
                    <table class="data-table">
                        <thead>
                            <?php if($report_type == 'attendance'): ?>
                              …
                                <th>Employee Name</th>
                                <th>Employee ID</th>
                                <th>Department</th>
                                <th>Days Present</th>
                                <th>Total Hours</th>
                                <th>Attendance Rate</th>
                              </tr>
                            <?php elseif($report_type == 'tasks'): ?>
                              …
                                <th>Employee Name</th>
                                <th>Employee ID</th>
                                <th>Total Tasks</th>
                                <th>Completed Tasks</th>
                                <th>Completion Rate</th>
                                <th>Avg Days to Complete</th>
                              </tr>
                            <?php else: ?>
                              …
                                <th>Employee Name</th>
                                <th>Employee ID</th>
                                <th>Leave Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Days</th>
                                <th>Status</th>
                                <th>Request Date</th>
                              </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($report_data, 0);
                            $total_days = (strtotime($end_date) - strtotime($start_date)) / (60*60*24) + 1;
                            
                            if($report_type == 'attendance'):
                                while($row = mysqli_fetch_assoc($report_data)):
                                    $rate = $row['days_present'] > 0 ? ($row['days_present'] / $total_days) * 100 : 0;
                            ?>
                              …
                                    <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                    <td><?php echo $row['employee_id']; ?></td>
                                    <td><?php echo $row['department'] ?? 'N/A'; ?></td>
                                    <td><?php echo $row['days_present']; ?> / <?php echo $total_days; ?></td>
                                    <td><?php echo number_format($row['total_hours'] ?? 0, 2); ?> hrs</td>
                                    <td>
                                        <div class="progress-bar">
                                            <div class="progress" style="width: <?php echo $rate; ?>%"></div>
                                            <span><?php echo number_format($rate, 1); ?>%</span>
                                        </div>
                                    </td>
                                  </tr>
                            <?php 
                                endwhile;
                            elseif($report_type == 'tasks'):
                                while($row = mysqli_fetch_assoc($report_data)):
                                    $rate = $row['total_tasks'] > 0 ? ($row['completed_tasks'] / $row['total_tasks']) * 100 : 0;
                            ?>
                              …
                                    <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                    <td><?php echo $row['employee_id']; ?></td>
                                    <td><?php echo $row['total_tasks']; ?></td>
                                    <td><?php echo $row['completed_tasks']; ?></td>
                                    <td><?php echo number_format($rate, 1); ?>%</td>
                                    <td><?php echo $row['avg_completion_days'] ? number_format($row['avg_completion_days'], 1) . ' days' : 'N/A'; ?></td>
                                  </tr>
                            <?php 
                                endwhile;
                            else:
                                while($row = mysqli_fetch_assoc($report_data)):
                            ?>
                              …
                                    <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                    <td><?php echo $row['employee_id']; ?></td>
                                    <td><?php echo ucfirst($row['leave_type']); ?></td>
                                    <td><?php echo $row['start_date']; ?></td>
                                    <td><?php echo $row['end_date']; ?></td>
                                    <td><?php echo $row['total_days']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $row['status']; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $row['created_at']; ?></td>
                                  </tr>
                            <?php 
                                endwhile;
                            endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        <?php if(!empty($chart_data)): ?>
        const ctx = document.getElementById('reportChart').getContext('2d');
        <?php if($report_type == 'attendance'): ?>
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_data['dates']); ?>,
                datasets: [{
                    label: 'Daily Attendance',
                    data: <?php echo json_encode($chart_data['counts']); ?>,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Daily Attendance Trend'
                    }
                }
            }
        });
        <?php elseif($report_type == 'tasks'): ?>
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($chart_data['statuses']); ?>,
                datasets: [{
                    data: <?php echo json_encode($chart_data['task_counts']); ?>,
                    backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#6c757d']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Task Status Distribution'
                    }
                }
            }
        });
        <?php endif; ?>
        <?php endif; ?>
    </script>
</body>
</html>