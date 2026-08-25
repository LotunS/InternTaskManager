<?php
include "connection.php";

if ($_POST['action'] === 'delete') {
  $id = $_POST['id'];

  if (!empty($id)) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $success = $stmt->execute([$id]);

    echo $success ? 'deleted' : 'error';
  } else {
    echo 'invalid';
  }
}
?>