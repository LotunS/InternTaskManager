<?php
function get_intern(PDO $pdo, $id):array {
$intern_data = $pdo->prepare("SELECT 
    intern_id, intern_name, intern_email, intern_phone, 
    intern_start_date, intern_end_date, intern_department_id, 
    intern_target, intern_target_completion, intern_status_id,
    intern_evaluation, intern_guidance, intern_notes,
    intern_supervisor_id
FROM interns WHERE intern_id = ?
");
$intern_data->execute([$id]);
return $intern_data->fetch(PDO::FETCH_ASSOC);
}
?>