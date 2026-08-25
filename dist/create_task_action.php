<?php
include 'connection.php';

if ($_POST['action'] === 'insert') {
    $name = trim($_POST["name"]);
    $priority = trim($_POST["priority_id"]);
    $description = trim($_POST["description"]);
    $interns = $_POST["intern_ids"] ?? [];
    $notes = trim($_POST["notes"]);
    $status = trim($_POST["status_id"]);
    $department = trim($_POST["department_id"]);
    
    if ($interns != []) {
    $status_name = $pdo->prepare("SELECT task_status_name FROM task_statuses WHERE task_status_id = ?");
    $status_name->execute([$status]);
    $assigned_sql = $pdo->prepare("SELECT task_status_id FROM task_statuses WHERE task_status_name = ?");
    $assigned_sql->execute(['Assigned']);
    $assigned_id = $assigned_sql->fetch(PDO::FETCH_ASSOC);
    $row = $status_name->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['task_status_name'] === "Pending") {
        $status = $assigned_id['task_status_id'];
    }
    }

    if ($name !== '') {
        $insert_task = $pdo->prepare("INSERT INTO tasks (task_name, priority_id, task_description, task_manager_notes, task_status_id, task_department_id, task_created_at) VALUES (?, ?, ?, ?, ?, ?, Now())");
        $insert_task->execute([$name, $priority, $description, $notes, $status, $department]);
        $task_id = $pdo->lastInsertId();
        if ($interns != []) {
            foreach ($interns as $intern) {
                $insert_task_assigment = $pdo->prepare("INSERT INTO task_assignments (`task_id`, `intern_id`, assigned_task_created_at, assigned_task_status_id) VALUES (?, ?, Now(),(SELECT assigned_task_status_id FROM assigned_task_statuses WHERE assigned_task_status_name = ?))");
                $insert_task_assigment->execute([$task_id, $intern, 'Assigned']);
            }
            echo 'inserted-assigned';
        }else{
        echo 'inserted';
        }
    } else {
        echo 'invalid';
    }
}
?>