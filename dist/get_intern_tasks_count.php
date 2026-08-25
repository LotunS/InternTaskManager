<?php
header('Content-Type: application/json');

require_once 'connection.php';

$intern_name = isset($_GET['intern']) ? $_GET['intern']: '';
$status_id = isset($_GET['status']) ? $_GET['status'] : 'all';

$sql = "SELECT COUNT(*) AS task_count 
        FROM task_assignments ta
        JOIN assigned_task_statuses s ON s.assigned_task_status_id = ta.assigned_task_status_id
        JOIN interns i ON i.intern_id = ta.intern_id
        WHERE 1";

$params = [];

if ($intern_name !== '') {
    $sql .= " AND i.intern_name = ?";
    $params[] = $intern_name;
}

if ($status_id !== 'all') {
    $sql .= " AND ta.assigned_task_status_id = ?";
    $params[] = $status_id;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$result = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($result);
?>
