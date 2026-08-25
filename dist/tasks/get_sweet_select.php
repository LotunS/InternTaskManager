<?php 
include '../connection.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $stmt = $pdo->prepare("SELECT assigned_task_status_id AS id, assigned_task_status_name AS name
    FROM assigned_task_statuses");
    $stmt->execute();
    $statuses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'statuses' => $statuses
    ]);
}