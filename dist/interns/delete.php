<?php
include "../connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Missing or invalid ID']);
        exit;
    }

    try {
        $check_stmt = $pdo->prepare("
            SELECT s.intern_status_name 
            FROM interns i
            JOIN intern_statuses s ON i.intern_status_id = s.intern_status_id
            WHERE i.intern_id = ?
            LIMIT 1
        ");
        $check_stmt->execute([$id]);
        $status = $check_stmt->fetchColumn();

        if ($status === 'In Progress') {
            echo json_encode(['success' => false, 'message' => 'Cannot delete: intern is In Progress']);
            exit;
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("DELETE FROM interns WHERE intern_id = ?");
        $success = $stmt->execute([$id]);

        if ($success) {
            $pdo->commit();
            $message = 'Intern deleted successfully';
        } else {
            throw new Exception("Intern couldn't be deleted");
        }

        echo json_encode(['success' => true, 'message' => $message]);
    } catch (Exception $e) {
        $pdo->rollback();
        error_log("Intern delete error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while deleting the intern']);
    }
}
