<?php
include '../connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'show') {
    $filter = $_POST['filter'] ?? 'completed';

    $sql = "SELECT intern_name, intern_id, intern_department_id
            FROM interns";
    $params = [];

    if ($filter === 'completed') {
        $sql .= " WHERE intern_status_id = (
                    SELECT intern_status_id 
                    FROM intern_statuses 
                    WHERE intern_status_name = ?
                  )";
        $params[] = "Completed";
    } else if ($filter === 'All') {
    } else {
        $sql .= " WHERE intern_status_id = (
                    SELECT intern_status_id 
                    FROM intern_statuses 
                    WHERE intern_status_name = ?
                  )";
        $params[] = $filter;
    }

    $sql .= " ORDER BY intern_name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $interns = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

    <?php foreach ($interns as $intern): ?>
        <option value="<?= htmlspecialchars($intern["intern_id"]) ?>">
            <?= htmlspecialchars($intern["intern_name"]) ?>
        </option>
    <?php endforeach; ?>

<?php } ?>