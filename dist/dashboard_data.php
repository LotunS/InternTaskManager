<?php
include 'connection.php';

$response = [];

try {

    // Active interns
    $stmt1 = $pdo->prepare("SELECT COUNT(*)
    FROM interns WHERE intern_status_id = (SELECT intern_status_id FROM intern_statuses WHERE intern_status_name = ?)
    ");
    $stmt1->execute(["In Progress"]);
    $response['active_interns'] = $stmt1->fetchColumn();

    // Done interns
    $stmt1->execute(["Completed"]);
    $response['done_interns'] = $stmt1->fetchColumn();

    // Active tasks
    $stmt2 = $pdo->prepare("SELECT COUNT(*)
        FROM task_assignments
        WHERE assigned_task_status_id = (SELECT assigned_task_status_id FROM assigned_task_statuses WHERE assigned_task_status_name = ?)
        ");
    $stmt2->execute(["In Progress"]);
    $response['active_tasks'] = $stmt2->fetchColumn();

    // Assigned Pending tasks
    $stmt3 = $pdo->prepare("SELECT COUNT(*)
        FROM task_assignments
        WHERE assigned_task_status_id = (SELECT assigned_task_status_id FROM assigned_task_statuses WHERE assigned_task_status_name = ?)
        ");
    $stmt3->execute(["Assigned"]);
    $response['assigned_tasks'] = $stmt3->fetchColumn();

    // graph 1 active interns, tasks progress
    $stmt5 = $pdo->prepare("SELECT 
        i.intern_id,
        i.intern_name,
        SUM(CASE WHEN s.assigned_task_status_name = ? THEN 1 ELSE 0 END) AS active,
        SUM(CASE WHEN s.assigned_task_status_name = ? THEN 1 ELSE 0 END) AS done
    FROM interns i
    JOIN task_assignments ta ON i.intern_id = ta.intern_id
    JOIN assigned_task_statuses s ON s.assigned_task_status_id = ta.assigned_task_status_id
    JOIN intern_statuses si ON si.intern_status_id = i.intern_status_id
    WHERE si.intern_status_name = ?
    GROUP BY i.intern_id
");
    $stmt5->execute(["In Progress", "Completed", "In Progress"]);
    $response['interns_tasks_progression'] = $stmt5->fetchAll(PDO::FETCH_ASSOC);

    // graph 2 schedules
    $stmt6 = $pdo->prepare("SELECT 
    i.intern_name,
    s.schedule_start_time, 
    s.schedule_end_time,
    s.schedule_day_of_week
    FROM interns i
    JOIN schedules s ON i.intern_id = s.intern_id
    JOIN intern_statuses si ON i.intern_status_id = si.intern_status_id 
    WHERE si.intern_status_name = ?
    ORDER BY s.schedule_day_of_week
");
    $stmt6->execute(["In Progress"]);
    $response['interns_schedules'] = $stmt6->fetchAll(PDO::FETCH_ASSOC);

    // graph 3 top 5 interns
    $stmt7 = $pdo->prepare("SELECT i.intern_name, i.intern_target_completion as target_completion
    FROM interns i
    WHERE i.intern_status_id = (SELECT intern_status_id FROM intern_statuses WHERE intern_status_name = ?)
    AND i.intern_eligible = ?
    ORDER BY target_completion DESC
    LIMIT 5
");
    $stmt7->execute(["Completed", True]);
    $response['top_interns'] = $stmt7->fetchAll(PDO::FETCH_ASSOC);

    $stmt12 = $pdo->prepare("SELECT department_id, department_name FROM departments ORDER BY department_name");
    $stmt12->execute();
    $response["departments"] = $stmt12->fetchAll(PDO::FETCH_ASSOC);


    //     $stmt9 = $pdo->prepare("SELECT 
    //         d.department_name, 
    //         s.status_id, s.status_name, 
    //         COUNT(*) AS task_count
    //     FROM tasks t
    //     JOIN departments d ON i.intern_department_id = d.department_id
    //     JOIN interns i ON i.intern_id = ta.intern_id
    //     JOIN task_assignments ta ON t.task_id = ta.task_id
    //     JOIN statuses s ON s.status_id = ta.status_id
    //     GROUP BY d.department_id, s.status_id
    //     ORDER BY d.department_name, s.status_name
    // ");
    //     $stmt9->execute();
    //     $response['tasks_by_status'] = $stmt9->fetchAll(PDO::FETCH_ASSOC);


    //supervisors and interns table
    $stmt10 = $pdo->prepare("SELECT 
        u.user_id AS supervisor_id,
        u.user_name AS supervisor_name, 
        COUNT(DISTINCT i.intern_id) AS active_interns,
        COUNT(ta.task_id) AS overall_tasks
    FROM users u
    JOIN interns i 
        ON i.intern_supervisor_id = u.user_id
        AND i.intern_status_id = (SELECT intern_status_id FROM intern_statuses WHERE intern_status_name = ?)
    LEFT JOIN task_assignments ta 
        ON ta.intern_id = i.intern_id
    GROUP BY u.user_id
    ORDER BY supervisor_name
");
    $stmt10->execute(["In Progress"]);
    $response['supervisor_interns'] = $stmt10->fetchAll(PDO::FETCH_ASSOC);

    $stmt11 = $pdo->prepare("SELECT intern_id, intern_name FROM interns
    WHERE intern_status_id = (SELECT intern_status_id FROM intern_statuses WHERE intern_status_name = ?) ORDER BY intern_name");
    $stmt11->execute(['In Progress']);
    $response['interns'] = $stmt11->fetchAll(PDO::FETCH_ASSOC);

    $stmt13 = $pdo->prepare("SELECT assigned_task_status_id, assigned_task_status_name 
    FROM assigned_task_statuses 
    ORDER BY assigned_task_status_name");
    $stmt13->execute();
    $response['assigned_task_statuses'] = $stmt13->fetchALL(PDO::FETCH_ASSOC);

    // overdue tasks
    // $stmt4 = $pdo->prepare("SELECT COUNT(*) AS overdue_tasks FROM tasks WHERE status_id = ?");
    // $stmt4->execute([4]);
    // $response['overdue_tasks'] = $stmt->fetch(PDO::FETCH_ASSOC)['overdue_tasks'];

    // tasks statuses
    // $stmt = $pdo->prepare("
    //     SELECT statuses.status_name AS label, COUNT(*) AS total
    //     FROM tasks
    //     JOIN statuses ON tasks.status_id = statuses.status_id
    //     GROUP BY statuses.status_name
    // ");
    // $stmt->execute();
    // $response['task_status_breakdown'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // urgent tasks
    // $stmt = $pdo->prepare("
    //     SELECT tasks.task_id, tasks.task_name, tasks.task_description, 
    //            priorities.priority_name, tasks.task_started_at, tasks.task_duration
    //     FROM tasks
    //     JOIN priorities ON tasks.priority_id = priorities.priority_id
    //     ORDER BY priorities.priority_name ASC, ABS(DATEDIFF(tasks.task_started_at, CURDATE())) ASC
    //     LIMIT 5
    // ");
    // $stmt->execute();
    // $response['urgent_tasks'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Top interns
    // $stmt = $pdo->prepare("SELECT status_id FROM statuses WHERE status_name = ?");
    // $stmt->execute(['Completed']);
    // $completedStatusId = $stmt->fetchColumn();

    // $stmt = $pdo->prepare("
    //     SELECT interns.intern_name, COUNT(tasks.task_id) AS completed_tasks
    //     FROM task_assignments
    //     JOIN interns ON interns.intern_id = task_assignments.intern_id 
    //     JOIN tasks ON tasks.task_id = task_assignments.task_id 
    //     WHERE tasks.status_id = ?
    //     GROUP BY interns.intern_id
    //     ORDER BY completed_tasks DESC
    //     LIMIT 5
    // ");
    // $stmt->execute([$completedStatusId]);
    // $response['top_interns'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Output JSON
    header('Content-Type: application/json');
    echo json_encode($response);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error', 'details' => $e->getMessage()]);
}
