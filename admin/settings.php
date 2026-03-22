<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkRole(['admin']);

$success = '';
$error = '';

// Update system settings
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = sanitize($_POST['site_name']);
    $timezone = sanitize($_POST['timezone']);
    $attendance_required = isset($_POST['attendance_required']) ? 1 : 0;
    $screenshot_interval = sanitize($_POST['screenshot_interval']);
    
    // Save settings to a config file or database
    $settings = [
        'site_name' => $site_name,
        'timezone' => $timezone,
        'attendance_required' => $attendance_required,
        'screenshot_interval' => $screenshot_interval
    ];
    
    $settings_json = json_encode($settings);
    file_put_contents('../config/settings.json', $settings_json);
    
    $success = "Settings saved successfully";
}

// Load current settings
$current_settings = [];
if(file_exists('../config/settings.json')) {
    $current_settings = json_decode(file_get_contents('../config/settings.json'), true);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include '../includes/header.php'; ?>
            
            <div class="content">
                <h2>System Settings</h2>
                
                <?php if($success): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" class="settings-form">
                    <div class="form-section">
                        <h3>General Settings</h3>
                        <div class="form-group">
                            <label>Site Name</label>
                            <input type="text" name="site_name" value="<?php echo $current_settings['site_name'] ?? 'Employee Work Monitoring System'; ?>">
                        </div>
                        <div class="form-group">
                            <label>Timezone</label>
                            <select name="timezone">
                                <option value="Africa/Nairobi" <?php echo ($current_settings['timezone'] ?? '') == 'Africa/Nairobi' ? 'selected' : ''; ?>>Africa/Nairobi</option>
                                <option value="UTC" <?php echo ($current_settings['timezone'] ?? '') == 'UTC' ? 'selected' : ''; ?>>UTC</option>
                                <option value="America/New_York" <?php echo ($current_settings['timezone'] ?? '') == 'America/New_York' ? 'selected' : ''; ?>>America/New York</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>Monitoring Settings</h3>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="attendance_required" <?php echo ($current_settings['attendance_required'] ?? 1) ? 'checked' : ''; ?>>
                                Require daily attendance logging
                            </label>
                        </div>
                        <div class="form-group">
                            <label>Screenshot Interval (minutes)</label>
                            <input type="number" name="screenshot_interval" value="<?php echo $current_settings['screenshot_interval'] ?? 30; ?>" min="0" max="120">
                            <small>Set to 0 to disable screenshots</small>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>