<?php
include 'priorities_repository.php';
$priorities = get_priorities($pdo);
include 'departments_repository.php';
$departments = get_departments($pdo);
include 'supervisors_repository.php';
$supervisors = get_supervisors($pdo);
// include 'interns_repository.php';
// $interns = get_interns($pdo);
include 'get_infos.php';
include 'get_tasks_statuses.php';
include 'get_intern_statuses.php';
include 'get_assigned_task_statuses.php';
?>

<div class="modal fade" id="universal_modal" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
</div>

<script src="js/script.js"></script>