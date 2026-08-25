<?php
include 'connection.php';
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT intern_id FROM task_assignments WHERE task_id = ?");
$stmt->execute([$id]);
$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
$intern_ids = array_column($assignments, 'intern_id');

$department_sql = $pdo->prepare("SELECT task_department_id FROM tasks WHERE task_id = ?");
$department_sql->execute([$id]);
$department_id = $department_sql->fetch(PDO::FETCH_ASSOC)['task_department_id'];

$interns_sql = $pdo->prepare("SELECT * FROM interns WHERE intern_department_id = ?");
$interns_sql->execute([$department_id]);
$interns = $interns_sql->fetchAll(PDO::FETCH_ASSOC);
?>

<input type="hidden" id="edit_task_id" value="<?= $id ?>">

<div class="card-body">
    <div class="mb-2">
            <label class="form-label">Assign to Interns</label>
            <select id="edit_task_interns" name="intern_ids[]" class="form-select" multiple>
                <?php foreach ($interns as $intern){ ?>
                <option value="<?= $intern['intern_id'] ?>" <?= in_array($intern['intern_id'], $intern_ids) ? 'selected' : '' ?> ><?= $intern['intern_name'] ?></option>
                <?php } ?>
            </select>
             <button type="button" class="btn btn-sm btn-outline-secondary mt-2 float-end" onclick="clearSelect()">Clear Selection</button>
        </div>
</div>
<!--end::Body-->
<!--begin::Footer-->
<div class="modal-footer mt-3">
    <button type="button" class="btn btn-warning" id="edit_assign_task_btn" value="">Update</button>
    <button type="button" class="btn float-end" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
</div>
<!--end::Footer-->