<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? ''; ?>
    <div class="modal-header">
        <?php if (!empty($id)) { ?>
            <h5 class="modal-title">Edit Task</h5>
        <?php } else { ?>
            <h5 class="modal-title">Add Task</h5>
        <?php } ?>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        <form method="POST" id="universal_form">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <!--begin::Body-->
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Name</label>
                        <input name="name" type="text" class="form-control" required>
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label">Department</label>
                        <select class="form-select task-department" name="department_id" data-source="departments" required>
                        </select>
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label">Priority</label>
                        <select class="form-select" name="priority_id" data-source="priorities" required>
                        </select>
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label">Status</label>
                        <select class="form-select <?= isset($id) ? 'task-status' : '' ?>" name="status_id"
                            data-id="<?= htmlspecialchars($id) ?>" data-source="statuses" required>
                        </select>
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label">Start Date</label>
                        <input name="start_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label">End Date</label>
                        <input name="end_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label">Estimated End Date</label>
                        <input name="estimated_end_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control"></textarea>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Assign to Interns (optional)</label>
                        <select name="intern_ids[]" class="intern-select" style="width:100%;" data-source="interns" multiple>
                        </select>
                        <small class="text-muted">Leave empty to assign later</small>
                        <button type="button" class="btn btn-sm btn-outline-secondary mt-2 float-end"
                            onclick="clearSelect()">
                            Clear Selection
                        </button>
                    </div>
                </div>

            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <div class="modal-footer mt-3">
                <?php if (!empty($id)) { ?>
                    <button type="submit" class="btn btn-warning"
                        data-action="edit" data-type="task">Update</button>
                <?php } else { ?>
                    <button type="submit" class="btn btn-warning"
                        data-action="add" data-type="task">Save</button>
                <?php } ?>

                <button type="button" class="btn float-end" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
            <!--end::Footer-->
        </form>
    </div>
<?php } ?>

<script>
    function clearSelect() {
        $('.intern-select').val([]).trigger('change');
    }

    $(document).ready(function() {
      $('.intern-select').select2();
    });
    
</script>