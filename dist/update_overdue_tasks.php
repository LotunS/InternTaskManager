<?php
require_once 'connection.php';

try {
    $pdo->beginTransaction();
                $stmt = $pdo->prepare("UPDATE task_assignments ta
                    JOIN tasks t ON ta.task_id = t.task_id
                    SET ta.status_id = 4
                    WHERE ta.status_id = 1
                    AND ta.task_duration IS NOT NULL
                    AND ta.task_duration < CURDATE()
                ");
    
    $result = $stmt->execute();
    $affected_rows = $stmt->rowCount();
    
    // Commit transaction
    $pdo->commit();
    
    // Log the update
    error_log("Updated $affected_rows overdue tasks at " . date('Y-m-d H:i:s'));
    
    echo "Successfully updated $affected_rows overdue tasks.\n";
    
} catch (Exception $e) {
    // Rollback transaction on error
    $pdo->rollBack();
    error_log("Error updating overdue tasks: " . $e->getMessage());
    echo "Error updating overdue tasks: " . $e->getMessage() . "\n";
}
?>
