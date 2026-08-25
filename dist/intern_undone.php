<?php
include "connection.php";
$id = $_POST['id'] ?? null;

if ($id) {
    $update = $pdo->prepare("UPDATE interns 
    SET intern_status_id = (SELECT intern_status_id FROM intern_statuses WHERE intern_status_name = ?)
    WHERE intern_id = ?");
    $check = $update->execute(["In Progress", $id]);  
    echo ($check && $update->rowCount() >0) ? "undone" : "failed";
} else {
    echo "invalid";
}
?>