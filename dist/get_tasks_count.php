<?php
header('Content-Type: application/json');

require_once 'connection.php';

$department_name = isset($_POST['department']) ? $_POST['department'] : '';
$status_id = isset($_POST['status']) ? $_POST['status'] : 'all';

$sql = "SELECT COUNT(*) AS task_count
        FROM task_assignments t
        JOIN interns i ON t.intern_id = i.intern_id
        JOIN tasks tsks ON tsks.task_id = t.task_id
        JOIN intern_statuses si ON si.intern_status_id = i.intern_status_id
        JOIN departments d ON tsks.task_department_id = d.department_id
        JOIN task_statuses tsts ON tsts.task_status_id = tsks.task_status_id
        WHERE si.intern_status_name = ?";

$params = ["In Progress"];

if ($department_name !== '') {
    $sql .= " AND d.department_name = ?";
    $params[] = $department_name;
}

if ($status_id !== 'all') {
    $sql .= " AND t.assigned_task_status_id = ?";
    $params[] = $status_id;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($result);
