<?php
include 'connection.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role_id = trim($_POST['role_id'] ?? '');

    if (!empty($id)) {
        if ($name && $email && $phone) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE (user_phone = ? OR user_email = ?) AND user_id != ?");
            $stmt->execute([$phone, $email, $id]);
            if ($stmt->fetchColumn() > 0) {
                echo 'exists';
            } else {
                $insert = $pdo->prepare("UPDATE users SET user_name = ?, user_email = ?, user_phone = ?, role_id = ?, user_updated_at = Now() WHERE user_id = ?");
                $insert->execute([$name, $email, $phone, $role_id, $id]);
                echo 'updated';
            }

        } else {
            echo 'invalid';
        }

    } else {

        $password = $_POST["password"];
        $confirm_password = $_POST["confirm_password"];
        if ($name && $email && $phone && $password && $confirm_password) {
            if ($password !== $confirm_password) {
                echo "failed";
            } else {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE user_phone = ? OR user_email = ?");
                $stmt->execute([$phone, $email]);
                if ($stmt->fetchColumn() > 0) {
                    echo 'exists';
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $insert = $pdo->prepare("INSERT INTO users (user_name, user_email, user_phone, user_password, role_id, user_created_at) VALUES (?, ?, ?, ?, ?, Now())");
                    $insert->execute([$name, $email, $phone, $hashed_password, $role_id]);
                    echo 'inserted';
                }
            }
        } else {
            echo 'invalid';
        }
    }
}