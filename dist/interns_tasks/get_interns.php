<?php
include '../connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'show') {
    $filter = $_POST['filter'] ?? 'in_progress';

    $sql = "SELECT intern_name, intern_id, intern_department_id
            FROM interns";
    $params = [];

    if ($filter === 'in_progress') {
        $sql .= " WHERE intern_status_id = (
                    SELECT intern_status_id 
                    FROM intern_statuses 
                    WHERE intern_status_name = ?
                  )";
        $params[] = "In Progress";
    }

    $sql .= " ORDER BY intern_name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $interns = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

    <option value="all">All</option>
    <?php foreach ($interns as $intern): ?>
        <option data-department-id="<?= htmlspecialchars($intern["intern_department_id"]) ?>"
            value="<?= htmlspecialchars($intern["intern_id"]) ?>">
            <?= htmlspecialchars($intern["intern_name"]) ?>
        </option>
    <?php endforeach; ?>

<?php } ?>