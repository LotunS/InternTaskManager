<?php
include '../connection.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'fetch':
        $stmt = $pdo->prepare("SELECT * FROM departments ORDER BY department_name ASC");
        $stmt->execute();
        echo json_encode(['data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        break;

    case 'insert':
        $name = trim($_POST['department_name']);
        if ($name === '') {
            echo json_encode(['success' => false, 'message' => 'Name is required']);
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO departments (department_name) VALUES (?)");
        $stmt->execute([$name]);
        echo json_encode(['success' => true]);
        break;

    case 'update':
        $id = (int) $_POST['department_id'];
        $name = trim($_POST['department_name']);
        $stmt = $pdo->prepare("UPDATE departments SET department_name=? WHERE department_id=?");
        $stmt->execute([$name, $id]);
        echo json_encode(['success' => true]);
        break;

    case 'delete':
        $id = (int) $_POST['department_id'];
        $stmt = $pdo->prepare("DELETE FROM departments WHERE department_id=?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
