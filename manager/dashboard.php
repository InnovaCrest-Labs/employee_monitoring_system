<?php
require_once '../config/database.php';

if (!isLoggedIn() || !hasRole('manager')) {
    redirect('../auth/login.php');
}

$manager_id = $_SESSION['user_id'];

// Get team members (employees under this manager)
$team_query = "SELECT * FROM users WHERE role = 'employee' AND department = (SELECT department FROM users WHERE id = $manager_id)";
$team = mysqli_query($conn, $team_query);
$team_count = mysqli_num_rows($team);

// Get pending tasks for team
$pending_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM tasks WHERE status != 'completed' AND assigned_to IN (SELECT id FROM users WHERE department = (SELECT department FROM users WHERE id = $manager_id))"))['count'];

// Get leave requests
$leave_requests = mysqli_query($conn, "SELECT lr.*, u.first_name, u.last_name 
                                       FROM leave_requests lr 
                                       JOIN users u ON lr.user_id = u.id 
                                       WHERE u.department = (SELECT department FROM users WHERE id = $manager_id) 
                                       AND lr.status = 'pending' 
                                       ORDER BY lr.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <h2>Manager Dashboard</h2>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-info">
                            <h3><?php echo $team_count; ?></h3>
                            <p>Team Members</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">📋</div>
                        <div class="stat-info">
                            <h3><?php echo $pending_tasks; ?></h3>
                            <p>Pending Tasks</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">📅</div>
                        <div class="stat-info">
                            <h3><?php echo mysqli_num_rows($leave_requests); ?></h3>
                            <p>Pending Leave Requests</p>
                        </div>
                    </div>
                </div>
                
                <div class="leave-requests">
                    <h3>Pending Leave Requests</h3>
                    <?php if(mysqli_num_rows($leave_requests) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Leave Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Days</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($leave_requests, 0);
                            while($leave = mysqli_fetch_assoc($leave_requests)): 
                            ?>
                            <tr>
                                <td><?php echo $leave['first_name'] . ' ' . $leave['last_name']; ?></td>
                                <td><span class="badge"><?php echo ucfirst($leave['leave_type']); ?></span></td>
                                <td><?php echo $leave['start_date']; ?></td>
                                <td><?php echo $leave['end_date']; ?></td>
                                <td><?php echo $leave['total_days']; ?></td>
                                <td>
                                    <button class="btn-sm btn-info" onclick="openLeaveModal(<?php echo $leave['id']; ?>, '<?php echo $leave['first_name'] . ' ' . $leave['last_name']; ?>', '<?php echo ucfirst($leave['leave_type']); ?>', '<?php echo $leave['start_date']; ?>', '<?php echo $leave['end_date']; ?>', <?php echo $leave['total_days']; ?>, '<?php echo htmlspecialchars($leave['reason']); ?>')">View Details</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <p style="padding: 20px; text-align: center; color: #666;">No pending leave requests</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Leave Approval Modal -->
    <div id="leaveModal" class="modal">
        <div class="modal-content" style="width: 500px;">
            <div class="modal-header">
                <h3>Leave Request Details</h3>
                <span class="close" onclick="closeLeaveModal()">&times;</span>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <div class="form-group">
                    <label><strong>Employee Name:</strong></label>
                    <p id="leaveEmployee" style="padding: 10px; background: #f5f5f5; border-radius: 5px;"></p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label><strong>Leave Type:</strong></label>
                        <p id="leaveType" style="padding: 10px; background: #f5f5f5; border-radius: 5px;"></p>
                    </div>
                    
                    <div class="form-group">
                        <label><strong>Total Days:</strong></label>
                        <p id="leaveDays" style="padding: 10px; background: #f5f5f5; border-radius: 5px;"></p>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label><strong>Start Date:</strong></label>
                        <p id="leaveStart" style="padding: 10px; background: #f5f5f5; border-radius: 5px;"></p>
                    </div>
                    
                    <div class="form-group">
                        <label><strong>End Date:</strong></label>
                        <p id="leaveEnd" style="padding: 10px; background: #f5f5f5; border-radius: 5px;"></p>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><strong>Reason:</strong></label>
                    <p id="leaveReason" style="padding: 10px; background: #f5f5f5; border-radius: 5px; min-height: 60px;"></p>
                </div>
                
                <div class="form-group">
                    <label><strong>Approval Comments:</strong></label>
                    <textarea id="approvalComments" placeholder="Add any comments (optional)" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-family: Arial;"></textarea>
                </div>
            </div>
            
            <div style="padding: 20px; border-top: 1px solid #eee; display: flex; gap: 10px; justify-content: flex-end;">
                <button class="btn-secondary" onclick="closeLeaveModal()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">Cancel</button>
                <a id="rejectBtn" href="#" class="btn-sm btn-danger" style="padding: 10px 20px; text-decoration: none; display: inline-block;" onclick="return confirm('Are you sure you want to reject this leave request?')">Reject</a>
                <a id="approveBtn" href="#" class="btn-sm btn-success" style="padding: 10px 20px; text-decoration: none; display: inline-block;" onclick="return confirm('Are you sure you want to approve this leave request?')">Approve</a>
            </div>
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
            animation: fadeIn 0.2s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .modal-content {
            background: white;
            margin: 50px auto;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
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
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h3 {
            margin: 0;
            color: #333;
        }
        .close {
            font-size: 28px;
            cursor: pointer;
            color: #999;
        }
        .close:hover {
            color: #333;
        }
        .modal-body {
            max-height: 400px;
            overflow-y: auto;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            background: #667eea;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .btn-sm {
            padding: 8px 15px;
            font-size: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        .btn-info:hover {
            background: #138496;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
    </style>

    <script>
        function openLeaveModal(id, employee, type, start, end, days, reason) {
            document.getElementById('leaveEmployee').textContent = employee;
            document.getElementById('leaveType').textContent = type;
            document.getElementById('leaveStart').textContent = start;
            document.getElementById('leaveEnd').textContent = end;
            document.getElementById('leaveDays').textContent = days + ' days';
            document.getElementById('leaveReason').textContent = reason || 'Not provided';
            
            document.getElementById('approveBtn').href = 'process_leave.php?id=' + id + '&status=approved';
            document.getElementById('rejectBtn').href = 'process_leave.php?id=' + id + '&status=rejected';
            
            document.getElementById('leaveModal').style.display = 'block';
        }
        
        function closeLeaveModal() {
            document.getElementById('leaveModal').style.display = 'none';
        }
        
        window.onclick = function(e) {
            const modal = document.getElementById('leaveModal');
            if(e.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>