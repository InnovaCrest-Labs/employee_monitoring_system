<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Setup - Employee Monitoring System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .logo {
            font-size: 48px;
            margin-bottom: 15px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
        }
        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .credentials-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 15px;
            margin-top: 10px;
            font-family: 'Courier New', monospace;
        }
        .credentials-box strong {
            display: block;
            color: #333;
            margin-bottom: 8px;
        }
        .credentials-box code {
            display: block;
            background: white;
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 6px;
            color: #667eea;
        }
        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #004085;
        }
        .step {
            display: none;
        }
        .step.active {
            display: block;
        }
        .nav-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .nav-buttons button {
            flex: 1;
            padding: 10px;
        }
        .step-indicator {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .success-icon { color: #28a745; }
        .error-icon { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🚀</div>
            <h1>Employee Monitoring System</h1>
            <p>Initial Setup & Configuration</p>
        </div>

        <!-- Step 1: Database Check -->
        <div class="step active" id="step1">
            <div class="step-indicator">Step 1 of 4: Database Configuration</div>
            
            <div class="info-box">
                ✓ Before proceeding, ensure your database has been imported from <code>/sql/database.sql</code>
            </div>

            <div class="section">
                <h2 class="section-title">Database Status</h2>
                <?php
                try {
                    require_once 'config/database.php';
                    
                    // Check database connection
                    if ($conn) {
                        echo '<div class="alert alert-success"><span class="success-icon">✅</span> Database connected successfully!</div>';
                        
                        // Check tables
                        $result = mysqli_query($conn, "SHOW TABLES");
                        $table_count = mysqli_num_rows($result);
                        
                        if ($table_count >= 7) {
                            echo '<div class="alert alert-success"><span class="success-icon">✅</span> All required tables found (' . $table_count . ' tables)</div>';
                            $db_ready = true;
                        } else {
                            echo '<div class="alert alert-warning"><span class="warning-icon">⚠️</span> Some tables missing. Expected 7, found ' . $table_count . '</div>';
                            echo '<p style="margin-top: 10px; font-size: 13px;">Please import the database schema from <code>/sql/database.sql</code></p>';
                        }
                    } else {
                        echo '<div class="alert alert-error"><span class="error-icon">❌</span> Database connection failed: ' . mysqli_connect_error() . '</div>';
                    }
                } catch (Exception $e) {
                    echo '<div class="alert alert-error"><span class="error-icon">❌</span> Error: ' . $e->getMessage() . '</div>';
                }
                ?>
            </div>

            <button class="btn btn-primary" onclick="goToStep(2)">Continue to Admin Setup →</button>
        </div>

        <!-- Step 2: Admin Account Creation -->
        <div class="step" id="step2">
            <div class="step-indicator">Step 2 of 4: Admin Account Creation</div>
            
            <div class="section">
                <h2 class="section-title">Create Administrator Account</h2>
                
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin'])) {
                    try {
                        require_once 'config/database.php';
                        
                        // Check if admin exists
                        $check = "SELECT id FROM users WHERE role = 'admin'";
                        $result = mysqli_query($conn, $check);
                        
                        if (mysqli_num_rows($result) > 0) {
                            echo '<div class="alert alert-warning"><span class="warning-icon">⚠️</span> An admin account already exists!</div>';
                        } else {
                            $employee_id = 'ADMIN001';
                            $first_name = sanitize($_POST['first_name']);
                            $last_name = sanitize($_POST['last_name']);
                            $email = sanitize($_POST['email']);
                            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                            
                            $query = "INSERT INTO users (employee_id, first_name, last_name, email, password, role, department, position, is_active) 
                                     VALUES ('$employee_id', '$first_name', '$last_name', '$email', '$password', 'admin', 'Administration', 'System Administrator', 1)";
                            
                            if (mysqli_query($conn, $query)) {
                                echo '<div class="alert alert-success"><span class="success-icon">✅</span> Admin account created successfully!</div>';
                                echo '<div class="credentials-box">
                                    <strong>Login Credentials:</strong>
                                    <code>Email: ' . htmlspecialchars($email) . '</code>
                                    <code>Password: ' . htmlspecialchars($_POST['password']) . '</code>
                                </div>';
                                echo '<p style="margin-top: 15px; font-size: 13px; color: #666;">Save these credentials securely. You can change the password later in your profile.</p>';
                            } else {
                                echo '<div class="alert alert-error"><span class="error-icon">❌</span> Error creating admin: ' . mysqli_error($conn) . '</div>';
                            }
                        }
                    } catch (Exception $e) {
                        echo '<div class="alert alert-error"><span class="error-icon">❌</span> Error: ' . $e->getMessage() . '</div>';
                    }
                }
                ?>

                <form method="POST" action="">
                    <div class="row">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" value="System" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" value="Administrator" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" value="admin@employeemonitor.com" required>
                    </div>
                    
                    <div class="row">
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" value="admin123" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password *</label>
                            <input type="password" id="confirm_password" name="confirm_password" value="admin123" required>
                        </div>
                    </div>

                    <div class="nav-buttons">
                        <button type="button" class="btn btn-secondary" onclick="goToStep(1)" style="background: #6c757d;">← Back</button>
                        <button type="submit" name="create_admin" class="btn btn-primary">Create Admin</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Step 3: Sample Data -->
        <div class="step" id="step3">
            <div class="step-indicator">Step 3 of 4: Sample Data (Optional)</div>
            
            <div class="section">
                <h2 class="section-title">Create Sample Users & Data</h2>
                
                <div class="info-box">
                    This will create sample managers and employees for testing purposes. You can delete them later.
                </div>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_samples'])) {
                    try {
                        require_once 'config/database.php';
                        
                        // Create sample manager
                        $manager_password = password_hash('manager123', PASSWORD_DEFAULT);
                        $manager_query = "INSERT IGNORE INTO users (employee_id, first_name, last_name, email, password, role, department, position, is_active) 
                                        VALUES ('MGR001', 'John', 'Doe', 'john.doe@company.com', '$manager_password', 'manager', 'IT', 'IT Manager', 1)";
                        mysqli_query($conn, $manager_query);
                        
                        // Create sample employees
                        $employee_password = password_hash('employee123', PASSWORD_DEFAULT);
                        $employees = [
                            ['EMP001', 'Jane', 'Smith', 'jane.smith@company.com', 'IT', 'Software Developer'],
                            ['EMP002', 'Bob', 'Johnson', 'bob.johnson@company.com', 'IT', 'System Administrator'],
                            ['EMP003', 'Alice', 'Williams', 'alice.williams@company.com', 'HR', 'HR Specialist'],
                        ];
                        
                        $created_count = 0;
                        foreach ($employees as $emp) {
                            $emp_query = "INSERT IGNORE INTO users (employee_id, first_name, last_name, email, password, role, department, position, is_active) 
                                         VALUES ('{$emp[0]}', '{$emp[1]}', '{$emp[2]}', '{$emp[3]}', '$employee_password', 'employee', '{$emp[4]}', '{$emp[5]}', 1)";
                            if (mysqli_query($conn, $emp_query)) {
                                $created_count++;
                            }
                        }
                        
                        echo '<div class="alert alert-success"><span class="success-icon">✅</span> Sample users created successfully!</div>';
                        echo '<div class="credentials-box">
                            <strong>Sample Manager:</strong>
                            <code>Email: john.doe@company.com</code>
                            <code>Password: manager123</code>
                            <br><br>
                            <strong>Sample Employees:</strong>
                            <code>jane.smith@company.com / employee123</code>
                            <code>bob.johnson@company.com / employee123</code>
                            <code>alice.williams@company.com / employee123</code>
                        </div>';
                    } catch (Exception $e) {
                        echo '<div class="alert alert-error"><span class="error-icon">❌</span> Error: ' . $e->getMessage() . '</div>';
                    }
                }
                ?>

                <form method="POST" action="">
                    <div class="nav-buttons">
                        <button type="button" class="btn btn-secondary" onclick="goToStep(2)" style="background: #6c757d;">← Back</button>
                        <button type="submit" name="create_samples" class="btn btn-primary">Create Sample Data</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Step 4: Final Setup -->
        <div class="step" id="step4">
            <div class="step-indicator">Step 4 of 4: System Ready!</div>
            
            <div class="section">
                <h2 class="section-title">✅ Setup Complete!</h2>
                
                <div class="alert alert-success">
                    <strong>Your Employee Monitoring System is ready to use!</strong>
                </div>

                <div class="info-box">
                    <strong>Important:</strong>
                    <ul style="margin-top: 10px; padding-left: 20px;">
                        <li>Delete this setup file (<code>setup.php</code>) for security</li>
                        <li>Change admin password on first login</li>
                        <li>Configure system settings from Admin Dashboard</li>
                        <li>Add your actual employees and departments</li>
                    </ul>
                </div>

                <div style="background: #f8f9fa; border-radius: 6px; padding: 20px; margin-top: 20px;">
                    <h3 style="color: #333; margin-bottom: 15px;">Quick Start Guide</h3>
                    <ol style="color: #666; line-height: 1.8;">
                        <li><strong>Admin Interface:</strong> Manage employees, tasks, and system settings</li>
                        <li><strong>Manager Interface:</strong> Manage team, tasks, and attendance records</li>
                        <li><strong>Employee Interface:</strong> Clock in/out, manage tasks, request leave</li>
                    </ol>
                </div>

                <div class="nav-buttons">
                    <button type="button" class="btn btn-secondary" onclick="goToStep(3)" style="background: #6c757d;">← Back</button>
                    <a href="auth/login.php" class="btn btn-primary" style="text-align: center; text-decoration: none;">Go to Login →</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function goToStep(step) {
            // Hide all steps
            document.querySelectorAll('.step').forEach(el => el.classList.remove('active'));
            // Show selected step
            document.getElementById('step' + step).classList.add('active');
            // Scroll to top
            window.scrollTo(0, 0);
        }
    </script>
</body>
</html>
