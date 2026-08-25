<?php
session_start();
require 'connection.php';

if($_POST['action'] === 'check'){
$email = $_POST['email'];
$password = $_POST['password'];
$remember_me = $_POST['remember_me'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['user_password'])) {
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_name'] = $user['user_name'];
    $_SESSION['member_since'] = $user['user_created_at'];
    echo 'valid';
}else {
  echo 'invalid';
}

} else {
  echo 'error';
}