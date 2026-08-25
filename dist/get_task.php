<?php
include 'connection.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['intern_id'])) {
    $stmt = $pdo->prepare("SELECT t.*, ta.* 
    FROM tasks t 
    JOIN task_assignments ta ON ta.task_id = t.task_id 
    WHERE t.task_id = ? AND ta.intern_id = ? ");
    $stmt->execute([$_POST['id'], $_POST['intern_id']]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($task) {
        echo json_encode($task);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Field not found']);
    }
}
?>
