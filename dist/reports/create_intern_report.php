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


    $intern_id = (int)($_POST['intern_id'] ?? 0);
    $assigned_task_status_id = $_POST['assigned_task_status_id'] ?? 'all';
    $include_evaluation = isset($_POST['include_evaluation']) ? 1 : 0;

    if ($intern_id === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid input',
            'data' => [
                'intern' => 'Intern is required'
            ]
        ]);
        exit;
    }

    try {

        $pdo->exec("SET SESSION group_concat_max_len = 100000;");

        $params = [];
        $sql = "SELECT i.intern_name,
                    GROUP_CONCAT(
                CONCAT(
                    t.task_id, '||',
                    t.task_name, '||',
                    t.task_description, '||',
                    sa.assigned_task_status_name, '||',
                    ta.task_start_date, '||',
                    ta.task_estimated_end_date, '||',
                    ta.task_end_date
                ) ORDER BY ta.task_start_date SEPARATOR ';;'
            ) AS tasks";

        if ($include_evaluation) {
            $sql .= ", i.intern_strength, i.intern_advice, i.intern_target_completion, i.intern_notes";
        }

        $sql .= " FROM interns i
                  LEFT JOIN task_assignments ta ON i.intern_id = ta.intern_id
                  LEFT JOIN tasks t ON t.task_id = ta.task_id
                  AND (
                    ta.task_start_date BETWEEN ? AND ?
                    OR ta.task_end_date BETWEEN ? AND ?
                  )";

        $params[] = $from_date;
        $params[] = $to_date;
        $params[] = $from_date;
        $params[] = $to_date;

        if ($assigned_task_status_id !== 'all') {
            $sql .= " AND ta.assigned_task_status_id = ?";
            $params[] = $assigned_task_status_id;

            $assigned_task_status_name_stmt = $pdo->prepare("SELECT assigned_task_status_name
            FROM assigned_task_statuses WHERE assigned_task_status_id = ?");
            $assigned_task_status_name_stmt->execute([$assigned_task_status_id]);
            $assigned_task_status_name = $assigned_task_status_name_stmt->fetchColumn();
        } else {
            $assigned_task_status_name = 'All';
        }

        $params[] = $intern_id;



        $sql .= " LEFT JOIN assigned_task_statuses sa ON ta.assigned_task_status_id = sa.assigned_task_status_id
                 WHERE i.intern_id = ?
                 GROUP BY i.intern_id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $intern = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$intern) {
            echo json_encode([
                'success' => true,
                'intern' => null,
                'tasks' => []
            ]);
            exit;
        }

        $tasks = [];
        if (!empty($intern['tasks'])) {
            $taskItems = explode(';;', $intern['tasks']);
            foreach ($taskItems as $taskStr) {
                $fields = explode('||', $taskStr);
                $tasks[] = [
                    'task_id' => $fields[0],
                    'task_name' => $fields[1],
                    'task_description' => $fields[2],
                    'status' => $fields[3],
                    'start_date' => $fields[4],
                    'estimated_end_date' => $fields[5],
                    'end_date' => $fields[6]
                ];
            }
        }

        $result = [
            'success'   => true,
            'intern'    => [
                'id'   => $intern_id,
                'name' => $intern['intern_name'],
                'from_date' => $from_date,
                'to_date'   => $to_date
            ],
            'status'    => $assigned_task_status_name,
            'tasks'     => $tasks,
        ];

        if ($include_evaluation) {
            $result['evaluation'] = [
                'strength' => $intern['intern_strength'],
                'advice' => $intern['intern_advice'],
                'target_completion' => $intern['intern_target_completion'],
                'notes' => $intern['intern_notes']
            ];
        }

        echo json_encode($result);
    } catch (Exception $e) {
        error_log("Intern Fetch Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while fetching intern']);
    }
}
