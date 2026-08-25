<?php
include '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $department_id = $_POST['department_id'];
    $intern_filter = $_POST['internFilter'] ?? "all";

    $departments_stmt = $pdo->prepare("SELECT department_id AS id, department_name AS _name FROM departments");
    $departments_stmt->execute();
    $departments = $departments_stmt->fetchAll(PDO::FETCH_ASSOC);

    $statuses_stmt = $pdo->prepare("SELECT assigned_task_status_id AS id, assigned_task_status_name AS _name FROM assigned_task_statuses");
    $statuses_stmt->execute();
    $statuses = $statuses_stmt->fetchAll(PDO::FETCH_ASSOC);

    $priorities_stmt = $pdo->prepare("SELECT priority_id AS id, priority_name AS _name FROM priorities");
    $priorities_stmt->execute();
    $priorities = $priorities_stmt->fetchAll(PDO::FETCH_ASSOC);

   $sql = " SELECT i.intern_id AS id, i.intern_name AS _name
            FROM interns i
            JOIN intern_statuses si ON si.intern_status_id = i.intern_status_id
            JOIN departments d ON i.intern_department_id = d.department_id
            WHERE i.intern_department_id = ?";

    $params = [$department_id];
    
    if($intern_filter === 'in_progress') {
        $sql .= " AND si.intern_status_name = ?";
        $params[] = "In Progress";
    }

    $interns_stmt = $pdo->prepare($sql);                                
    $interns_stmt->execute($params);
    $interns = $interns_stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => [
            'departments' => $departments,
            'statuses'    => $statuses,
            'priorities'  => $priorities,
            'interns'     => $interns
        ]
    ]);
}
