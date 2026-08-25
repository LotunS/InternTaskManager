<?php
include 'connection.php';
header('Content-Type: application/json');

$roles_stmt = $pdo->prepare("SELECT role_id AS id, role_name AS _name FROM roles");
$roles_stmt->execute();
$roles = $roles_stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => [
        'roles'  => $roles
    ]
]);
