<?php
include 'connection.php';
include 'priorities_repository.php';
$priorities = get_priorities($pdo);
include 'departments_repository.php';
$departments = get_departments($pdo);
include 'get_tasks_statuses.php';
include 'get_assigned_task_statuses.php';
?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $intern_id = $_POST['intern_id'] ?? '';
    include 'get_intern_by_id.php';
    $intern = get_intern($pdo, $intern_id);
    
    if (empty($id)) { ?>
        <div class="modal-header">
            <h5 class="modal-title">Create Task</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modal-add">
            <form id="modal-form" method="post">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label class="form-label">Name</label>
                            <input id="add_task_name" name="name" type="text" class="form-control" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Department</label>
                            <select id="add_task_department" name="department" class="form-select" disabled required>
                                <?php foreach ($departments as $department): ?>
                                    <option <?=$department['department_id'] === $intern['intern_department_id'] ? 'selected' : ''?> value="<?= $department["department_id"] ?>">
                                        <?= htmlspecialchars($department["department_name"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Priority</label>
                            <select id="add_task_priority" name="priority" class="form-select">
                                <?php
                                foreach ($priorities as $priority) { ?>
                                    <option value="<?= $priority['priority_id'] ?>"><?= $priority['priority_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Start Date</label>
                            <input name="start_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Estimated End Date</label>
                            <input name="estimated_end_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">End Date</label>
                            <input name="end_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Task Status</label>
                            <select id="add_task_status" name="status" class="form-select">
                                <?php
                                foreach ($tasks_statuses as $status) { ?>
                                    <option value="<?= $status['task_status_id'] ?>"><?= $status['task_status_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Task Assignment Status</label>
                            <select id="add_assigned_task_status" name="assigned_status" class="form-select">
                                <?php
                                foreach ($assigned_task_statuses as $status) { ?>
                                    <option value="<?= $status['assigned_task_status_id'] ?>"><?= $status['assigned_task_status_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label">Description</label>
                            <textarea id="add_task_description" name="description" class="form-control"></textarea>
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label">Notes</label>
                            <textarea id="add_task_notes" name="notes" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer mt-3">
                    <button type="button" class="btn btn-warning confirm-action" data-action="add-edit">Add Task</button>
                    <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    <?php } else { ?>
        <div class="modal-header">
            <h5 class="modal-title">Edit</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modal-edit">
            <form id="modal-form" method="post">
                <div class="card-body">
                    <input type="hidden" name="id" value=<?= $id ?>>
                    <div class="row">
                        <div class=" col-6 mb-2">
                            <label class="form-label">Name</label>
                            <input id="edit_task_name" name="name" type="text" class="form-control" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Department</label>
                            <select id="edit_task_department" name="department" class="form-select" required>
                                <?php foreach ($departments as $department): ?>
                                    <option value="<?= $department["department_id"] ?>">
                                        <?= htmlspecialchars($department["department_name"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Priority</label>
                            <select id="edit_task_priority" name="priority" class="form-select">
                                <?php
                                foreach ($priorities as $priority) { ?>
                                    <option value="<?= $priority['priority_id'] ?>"><?= $priority['priority_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Start Date</label>
                            <input name="start_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Estimated End Date</label>
                            <input name="estimated_end_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">End Date</label>
                            <input name="end_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Task Status</label>
                            <select id="edit_task_status" name="status" class="form-select">
                                <?php
                                foreach ($tasks_statuses as $status) { ?>
                                    <option value="<?= $status['task_status_id'] ?>"><?= $status['task_status_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Task Assignment Status</label>
                            <select id="edit_assigned_task_status" name="assigned_status" class="form-select">
                                <?php
                                foreach ($assigned_task_statuses as $status) { ?>
                                    <option value="<?= $status['assigned_task_status_id'] ?>"><?= $status['assigned_task_status_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label">Description</label>
                            <textarea id="edit_task_description" name="description" class="form-control"></textarea>
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label">Notes</label>
                            <textarea id="edit_task_notes" name="notes" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer mt-3">
                    <button type="button" class="btn btn-warning confirm-action" data-action="add-edit">Update</button>
                    <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>

        </div>
<?php }
}

?>