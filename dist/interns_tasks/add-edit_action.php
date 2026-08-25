<?php
include '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id                 = (int)($_POST["id"] ?? 0);
    $name               = trim($_POST["name"] ?? '');
    $department_id      = (int)($_POST["department_id"] ?? 0);
    $priority_id        = (int)($_POST["priority_id"] ?? 0);
    $status_id          = (int)($_POST["status_id"] ?? 0);
    $start_date         = $_POST["start_date"] ?? null;
    $end_date           = $_POST["end_date"] ?? null;
    $estimated_end_date = $_POST["estimated_end_date"] ?? null;
    $description        = trim($_POST["description"] ?? '');
    $notes              = trim($_POST["notes"] ?? '');
    $intern_id          = (int)($_POST["intern_id"]);

    if (!$name || !$department_id || !$priority_id || !$status_id) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid input',
            'data' => [
                'name' => !$name ? 'Name is required' : null,
                'department_id' => !$department_id ? 'Department must be selected' : null,
                'priority_id' => !$priority_id ? 'Priority must be selected' : null,
                'status_id' => !$status_id ? 'Status must be selected' : null
            ]
        ]);
        exit;
    }

    $start_date_check = new DateTime($start_date);
    $end_date_check = new DateTime($end_date);
    $estimated_end_date_check = new DateTime($estimated_end_date);
    if ($end_date_check < $start_date_check || $estimated_end_date_check < $start_date_check) {
        echo json_encode([
            'success' => false,
            'message' => 'End Date and Estimated End Date must be later than Start Date',
            'data' => [
                'start_date' => $start_date,
                'end_date' => $end_date,
                'estimated_end_date' => $estimated_end_date
            ]
        ]);
        exit;
    }

    try {
        $pdo->beginTransaction();

        if ($id === 0) {
            // Insert task and assign it to intern
            $stmt = $pdo->prepare("INSERT INTO tasks (
            task_name, priority_id, task_description, task_start_date, task_end_date,
            task_estimated_end_date, task_manager_notes, task_status_id, task_department_id,
            task_created_at) VALUES (?, ?, ?, ?, ?, ?, ?, (SELECT task_status_id FROM task_statuses WHERE task_status_name = ?), ?, Now())
            ");
            $stmt->execute([
                $name,
                $priority_id,
                $description,
                $start_date,
                $end_date,
                $estimated_end_date,
                $notes,
                "Assigned",
                $department_id
            ]);
            $task_id = $pdo->lastInsertId();
            $assign_stmt = $pdo->prepare("INSERT INTO task_assignments (intern_id, task_id, assigned_task_status_id, task_estimated_end_date,
            task_start_date, task_end_date, assigned_task_created_at) VALUES (?, ?, ?, ?, ?, ?, Now())");
            $assign_stmt->execute([$intern_id, $task_id, $status_id, $estimated_end_date, $start_date, $end_date]);
            $message = "Task added succesfully and assigned to intern.";
        } else {
            // Update task
            $stmt = $pdo->prepare("UPDATE tasks 
            SET task_name = ?, priority_id = ?, task_description = ?, 
            task_manager_notes = ?, task_updated_at = Now() 
            WHERE task_id = ?
            ");
            $stmt->execute([
                $name,
                $priority_id,
                $description,
                $notes,
                $id
            ]);

            $assign_stmt = $pdo->prepare("UPDATE task_assignments
            SET assigned_task_status_id = ?, task_estimated_end_date = ?, task_start_date = ?, task_end_date = ?,
            assigned_task_updated_at = Now()
            WHERE task_id = ? AND intern_id = ?");
            $assign_stmt->execute([$status_id, $estimated_end_date, $start_date, $end_date, $id, $intern_id]);
            $task_id = $id;
            $message = "Task updated succesfully";
        }

        $intern_name_stmt = $pdo->prepare("SELECT intern_name FROM interns WHERE intern_id = ?");
        $intern_name_stmt->execute([$intern_id]);
        $intern_name = $intern_name_stmt->fetchColumn();

        $pdo->commit();
        echo json_encode([
            'success' => true,
            'message' => $message,
            'data'    => [
                'task_id' => $task_id,
                'intern_id' => $intern_id,
                'intern_name' => $intern_name,
                'task_name' => $name,
                'priority_id' => $priority_id,
                'task_description' => $description,
                'task_start_date' => $start_date,
                'task_end_date' => $end_date,
                'task_estimated_end_date' => $estimated_end_date,
                'task_manager_notes' => $notes,
                'status_id' => $status_id,
                'intern_department_id' => $department_id
            ]
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Task insert error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while saving task']);
    }
}
