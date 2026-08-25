<?php
include 'connection.php';

if ($_POST) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $department = $_POST["department_id"];
    $supervisor = $_POST["supervisor_id"];
    $target = $_POST["target"];
    $status_id = $_POST["status"];

    $interns_data = $pdo->prepare("SELECT COUNT(*) FROM interns WHERE (intern_phone = ? OR intern_email = ?) AND intern_id != ?");
    $interns_data->execute([$phone, $email, $id]);
    $interns = $interns_data->fetchColumn();

    if ($interns > 0) {
        echo "<script>alert('Can\'t edit this'); window.location.href='interns.php';</script>";
        exit;
    }

    $update_intern = $pdo->prepare("UPDATE interns SET intern_name = ?, intern_email = ?, intern_phone = ?, intern_start_date = ?, intern_end_date = ?, intern_department_id = ?, intern_supervisor_id = ?, intern_target = ?, intern_status_id = ?, intern_updated_at = Now() WHERE intern_id = ?");
    $update_intern->execute([$name, $email, $phone, $start_date, $end_date, $department, $supervisor, $target, $status_id, $id]);

    if (!empty($_POST['schedule_day'])) {
        $values = [];
        $params = [];

        foreach ($_POST['schedule_day'] as $day) {
            $start = $_POST['schedule_start_time'][$day];
            $end   = $_POST['schedule_end_time'][$day];

            $values[] = "(?, ?, ?, ?)";
            $params[] = $id;
            $params[] = $day;
            $params[] = $start;
            $params[] = $end;
        }

        $insert_schedule_sql = "
        INSERT INTO schedules (intern_id, schedule_day_of_week, schedule_start_time, schedule_end_time)
        VALUES " . implode(',', $values) . "
        ON DUPLICATE KEY UPDATE 
            schedule_start_time = VALUES(schedule_start_time),
            schedule_end_time = VALUES(schedule_end_time)
    ";

        $insert_schedule = $pdo->prepare($insert_schedule_sql);
        $insert_schedule->execute($params);
    }

    $all_days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    $unchecked_days = array_diff($all_days, $_POST['schedule_day'] ?? []);

    if (!empty($unchecked_days)) {
        $placeholders = rtrim(str_repeat('?,', count($unchecked_days)), ',');
        $delete_sql = "DELETE FROM schedules 
                   WHERE intern_id = ? 
                     AND schedule_day_of_week IN ($placeholders)";
        $delete_params = array_merge([$id], $unchecked_days);
        $delete_stmt = $pdo->prepare($delete_sql);
        $delete_stmt->execute($delete_params);
    }
    echo "<script>window.location.href='interns.php'</script>";
}
