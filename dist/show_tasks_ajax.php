<?php include 'connection.php';
include 'get_tasks_statuses.php';


if (isset($_POST['action']) && $_POST['action'] === 'show') {

    $stmt = $pdo->prepare(
        "SELECT * FROM tasks 
                JOIN priorities ON tasks.priority_id = priorities.priority_id
                JOIN departments ON tasks.task_department_id = departments.department_id
                JOIN task_statuses ON task_statuses.task_status_id = tasks.task_status_id
    ");
    $stmt->execute();
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

    <div class="table-responsive">
        <table id="tasks_table" class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th style="width: 10px">#</th>
                    <th>Name</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th>Department</th>
                    <th>Notes</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['task_id']) ?></td>
                        <td><?= htmlspecialchars($task['task_name']) ?></td>
                        <td><?= htmlspecialchars($task['priority_name']) ?></td>
                        <td>
                            <select class="task-status form-select w-auto" data-id="<?= $task['task_id'] ?>">
                                <?php foreach ($tasks_statuses as $status) { ?>
                                    <option value="<?= $status['task_status_id'] ?>"
                                        <?= $status['task_status_id'] == $task['task_status_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($status['task_status_name']) ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </td>
                        <td><?= htmlspecialchars($task['task_description']) ?></td>
                        <td><?= htmlspecialchars($task['department_name']) ?></td>
                        <td><?= htmlspecialchars($task['task_manager_notes']) ?></td>
                        <td style="white-space: nowrap;">
                            <button type="button" class="btn btn-icon btn-primary p-1 m-0 view" title="View" data-bs-toggle="modal"
                                value="<?= htmlspecialchars($task['task_id']) ?>">
                                <i class="fas fa-person-circle-plus"></i>
                            </button>
                            <button type="button" class="edit btn btn-icon btn-success p-1 m-0 " title="Edit" data-bs-toggle="modal"
                                value="<?= htmlspecialchars($task['task_id']) ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="delete btn btn-icon btn-danger p-1 m-0" title="Delete" value="<?= htmlspecialchars($task['task_id']) ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

            </tbody>
        </table>
    </div>

<?php } ?>