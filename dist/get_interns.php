<?php 

include 'connection.php';

if($_POST['action'] === 'show'){
    $stmt = $pdo->prepare("SELECT * FROM interns ORDER BY intern_id DESC");
    $stmt->execute();
    $interns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <option value="all">All</option>
    <?php foreach ($interns as $intern) { ?>
        <option value=<?= htmlspecialchars($intern["intern_id"]) ?>>
        <?= htmlspecialchars($intern["intern_name"])?></option>
    <?php }
} ?>