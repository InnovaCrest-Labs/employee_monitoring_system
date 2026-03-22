<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['admin']);

// Get all tasks with employee names
$tasks_query = "SELECT t.*, 
                CONCAT(u.first_name, ' ', u.last_name) as assigned_to_name,
                CONCAT(ua.first_name, ' ', ua.last_name) as assigned_by_name
                FROM tasks t
                LEFT JOIN users u ON t.assigned_to = u.id
                LEFT JOIN users ua ON t.assigned_by = ua.id
                ORDER BY t.created_at DESC";
$tasks = mysqli_query($conn, $tasks_query);

// Handle task deletion
if(isset($_GET['delete'])) {
    $task_id = sanitize($_GET['delete']);
    $query = "DELETE FROM tasks WHERE id = $task_id";
    if(mysqli_query($conn, $query)) {
        logActivity($_SESSION['user_id'], 'Delete Task', "Deleted task ID: $task_id");
        $_SESSION['success'] = "Task deleted successfully";
        header('Location: tasks.php');
        exit();
    }
}

// Handle task status update
if(isset($_POST['update_status'])) {
    $task_id = sanitize($_POST['task_id']);
    $status = sanitize($_POST['status']);
    $query = "UPDATE tasks SET status = '$status' WHERE id = $task_id";
    if(mysqli_query($conn, $query)) {
        logActivity($_SESSION['user_id'], 'Update Task Status', "Updated task $task_id to $status");
        $_SESSION['success'] = "Task status updated";
        header('Location: tasks.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tasks - Admin</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <h2>All Tasks</h2>
                    <a href="add_task.php" class="btn-primary">Assign New Task</a>
                </div>
                
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                
                <table class="data-table">
                    <thead>
                         <tr>
                            <th>ID</th>
                            <th>Task Title</th>
                            <th>Assigned To</th>
                            <th>Assigned By</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th>Actions</th>
                         </tr>
                    </thead>
                    <tbody>
                        <?php while($task = mysqli_fetch_assoc($tasks)): ?>
                         <tr>
                            <td><?php echo $task['id']; ?></td>
                            <td><?php echo htmlspecialchars($task['title']); ?></td>
                            <td><?php echo $task['assigned_to_name'] ?? 'Unassigned'; ?></td>
                            <td><?php echo $task['assigned_by_name'] ?? 'System'; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $task['priority']; ?>">
                                    <?php echo ucfirst($task['priority']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                    <select name="status" onchange="this.form.submit()" class="status-select">
                                        <option value="pending" <?php echo $task['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="in-progress" <?php echo $task['status'] == 'in-progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="completed" <?php echo $task['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $task['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td><?php echo $task['due_date'] ?? 'No deadline'; ?></td>
                            <td>
                                <a href="edit_task.php?id=<?php echo $task['id']; ?>" class="btn-sm btn-edit">Edit</a>
                                <a href="?delete=<?php echo $task['id']; ?>" class="btn-sm btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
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