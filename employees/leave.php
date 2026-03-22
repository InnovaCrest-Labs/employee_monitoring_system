<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkAuth();

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle leave request submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_leave'])) {
    $leave_type = sanitize($_POST['leave_type']);
    $start_date = sanitize($_POST['start_date']);
    $end_date = sanitize($_POST['end_date']);
    $reason = sanitize($_POST['reason']);
    
    // Calculate total days
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $total_days = $end->diff($start)->days + 1;
    
    $query = "INSERT INTO leave_requests (user_id, leave_type, start_date, end_date, total_days, reason) 
              VALUES ($user_id, '$leave_type', '$start_date', '$end_date', $total_days, '$reason')";
    
    if(mysqli_query($conn, $query)) {
        logActivity($user_id, 'Leave Request', "Submitted $leave_type leave request for $total_days days");
        $success = "Leave request submitted successfully";
    } else {
        $error = "Error submitting request: " . mysqli_error($conn);
    }
}

// Get leave history
$leave_history = mysqli_query($conn, "SELECT * FROM leave_requests 
                                       WHERE user_id = $user_id 
                                       ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <h2>Leave Management</h2>
                
                <?php if($error): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <div class="form-container">
                    <h3>Request New Leave</h3>
                    <form method="POST" class="leave-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Leave Type *</label>
                                <select name="leave_type" required>
                                    <option value="annual">Annual Leave</option>
                                    <option value="sick">Sick Leave</option>
                                    <option value="emergency">Emergency Leave</option>
                                    <option value="unpaid">Unpaid Leave</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Start Date *</label>
                                <input type="date" name="start_date" required>
                            </div>
                            <div class="form-group">
                                <label>End Date *</label>
                                <input type="date" name="end_date" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Reason for Leave</label>
                            <textarea name="reason" rows="4" placeholder="Please provide reason for your leave request"></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" name="submit_leave" class="btn-primary">Submit Request</button>
                            <button type="reset" class="btn-secondary">Clear</button>
                        </div>
                    </form>
                </div>
                
                <h3>Leave Request History</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Leave Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Days</th>
                            <th>Status</th>
                            <th>Reason</th>
                            <th>Submitted On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($leave = mysqli_fetch_assoc($leave_history)): ?>
                        <tr>
                            <td><span class="badge"><?php echo ucfirst($leave['leave_type']); ?></span></td>
                            <td><?php echo $leave['start_date']; ?></td>
                            <td><?php echo $leave['end_date']; ?></td>
                            <td><?php echo $leave['total_days']; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $leave['status']; ?>">
                                    <?php echo ucfirst($leave['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars(substr($leave['reason'], 0, 50)); ?></td>
                            <td><?php echo date('Y-m-d', strtotime($leave['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>