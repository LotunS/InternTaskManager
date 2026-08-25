<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $priority = $_POST['priority'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $intern_id = $_POST['intern_id'] ?? '';
    $status_id = $_POST['status'] ?? '';
    $assigned_status_id = $_POST['assigned_status'] ?? '';
    $department_id = $_POST['department'] ?? '';
    $start_date = trim($_POST['start_date']) ?? '';
    $end_date = trim($_POST['end_date']) ?? '';
    $estimated_end_date = trim($_POST['estimated_end_date']) ?? '';

    $status_name = $pdo->prepare("SELECT task_status_name FROM task_statuses WHERE task_status_id = ?");
    $status_name->execute([$status_id]);
    $assigned_sql = $pdo->prepare("SELECT task_status_id FROM task_statuses WHERE task_status_name = ?");
    $assigned_sql->execute(['Assigned']);
    $assigned_id = $assigned_sql->fetch(PDO::FETCH_ASSOC);
    $row = $status_name->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['task_status_name'] === "Pending") {
        $status_id = $assigned_id['task_status_id'];
    }

    if (!empty($id)) {
        if (!empty($name)) {
            // Begin transaction
            $pdo->beginTransaction();

            try {
                $update = $pdo->prepare("UPDATE tasks SET task_name = ?, priority_id = ?, task_description = ?, task_updated_at = Now(), task_manager_notes = ?, task_department_id = ?, task_status_id = ? WHERE task_id = ?");
                $update->execute([$name, $priority, $description, $notes, $department_id, $status_id, $id]);

                $update2 = $pdo->prepare("UPDATE task_assignments SET assigned_task_status_id = ?, task_estimated_end_date = ?, task_start_date = ?, task_end_date = ?, assigned_task_updated_at = Now() WHERE task_id = ? AND intern_id = ? ");
                $update2->execute([$assigned_status_id, $estimated_end_date, $start_date, $end_date, $id, $intern_id]);

                $pdo->commit();
                echo 'updated';
            } catch (Exception $e) {
                $pdo->rollBack();
                error_log("Error updating task: " . $e->getMessage());
                echo 'error';
            }
        } else {
            echo 'invalid';
        }
    } else {
        if (!empty($name)) {
            $insert = $pdo->prepare("INSERT INTO tasks (`task_name`, `priority_id`, `task_description`, `task_manager_notes`, task_department_id, task_status_id, task_created_at) VALUES (?, ?, ?, ?, ?, ?, ?, Now())");
            $insert->execute([$name, $priority, $description, $notes, $department_id, $status_id]);
            $task_id = $pdo->lastInsertId();

            $insert2 = $pdo->prepare("INSERT INTO task_assignments (task_id, intern_id, assigned_task_status_id, task_estimated_end_date, task_start_date, task_end_date, assigned_task_created_at) VALUES (?, ?, ?, ?, ?, ?, Now())");
            $insert2->execute([$task_id, $intern_id, $assigned_status_id, $estimated_end_date, $start_date, $end_date]);
            echo 'inserted';
        } else {
            echo 'invalid';
        }
    }
}
