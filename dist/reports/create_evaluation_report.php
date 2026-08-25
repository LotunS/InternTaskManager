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


    $department_id = $_POST['department'] ?? 'all';
    $from_score_raw = $_POST['from_score'] ?? null;
    $to_score_raw = $_POST['to_score'] ?? null;

    if (!$from_score_raw || !$to_score_raw) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid scores',
            'data' => [
                'from_score' => !$from_score_raw ? 'From Score is required' : null,
                'to_score' => !$to_score_raw ? ' To Score is required' : null
            ]
        ]);
        exit;
    }

    $from_score = min(max(0, $from_score_raw), 100);
    $to_score = min(max(0, $to_score_raw), 100);

    try {

        $sql = "SELECT i.intern_id, i.intern_name, d.department_name, u.user_name, i.intern_target_completion as target_completion
                FROM interns i
                JOIN departments d ON i.intern_department_id = d.department_id
                JOIN users u ON u.user_id = i.intern_supervisor_id
                WHERE i.intern_target_completion BETWEEN ? AND ?
                AND (
                    i.intern_start_date BETWEEN ? AND ?
                    OR i.intern_end_date BETWEEN ? AND ?
                  )";
        $params = [$from_score, $to_score, $from_date, $to_date, $from_date, $to_date];


        $sql_avg = "SELECT 
                d.department_name, 
                AVG(i.intern_target_completion) AS avg_completion
            FROM interns i
            JOIN departments d ON i.intern_department_id = d.department_id
            WHERE i.intern_target_completion BETWEEN ? AND ?
            AND (
                i.intern_start_date BETWEEN ? AND ?
                OR i.intern_end_date BETWEEN ? AND ?
                )";
        $params_avg = [$from_score, $to_score, $from_date, $to_date, $from_date, $to_date];

        if ($department_id !== 'all') {
            $sql .= " AND d.department_id = ?";
            $params[] = $department_id;
            $sql_avg .= " AND d.department_id = ?";
            $params_avg[] = $department_id;

            $department_name_stmt = $pdo->prepare("SELECT department_name FROM departments WHERE department_id = ?");
            $department_name_stmt->execute([$department_id]);
            $department_name = $department_name_stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $department_name = "All";
        }

        $sql_avg .= " GROUP BY d.department_id, d.department_name";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $interns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $avg_stmt = $pdo->prepare($sql_avg);
        $avg_stmt->execute($params_avg);
        $averages = $avg_stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [
            'success'   => true,
            'interns'   => $interns,
            'averages'    => $averages,
            'department' => $department_name,
            'dates' => [
                'from_date' => $from_date,
                'to_date' => $to_date
            ]
        ];

        echo json_encode($result);
    } catch (Exception $e) {
        error_log("Interns Fetch Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while fetching interns']);
    }
}
