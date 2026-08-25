<?php

include '../connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intern_id = (int)($_POST['intern_id'] ?? 0);
    $status_id = (int)($_POST['status_id'] ?? 0);
    $task_ids = $_POST['task_ids'] ?? [];
    $assigned_status_id = (int)($_POST['assigned_status_id'] ?? 0);

    if (!$intern_id || !$assigned_status_id || !$status_id || empty($task_ids)) {
        echo json_encode(['success' => false, 'message' => 'Invalid entries']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $intern_stmt = $pdo->prepare("UPDATE interns SET intern_status_id = ?, intern_updated_at = Now() WHERE intern_id = ?");
        $success = $intern_stmt->execute([$status_id, $intern_id]);

        $placeholders = rtrim(str_repeat('?,', count($task_ids)), ',');
        $sql = "UPDATE task_assignments 
            SET assigned_task_status_id = ? 
            WHERE intern_id = ? AND task_id IN ($placeholders)";
        $assigned_stmt = $pdo->prepare($sql);
        $params = array_merge([$assigned_status_id, $intern_id], $task_ids);
        $success2 = $assigned_stmt->execute($params);


        $pdo->commit();
        if ($success && $success2) {
            echo json_encode([
                'success' => true,
                'message' => "Status transition is successfull",
                'data' => [
                    'intern_id' => $intern_id,
                    'status_id' => $status_id,
                    'task_ids' => $task_ids,
                    'assigned_status_id' => $assigned_status_id,
                ]
            ]);
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Status update error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while saving status']);
    }
}
