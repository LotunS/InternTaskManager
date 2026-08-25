<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    $pdo->beginTransaction();

    try {
        $stmt3 = $pdo->prepare("DELETE FROM `interns` WHERE intern_id = ?");
        $stmt3->execute([$id]);

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        exit('Delete failed: ' . $e->getMessage());
    }

    echo '<script>window.location.href="interns.php"</script>';
    exit;
}
?>
