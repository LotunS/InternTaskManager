<?php
include 'priorities_repository.php';
$priorities = get_priorities($pdo);
include 'departments_repository.php';
$departments = get_departments($pdo);
include 'supervisors_repository.php';
$supervisors = get_supervisors($pdo);
include 'interns_repository.php';
$interns = get_interns($pdo);
include 'get_infos.php';
include 'get_tasks_statuses.php';
include 'get_intern_statuses.php';
include 'get_assigned_task_statuses.php';
?>

<div class="modal fade" id="edit_intern_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl modal-fullscreen-lg-down">
        <div class="modal-content" id="edit-intern-content">
        </div>
    </div>
</div>

<div class="modal fade" id="view_schedule" tabindex="-1" aria-labelledby="viewScheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" id="modal-schedule-content">
        </div>
    </div>
</div>

<div class="modal fade" id="create_task" tabindex="-1" aria-labelledby="createTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg modal-fullscreen-lg-down">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal_create_task">
                <?php
                include 'create_task_form.php';
                ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="edit_task_modal" tabindex="-1" aria-labelledby="editTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal_edit_task">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="edit_assign_task_modal" tabindex="-1" aria-labelledby="editAssignTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal_edit_assign_task">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add_intern" tabindex="-1" aria-labelledby="addInternModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl modal-fullscreen-lg-down">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Intern</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal_add_intern">
                <?php
                include 'add_intern_form.php';
                ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="universal_modal_xl" tabindex="-1" aria-labelledby="AddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl modal-fullscreen-lg-down">
        <div class="modal-content">
        </div>
    </div>
</div>

<div class="modal fade" id="universal_modal" tabindex="-1" aria-labelledby="AddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
        </div>
    </div>
</div>



<script src="js/script.js"></script>