<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['manager']);

$manager_id = $_SESSION['user_id'];

// Get manager's department
$manager_query = "SELECT department FROM users WHERE id = $manager_id";
$manager = mysqli_fetch_assoc(mysqli_query($conn, $manager_query));
$department = $manager['department'];

// Get team members
$team_query = "SELECT * FROM users 
               WHERE department = '$department' 
               AND role = 'employee'
               ORDER BY first_name ASC";
$team = mysqli_query($conn, $team_query);

// Get performance summary for each team member
$performance_data = [];
while($member = mysqli_fetch_assoc($team)) {
    $tasks_query = "SELECT 
                       COUNT(*) as total_tasks,
                       SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_tasks,
                       AVG(time_spent) as avg_time
                    FROM tasks 
                    WHERE assigned_to = {$member['id']}";
    $tasks_result = mysqli_fetch_assoc(mysqli_query($conn, $tasks_query));
    
    $performance_data[$member['id']] = $tasks_result;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Team</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <h2>My Team - <?php echo $department ?: 'All Departments'; ?></h2>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Tasks</th>
                            <th>Completion Rate</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($team, 0);
                        while($member = mysqli_fetch_assoc($team)): 
                            $data = $performance_data[$member['id']];
                            $completion_rate = $data['total_tasks'] > 0 
                                ? ($data['completed_tasks'] / $data['total_tasks']) * 100 
                                : 0;
                        ?>
                        <tr>
                            <td><?php echo $member['employee_id']; ?></td>
                            <td><?php echo $member['first_name'] . ' ' . $member['last_name']; ?></td>
                            <td><?php echo $member['position'] ?? 'N/A'; ?></td>
                            <td><?php echo $member['email']; ?></td>
                            <td><?php echo $member['phone'] ?? 'N/A'; ?></td>
                            <td><?php echo $data['completed_tasks'] . '/' . $data['total_tasks']; ?></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress" style="width: <?php echo $completion_rate; ?>%"></div>
                                    <span><?php echo number_format($completion_rate, 1); ?>%</span>
                                </div>
                            </td>
                            <td>
                                <a href="view_employee.php?id=<?php echo $member['id']; ?>" class="btn-sm btn-info">View</a>
                                <a href="assign_task.php?user_id=<?php echo $member['id']; ?>" class="btn-sm btn-primary">Assign Task</a>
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