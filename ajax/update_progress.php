<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

checkAuth();

$response = ['success' => false, 'message' => 'Error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['task_id']) && isset($data['progress'])) {
        $task_id = sanitize($data['task_id']);
        $progress = intval($data['progress']);
        $user_id = $_SESSION['user_id'];
        
        // Validate progress range
        if ($progress < 0) $progress = 0;
        if ($progress > 100) $progress = 100;
        
        // Check if task belongs to user
        $check_query = "SELECT id FROM tasks WHERE id = $task_id AND assigned_to = $user_id";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            // Update progress
            $update_query = "INSERT INTO task_progress (task_id, user_id, progress_percentage, comment) 
                            VALUES ($task_id, $user_id, $progress, 'Progress update')
                            ON DUPLICATE KEY UPDATE progress_percentage = $progress, updated_at = CURRENT_TIMESTAMP";
            
            if (mysqli_query($conn, $update_query)) {
                logActivity($user_id, 'Update Task Progress', "Updated task $task_id progress to $progress%");
                $response['success'] = true;
                $response['message'] = 'Progress updated successfully';
            } else {
                $response['message'] = mysqli_error($conn);
            }
        } else {
            $response['message'] = 'Task not found or unauthorized';
        }
    } else {
        $response['message'] = 'Missing required parameters';
    }
}

echo json_encode($response);
?>
