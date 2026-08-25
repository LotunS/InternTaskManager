<?php
require '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $stmt = $pdo->prepare("SELECT tasks.task_id, tasks.task_name, tasks.task_description,
    tasks.task_manager_notes, tasks.task_start_date, tasks.task_end_date, tasks.task_estimated_end_date,
    tasks.task_status_id AS status_id, tasks.task_department_id AS department_id, tasks.priority_id,
    GROUP_CONCAT(task_assignments.intern_id) AS intern_ids
    FROM tasks
    LEFT JOIN task_assignments ON task_assignments.task_id = tasks.task_id
    WHERE tasks.task_id = ?
    GROUP BY tasks.task_id
    ");
    $stmt->execute([$id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($task && isset($task['intern_ids'])) {
        $task['intern_ids'] = explode(',', $task['intern_ids']);
    }

    echo json_encode([
        "task" => $task
    ]);
}
