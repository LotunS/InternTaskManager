<?php
require '../connection.php';
header('Content-Type: application/json');

$stmt = $pdo->prepare("SELECT tasks.task_id, tasks.task_name, tasks.task_description,
    tasks.task_manager_notes, tasks.task_start_date, tasks.task_end_date, tasks.task_estimated_end_date,
    departments.department_name AS department_name, tasks.task_status_id AS task_status_id, 
    priorities.priority_name AS priority_name
    FROM tasks
    JOIN departments ON departments.department_id = tasks.task_department_id
    JOIN priorities ON priorities.priority_id = tasks.priority_id
");
$stmt->execute();
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

$status_stmt = $pdo->prepare("SELECT task_status_id, task_status_name FROM task_statuses");
$status_stmt->execute();
$statuses = $status_stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "data" => $tasks,
    "statuses" => $statuses
]);
