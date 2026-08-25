<?php
require_once '../connection.php';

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
            $check = $pdo->prepare("SELECT COUNT(*) FROM task_assignments WHERE task_id = ?");
            $check->execute([$task_id]);
            $count = (int)$check->fetchColumn();

            if ($count <= 0) {
                $update_stmt = $pdo->prepare("UPDATE tasks
                SET task_status_id = (SELECT task_status_id FROM task_statuses WHERE task_status_name = ?),
                task_updated_at = NOW()
                WHERE task_id = ?
                ");
                $update_stmt->execute(['Pending', $task_id]);
            }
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
