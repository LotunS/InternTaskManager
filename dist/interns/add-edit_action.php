<?php
include '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id            = (int)($_POST['id'] ?? 0);
    $name          = trim($_POST["name"] ?? '');
    $email         = filter_var($_POST["email"] ?? '', FILTER_VALIDATE_EMAIL);
    $phone         = preg_replace('/\D/', '', $_POST["phone"] ?? '');
    $start_date    = $_POST["start_date"] ?? null;
    $end_date      = $_POST["end_date"] ?? null;
    $target        = trim($_POST["target"] ?? '');
    $department_id = (int)($_POST["department_id"] ?? 0);
    $supervisor_id = (int)($_POST["supervisor_id"] ?? 0);
    $status_id     = (int)($_POST["status_id"] ?? 0);

    if (!$name || !$department_id || !$supervisor_id) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid input',
            'data' => [
                'name' => !$name ? 'Name is required' : null,
                'department_id' => !$department_id ? 'Department must be selected' : null,
                'supervisor_id' => !$supervisor_id ? 'Supervisor must be selected' : null,
            ]
        ]);
        exit;
    }

    $start_date_check = new DateTime($start_date);
    $end_date_check = new DateTime($end_date);
    if ($end_date_check < $start_date_check) {
        echo json_encode([
            'success' => false,
            'message' => 'End Date must be later than Start Date',
            'data' => [
                'start_date' => $start_date,
                'end_date' => $end_date
            ]
        ]);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $conditions = [];
        $params = [];

        if ($phone !== '') {
            $conditions[] = "intern_phone = ?";
            $params[] = $phone;
        }

        if ($email !== false && $email !== '' && $email !== null) {
            $conditions[] = "intern_email = ?";
            $params[] = $email;
        }

        if ($name !== '') {
            $conditions[] = "intern_name = ?";
            $params[] = $name;
        }

        $sql = "SELECT COUNT(*) 
        FROM interns 
        WHERE (" . implode(" OR ", $conditions) . ") 
          AND intern_id != ?";

        $params[] = $id;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            throw new Exception("Intern already exists");
        }

        if ($id === 0) {
            // Insert intern
            $stmt = $pdo->prepare("INSERT INTO interns (
            intern_name, intern_email, intern_phone, intern_start_date, intern_end_date,
            intern_department_id, intern_supervisor_id, intern_status_id, intern_target, intern_created_at
            ) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$name, $email, $phone, $start_date, $end_date, $department_id, $supervisor_id, $status_id, $target]);
            $intern_id = $pdo->lastInsertId();
            $message = "Intern added succesfully";
        } else {
            // Update intern
            $stmt = $pdo->prepare("UPDATE interns 
            SET intern_name = ?, intern_email = ?, intern_phone = ?,
            intern_start_date = ?, intern_end_date = ?, intern_department_id = ?, intern_supervisor_id = ?,
            intern_target = ?, intern_status_id = ?, intern_updated_at = Now() 
            WHERE intern_id = ?
            ");
            $stmt->execute([$name, $email, $phone, $start_date, $end_date, $department_id, $supervisor_id, $target, $status_id, $id]);
            $message = "Intern updated succesfully";
            $intern_id = $id;
        }

        $submitted_days = array_unique($_POST['schedule_day'] ?? []);

        //remove existing entries
        if ($submitted_days) {
            $placeholders = implode(',', array_fill(0, count($submitted_days), '?'));
            $stmt = $pdo->prepare("DELETE FROM schedules WHERE intern_id = ? AND schedule_day_of_week NOT IN ($placeholders)");
            $stmt->execute(array_merge([$intern_id], $submitted_days));
        } else {
            $pdo->prepare("DELETE FROM schedules WHERE intern_id = ?")->execute([$intern_id]);
        }

        $values = [];
        $params = [];
        foreach ($submitted_days as $day) {
            $start = $_POST['schedule_start_time'][$day] ?? null;
            $end   = $_POST['schedule_end_time'][$day] ?? null;
            if ($start && $end) {
                $values[] = "(?, ?, ?, ?)";
                $params[] = $intern_id;
                $params[] = $day;
                $params[] = $start;
                $params[] = $end;
            }
        }
        if ($values) {
            $sql = "INSERT INTO schedules (intern_id, schedule_day_of_week, schedule_start_time, schedule_end_time)
                    VALUES " . implode(',', $values) . "
                    ON DUPLICATE KEY UPDATE 
                        schedule_start_time = VALUES(schedule_start_time),
                        schedule_end_time = VALUES(schedule_end_time)";
            $pdo->prepare($sql)->execute($params);
        }

        $pdo->commit();
        echo json_encode([
            'success' => true,
            'message' => $message,
            'data'    => [
                'intern_id' => $intern_id,
                'intern_name' => $name,
                'intern_email' => $email,
                'intern_phone' => $phone,
                'intern_start_date' => $start_date,
                'intern_end_date' => $end_date,
                'department_id' => $department_id,
                'intern_target' => $target,
                'user_id' => $supervisor_id,
                'intern_status_id' => $status_id
            ]
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Intern insert error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while saving intern']);
    }
}
