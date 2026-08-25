<?php
require_once '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intern_ids = $_POST['intern_ids'] ?? [];
    $selected_tasks = $_POST['selected_tasks'] ?? [];

    // Validate inputs
    $errors = [];
    if (empty($intern_ids) || !is_array($intern_ids)) {
        $errors['intern_ids'] = 'Valid intern ID is required';
    }
    if (empty($selected_tasks) || !is_array($selected_tasks)) {
        $errors['selected_tasks'] = 'At least one task must be selected';
    } else {
        // Ensure all are integers
        foreach ($selected_tasks as $t) {
            if (!ctype_digit((string)$t)) {
                $errors['selected_tasks'] = 'Task IDs must be integers';
                break;
            }
        }

        foreach ($intern_ids as $i) {
            if (!ctype_digit((string)$i)) {
                $errors['intern_ids'] = 'Intern IDs must be integers';
                break;
            }
        }
    }

    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid input',
            'errors' => $errors
        ]);
        exit;
    }

    try {
        // Begin transaction
        $pdo->beginTransaction();

        $assigned_status_id_stmt = $pdo->prepare("SELECT assigned_task_status_id FROM assigned_task_statuses WHERE assigned_task_status_name = ?");
        $assigned_status_id_stmt->execute(['Assigned']);
        $assigned_status_id = $assigned_status_id_stmt->fetchColumn();
        if (!$assigned_status_id) {
            throw new Exception('Assigned status not found in DB');
        }


        $placeholders = rtrim(str_repeat('?,', count($selected_tasks)), ',');
        $tasks_stmt = $pdo->prepare("SELECT task_id, task_estimated_end_date, task_start_date, task_end_date
        FROM tasks
        WHERE task_id IN ($placeholders)");
        $tasks_stmt->execute($selected_tasks);
        $tasks = $tasks_stmt->fetchAll(PDO::FETCH_ASSOC);

        $update_stmt = $pdo->prepare("UPDATE tasks
        SET task_status_id = (SELECT task_status_id FROM task_statuses WHERE task_status_name = ?),
        task_updated_at = NOW()
        WHERE task_id IN ($placeholders)");
        $update_stmt->execute(array_merge(['Assigned'], $selected_tasks));

        $placeholders_raw = [];
        $values_raw = [];
        foreach ($intern_ids as $intern_id) {
            foreach ($tasks as $task) {
                $placeholders_raw[] = "(?, ?)";
                $values_raw[] = $intern_id;
                $values_raw[] = $task['task_id'];
            }
        }

        $sql_raw = "SELECT task_id, intern_id FROM task_assignments WHERE (intern_id, task_id) 
                IN (" . implode(", ", $placeholders_raw) . ")";

        $stmt_raw = $pdo->prepare($sql_raw);
        $stmt_raw->execute($values_raw);
        $exists = $stmt_raw->fetchAll(PDO::FETCH_ASSOC);

        $exists_map = [];
        foreach ($exists as $row) {
            $exists_map[$row['intern_id'] . ':' . $row['task_id']] = true;
        }

        $placeholders = [];
        $values = [];


        $now = new DateTime();
        $oneWeekLater = $now->modify('+1 week')->format('Y-m-d'); // or 'Y-m-d H:i:s'

        foreach ($intern_ids as $intern_id) {
            foreach ($tasks as $task) {
                $key = $intern_id . ':' . $task['task_id'];
                if (!isset($exists_map[$key])) {
                    $placeholders[] = "(?, ?, ?, ?, NOW(), ?, NOW())";
                    $values[] = $task['task_id'];
                    $values[] = $intern_id;
                    $values[] = $assigned_status_id;
                    $values[] = $oneWeekLater;
                    $values[] = $oneWeekLater;
                }
            }
        }

        if (!empty($placeholders)) {
            $sql = "INSERT INTO task_assignments (task_id, intern_id, assigned_task_status_id, task_estimated_end_date,
        task_start_date, task_end_date, assigned_task_created_at)
            VALUES " . implode(", ", $placeholders);
            $stmt = $pdo->prepare($sql);
            $stmt->execute($values);
        }

        // Commit transaction
        $pdo->commit();
        echo json_encode([
            'success' => true,
            'message' => 'Task successfully assigned',
            'data'    => [
                'intern_ids' => $intern_ids,
                'assigned_tasks' => $selected_tasks
            ]
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Assignments insert error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while saving assignments']);
    }
}
