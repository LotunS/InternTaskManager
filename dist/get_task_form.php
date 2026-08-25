<?php
include 'connection.php';
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE task_id = ?");
$stmt->execute([$id]);
$task = $stmt->fetch();
?>

<?php
include 'priorities_repository.php';
$priorities = get_priorities($pdo);
?>

<input type="hidden" id="edit_task_id" value="<?= $id ?>">

<div class="card-body">
    <div class="mb-2">
        <label class="form-label">Name</label>
        <input id="edit_task_name" type="text" class="form-control" value="<?= htmlspecialchars($task['task_name']) ?>"
            required>
    </div>
    <div class="mb-2">
        <label class="form-label">Priority</label>
        <select id="edit_task_priority" class="form-select">
            <?php
            foreach ($priorities as $priority) { ?>
                <option <?= ($priority['priority_id'] === $task['priority_id']) ? 'selected' : '' ?>
                    value="<?= $priority['priority_id'] ?>"><?= $priority['priority_name'] ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="mb-2">
        <label class="form-label">Description</label>
        <textarea id="edit_task_description"
            class="form-control"> <?= htmlspecialchars($task['task_description']) ?></textarea>
    </div>
    <div class="mb-2">
        <label class="form-label">Notes</label>
        <textarea id="edit_task_notes"
            class="form-control"> <?= htmlspecialchars($task['task_manager_notes']) ?></textarea>
    </div>
</div>
<!--end::Body-->
<!--begin::Footer-->
<div class="modal-footer mt-3">
    <button type="button" class="btn btn-warning" id="edit_task_btn">Update</button>
    <button type="button" class="btn float-end" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
</div>
<!--end::Footer-->