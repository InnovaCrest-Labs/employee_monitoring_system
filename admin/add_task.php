<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['admin']);

$error = '';
$success = '';

// Get all employees for dropdown
$employees_query = "SELECT id, first_name, last_name FROM users WHERE role IN ('employee', 'manager') ORDER BY first_name ASC";
$employees = mysqli_query($conn, $employees_query);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $assigned_to = sanitize($_POST['assigned_to']);
    $project_name = sanitize($_POST['project_name']);
    $priority = sanitize($_POST['priority']);
    $start_date = sanitize($_POST['start_date']);
    $due_date = sanitize($_POST['due_date']);
    
    $query = "INSERT INTO tasks (title, description, assigned_to, assigned_by, project_name, priority, start_date, due_date) 
              VALUES ('$title', '$description', $assigned_to, {$_SESSION['user_id']}, '$project_name', '$priority', '$start_date', '$due_date')";
    
    if(mysqli_query($conn, $query)) {
        logActivity($_SESSION['user_id'], 'Create Task', "Created task: $title");
        $success = "Task created successfully";
    } else {
        $error = "Error creating task: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task - Admin</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <h2>Create New Task</h2>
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
                        <input type="text" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Assign To *</label>
                            <select name="assigned_to" required>
                                <option value="">Select Employee/Manager</option>
                                <?php while($emp = mysqli_fetch_assoc($employees)): ?>
                                <option value="<?php echo $emp['id']; ?>">
                                    <?php echo $emp['first_name'] . ' ' . $emp['last_name']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Project Name</label>
                            <input type="text" name="project_name">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Priority</label>
                            <select name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Due Date</label>
                            <input type="date" name="due_date">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Create Task</button>
                        <button type="reset" class="btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>