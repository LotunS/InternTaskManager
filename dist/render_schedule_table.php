<table class="table table-sm">
    <thead class="table-dark">
        <tr>
            <th></th>
            <th>From</th>
            <th>To</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($schedule as $day) { ?>
            <tr>
                <td>
                    <?= $day['schedule_day_of_week']; ?>
                    <input type="hidden" name="schedule_day[]" value="<?= $day['schedule_day_of_week']; ?>">
                </td>
                <td>
                    <input type="time" name="schedule_start_time[]" value="<?= $day['schedule_start_time']; ?>"
                        class="form-control form-control-sm">
                </td>
                <td>
                    <input type="time" name="schedule_end_time[]" value="<?= $day['schedule_end_time']; ?>"
                        class="form-control form-control-sm">
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>