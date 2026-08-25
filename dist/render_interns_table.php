<?php
foreach ($interns as $intern) {
?>
    <tr class="align-middle">
        <td>
            <input type="checkbox" class="select-intern" name="selected_interns[]" value="<?= $intern['intern_id'] ?>">
        </td>
        <td><?= $intern['intern_id']; ?></td>
        <td><?= $intern['intern_name']; ?></td>
        <td><?= $intern['intern_email']; ?></td>
        <td><?= $intern['intern_phone']; ?></td>
        <td><?= $intern['intern_start_date']; ?></td>
        <td><?= $intern['intern_end_date']; ?></td>
        <td><?= $intern['department_name']; ?></td>
        <td><?= $intern['intern_target']; ?></td>
        <td><?= $intern['user_name']; ?></td>
        <td>
            <select class="intern-status form-select w-auto" data-id="<?= $intern['intern_id'] ?>">
                <?php foreach ($intern_statuses as $status){ ?>
                <option value="<?= $status['intern_status_id'] ?>"
                        <?= $status['intern_status_id'] == $intern['intern_status_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($status['intern_status_name']) ?>
                </option>
            <?php }?>
            </select>
        </td>

        <td style="white-space: nowrap;">
            <button type="button" class="btn btn-icon btn-primary p-1 m-0 open-modal eval" data-action="eval"
                title="DoneInfo" value=<?= $intern['intern_id'] ?>>
                <i class="fas fa-circle-info"></i>
            </button>
            <!-- <button type="button" class="btn btn-icon btn-primary p-1 m-0 view" title="View" data-bs-toggle="modal"
                data-bs-target="#view_schedule" data-bs-id=<?= $intern['intern_id'] ?>>
                <i class="fas fa-calendar"></i>
            </button> -->
            <button type="button" class="btn btn-icon btn-success p-1 m-0 edit" title="Edit" data-bs-toggle="modal"
                data-bs-target="#edit_intern_modal" data-bs-id="<?= $intern['intern_id'] ?>">
                <i class="fas fa-edit"></i>
            </button>
            <form action="delete_intern.php" method="POST" style="display:inline-block"
                onsubmit="return confirm('Are you sure you want to delete this intern?');">
                <input type="hidden" name="id" value="<?= $intern['intern_id'] ?>">
                <button type="submit" class="btn btn-icon btn-danger p-1 m-0 delete" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </td>
    </tr>
<?php } ?>

<script>
    document.getElementById('selectAllInterns').addEventListener('change', function() {
        document.querySelectorAll('.select-intern').forEach(cb => cb.checked = this.checked);
    });
</script>

<script>
    const select = document.getElementById('add_task_interns');
    const selectAll = document.getElementById('selectAllInterns');
    const checkboxes = document.querySelectorAll('.select-intern');

    function syncCheckboxToSelect(checkbox) {
        const option = Array.from(select.options).find(opt => opt.value === checkbox.value);
        if (option) option.selected = checkbox.checked;

        if (!checkbox.checked) {
            selectAll.checked = false;
        } else {
            if (Array.from(checkboxes).every(cb => cb.checked)) {
                selectAll.checked = true;
            }
        }
    }

    function syncSelectToCheckboxes() {
        const selectedValues = Array.from(select.selectedOptions).map(opt => opt.value);
        checkboxes.forEach(cb => {
            cb.checked = selectedValues.includes(cb.value);
        });

        selectAll.checked = checkboxes.length > 0 && Array.from(checkboxes).every(cb => cb.checked);
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', () => syncCheckboxToSelect(cb));
    });

    selectAll.addEventListener('change', function() {
        const checked = this.checked;
        checkboxes.forEach(cb => {
            cb.checked = checked;
            syncCheckboxToSelect(cb);
        });
    });

    select.addEventListener('change', syncSelectToCheckboxes);
</script>