<?php
include '../connection.php';
header('Content-Type: application/json');

$departments_stmt = $pdo->prepare("SELECT department_id AS id, department_name AS _name FROM departments");
$departments_stmt->execute();
$departments = $departments_stmt->fetchAll(PDO::FETCH_ASSOC);

$statuses_stmt = $pdo->prepare("SELECT task_status_id AS id, task_status_name AS _name FROM task_statuses");
$statuses_stmt->execute();
$statuses = $statuses_stmt->fetchAll(PDO::FETCH_ASSOC);

$priorities_stmt = $pdo->prepare("SELECT priority_id AS id, priority_name AS _name FROM priorities");
$priorities_stmt->execute();
$priorities = $priorities_stmt->fetchAll(PDO::FETCH_ASSOC);

$interns_stmt = $pdo->prepare("SELECT intern_id AS id, intern_name AS _name FROM interns WHERE intern_status_id = 
(SELECT intern_status_id FROM intern_statuses WHERE intern_status_name = ?)
AND intern_department_id = ?");
$interns_stmt->execute(["In Progress", 1]);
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
