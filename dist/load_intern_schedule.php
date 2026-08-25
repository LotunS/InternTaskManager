<?php
if (!isset($_GET['intern_id'])) {
    http_response_code(400);
    echo "Missing intern ID.";
    exit;
}

require 'connection.php';
require 'get_intern_by_id.php';
require 'get_schedule_by_id.php';
$intern_id = (int)$_GET['intern_id'];
$intern = get_intern($pdo, $intern_id);
$schedule = get_schedule($pdo, $intern_id);
?>

<!-- Modal content -->
<form method="POST" action="update_schedule.php">
    <input type="hidden" name="intern_id" value="<?= $intern_id?>">

    <div class="modal-header">
        <h5 class="mt-3"><?= htmlspecialchars($intern['intern_name'] ?? 'Intern') ?>'s Schedule</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body" id="modal_schedule">
        <div class="card-body">
            <?php require 'render_schedule_table.php'; ?>
        </div>
    </div>
    <div class="modal-footer mt-3">
        <button type="submit" class="btn btn-warning">Update</button>
        <button type="button" class="btn float-end" data-bs-dismiss="modal">Cancel</button>
    </div>
</form>