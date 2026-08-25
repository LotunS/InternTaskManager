<?php
include '../connection.php';
header('Content-Type: application/json');

$intern_statuses_stmt = $pdo->prepare("SELECT intern_status_id AS id, intern_status_name AS _name FROM intern_statuses");
$intern_statuses_stmt->execute();
$intern_statuses = $intern_statuses_stmt->fetchAll(PDO::FETCH_ASSOC);

$assigned_task_statuses_stmt = $pdo->prepare("SELECT assigned_task_status_id AS id, assigned_task_status_name AS _name FROM assigned_task_statuses");
$assigned_task_statuses_stmt->execute();
$assigned_task_statuses = $assigned_task_statuses_stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => [
        'intern_statuses' => $intern_statuses,
        'assigned_task_statuses'   => $assigned_task_statuses
    ]
]);
