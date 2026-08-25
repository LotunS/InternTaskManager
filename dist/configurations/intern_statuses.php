<?php
include '../connection.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'fetch':
        $stmt = $pdo->prepare("SELECT * FROM intern_statuses ORDER BY intern_status_name ASC");
        $stmt->execute();
        echo json_encode(['data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        break;

    case 'insert':
        $name = trim($_POST['intern_status_name']);
        if ($name === '') {
            echo json_encode(['success' => false, 'message' => 'Name is required']);
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO intern_statuses (intern_status_name) VALUES (?)");
        $stmt->execute([$name]);
        echo json_encode(['success' => true]);
        break;

    case 'update':
        $id = (int) $_POST['intern_status_id'];
        $name = trim($_POST['intern_status_name']);
        $stmt = $pdo->prepare("UPDATE intern_statuses SET intern_status_name=? WHERE intern_status_id=?");
        $stmt->execute([$name, $id]);
        echo json_encode(['success' => true]);
        break;

    case 'delete':
        $id = (int) $_POST['intern_status_id'];
        $stmt = $pdo->prepare("DELETE FROM intern_statuses WHERE intern_status_id=?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
