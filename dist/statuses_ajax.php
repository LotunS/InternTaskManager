<?php
require 'connection.php';

$tableMap = [
    'intern' => 'intern_statuses',
    'task' => 'task_statuses',
    'assigned' => 'assigned_task_statuses'
];

$type = $_POST['type'] ?? '';
$name = $_POST['name'] ?? '';   
$id = $_POST['id'] ?? '';

if(!isset($tableMap[$type])) {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid type']);
    exit;
}

$table = $tableMap[$type];

// Add
if(isset($_POST['action']) && $_POST['action'] === 'add' && $name) {
    $stmt = $pdo->prepare("INSERT INTO $table (name) VALUES (:name)");
    $stmt->execute(['name' => $name]);
    echo json_encode(['status' => 'success', 'id' => $pdo->lastInsertId()]);
    exit;
}

// Update
if(isset($_POST['action']) && $_POST['action'] === 'update' && $id && $name) {
    $stmt = $pdo->prepare("UPDATE $table SET name = :name WHERE id = :id");
    $stmt->execute(['name' => $name, 'id' => $id]);
    echo json_encode(['status' => 'success']);
    exit;
}

// Delete
if(isset($_POST['action']) && $_POST['action'] === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM $table WHERE id = :id");
    $stmt->execute(['id' => $id]);
    echo json_encode(['status' => 'success']);
    exit;
}

// Fetch all
$stmt = $pdo->query("SELECT * FROM $table ORDER BY id ASC");
$items = $stmt->fetchAll();
echo json_encode(['status' => 'success', 'items' => $items]);
