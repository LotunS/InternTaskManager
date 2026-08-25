<?php
require '../connection.php';
header('Content-Type: application/json');

$stmt = $pdo->prepare("SELECT  interns.intern_id, interns.intern_name, interns.intern_email, 
    interns.intern_phone, interns.intern_start_date, interns.intern_end_date, 
    departments.department_name AS department_name, interns.intern_target,
    interns.intern_status_id AS intern_status_id, users.user_name AS user_name
    FROM interns
    JOIN users ON users.user_id = interns.intern_supervisor_id
    JOIN departments ON departments.department_id = interns.intern_department_id
");
$stmt->execute();
$interns = $stmt->fetchAll(PDO::FETCH_ASSOC);

$status_stmt = $pdo->prepare("SELECT intern_status_id, intern_status_name FROM intern_statuses");
$status_stmt->execute();
$statuses = $status_stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "data" => $interns,
    "statuses" => $statuses
]);

