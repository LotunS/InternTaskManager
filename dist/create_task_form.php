<div class="card-body">
    <div class="row">
        <div class="col-6 col-sm-3 mb-2">
            <label class="form-label">Name</label>
            <input id="add_task_name" type="text" class="form-control" required>
        </div>
        <div class="col-6 col-sm-3 mb-2">
            <label class="form-label">Department</label>
            <select id="add_task_department" name="department_id" class="form-select" required>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= $department["department_id"] ?>">
                        <?= htmlspecialchars($department["department_name"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-sm-3 mb-2">
            <label class="form-label">Priority</label>
            <select id="add_task_priority" class="form-select">
                <?php
                foreach ($priorities as $priority) { ?>
                    <option value="<?= $priority['priority_id'] ?>"><?= $priority['priority_name'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-6 col-sm-3 mb-2">
            <label class="form-label">Status</label>
            <select id="add_task_status" class="form-select">
                <?php
                foreach ($tasks_statuses as $status) { ?>
                    <option value="<?= $status['task_status_id'] ?>"><?= $status['task_status_name'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-6 mb-2">
            <label class="form-label">Description</label>
            <textarea id="add_task_description" class="form-control"></textarea>
        </div>
        <div class="col-6 mb-2">
            <label class="form-label">Notes</label>
            <textarea id="add_task_notes" class="form-control"></textarea>
        </div>
    </div>
    <div class="mb-2">
        <label class="form-label">Assign to Interns (optional)</label>
        <select id="add_task_interns" name="intern_ids[]" class="form-select" multiple>
            <?php foreach ($interns as $intern) { ?>
                <option value="<?= $intern['intern_id'] ?>"><?= $intern['intern_name'] ?></option>
            <?php } ?>
        </select>
        <small class="text-muted">Leave empty to assign later</small>
        <button type="button" class="btn btn-sm btn-outline-secondary mt-2 float-end" onclick="clearSelect()">Clear
            Selection</button>
    </div>
</div>
<!--end::Body-->
<!--begin::Footer-->
<div class="modal-footer mt-3">
    <button type="button" class="btn btn-warning" id="add_new_task">Add Task</button>
    <button type="button" class="btn float-end" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
</div>
<!--end::Footer-->