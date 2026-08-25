<?php
require_once 'connection.php';
require_once 'get_intern_by_id.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    
    if (empty($id)) {
        echo json_encode(['error' => 'Intern ID is required']);
        exit;
    }
    
    try {
        $intern_data = get_intern($pdo, $id);
        
        if ($intern_data) {
            // Return the intern data as JSON
            echo json_encode([
                'success' => true,
                'data' => $intern_data
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Intern not found'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>
