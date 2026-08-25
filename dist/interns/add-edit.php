<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? ''; ?>
    <div class="modal-header">
        <?php if (!empty($id)) { ?>
            <h5 class="modal-title">Edit Intern</h5>
        <?php } else { ?>
            <h5 class="modal-title">Add Intern</h5>
        <?php } ?>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        <form method="POST" id="universal_form">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <!--begin::Body-->
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-12 col-md-6">
                        <div class="row g-3">
                            <div class="col-6 ">
                                <label class="form-label">Name</label>
                                <input name="name" type="text" class="form-control" required>
                            </div>
                            <div class="col-6 ">
                                <label class="form-label">Status</label>
                                <select class="form-select <?= isset($id) ? 'intern-status' : '' ?>" name="status_id"
                                    data-id="<?= htmlspecialchars($id) ?>" data-source="statuses">
                                </select>
                            </div>
                            <div class="col-6 ">
                                <label class="form-label">Start Date</label>
                                <input name="start_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-6 ">
                                <label class="form-label">End Date</label>
                                <input name="end_date" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-6 ">
                                <label class="form-label">Email</label>
                                <input name="email" type="email" class="form-control">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Department</label>
                                <select name="department_id" class="form-select" data-source="departments" required>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Supervisor</label>
                                <select name="supervisor_id" class="form-select" data-source="supervisors" required>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Target</label>
                                <textarea name="target" class="form-control"></textarea>
                            </div>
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
                                    <?php foreach ($days as $day) { ?>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="schedule_day[]" value="<?= $day ?>"
                                                    id="day_<?= $day ?>" onchange="toggleRow(this)">
                                                <label for="day_<?= $day ?>"><?= $day ?></label>
                                            </td>
                                            <td>
                                                <input type="time" name="schedule_start_time[<?= $day ?>]"
                                                    value="09:00:00" class="form-control form-control-sm" disabled>
                                            </td>
                                            <td>
                                                <input type="time" name="schedule_end_time[<?= $day ?>]"
                                                    value="17:00:00" class="form-control form-control-sm" disabled>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <div class="modal-footer mt-3">
                <?php if (!empty($id)) { ?>
                    <button type="submit" class="btn btn-warning"
                        data-action="edit" data-type="intern">Update</button>
                <?php } else { ?>
                    <button type="submit" class="btn btn-warning"
                        data-action="add" data-type="intern">Save</button>
                <?php } ?>
                <button type="button" class="btn float-end" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
            <!--end::Footer-->
        </form>
    </div>
<?php } ?>

<script>
    function toggleRow(checkbox) {
        const row = checkbox.closest("tr");
        const inputs = row.querySelectorAll('input[type="time"]');
        inputs.forEach(input => input.disabled = !checkbox.checked);
    }
</script>