<?php
include '../connection.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'fetch':
        $stmt = $pdo->prepare("SELECT * FROM assigned_task_statuses ORDER BY assigned_task_status_name ASC");
        $stmt->execute();
        echo json_encode(['data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        break;

    case 'insert':
        $name = trim($_POST['assigned_task_status_name']);
        if ($name === '') {
            echo json_encode(['success' => false, 'message' => 'Name is required']);
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO assigned_task_statuses (assigned_task_status_name) VALUES (?)");
        $stmt->execute([$name]);
        echo json_encode(['success' => true]);
        break;

    case 'update':
        $id = (int) $_POST['assigned_task_status_id'];
        $name = trim($_POST['assigned_task_status_name']);
        $stmt = $pdo->prepare("UPDATE assigned_task_statuses SET assigned_task_status_name=? WHERE assigned_task_status_id=?");
        $stmt->execute([$name, $id]);
        echo json_encode(['success' => true]);
        break;

    case 'delete':
        $id = (int) $_POST['assigned_task_status_id'];
        $stmt = $pdo->prepare("DELETE FROM assigned_task_statuses WHERE assigned_task_status_id=?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
