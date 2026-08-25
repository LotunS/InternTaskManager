<?php
include "../connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Missing or invalid ID']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("DELETE FROM tasks WHERE task_id = ?");
        $success = $stmt->execute([$id]);

        if ($success) {
            $pdo->commit();
            $message = 'Task and all it\'s assignments deleted successfully';
        } else {
            throw new Exception("Task couldn't be deleted");
        }

        echo json_encode(['success' => true, 'message' => $message]);
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Task delete error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while deleting the task']);
    }
}
