<?php
include 'connection.php';

if ($_POST['action'] === 'update') {
    $id = $_POST["id"];
    $assigned_interns = $_POST["assigned_interns"] ?? [];

    $pdo->prepare("DELETE FROM task_assignments WHERE task_id = ?")->execute([$id]);

    if (!empty($assigned_interns)) {
        $stmt = $pdo->prepare("INSERT INTO task_assignments (task_id, intern_id, assigned_task_updated_at) VALUES (?, ?, Now())");
        foreach ($assigned_interns as $intern_id) {
            $stmt->execute([$id, $intern_id]);
        }
        echo 'updated_assigned';
    } else {
        echo 'updated';
    }
}
?>