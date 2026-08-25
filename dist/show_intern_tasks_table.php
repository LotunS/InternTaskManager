<?php include 'connection.php';
include 'get_assigned_task_statuses.php';

if (isset($_POST['action']) && $_POST['action'] === 'show') {
    $intern = trim($_POST['intern']);

    $stmt = $pdo->prepare("SELECT 
        tasks.*,
        priorities.priority_name,
        ta.assigned_task_status_id,
        ta.task_estimated_end_date,
        ta.task_start_date,
        ta.task_end_date,
        s.assigned_task_status_name
    FROM tasks
    JOIN priorities ON tasks.priority_id = priorities.priority_id
    RIGHT JOIN task_assignments ta ON ta.task_id = tasks.task_id
    LEFT JOIN assigned_task_statuses s ON ta.assigned_task_status_id = s.assigned_task_status_id
    
    WHERE intern_id = ? ");
    $stmt->execute([$intern]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

    <div class="table-responsive">
        <table id="interns-tasks-table" class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th style="width: 10px">#</th>
                    <th>Name</th>
                    <th>Priority</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Starting Date</th>
                    <th>Estimated End Date</th>
                    <th>End Date</th>
                    <th>Notes</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task) { ?>
                    <tr>
                        <td><?= htmlspecialchars($task['task_id']) ?></td>
                        <td><?= htmlspecialchars($task['task_name']) ?></td>
                        <td><?= htmlspecialchars($task['priority_name']) ?></td>
                        <td><?= htmlspecialchars($task['task_description']) ?></td>
                        <td>
                            <select class="assigned-task-status form-select w-auto" data-task-id="<?= $task['task_id'] ?>"
                            data-intern-id="<?=$intern?>">
                                <?php foreach ($assigned_task_statuses as $status) { ?>
                                    <option value="<?= $status['assigned_task_status_id'] ?>"
                                        <?= $status['assigned_task_status_id'] == $task['assigned_task_status_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($status['assigned_task_status_name']) ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </td>
                        <td><?= htmlspecialchars($task['task_start_date']) ?></td>
                        <td><?= htmlspecialchars($task['task_estimated_end_date']) ?></td>
                        <td><?= htmlspecialchars($task['task_end_date']) ?></td>
                        <td><?= htmlspecialchars($task['task_manager_notes']) ?></td>
                        <td style="white-space: nowrap;">

                            <!-- <?php if ($status_display === 'On-going'): ?>
                                <button class="btn btn-icon btn-success btn-sm toggle-task-status me-1" title="Mark as Completed"
                                    value="<?= htmlspecialchars($task['task_id']) ?>" data-current-status="1"
                                    data-target-status="2">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn btn-icon btn-secondary btn-sm toggle-task-status" title="Set to Pending"
                                    value="<?= htmlspecialchars($task['task_id']) ?>" data-current-status="1"
                                    data-target-status="3">
                                    <i class="fas fa-pause"></i>
                                </button>
                            <?php elseif ($status_display === 'Completed'): ?>
                                <button class="btn btn-icon btn-warning btn-sm toggle-task-status" title="Set to On-going"
                                    value="<?= htmlspecialchars($task['task_id']) ?>" data-current-status="2"
                                    data-target-status="1">
                                    <i class="fas fa-play"></i>
                                </button>
                            <?php elseif ($status_display === 'Pending'): ?>
                                <button class="btn btn-icon btn-primary btn-sm toggle-task-status" title="Set to On-going"
                                    value="<?= htmlspecialchars($task['task_id']) ?>" data-current-status="3"
                                    data-target-status="1">
                                    <i class="fas fa-play"></i>
                                </button>
                            <?php endif; ?>

                            <?php if ($status_display === 'Overdue'): ?>
                                <button class="btn btn-icon btn-info btn-sm expand-deadline" title="Expand Deadline"
                                    value="<?= htmlspecialchars($task['task_id']) ?>">
                                    <i class="fas fa-clock"></i>
                                </button>
                            <?php endif; ?> -->

                            <button class="btn btn-icon btn-warning btn-sm remove-assignment" title="Remove Assignment"
                                value="<?= htmlspecialchars($task['task_id']) ?>">
                                <i class="fas fa-unlink"></i>
                            </button>
                            <button class="btn btn-icon btn-success btn-sm open-modal edit" data-action="add-edit"
                                value="<?= htmlspecialchars($task['task_id']) ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-icon btn-danger btn-sm delete"
                                value="<?= htmlspecialchars($task['task_id']) ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>


        </table>
    </div>

<?php } ?>

<script>


</script>