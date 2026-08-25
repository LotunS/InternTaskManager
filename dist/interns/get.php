<?php
require '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $stmt = $pdo->prepare("SELECT  interns.intern_id, interns.intern_name, interns.intern_email, 
    interns.intern_phone, interns.intern_start_date, interns.intern_end_date, 
    departments.department_name AS department_name, departments.department_id AS department_id,
    users.user_name AS user_name, users.user_id AS user_id, interns.intern_target,
    intern_statuses.intern_status_name AS intern_status, interns.intern_status_id AS intern_status_id,
    GROUP_CONCAT(sc.schedule_day_of_week ORDER BY sc.schedule_day_of_week ASC) AS schedule_days,
    GROUP_CONCAT(sc.schedule_start_time ORDER BY sc.schedule_day_of_week ASC) AS schedule_start_times,
    GROUP_CONCAT(sc.schedule_end_time ORDER BY sc.schedule_day_of_week ASC) AS schedule_end_times
    FROM interns
    JOIN users ON users.user_id = interns.intern_supervisor_id
    JOIN departments ON departments.department_id = interns.intern_department_id
    JOIN intern_statuses ON intern_statuses.intern_status_id = interns.intern_status_id
    LEFT JOIN schedules sc ON sc.intern_id = interns.intern_id
    WHERE interns.intern_id = ?
    GROUP BY interns.intern_id
    ");
    $stmt->execute([$id]);
    $intern = $stmt->fetch(PDO::FETCH_ASSOC);

    $schedule = [];
    if (!empty($intern['schedule_days'])) {
        $days = explode(",", $intern['schedule_days']);
        $starts = explode(",", $intern['schedule_start_times']);
        $ends = explode(",", $intern['schedule_end_times']);

        foreach ($days as $index => $day) {
            $schedule[] = [
                "day" => $day,
                "start" => $starts[$index] ?? null,
                "end" => $ends[$index] ?? null
            ];
        }
    }

    unset($intern['schedule_days'], $intern['schedule_start_times'], $intern['schedule_end_times']);

    echo json_encode([
        "intern" => $intern,
        "schedule" => $schedule
    ]);
}
