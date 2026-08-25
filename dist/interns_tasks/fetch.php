<?php
require '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intern_id = trim($_POST['intern_id'] ?? '');
    if ($intern_id !== 'all') {
        $intern_id = (int)$intern_id;
    }

    $sql = "SELECT 
        tasks.task_id,
        tasks.task_name,
        priorities.priority_name AS priority_name,
        tasks.task_description,
        tasks.task_manager_notes,
        ta.assigned_task_status_id,
        ta.task_estimated_end_date,
        ta.task_start_date,
        ta.task_end_date,
        i.intern_name,
        i.intern_id,
        i.intern_department_id
    FROM tasks
    JOIN priorities ON tasks.priority_id = priorities.priority_id
    RIGHT JOIN task_assignments ta ON ta.task_id = tasks.task_id
    JOIN interns i ON ta.intern_id = i.intern_id
    JOIN departments d ON i.intern_department_id = d.department_id
    WHERE 1";

    $params = [];

    if ($intern_id !== 'all') {
        $sql .= " AND ta.intern_id = ?";
        $params[] = $intern_id;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $status_stmt = $pdo->prepare("SELECT assigned_task_status_id, assigned_task_status_name FROM assigned_task_statuses");
    $status_stmt->execute();
    $statuses = $status_stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "data" => $tasks,
        "statuses" => $statuses
    ]);
}
