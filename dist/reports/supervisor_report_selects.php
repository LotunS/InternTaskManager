<?php
include '../connection.php';
header('Content-Type: application/json');

$supervisors_stmt = $pdo->prepare("SELECT user_id AS id, user_name AS _name FROM users");
$supervisors_stmt->execute();
$supervisors = $supervisors_stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => [
        'supervisors' => $supervisors
    ]
]);
