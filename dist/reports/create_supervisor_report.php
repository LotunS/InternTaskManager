<?php

include '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from_date = $_POST['from_date'] ?? null;
    $to_date   = $_POST['to_date'] ?? null;

    if (!$from_date || !$to_date) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid dates',
            'data' => [
                'from_date' => !$from_date ? 'From Date is required' : null,
                'to_date' => !$to_date ? ' To Date is required' : null
            ]
        ]);
        exit;
    }

    if (!strtotime($from_date) || !strtotime($to_date)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid dates',
            'data' => [
                'from_date' => !strtotime($from_date) ? 'From Date is invalid' : null,
                'to_date'   => !strtotime($to_date) ? 'To Date is invalid' : null
            ]
        ]);
        exit;
    }

    $supervisor_id = $_POST['supervisor'] ?? 'all';

    try {

        $sql = "SELECT u.user_id, u.user_name,
                COALESCE(ic.total_completed_interns, 0) AS total_completed_interns,
                COALESCE(ic.total_active_interns, 0) AS total_active_interns,
                COALESCE(tc.total_active_tasks, 0) AS total_active_tasks,
                COALESCE(tc.total_completed_tasks, 0) AS total_completed_tasks,
                COALESCE(tc.total_failed_tasks, 0) AS total_failed_tasks,
                COALESCE(ic.avg_evaluation_score, 0) AS avg_evaluation_score
                FROM users u

                LEFT JOIN (
                SELECT 
                i.intern_supervisor_id,
                SUM(CASE WHEN si.intern_status_name = ? THEN 1 ELSE 0 END) AS total_completed_interns,
                SUM(CASE WHEN si.intern_status_name = ? THEN 1 ELSE 0 END) AS total_active_interns,
                AVG(i.intern_target_completion) AS avg_evaluation_score
                FROM interns i
                JOIN intern_statuses si ON i.intern_status_id = si.intern_status_id
                WHERE (i.intern_start_date BETWEEN ? AND ? OR i.intern_end_date BETWEEN ? AND ?)
                GROUP BY i.intern_supervisor_id
                ) ic ON ic.intern_supervisor_id = u.user_id
                
                LEFT JOIN (
                SELECT 
                i.intern_supervisor_id,
                SUM(CASE WHEN ats.assigned_task_status_name = ? THEN 1 ELSE 0 END) AS total_active_tasks,
                SUM(CASE WHEN ats.assigned_task_status_name = ? THEN 1 ELSE 0 END) AS total_completed_tasks,
                SUM(CASE WHEN ats.assigned_task_status_name = ? THEN 1 ELSE 0 END) AS total_failed_tasks
                FROM interns i
                JOIN task_assignments ta ON ta.intern_id = i.intern_id
                JOIN assigned_task_statuses ats ON ats.assigned_task_status_id = ta.assigned_task_status_id
                WHERE (i.intern_start_date BETWEEN ? AND ? OR i.intern_end_date BETWEEN ? AND ?)
                GROUP BY i.intern_supervisor_id
                ) tc ON tc.intern_supervisor_id = u.user_id";
        $params = ["Completed", "In Progress", $from_date, $to_date, $from_date, $to_date, "In Progress", "Completed", "Failed", $from_date, $to_date, $from_date, $to_date];

        if ($supervisor_id !== 'all') {
            $sql .= " WHERE u.user_id = ?";
            $params[] = $supervisor_id;
            
            $supervisor_name_stmt = $pdo->prepare("SELECT user_name FROM users WHERE user_id = ?");
            $supervisor_name_stmt->execute([$supervisor_id]);
            $supervisor_name = $supervisor_name_stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $supervisor_name = "All";
        }

        $sql .= ' ORDER BY u.user_name';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $supervisors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [
            'success'   => true,
            'supervisors'   => $supervisors,
            'dates' => [
                'from_date' => $from_date,
                'to_date' => $to_date
            ],
            'supervisor' => $supervisor_name
        ];

        echo json_encode($result);
    } catch (Exception $e) {
        error_log("Supervisors Fetch Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while fetching supervisors']);
    }
}
