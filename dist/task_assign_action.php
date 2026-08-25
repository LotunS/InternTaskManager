<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intern_id = $_POST['intern_id'] ?? '';
    $selected_tasks = $_POST['selected_tasks'] ?? [];
    
    // Validate inputs
    if (empty($intern_id) || empty($selected_tasks)) {
        echo 'invalid';
        exit;
    }
    
    // Validate that intern exists
    $stmt = $pdo->prepare("SELECT intern_id FROM interns WHERE intern_id = ?");
    $stmt->execute([$intern_id]);
    if (!$stmt->fetch()) {
        echo 'invalid';
        exit;
    }
    
    try {
        // Begin transaction
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO task_assignments (task_id, intern_id, status_id, assigned_task_created_at) VALUES (?, ?, 1, Now())");
        
        $assigned_count = 0;
        foreach ($selected_tasks as $task_id) {
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM task_assignments WHERE task_id = ? AND intern_id = ?");
            $check_stmt->execute([$task_id, $intern_id]);
            
            if ($check_stmt->fetchColumn() == 0) {
                $stmt->execute([$task_id, $intern_id]);
                $assigned_count++;
            }
        }
        
        // Commit transaction
        $pdo->commit();
        
        if ($assigned_count > 0) {
            echo 'assigned';
        } else {
            echo 'no_changes';
        }
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        error_log("Error assigning tasks: " . $e->getMessage());
        echo 'error';
    }
} else {
    echo 'invalid';
}
?>
