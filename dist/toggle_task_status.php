<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'] ?? '';
    $target_status = $_POST['target_status'] ?? '';
    $intern_id = $_POST['intern_id'] ?? '';
    
    // Debug logging
    error_log("Toggle Task Status - Received: task_id=$task_id, target_status=$target_status, intern_id=$intern_id");
    
    // Validate inputs
    if (empty($task_id) || empty($target_status) || empty($intern_id)) {
        error_log("Toggle Task Status - Invalid inputs");
        echo 'invalid';
        exit;
    }
    
    // Validate target status (only allow 1, 2, or 3)
    if (!in_array($target_status, ['1', '2', '3'])) {
        error_log("Toggle Task Status - Invalid target status: $target_status");
        echo 'invalid';
        exit;
    }
    
    try {
        // Determine the start date based on target status
        $start_date = null;
        if ($target_status == 1) { // On-going
            $start_date = date('Y-m-d'); // Current date
        } else { // Pending or Completed
            $start_date = null; // Clear the date
        }
        
        // Update the task assignment status and start date
        $stmt = $pdo->prepare("UPDATE task_assignments
            SET status_id = ?,
                task_started_at = ?
            WHERE task_id = ? AND intern_id = ?
        ");
        
        $result = $stmt->execute([$target_status, $start_date, $task_id, $intern_id]);
        
        if ($result) {
            $affected_rows = $stmt->rowCount();
            error_log("Toggle Task Status - Success: Updated $affected_rows rows");
            echo 'updated';
        } else {
            error_log("Toggle Task Status - Database error: " . implode(", ", $stmt->errorInfo()));
            echo 'error';
        }
        
    } catch (Exception $e) {
        error_log("Toggle Task Status - Exception: " . $e->getMessage());
        echo 'error';
    }
} else {
    echo 'invalid';
}
?>
