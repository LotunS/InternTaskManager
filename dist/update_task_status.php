<?php
require 'connection.php';
require 'status_transitions_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id'], $_POST['status_id'])) {
    $task_id = (int)($_POST['task_id'] ?? 0);
    $new_status_id = (int)($_POST['status_id'] ?? 0);

    if (!$task_id || !$new_status_id) {
        echo json_encode(['success' => false, 'message' => 'Missing task_id or status_id']);
        exit;
    }

    $status_id_stmt = $pdo->prepare("SELECT task_status_id FROM tasks WHERE task_id = ?");
    $status_id_stmt->execute([$task_id]);
    $current_status_id = $status_id_stmt->fetchColumn(); // current status id

    $status_name_stmt = $pdo->prepare("SELECT task_status_name FROM task_statuses WHERE task_status_id = ?");
    $status_name_stmt->execute([$new_status_id]);
    $new_status_name = $status_name_stmt->fetchColumn(); // new status name

    $status_name_stmt->execute([$current_status_id]);
    $current_status_name = $status_name_stmt->fetchColumn(); // current status name

    $assigned_tasks_statuses_stmt = $pdo->prepare("SELECT 
    task_assignments.intern_id AS status_id,
    assigned_task_statuses.assigned_task_status_name AS status_name
    FROM
    `tasks`
    JOIN task_assignments ON tasks.task_id = task_assignments.task_id
    JOIN assigned_task_statuses ON 
    task_assignments.assigned_task_status_id = assigned_task_statuses.assigned_task_status_id
    WHERE
    tasks.task_id = ?");
    $assigned_tasks_statuses_stmt->execute([$task_id]);
    $assigned_tasks_statuses = $assigned_tasks_statuses_stmt->fetchAll(PDO::FETCH_ASSOC);

    $other_Statuses = [
        'assigned_task_statuses' => $assigned_tasks_statuses
    ];

    $allowed = canTransition('task_statuses', $current_status_name, $new_status_name, $other_Statuses);
    if (!$allowed['allowed']) {
        echo json_encode([
            'success' => true,
            'message' => "This transition from $current_status_name to $new_status_name will affect " .
                count($allowed['extra_status_ids']) . " assigned tasks. How would you like to proceed?",
            'data' => [
                'extra_status_ids' => $allowed['extra_status_ids'],
                'current_status_id' => $current_status_id
            ]
        ]);
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE tasks SET task_status_id = ?, task_updated_at = Now() WHERE task_id = ?");
            $success = $stmt->execute([$new_status_id, $task_id]);

            $pdo->commit();
            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => "Status transition is successfull",
                    'data' => [
                        'task_id' => $task_id,
                        'new_status_id' => $new_status_id
                    ]
                ]);
            }
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Status update error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'An error occurred while saving status']);
        }
    }
}
