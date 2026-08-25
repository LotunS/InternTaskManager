<?php
include 'connection.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($password == '' || $confirm_password == '') {
        echo 'invalid';
        exit;
    }
    if ($password != $confirm_password) {
        echo 'mismatch';
        exit;
    }
    $stmt = $pdo->prepare("UPDATE users SET user_password = ?, user_updated_at = Now() WHERE user_id = ? ");
    $stmt->execute([$password, $id]);
    echo 'updated';
}