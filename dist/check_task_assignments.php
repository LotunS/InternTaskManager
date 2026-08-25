<?php
include "connection.php";
$id = $_GET['id'] ?? null;

if ($id) {
    $check = $pdo->prepare(" SELECT COUNT(*) FROM task_assignments WHERE task_id = ?");
    $check->execute([$id]);
    $count = $check->fetchColumn();    
    echo ($count > 0) ? "failed" : "success";

}
?>