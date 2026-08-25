<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $evaluation = $_POST['evaluation'] ?? '';
    $guidance = $_POST['guidance'] ?? '';
    $completion = $_POST['completion'] ?? 0;
    $notes = $_POST['notes'] ?? '';
    $id = $_POST['id'] ?? '';
    
    // Validate required fields
    if (empty($id) || empty($evaluation) || empty($guidance) || empty($notes)) {
        echo 'invalid';
        exit;
    }
    
    // Validate evaluation range (0-10)
    if (!is_numeric($evaluation) || $evaluation < 0 || $evaluation > 10) {
        echo 'invalid';
        exit;
    }
    
    // Validate completion range (0-100)
    if (!is_numeric($completion) || $completion < 0 || $completion > 100) {
        echo 'invalid';
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE interns 
            SET intern_evaluation = ?, 
                intern_guidance = ?, 
                intern_target_completion = ?, 
                intern_notes = ?,
                intern_updated_at = Now()
            WHERE intern_id = ?
        ");
        
        $result = $stmt->execute([
            $evaluation,
            $guidance,
            $completion,
            $notes,
            $id
        ]);
        
        if ($result) {
            echo 'updated';
        } else {
            echo 'error';
        }
        
    } catch (Exception $e) {
        error_log("Error updating intern evaluation: " . $e->getMessage());
        echo 'error';
    }
} else {
    echo 'invalid';
}
?>
