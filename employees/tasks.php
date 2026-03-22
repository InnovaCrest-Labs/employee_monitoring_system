<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkAuth();

$user_id = $_SESSION['user_id'];

// Get tasks assigned to this employee
$tasks_query = "SELECT * FROM tasks 
                WHERE assigned_to = $user_id 
                ORDER BY due_date ASC, priority DESC";
$tasks = mysqli_query($conn, $tasks_query);

// Update task status
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_task'])) {
    $task_id = sanitize($_POST['task_id']);
    $status = sanitize($_POST['status']);
    $progress = sanitize($_POST['progress']);
    $comment = sanitize($_POST['comment']);
    
    $query = "UPDATE tasks SET status = '$status' WHERE id = $task_id AND assigned_to = $user_id";
    mysqli_query($conn, $query);
    
    // Add progress update
    $progress_query = "INSERT INTO task_progress (task_id, user_id, progress_percentage, comment) 
                       VALUES ($task_id, $user_id, $progress, '$comment')";
    mysqli_query($conn, $progress_query);
    
    if($status == 'completed') {
        $update = "UPDATE tasks SET completion_date = CURDATE() WHERE id = $task_id";
        mysqli_query($conn, $update);
    }
    
    logActivity($user_id, 'Update Task', "Updated task $task_id status to $status");
    $_SESSION['success'] = "Task updated successfully";
    header('Location: tasks.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <h2>My Tasks</h2>
                
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                
                <div class="tasks-container">
                    <?php if(mysqli_num_rows($tasks) == 0): ?>
                        <div class="alert info">No tasks assigned yet.</div>
                    <?php else: ?>
                        <?php while($task = mysqli_fetch_assoc($tasks)): ?>
                            <div class="task-card priority-<?php echo $task['priority']; ?>">
                                <div class="task-header">
                                    <h3><?php echo htmlspecialchars($task['title']); ?></h3>
                                    <span class="badge badge-<?php echo $task['status']; ?>">
                                        <?php echo ucfirst($task['status']); ?>
                                    </span>
                                </div>
                                
                                <div class="task-body">
                                    <p><?php echo htmlspecialchars($task['description']); ?></p>
                                    
                                    <div class="task-details">
                                        <span><i class="fas fa-calendar"></i> Due: <?php echo $task['due_date'] ?? 'No deadline'; ?></span>
                                        <span><i class="fas fa-tag"></i> Project: <?php echo $task['project_name'] ?? 'General'; ?></span>
                                    </div>
                                    
                                    <form method="POST" class="task-update-form">
                                        <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                        
                                        <div class="form-row">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="status">
                                                    <option value="pending" <?php echo $task['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="in-progress" <?php echo $task['status'] == 'in-progress' ? 'selected' : ''; ?>>In Progress</option>
                                                    <option value="completed" <?php echo $task['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                </select>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label>Progress (%)</label>
                                                <input type="number" name="progress" min="0" max="100" value="0">
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Comment</label>
                                            <textarea name="comment" rows="2" placeholder="Add progress notes..."></textarea>
                                        </div>
                                        
                                        <button type="submit" name="update_task" class="btn-primary">Update Progress</button>
                                    </form>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>