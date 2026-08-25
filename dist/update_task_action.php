<?php
include 'connection.php';

if ($_POST['action'] === 'update') {
    $id = $_POST["id"];
    $name = trim($_POST["name"]);
    $priority = trim($_POST["priority_id"]);
    $description = trim($_POST["description"]);
    $notes = trim($_POST["notes"]);

    if ($name !== '') {
        $update_task = $pdo->prepare("UPDATE tasks SET task_name = ?, priority_id = ?, task_description = ?, task_last_updated_at = Now(), task_manager_notes = ? WHERE task_id = ?");
        $update_task->execute([$name, $priority, $description, $notes, $id]);
        echo 'updated';
    } else {
        echo 'failed';
    }
}
?>