<?php
$assigned_task_statuses_data = $pdo->prepare("SELECT * FROM assigned_task_statuses");
$assigned_task_statuses_data->execute();
$assigned_task_statuses = $assigned_task_statuses_data->fetchAll(PDO::FETCH_ASSOC);
?>