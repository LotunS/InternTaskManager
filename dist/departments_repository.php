<?php
function get_departments(PDO $pdo):array{
$departments_data = $pdo->prepare("
SELECT *
FROM departments
");
$departments_data->execute();
return $departments_data->fetchAll(PDO::FETCH_ASSOC);
}

?>