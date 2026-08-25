<?php
include '../connection.php';
header('Content-Type: application/json');

function parse_date_dt($date)
{
    if ($date === null || $date === '') return null;
    $formats = ['Y-m-d', 'Y-m-d H:i:s'];
    foreach ($formats as $fmt) {
        $dt = DateTime::createFromFormat($fmt, $date);
        $errs = DateTime::getLastErrors();
        if ($dt !== false && $errs['warning_count'] === 0 && $errs['error_count'] === 0) {
            return $dt;
        }
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$id                 = (int)($_POST["id"] ?? 0);
$name               = trim($_POST["name"] ?? '');
$department_id      = (int)($_POST["department_id"] ?? 0);
$priority_id        = (int)($_POST["priority_id"] ?? 0);
$status_id          = (int)($_POST["status_id"] ?? 0);
$start_date_raw     = $_POST["start_date"] ?? null;
$end_date_raw       = $_POST["end_date"] ?? null;
$estimated_raw      = $_POST["estimated_end_date"] ?? null;
$description        = trim($_POST["description"] ?? '');
$notes              = trim($_POST["notes"] ?? '');
$intern_ids         = $_POST["intern_ids"] ?? [];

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


$start_dt = parse_date_dt($start_date_raw);
$end_dt = parse_date_dt($end_date_raw);
$estimated_dt = parse_date_dt($estimated_raw);

$bad_dates = [];
if ($start_dt === false) $bad_dates['start_date'] = 'Invalid date format';
if ($end_dt === false) $bad_dates['end_date'] = 'Invalid date format';
if ($estimated_dt === false) $bad_dates['estimated_end_date'] = 'Invalid date format';
if (!empty($bad_dates)) {
    echo json_encode(['success' => false, 'message' => 'Bad date(s)', 'data' => $bad_dates]);
    exit;
}

if ($start_dt !== null && $end_dt !== null && $end_dt < $start_dt) {
    echo json_encode(['success' => false, 'message' => 'End Date must be later than Start Date', 'data' => [
        'start_date' => $start_date_raw,
        'end_date' => $end_date_raw
    ]]);
    exit;
}
if ($start_dt !== null && $estimated_dt !== null && $estimated_dt < $start_dt) {
    echo json_encode(['success' => false, 'message' => 'Estimated End Date must be later than Start Date', 'data' => [
        'start_date' => $start_date_raw,
        'estimated_end_date' => $estimated_raw
    ]]);
    exit;
}

$start_db     = $start_dt ? $start_dt->format('Y-m-d') : null;
$end_db       = $end_dt ? $end_dt->format('Y-m-d') : null;
$estimated_db = $estimated_dt ? $estimated_dt->format('Y-m-d') : null;


$pending_status_stmt = $pdo->prepare("SELECT task_status_id 
    FROM task_statuses 
    WHERE task_status_name = ?");
$pending_status_stmt->execute(["Pending"]);
$pending_status_id = (int) $pending_status_stmt->fetchColumn();

$assigned_status_stmt = $pdo->prepare("SELECT task_status_id 
    FROM task_statuses 
    WHERE task_status_name = ?");
$assigned_status_stmt->execute(["Assigned"]);
$assigned_status_id = (int) $assigned_status_stmt->fetchColumn();

if (empty($intern_ids)) {
    // No interns → if status was Assigned, force it back to Pending
    if ($status_id === $assigned_status_id) {
        $status_id = $pending_status_id;
    }
} else {
    // Interns selected → if Pending, force to Assigned
    if ($status_id === $pending_status_id) {
        $status_id = $assigned_status_id;
    }
}

try {
    $pdo->beginTransaction();

    if ($id === 0) {
        // Insert task
        $stmt = $pdo->prepare("INSERT INTO tasks (
            task_name, priority_id, task_description, task_start_date, task_end_date,
            task_estimated_end_date, task_manager_notes, task_status_id, task_department_id,
            task_created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, Now())
            ");
        $stmt->execute([
            $name,
            $priority_id,
            $description,
            $start_db,
            $end_db,
            $estimated_db,
            $notes,
            $status_id,
            $department_id
        ]);
        $task_id = $pdo->lastInsertId();
        $message = "Task added succesfully";
    } else {
        // Update task
        $stmt = $pdo->prepare("UPDATE tasks 
            SET task_name = ?, priority_id = ?, task_description = ?, task_start_date = ?, 
            task_end_date = ?, task_estimated_end_date = ?, task_manager_notes = ?, task_status_id = ?,
            task_department_id = ?, task_updated_at = Now() 
            WHERE task_id = ?
            ");
        $stmt->execute([
            $name,
            $priority_id,
            $description,
            $start_db,
            $end_db,
            $estimated_db,
            $notes,
            $status_id,
            $department_id,
            $id
        ]);
        $message = "Task updated succesfully";
        $task_id = $id;
    }

    if (!empty($intern_ids)) {

        $assigned_status_id_stmt = $pdo->prepare("SELECT assigned_task_status_id 
            FROM assigned_task_statuses
            WHERE assigned_task_status_name = ? 
            ");
        $assigned_status_id_stmt->execute(["Assigned"]);
        $assigned_status_id = $assigned_status_id_stmt->fetchColumn();

        // Prepare values string (?, ?) for each intern
        $placeholders = [];
        $values = [];
        foreach ($intern_ids as $intern_id) {
            $placeholders[] = "(?, ?, ?, ?, ?, ?, Now())";
            $values[] = $intern_id;
            $values[] = $task_id;
            $values[] = $assigned_status_id;
            $values[] = $estimated_db;
            $values[] = $start_db;
            $values[] = $end_db;
        }

        $delete_stmt = $pdo->prepare("DELETE FROM task_assignments WHERE task_id = ?");
        $delete_stmt->execute([$task_id]);

        $sql = "INSERT INTO task_assignments (intern_id, task_id, assigned_task_status_id, task_estimated_end_date,
            task_start_date, task_end_date, assigned_task_created_at)
            VALUES " . implode(", ", $placeholders);
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);

        $message .= " and assigned to Intern(s)";
    }


    $pdo->commit();
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data'    => [
            'task_id' => $task_id,
            'task_name' => $name,
            'priority_id' => $priority_id,
            'task_description' => $description,
            'task_start_date' => $start_db,
            'task_end_date' => $end_db,
            'task_estimated_end_date' => $estimated_db,
            'task_manager_notes' => $notes,
            'status_id' => $status_id,
            'department_id' => $department_id
        ]
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Task insert error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while saving task']);
}
