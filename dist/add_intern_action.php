<?php
include 'connection.php';
if ($_POST) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $department = $_POST["department_id"];
    $supervisor = $_POST["supervisor_id"];
    $target = $_POST["target"];
    $status_id = $_POST["status"];

    $interns_data = $pdo->prepare("SELECT COUNT(*) FROM interns WHERE interns.intern_phone= ? OR interns.intern_email = ? ");
    $interns_data->execute([$phone, $email]);
    $interns = $interns_data->fetchColumn();
    if ($interns > 0) {
        echo
        "<script>
        alert('Can\'t add this');
        window.location.href='interns.php';
        </script>";
        exit;
    }

    $insert_intern = $pdo->prepare("INSERT INTO interns (intern_name, intern_email, intern_phone, intern_start_date, intern_end_date, intern_department_id, intern_supervisor_id, intern_status_id, intern_target, intern_created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, Now())");
    $insert_intern->execute(params: [$name, $email, $phone, $start_date, $end_date, $department, $supervisor, $status_id, $target]);
    $intern_id = $pdo->lastInsertId();

    if (!empty($_POST['schedule_day'])) {
    $values = [];
    $params = [];

    foreach ($_POST['schedule_day'] as $day) {
        $start = $_POST['schedule_start_time'][$day];
        $end   = $_POST['schedule_end_time'][$day];

        $values[] = "(?, ?, ?, ?)";
        $params[] = $intern_id;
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

    echo "<script>window.location.href='interns.php'</script>";
}
?>