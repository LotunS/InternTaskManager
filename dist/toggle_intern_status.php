<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $target_status = $_POST['target_status'] ?? '';
    
    // Validate inputs
    if (empty($id) || empty($target_status)) {
        echo 'invalid';
        exit;
    }
    
    // Validate target status (only allow 2 or 3)
    if (!in_array($target_status, ['1', '2'])) {
        echo 'invalid';
        exit;
    }
    
    try {
        $start_date = null;
        if ($target_status == 2) { // In Progress
            $status = "In Progress";
        } else { // Pending
            $status = "Pending";
        }
        
        $stmt = $pdo->prepare("UPDATE interns 
            SET intern_status_id = (SELECT intern_status_id FROM intern_statuses WHERE intern_status_name = ?)
            WHERE intern_id = ?
        ");
        
        $result = $stmt->execute([$status, $id]);
        
        if ($result) {
            echo 'updated';
        } else {
            echo 'error';
        }
        
    } catch (Exception $e) {
        error_log("Error updating intern status: " . $e->getMessage());
        echo 'error';
    }
} else {
    echo 'invalid';
}
?>
