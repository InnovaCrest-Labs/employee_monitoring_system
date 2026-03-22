<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['manager']);

$manager_id = $_SESSION['user_id'];

// Get manager's department
$manager_query = "SELECT department FROM users WHERE id = $manager_id";
$manager = mysqli_fetch_assoc(mysqli_query($conn, $manager_query));
$department = $manager['department'];

// Handle new task assignment
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_task'])) {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $assigned_to = sanitize($_POST['assigned_to']);
    $project_name = sanitize($_POST['project_name']);
    $priority = sanitize($_POST['priority']);
    $due_date = sanitize($_POST['due_date']);
    
    $query = "INSERT INTO tasks (title, description, assigned_to, assigned_by, project_name, priority, due_date) 
              VALUES ('$title', '$description', $assigned_to, $manager_id, '$project_name', '$priority', '$due_date')";
    
    if(mysqli_query($conn, $query)) {
        logActivity($manager_id, 'Assign Task', "Assigned task '$title' to employee ID: $assigned_to");
        $_SESSION['success'] = "Task assigned successfully";
        header('Location: tasks.php');
        exit();
    } else {
        $error = "Error assigning task: " . mysqli_error($conn);
    }
}

// Get team members for dropdown
$team_query = "SELECT id, first_name, last_name FROM users 
               WHERE department = '$department' AND role = 'employee'";
$team_members = mysqli_query($conn, $team_query);

// Get all team tasks
$tasks_query = "SELECT t.*, 
                CONCAT(u.first_name, ' ', u.last_name) as assigned_to_name,
                t.status
                FROM tasks t
                JOIN users u ON t.assigned_to = u.id
                WHERE u.department = '$department'
                ORDER BY t.due_date ASC, t.priority DESC";
$tasks = mysqli_query($conn, $tasks_query);

// Handle task status update
if(isset($_POST['update_status'])) {
    $task_id = sanitize($_POST['task_id']);
    $status = sanitize($_POST['status']);
    $query = "UPDATE tasks SET status = '$status' WHERE id = $task_id";
    if(mysqli_query($conn, $query)) {
        logActivity($manager_id, 'Update Task Status', "Updated task $task_id to $status");
        $_SESSION['success'] = "Task status updated";
        header('Location: tasks.php');
        exit();
    }
}

// Handle task deletion
if(isset($_GET['delete'])) {
    $task_id = sanitize($_GET['delete']);
    $query = "DELETE FROM tasks WHERE id = $task_id";
    if(mysqli_query($conn, $query)) {
        logActivity($manager_id, 'Delete Task', "Deleted task ID: $task_id");
        $_SESSION['success'] = "Task deleted successfully";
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
    <title>Team Tasks - Manager</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <h2>Team Tasks</h2>
                    <button class="btn-primary" onclick="document.getElementById('assignTaskModal').style.display='block'">
                        <i class="fas fa-plus"></i> Assign New Task
                    </button>
                </div>
                
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                
                <?php if(isset($error)): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Assigned To</th>
                            <th>Project</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($task = mysqli_fetch_assoc($tasks)): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($task['title']); ?></strong>
                                <br>
                                <small><?php echo substr(htmlspecialchars($task['description']), 0, 50); ?>...</small>
                            </td>
                            <td><?php echo $task['assigned_to_name']; ?></td>
                            <td><?php echo $task['project_name'] ?? 'General'; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $task['priority']; ?>">
                                    <?php echo ucfirst($task['priority']); ?>
                                </span>
                            </td>
                            <td><?php echo $task['due_date'] ?? 'No deadline'; ?></td>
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
                            <td>
                                <a href="?delete=<?php echo $task['id']; ?>" class="btn-sm btn-delete" onclick="return confirm('Delete this task?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Assign Task Modal -->
    <div id="assignTaskModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Assign New Task</h3>
                <span class="close" onclick="document.getElementById('assignTaskModal').style.display='none'">&times;</span>
            </div>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Task Title *</label>
                    <input type="text" name="title" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Assign To *</label>
                    <select name="assigned_to" required>
                        <option value="">Select Employee</option>
                        <?php while($member = mysqli_fetch_assoc($team_members)): ?>
                        <option value="<?php echo $member['id']; ?>">
                            <?php echo $member['first_name'] . ' ' . $member['last_name']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Project Name</label>
                        <input type="text" name="project_name">
                    </div>
                    <div class="form-group">
                        <label>Priority</label>
                        <select name="priority">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Due Date</label>
                    <input type="date" name="due_date">
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="assign_task" class="btn-primary">Assign Task</button>
                    <button type="button" class="btn-secondary" onclick="document.getElementById('assignTaskModal').style.display='none'">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: white;
            margin: 50px auto;
            width: 500px;
            max-width: 90%;
            border-radius: 10px;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        .modal-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h3 {
            margin: 0;
        }
        .close {
            font-size: 28px;
            cursor: pointer;
            color: #999;
        }
        .close:hover {
            color: #333;
        }
        .modal-content form {
            padding: 20px;
        }
    </style>
    
    <script>
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('assignTaskModal');
            if(event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>