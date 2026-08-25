<?php
include '../connection.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'fetch':
        $stmt = $pdo->prepare("SELECT * FROM info ORDER BY info_name ASC");
        $stmt->execute();
        echo json_encode(['data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        break;

    case 'insert':
        $name = trim($_POST['info_name']);
        $content = trim($_POST['info_content']);
        if ($name === '' || $content === '') {
            echo json_encode(['success' => false, 'message' => 'Name and Content are required']);
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO info (info_name) VALUES (?, ?)");
        $stmt->execute([$name, $content]);
        echo json_encode(['success' => true]);
        break;

    case 'update':
        $id = (int) $_POST['info_id'];
        $name = trim($_POST['info_name']);
        $content = trim($_POST['info_content']);
        if ($name === '' || $content === '') {
            echo json_encode(['success' => false, 'message' => 'Name and Content are required']);
            exit;
        }
        $stmt = $pdo->prepare("UPDATE info SET info_name=?, info_content=? WHERE info_id=?");
        $stmt->execute([$name, $content, $id]);
        echo json_encode(['success' => true]);
        break;

    case 'delete':
        $id = (int) $_POST['info_id'];
        $stmt = $pdo->prepare("DELETE FROM info WHERE info_id=?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
