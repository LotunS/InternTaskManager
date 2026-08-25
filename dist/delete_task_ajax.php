<?php
include "connection.php";

if ($_POST['action'] === 'delete') {
  $id = $_POST['id'];

  if (!empty($id)) {

    $stmt = $pdo->prepare("DELETE FROM tasks WHERE task_id = ?");
    $success = $stmt->execute([$id]);

    echo $success ? 'deleted' : 'error';
  } else {
    echo 'invalid';
  }
}
?>