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

$employee_check = "SELECT * FROM users WHERE id = $employee_id AND role = 'employee' 
                   AND department = '{$manager['department']}'";
$employee = mysqli_fetch_assoc(mysqli_query($conn, $employee_check));

if(!$employee) {
    header('Location: team.php');
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $project_name = sanitize($_POST['project_name']);
    $priority = sanitize($_POST['priority']);
    $due_date = sanitize($_POST['due_date']);
    
    $query = "INSERT INTO tasks (title, description, assigned_to, assigned_by, project_name, priority, due_date) 
              VALUES ('$title', '$description', $employee_id, $manager_id, '$project_name', '$priority', '$due_date')";
    
    if(mysqli_query($conn, $query)) {
        logActivity($manager_id, 'Assign Task', "Assigned task to {$employee['first_name']} {$employee['last_name']}");
        $success = "Task assigned successfully";
    } else {
        $error = "Error assigning task: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Task</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <h2>Assign Task to <?php echo $employee['first_name'] . ' ' . $employee['last_name']; ?></h2>
                    <a href="team.php" class="btn-secondary">Back to Team</a>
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
                        <button type="submit" class="btn-primary">Assign Task</button>
                        <a href="team.php" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>