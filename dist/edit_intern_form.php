<?php
include 'departments_repository.php';
$departments = get_departments($pdo);
include 'supervisors_repository.php';
$supervisors = get_supervisors($pdo);
include 'get_intern_statuses.php';
include 'get_schedule_by_id.php';
$intern_schedule = get_schedule($pdo, $intern['intern_id']);
// var_dump($intern_schedule);
?>




<div class="modal-header">
    <h5 class="modal-title">Edit Intern</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<!--begin::Body-->
<div class="modal-body" id="modal_edit_intern">
    <form method="POST" action="edit_intern_action.php">
        <input type="hidden" name="id" value="<?= htmlspecialchars($intern['intern_id']) ?>">
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-6">
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label class="form-label">Name</label>
                            <input name="name" type="text" class="form-control"
                                value="<?= htmlspecialchars($intern['intern_name']) ?>" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="intern_select_status">
                                <?php
                                foreach ($intern_statuses as $intern_status) { ?>
                                    <option <?= ($intern_status['intern_status_id'] === $intern['intern_status_id']) ? 'selected' : '' ?> value="<?= $intern_status['intern_status_id'] ?>"><?= $intern_status['intern_status_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-6 mb-2">
                            <label class="form-label">Start Date</label>
                            <input name="start_date" type="date" class="form-control"
                                value="<?= htmlspecialchars($intern['intern_start_date']) ?>">
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">End Date</label>
                            <input name="end_date" type="date" class="form-control"
                                value="<?= htmlspecialchars($intern['intern_end_date']) ?>">
                        </div>

                        <div class="col-6 mb-2">
                            <label class="form-label">Email</label>
                            <input name="email" type="email" class="form-control"
                                value="<?= htmlspecialchars($intern['intern_email']) ?>" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" pattern="[0-9+()\- ]*" class="form-control"
                                value="<?= htmlspecialchars($intern['intern_phone']) ?>" required>
                        </div>

                        <div class="col-6 mb-2">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select" required>
                                <?php foreach ($departments as $department): ?>
                                    <option value="<?= $department["department_id"] ?>"
                                        <?= $department["department_id"] == $intern["intern_department_id"] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($department["department_name"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Supervisor</label>
                            <select name="supervisor_id" class="form-select" required>
                                <?php foreach ($supervisors as $supervisor): ?>
                                    <option value="<?= $supervisor['user_id'] ?>"
                                        <?= $supervisor['user_id'] == $intern['intern_supervisor_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($supervisor['user_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Target</label>
                        <textarea name="target"
                            class="form-control"><?= htmlspecialchars($intern['intern_target']) ?></textarea>
                    </div>
                </div>
                <?php
                $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
                ?>
                <div class="col-sm-12 col-md-6">
                    <label class="form-label">Schedule</label>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Day</th>
                                    <th>From</th>
                                    <th>To</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $days_map = [];
                                foreach ($intern_schedule as $row) {
                                    $days_map[$row['schedule_day_of_week']] = $row;
                                }
                                foreach ($days as $day) {
                                    $checked = isset($days_map[$day]) ? 'checked' : '';
                                    $start   = $days_map[$day]['schedule_start_time'] ?? '09:00:00';
                                    $end     = $days_map[$day]['schedule_end_time'] ?? '17:00:00';
                                ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="schedule_day[]" value="<?= $day ?>"
                                                id="day_<?= $day ?>" <?= $checked ?> onchange="toggleRow(this)">
                                            <label for="day_<?= $day ?>"><?= $day ?></label>
                                        </td>

                                        <td>
                                            <input type="time" name="schedule_start_time[<?= $day ?>]"
                                                value="<?= $start ?>" class="form-control form-control-sm" <?= $checked ? '' : 'disabled' ?>>
                                        </td>
                                        <td>
                                            <input type="time" name="schedule_end_time[<?= $day ?>]"
                                                value="<?= $end ?>" class="form-control form-control-sm" <?= $checked ? '' : 'disabled' ?>>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer mt-3">
            <button type="submit" class="btn btn-warning">Update</button>
            <button type="button" class="btn float-end" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
        </div>
        <!--end::Footer-->
    </form>
</div>
<!--end::Body-->

<!--begin::Footer-->


<script>
    function toggleRow(checkbox) {
        const row = checkbox.closest("tr");
        const inputs = row.querySelectorAll('input[type="time"]');
        inputs.forEach(input => input.disabled = !checkbox.checked);
    }
</script>