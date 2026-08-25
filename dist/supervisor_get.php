<?php
include 'connection.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $stmt = $pdo->prepare("SELECT 
    user_id, user_name, user_email, user_phone, role_id
    FROM users 
    WHERE user_id = ?");
    $stmt->execute([$_POST['id']]);
    $supervisor = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($supervisor) {
        echo json_encode($supervisor);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Supervisor not found']);
    }
}
?>
