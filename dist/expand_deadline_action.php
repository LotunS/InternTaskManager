<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'] ?? '';
    $intern_id = $_POST['intern_id'] ?? '';
    $new_deadline = $_POST['new_deadline'] ?? '';
    $new_status = $_POST['new_status'] ?? '';
    
    // Validate inputs
    if (empty($task_id) || empty($intern_id) || empty($new_deadline) || empty($new_status)) {
        echo 'invalid';
        exit;
    }
    
    // Validate new status (only allow 1 or 3)
    if (!in_array($new_status, ['1', '3'])) {
        echo 'invalid';
        exit;
    }
    
    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $new_deadline)) {
        echo 'invalid';
        exit;
    }
    
    // Check if new deadline is in the future
    $new_deadline_date = new DateTime($new_deadline);
    $current_date = new DateTime();
    if ($new_deadline_date < $current_date) {
        echo 'invalid_date';
        exit;
    }
    
    try {
        // Begin transaction
        $pdo->beginTransaction();
        
        // Update the task duration
        $stmt = $pdo->prepare("
            UPDATE task_assignments
            SET task_duration = ?
            WHERE task_id = ? AND intern_id = ?
        ");
        $stmt->execute([$new_deadline, $task_id, $intern_id]);
        
        // Update the task assignment status
        $stmt = $pdo->prepare("
            UPDATE task_assignments
            SET status_id = ?
            WHERE task_id = ? AND intern_id = ?
        ");
        $stmt->execute([$new_status, $task_id, $intern_id]);
        
        // Commit transaction
        $pdo->commit();
        
        echo 'updated';
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        error_log("Error expanding deadline: " . $e->getMessage());
        echo 'error';
    }
} else {
    echo 'invalid';
}
?>
