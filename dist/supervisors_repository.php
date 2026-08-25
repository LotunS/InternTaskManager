<?php
function get_supervisors(PDO $pdo):array{
$supervisors_data = $pdo->prepare("
SELECT *
FROM users
");
$supervisors_data->execute();
return $supervisors_data->fetchAll(PDO::FETCH_ASSOC);
}

?>