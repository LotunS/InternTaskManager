<?php
include "connection.php";

if ($_POST['action'] === 'delete') {
  $id = $_POST['id'];

  if (!empty($id)) {
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE task_id = ?");
    $success = $stmt->execute([$id]);
    $stmt2 = $pdo->prepare("DELETE FROM task_assignments WHERE task_id = ?");
    $success2 = $stmt2->execute([$id]);
    
    echo $success & $success2 ? 'deleted' : 'error';
  } else {
    echo 'invalid';
  }
}
?>