<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Migrations - Employee Monitoring System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #252526;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.5);
        }
        h1 {
            color: #4ec9b0;
            margin-bottom: 10px;
            font-size: 24px;
        }
        .subtitle {
            color: #858585;
            margin-bottom: 20px;
            font-size: 12px;
        }
        .section {
            margin-bottom: 30px;
            border: 1px solid #3e3e42;
            border-radius: 5px;
            padding: 15px;
            background: #1e1e1e;
        }
        .section-title {
            color: #4ec9b0;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .migration-log {
            background: #0d0d0d;
            padding: 15px;
            border-radius: 3px;
            margin-top: 10px;
            max-height: 300px;
            overflow-y: auto;
            font-size: 12px;
            line-height: 1.6;
        }
        .migration-line {
            margin-bottom: 8px;
        }
        .success { color: #4ec9b0; }
        .error { color: #f48771; }
        .info { color: #9cdcfe; }
        .warning { color: #ce9178; }
        .skipped { color: #858585; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }
        th, td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #3e3e42;
        }
        th {
            background: #2d2d30;
            color: #4ec9b0;
        }
        .button {
            display: inline-block;
            background: #0e639c;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            margin-right: 10px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
        }
        .button:hover {
            background: #1177bb;
        }
        .button.danger {
            background: #d16969;
        }
        .button.danger:hover {
            background: #e81a1a;
        }
        .status {
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 15px;
            font-size: 13px;
        }
        .status.success {
            background: #4ec9b033;
            color: #4ec9b0;
            border: 1px solid #4ec9b0;
        }
        .status.error {
            background: #f4877133;
            color: #f48771;
            border: 1px solid #f48771;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Database Migrations</h1>
        <p class="subtitle">Manage database schema versions and updates</p>
        
        <?php
        require_once '../config/database.php';
        require_once '../includes/auth.php';
        require_once 'Migration.php';
        
        // Check admin access
        if (!isLoggedIn() || !hasRole('admin')) {
            echo '<div class="status error">Access Denied: Admin privileges required</div>';
            exit;
        }
        
        $migration = new DatabaseMigration($conn);
        
        // Handle migration execution
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['run_migrations'])) {
                echo '<div class="status info">Running migrations...</div>';
                echo '<div class="migration-log">';
                
                // Capture output
                ob_start();
                $migration->run(__DIR__);
                $output = ob_get_clean();
                
                // Display output
                foreach (explode("\n", $output) as $line) {
                    if (!empty(trim($line))) {
                        $class = 'info';
                        if (strpos($line, '✅') !== false) {
                            $class = 'success';
                        } elseif (strpos($line, '❌') !== false) {
                            $class = 'error';
                        } elseif (strpos($line, '⏭️') !== false) {
                            $class = 'skipped';
                        }
                        
                        echo '<div class="migration-line ' . $class . '">' . htmlspecialchars($line) . '</div>';
                    }
                }
                
                echo '</div>';
            }
        }
        ?>
        
        <div class="section">
            <div class="section-title">📊 Migration Status</div>
            <p style="color: #9cdcfe; font-size: 12px; margin-bottom: 10px;">Current database version and executed migrations</p>
            
            <?php
            $migrations = $migration->getMigrations();
            
            if (!empty($migrations)) {
                echo '<table>';
                echo '<thead><tr><th>Migration</th><th>Executed At</th></tr></thead>';
                echo '<tbody>';
                
                foreach ($migrations as $m) {
                    echo '<tr>';
                    echo '<td style="color: #4ec9b0;">' . htmlspecialchars($m['migration_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($m['executed_at']) . '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
            } else {
                echo '<p style="color: #858585;">No migrations executed yet</p>';
            }
            ?>
        </div>
        
        <div class="section">
            <div class="section-title">▶️ Available Migrations</div>
            <p style="color: #9cdcfe; font-size: 12px; margin-bottom: 15px;">SQL migration files ready to execute</p>
            
            <?php
            $migrations_dir = __DIR__;
            $files = scandir($migrations_dir);
            sort($files);
            
            $migration_files = array_filter($files, function($f) {
                return strpos($f, '.sql') !== false;
            });
            
            if (!empty($migration_files)) {
                foreach ($migration_files as $file) {
                    echo '<div style="padding: 8px; background: #1e1e1e; margin-bottom: 8px; border-left: 2px solid #4ec9b0;">';
                    echo '<span style="color: #4ec9b0;">📄</span> ' . htmlspecialchars($file);
                    echo '</div>';
                }
                
                echo '<br>';
                echo '<form method="POST">';
                echo '<button type="submit" name="run_migrations" class="button">▶️ Run Pending Migrations</button>';
                echo '</form>';
            } else {
                echo '<p style="color: #858585;">No migration files found</p>';
            }
            ?>
        </div>
        
        <div class="section">
            <div class="section-title">ℹ️ Information</div>
            <p style="font-size: 12px; color: #9cdcfe; line-height: 1.8;">
                <strong>Database Migrations</strong> allow you to version control your database schema.<br>
                <strong>How it works:</strong><br>
                1. Migration files contain SQL statements to modify your database<br>
                2. Each migration is executed only once<br>
                3. A tracking table keeps records of executed migrations<br>
                4. Use this interface to manage your database updates safely
            </p>
        </div>
        
        <div style="margin-top: 30px; text-align: center; color: #858585; font-size: 11px;">
            <p>Employee Monitoring System • Database Management</p>
            <p><a href="../admin/dashboard.php" style="color: #0e639c; text-decoration: none;">← Back to Admin Dashboard</a></p>
        </div>
    </div>
</body>
</html>
