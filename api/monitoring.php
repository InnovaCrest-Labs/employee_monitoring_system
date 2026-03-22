<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

checkAuth();

$user_id = $_SESSION['user_id'];
header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['action'])) {
        $action = $data['action'];
        
        switch($action) {
            case 'log_activity':
                // Log user activity
                if (isset($data['activity_type'])) {
                    $activity_type = sanitize($data['activity_type']);
                    $details = sanitize($data['details'] ?? '');
                    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
                    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
                    
                    $query = "INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent) 
                             VALUES ($user_id, '$activity_type', '$details', '$ip', '$user_agent')";
                    
                    if (mysqli_query($conn, $query)) {
                        $response['success'] = true;
                        $response['message'] = 'Activity logged';
                    }
                }
                break;
                
            case 'upload_screenshot':
                // Handle screenshot upload
                if (isset($data['screenshot']) && isset($data['screenshot_time'])) {
                    $screenshot_data = $data['screenshot'];
                    $screenshot_time = sanitize($data['screenshot_time']);
                    
                    // Create directory if not exists
                    $screenshot_dir = '../uploads/screenshots/' . date('Y/m/d');
                    if (!is_dir($screenshot_dir)) {
                        mkdir($screenshot_dir, 0755, true);
                    }
                    
                    // Generate filename
                    $filename = $user_id . '_' . time() . '.png';
                    $filepath = $screenshot_dir . '/' . $filename;
                    
                    // Decode base64 image
                    $image_data = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $screenshot_data));
                    
                    // Save screenshot
                    if (file_put_contents($filepath, $image_data)) {
                        // Log screenshot in database
                        $relative_path = 'uploads/screenshots/' . date('Y/m/d') . '/' . $filename;
                        $log_query = "INSERT INTO activity_logs (user_id, action, description) 
                                     VALUES ($user_id, 'Screenshot', '$relative_path')";
                        
                        if (mysqli_query($conn, $log_query)) {
                            $response['success'] = true;
                            $response['message'] = 'Screenshot uploaded';
                            $response['filename'] = $relative_path;
                        }
                    } else {
                        $response['message'] = 'Failed to save screenshot';
                    }
                }
                break;
                
            case 'get_activity':
                // Get user activity for dashboard
                $hours = intval($data['hours'] ?? 24);
                $activity_query = "SELECT action, description, created_at FROM activity_logs 
                                  WHERE user_id = $user_id 
                                  AND created_at >= DATE_SUB(NOW(), INTERVAL $hours HOUR)
                                  ORDER BY created_at DESC LIMIT 20";
                
                $result = mysqli_query($conn, $activity_query);
                $activities = [];
                while ($row = mysqli_fetch_assoc($result)) {
                    $activities[] = $row;
                }
                
                $response['success'] = true;
                $response['activities'] = $activities;
                break;
        }
    }
}

echo json_encode($response);
?>
