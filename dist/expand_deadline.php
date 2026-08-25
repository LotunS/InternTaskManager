<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'] ?? '';
    $intern_id = $_POST['intern_id'] ?? '';
    
    if (empty($task_id) || empty($intern_id)) {
        echo '<div class="alert alert-danger">Invalid request.</div>';
        exit;
    }
    
    // Get task information
    $stmt = $pdo->prepare("
        SELECT t.task_name, ta.task_duration, ta.status_id
        FROM tasks t
        JOIN task_assignments ta ON t.task_id = ta.task_id
        WHERE t.task_id = ? AND ta.intern_id = ?
    ");
    $stmt->execute([$task_id, $intern_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$task) {
        echo '<div class="alert alert-danger">Task not found.</div>';
        exit;
    }
    
    $current_deadline = $task['task_duration'] ? date('Y-m-d', strtotime($task['task_duration'])) : '';
    ?>

    <div class="modal-header">
        <h5 class="modal-title">Expand Deadline for "<?= htmlspecialchars($task['task_name']) ?>"</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <form id="expand_deadline_form">
            <input type="hidden" name="task_id" value="<?= htmlspecialchars($task_id) ?>">
            <input type="hidden" name="intern_id" value="<?= htmlspecialchars($intern_id) ?>">
            
            <div class="mb-3">
                <label class="form-label">Current Deadline:</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($current_deadline) ?>" readonly>
            </div>
            
            <div class="mb-3">
                <label for="new_deadline" class="form-label">New Deadline:</label>
                <input type="date" class="form-control" id="new_deadline" name="new_deadline" 
                       min="<?= date('Y-m-d') ?>" required>
                <div class="form-text">Please select a date hat in the future.</div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">New Status:</label>
                <select class="form-select" name="new_status" required>
                    <option value="1">On-going</option>
                    <option value="3">Pending</option>
                </select>
                <div class="form-text">Select the status to set after expanding the deadline.</div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary confirm-expand-deadline">Expand Deadline</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    </div>

    <script>
        // Set minimum date to today
        document.getElementById('new_deadline').min = new Date().toISOString().split('T')[0];
    </script>
<?php } ?>
