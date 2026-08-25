<?php
$tasks_statuses_data = $pdo->prepare("SELECT * FROM task_statuses");
$tasks_statuses_data->execute();
$tasks_statuses = $tasks_statuses_data->fetchAll(PDO::FETCH_ASSOC);
?>