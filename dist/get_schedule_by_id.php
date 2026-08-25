<?php
function get_schedule(PDO $pdo, $id):array {
$intern_schedule_data = $pdo->prepare("
SELECT * 
FROM schedules
WHERE intern_id = ?
");
$intern_schedule_data->execute([$id]);
return $intern_schedule_data->fetchAll(PDO::FETCH_ASSOC);
}
?>