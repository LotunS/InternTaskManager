<?php
include '../connection.php';
header('Content-Type: application/json');

$departments_stmt = $pdo->prepare("SELECT department_id AS id, department_name AS _name FROM departments");
$departments_stmt->execute();
$departments = $departments_stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => [
        'departments' => $departments
    ]
]);
