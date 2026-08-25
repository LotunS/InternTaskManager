<?php
require 'connection.php';
require 'status_transitions_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['intern_id'], $_POST['status_id'])) {
    $intern_id = (int)($_POST['intern_id'] ?? 0);
    $new_status_id = (int)($_POST['status_id'] ?? 0);

    if (!$intern_id || !$new_status_id) {
        echo json_encode(['success' => false, 'message' => 'Missing intern_id or status_id']);
        exit;
    }

    $status_id_stmt = $pdo->prepare("SELECT intern_status_id FROM interns WHERE intern_id = ?");
    $status_id_stmt->execute([$intern_id]);
    $current_status_id = $status_id_stmt->fetchColumn(); // current status id

    $status_name_stmt = $pdo->prepare("SELECT intern_status_name FROM intern_statuses WHERE intern_status_id = ?");
    $status_name_stmt->execute([$new_status_id]);
    $new_status_name = $status_name_stmt->fetchColumn(); // new status name

    $status_name_stmt->execute([$current_status_id]);
    $old_status_name = $status_name_stmt->fetchColumn(); // current status name

    $assigned_tasks_statuses_stmt = $pdo->prepare("SELECT 
    task_assignments.task_id AS status_id,
    assigned_task_statuses.assigned_task_status_name AS status_name
    FROM
    `interns`
    JOIN task_assignments ON interns.intern_id = task_assignments.intern_id
    JOIN assigned_task_statuses ON 
    task_assignments.assigned_task_status_id = assigned_task_statuses.assigned_task_status_id
    WHERE
    interns.intern_id = ?");
    $assigned_tasks_statuses_stmt->execute([$intern_id]);
    $assigned_tasks_statuses = $assigned_tasks_statuses_stmt->fetchAll(PDO::FETCH_ASSOC);

    $other_Statuses = [
        'assigned_task_statuses' => $assigned_tasks_statuses
    ];

    $allowed = canTransition('intern_statuses', $old_status_name, $new_status_name, $other_Statuses);
    if (!$allowed['allowed']) {
        echo json_encode([
            'success' => true,
            'message' => "This transition from $old_status_name to $new_status_name will affect " .
                count($allowed['extra_status_ids']) . " assigned tasks. How would you like to proceed?",
            'data' => [
                'extra_status_ids' => $allowed['extra_status_ids'],
                'current_status_id' => $current_status_id
            ]
        ]);
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE interns SET intern_status_id = ?, intern_updated_at = Now() WHERE intern_id = ?");
            $success = $stmt->execute([$new_status_id, $intern_id]);

            $pdo->commit();
            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => "Status transition is successfull",
                    'data' => [
                        'intern_id' => $intern_id,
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
