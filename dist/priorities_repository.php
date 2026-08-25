<?php
function get_priorities(PDO $pdo):array{
$priorities_data = $pdo->prepare("
SELECT *
FROM priorities
");
$priorities_data->execute();
return $priorities_data->fetchAll(PDO::FETCH_ASSOC);
}

?>