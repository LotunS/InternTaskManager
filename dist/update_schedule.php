<?php
include 'connection.php';

$intern_id = $_POST['intern_id'];
$days = $_POST['schedule_day'];
$starts = $_POST['schedule_start_time'];
$ends = $_POST['schedule_end_time'];

$update_schedule_query = $pdo->prepare("
    UPDATE schedules 
    SET schedule_start_time = ?, schedule_end_time = ?
    WHERE schedule_day_of_week = ? AND intern_id = ?
");

for ($i = 0; $i < count($days); $i++) {
    $update_schedule_query->execute([
        $starts[$i],
        $ends[$i],
        $days[$i],
        $intern_id
    ]);
}
echo '<script>window.location.href="interns.php"</script>';
exit;
