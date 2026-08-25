<?php
require '../connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $stmt = $pdo->prepare("SELECT  interns.intern_id, interns.intern_name, interns.intern_strength,
    interns.intern_advice, interns.intern_target_completion, interns.intern_notes
    FROM interns
    WHERE intern_id = ?
    ");
    $stmt->execute([$id]);
    $intern = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        "intern" => $intern
    ]);
}
