<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'] ?? '';
    $intern_id = $_POST['intern_id'] ?? '';
    
    // Validate inputs
    if (empty($task_id) || empty($intern_id)) {
        echo 'invalid';
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM task_assignments WHERE task_id = ? AND intern_id = ?");
        $result = $stmt->execute([$task_id, $intern_id]);
        
        if ($result && $stmt->rowCount() > 0) {
            echo 'removed';
        } else {
            echo 'not_found';
        }
        
    } catch (Exception $e) {
        error_log("Error removing task assignment: " . $e->getMessage());
        echo 'error';
    }
} else {
    echo 'invalid';
}
?>
