<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['admin']);

if(!isset($_GET['id'])) {
    redirect('tasks.php');
}

$task_id = sanitize($_GET['id']);
$error = '';
$success = '';

// Get task data
$task_query = "SELECT * FROM tasks WHERE id = $task_id";
$task = mysqli_fetch_assoc(mysqli_query($conn, $task_query));

if(!$task) {
    redirect('tasks.php');
}

// Get all employees for dropdown
$employees_query = "SELECT id, first_name, last_name FROM users WHERE role IN ('employee', 'manager')";
$employees = mysqli_query($conn, $employees_query);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $assigned_to = sanitize($_POST['assigned_to']);
    $project_name = sanitize($_POST['project_name']);
    $priority = sanitize($_POST['priority']);
    $status = sanitize($_POST['status']);
    $start_date = sanitize($_POST['start_date']);
    $due_date = sanitize($_POST['due_date']);
    
    $update = "UPDATE tasks SET 
               title = '$title',
               description = '$description',
               assigned_to = $assigned_to,
               project_name = '$project_name',
               priority = '$priority',
               status = '$status',
               start_date = '$start_date',
               due_date = '$due_date'
               WHERE id = $task_id";
    
    if(mysqli_query($conn, $update)) {
        logActivity($_SESSION['user_id'], 'Edit Task', "Edited task: $title");
        $success = "Task updated successfully";
        
        // Refresh task data
        $task = mysqli_fetch_assoc(mysqli_query($conn, $task_query));
    } else {
        $error = "Error updating task: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <h2>Edit Task</h2>
                    <a href="tasks.php" class="btn-secondary">Back to Tasks</a>
                </div>
                
                <?php if($error): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Task Title *</label>
                        <input type="text" name="title" required value="<?php echo htmlspecialchars($task['title']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4"><?php echo htmlspecialchars($task['description']); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Assign To *</label>
                            <select name="assigned_to" required>
                                <option value="">Select Employee/Manager</option>
                                <?php while($emp = mysqli_fetch_assoc($employees)): ?>
                                <option value="<?php echo $emp['id']; ?>" <?php echo $task['assigned_to'] == $emp['id'] ? 'selected' : ''; ?>>
                                    <?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Project Name</label>
                            <input type="text" name="project_name" value="<?php echo htmlspecialchars($task['project_name']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Priority</label>
                            <select name="priority">
                                <option value="low" <?php echo $task['priority'] == 'low' ? 'selected' : ''; ?>>Low</option>
                                <option value="medium" <?php echo $task['priority'] == 'medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="high" <?php echo $task['priority'] == 'high' ? 'selected' : ''; ?>>High</option>
                                <option value="urgent" <?php echo $task['priority'] == 'urgent' ? 'selected' : ''; ?>>Urgent</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="pending" <?php echo $task['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="in-progress" <?php echo $task['status'] == 'in-progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="completed" <?php echo $task['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $task['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" value="<?php echo $task['start_date']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Due Date</label>
                            <input type="date" name="due_date" value="<?php echo $task['due_date']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Update Task</button>
                        <a href="tasks.php" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>