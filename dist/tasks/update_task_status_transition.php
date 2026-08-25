<?php

include '../connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = (int)($_POST['task_id'] ?? 0);
    $status_id = (int)($_POST['status_id'] ?? 0);
    $intern_ids = $_POST['intern_ids'] ?? [];
    $assigned_status_id = (int)($_POST['assigned_status_id'] ?? 0);

    if (!$task_id || !$assigned_status_id || !$status_id || empty($intern_ids)) {
        echo json_encode(['success' => false, 'message' => 'Invalid entries']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $task_stmt = $pdo->prepare("UPDATE tasks SET task_status_id = ?, task_updated_at = Now() WHERE task_id = ?");
        $success = $task_stmt->execute([$status_id, $task_id]);

        $placeholders = rtrim(str_repeat('?,', count($intern_ids)), ',');
        $sql = "UPDATE task_assignments 
            SET assigned_task_status_id = ? 
            WHERE task_id = ? AND intern_id IN ($placeholders)";
        $assigned_stmt = $pdo->prepare($sql);
        $params = array_merge([$assigned_status_id, $task_id], $intern_ids);
        $success2 = $assigned_stmt->execute($params);


        $pdo->commit();
        if ($success && $success2) {
            echo json_encode([
                'success' => true,
                'message' => "Status transition is successfull",
                'data' => [
                    'task_id' => $task_id,
                    'status_id' => $status_id,
                    'intern_ids' => $intern_ids,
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
