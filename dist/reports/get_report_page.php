<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report'])) {
    $report_type = trim($_POST['report']); ?>
    <form method="POST" id="universal_form">
        <div class="row gap-3">
            <div class="col-4 align-items-center d-flex gap-2">
                <label class="form-label m-0">From</label>
                <input type="date" name="from_date" class="form-control" value="<?= date('Y-m-d') ?>">
                <label class="form-label m-0">To</label>
                <input type="date" name="to_date" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <?php if ($report_type === 'intern') { ?>
                <div class="col-9 align-items-center d-flex gap-2">
                    <label class="form-label m-0">Intern Filter</label>
                    <select name="intern_status" id="internStatusSelect" class="form-select border-secondary"
                        data-source="intern_statuses"
                        style="max-width: 10rem;">
                    </select>
                    <label class="form-label m-0">Intern</label>
                    <select name="intern_id" id="internSelect" class="form-select border-secondary"
                        style="max-width: 10rem;">
                    </select>
                    <label class="form-label m-0">Tasks Filter</label>
                    <select name="assigned_task_status_id" id="assignedTaskStatusSelect" class="form-select border-secondary"
                        data-source="assigned_task_statuses"
                        style="max-width: 10rem;">
                    </select>
                    <input name="include_evaluation" value="1" type="checkbox" class="form-check-input m-0">
                    <label class="form-check-label m-0">Include Evaluation</label>
                    <button type="submit" class="btn btn-success"
                        data-action="create" data-type="intern">
                        Create
                    </button>
                </div>
            <?php } else if ($report_type === 'evaluation') { ?>
                <div class="col-9 align-items-center d-flex gap-2">
                    <label class="form-label m-0">Departments</label>
                    <select name="department" id="departmentsSelect" class="form-select border-secondary"
                        data-source="departments"
                        style="max-width: 10rem;">
                    </select>
                    <label class="form-label m-0">Score</label>
                    <input type="number" name="from_score" class="form-control" style="width: 70px;"
                        value="50"
                        min="0" max="100" step="1">
                    -
                    <input type="number" name="to_score" class="form-control" style="width: 70px;"
                        value="100"
                        min="0" max="100" step="1">
                    <button type="submit" class="btn btn-success"
                        data-action="create" data-type="evaluation">
                        Create
                    </button>
                </div>
            <?php } else if ($report_type === 'department') { ?>
                <div class="col-9 align-items-center d-flex gap-2">
                    <button type="submit" class="btn btn-success"
                        data-action="create" data-type="department">
                        Create
                    </button>
                </div>
            <?php } else if ($report_type === 'supervisor') { ?>
                <div class="col-9 align-items-center d-flex gap-2">
                    <label class="form-label m-0">Supervisors</label>
                    <select name="supervisor" id="supervisorsSelect" class="form-select border-secondary"
                        data-source="supervisors"
                        style="max-width: 10rem;">
                    </select>
                    <button type="submit" class="btn btn-success"
                        data-action="create" data-type="supervisor">
                        Create
                    </button>
                </div>
            <?php } ?>
        </div>
    </form>
<?php }
