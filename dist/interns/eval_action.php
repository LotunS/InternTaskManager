<?php
include '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id                = (int)($_POST['id'] ?? 0);
    $strength          = trim($_POST["strength"] ?? '');
    $advice            = trim($_POST["advice"] ?? '');
    $target_completion = (int)($_POST["completion"] ?? 0);
    $notes             = trim($_POST["notes"] ?? '');
    $eligible          = isset($_POST['eligible']) ? 1 : 0;

    try {
        $pdo->beginTransaction();

        // Update intern
        $stmt = $pdo->prepare("UPDATE interns 
            SET intern_strength = ?, intern_advice = ?, intern_target_completion = ?, intern_notes = ?,
            intern_eligible = ?, intern_updated_at = Now() 
            WHERE intern_id = ?
            ");
        $stmt->execute([$strength, $advice, $target_completion, $notes, $eligible, $id]);
        $message = "Intern's evaluation updated succesfully";

        $pdo->commit();
        echo json_encode([
            'success' => true,
            'message' => $message,
            'data'    => [
                'intern_id' => $id
            ]
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Evaluation update error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while saving evaluation']);
    }
}
