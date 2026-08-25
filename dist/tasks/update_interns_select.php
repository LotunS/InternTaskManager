<?php

include '../connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $department_id = $_POST['department_id'] ?? '';

    if ((empty($department_id) || !ctype_digit((string)$department_id))) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid department ID',
            'data' => $department_id
        ]);
        exit;
    }

    try {

        $interns_stmt = $pdo->prepare("SELECT intern_id AS intern_id, intern_name AS intern_name FROM interns WHERE intern_status_id = 
        (SELECT intern_status_id FROM intern_statuses WHERE intern_status_name = ?)
        AND intern_department_id = ?");
        $interns_stmt->execute(["In Progress", $department_id]);
        $interns = $interns_stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'data'    => [
                'interns' => $interns,
                'department_id' => $department_id
            ]
        ]);
    } catch (Exception $e) {
        error_log("Failed intern fetch: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while fetching interns']);
    }
}
