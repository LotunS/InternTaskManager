<?php
include '../connection.php';
header('Content-Type: application/json');

$departments_stmt = $pdo->prepare("SELECT department_id AS id, department_name AS _name FROM departments");
$departments_stmt->execute();
$departments = $departments_stmt->fetchAll(PDO::FETCH_ASSOC);

$statuses_stmt = $pdo->prepare("SELECT intern_status_id AS id, intern_status_name AS _name FROM intern_statuses");
$statuses_stmt->execute();
$statuses = $statuses_stmt->fetchAll(PDO::FETCH_ASSOC);

$supervisors_stmt = $pdo->prepare("SELECT user_id AS id, user_name AS _name FROM users");
$supervisors_stmt->execute();
$supervisors = $supervisors_stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => [
        'departments' => $departments,
        'statuses'    => $statuses,
        'supervisors' => $supervisors,
    ]
]);
