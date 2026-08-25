<?php
function get_interns(PDO $pdo):array{
$interns_data = $pdo->prepare("SELECT 
interns.intern_id, interns.intern_name, interns.intern_email, interns.intern_phone, 
interns.intern_start_date, interns.intern_end_date, departments.department_name AS department_name, 
interns.intern_target, interns.intern_target_completion, intern_statuses.intern_status_name AS intern_status,
interns.intern_status_id AS intern_status_id, interns.intern_evaluation, interns.intern_guidance,
interns.intern_target_completion, interns.intern_notes,
users.user_name AS user_name
FROM interns
JOIN users ON users.user_id = interns.intern_supervisor_id
JOIN departments ON departments.department_id = interns.intern_department_id
JOIN intern_statuses ON intern_statuses.intern_status_id = interns.intern_status_id
");
$interns_data->execute();
return $interns_data->fetchAll(PDO::FETCH_ASSOC);
}

?>