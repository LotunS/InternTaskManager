<?php
$intern_statuses_data = $pdo->prepare("SELECT * FROM intern_statuses");
$intern_statuses_data->execute();
$intern_statuses = $intern_statuses_data->fetchAll(PDO::FETCH_ASSOC);
?>