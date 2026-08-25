<?php
require '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $intern_id = $_POST['intern_id'] ?? '';
    $stmt = $pdo->prepare("SELECT tasks.task_id, tasks.task_name, tasks.task_description,
    tasks.task_manager_notes, task_assignments.task_start_date, task_assignments.task_end_date, 
    task_assignments.task_estimated_end_date, task_assignments.assigned_task_status_id AS status_id,
    tasks.priority_id
    FROM tasks
    LEFT JOIN task_assignments ON task_assignments.task_id = tasks.task_id
    WHERE task_assignments.task_id = ? AND task_assignments.intern_id = ? 
    ");
    $stmt->execute([$id, $intern_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($task && isset($task['intern_ids'])) {
        $task['intern_ids'] = explode(',', $task['intern_ids']);
    }

    echo json_encode([
        "task" => $task
    ]);
}
