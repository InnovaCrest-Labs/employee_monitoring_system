<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'];
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3>EWMS</h3>
    </div>
    <nav class="sidebar-nav">
        <?php if($role == 'admin'): ?>
            <a href="../admin/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="../admin/employees.php" class="<?php echo $current_page == 'employees.php' || $current_page == 'add_employee.php' || $current_page == 'edit_employee.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Employees
            </a>
            <a href="../admin/tasks.php" class="<?php echo $current_page == 'tasks.php' ? 'active' : ''; ?>">
                <i class="fas fa-tasks"></i> All Tasks
            </a>
            <a href="../admin/reports.php" class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> Reports
            </a>
            <a href="../admin/settings.php" class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
        
        <?php elseif($role == 'manager'): ?>
            <a href="../manager/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="../manager/team.php" class="<?php echo $current_page == 'team.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> My Team
            </a>
            <a href="../manager/tasks.php" class="<?php echo $current_page == 'tasks.php' ? 'active' : ''; ?>">
                <i class="fas fa-tasks"></i> Team Tasks
            </a>
            <a href="../manager/attendance.php" class="<?php echo $current_page == 'attendance.php' ? 'active' : ''; ?>">
                <i class="fas fa-clock"></i> Attendance
            </a>
            <a href="../manager/reports.php" class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> Reports
            </a>
        
        <?php else: ?>
            <a href="../employee/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="../employee/profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> My Profile
            </a>
            <a href="../employee/tasks.php" class="<?php echo $current_page == 'tasks.php' ? 'active' : ''; ?>">
                <i class="fas fa-tasks"></i> My Tasks
            </a>
            <a href="../employee/attendance.php" class="<?php echo $current_page == 'attendance.php' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-check"></i> Attendance
            </a>
            <a href="../employee/leave.php" class="<?php echo $current_page == 'leave.php' ? 'active' : ''; ?>">
                <i class="fas fa-plane"></i> Leave Request
            </a>
        <?php endif; ?>
    </nav>
    <!-- Logout Button at Bottom of Sidebar -->
    <div style="margin-top: 30px; padding: 10px 20px; border-top: 1px solid #34495e;">
        <a href="../auth/logout.php" style="display: block; padding: 10px 15px; background: #dc3545; color: white; text-decoration: none; border-radius: 5px; text-align: center;">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>