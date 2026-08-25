<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['intern_id'], $_POST['status_id'], $_POST['task_id'])) {
    $stmt = $pdo->prepare("UPDATE task_assignments SET assigned_task_status_id = ?, assigned_task_updated_at = Now() WHERE intern_id = ? AND task_id = ?");
    $success = $stmt->execute([$_POST['status_id'], $_POST['intern_id'], $_POST['task_id']]);

    echo $success ? "success" : "fail";
}
