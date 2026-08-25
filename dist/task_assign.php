<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $intern_id = $_POST['intern_id'] ?? '';
    
    if (empty($intern_id)) {
        echo '<div class="alert alert-danger">No intern selected.</div>';
        exit;
    }    
    $department_stmt = $pdo->prepare("SELECT d.department_id
    FROM departments d
    JOIN interns i ON i.intern_department_id = d.department_id
    WHERE i.intern_id = ?");
    $department_stmt->execute([$intern_id]);
    $department_id = $department_stmt->fetch(PDO::FETCH_ASSOC)['department_id'];

    // Get all available tasks that are not assigned to this intern which are in the department
    $stmt = $pdo->prepare("SELECT t.task_id, t.task_name, t.task_description, p.priority_name
        FROM tasks t
        JOIN priorities p ON t.priority_id = p.priority_id
        JOIN departments d ON t.task_department_id = d.department_id
        WHERE t.task_id NOT IN (
            SELECT task_id FROM task_assignments WHERE intern_id = ?
        ) AND t.task_department_id = ?
        ORDER BY t.task_name
    ");
    $stmt->execute([$intern_id, $department_id]);
    $available_tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get intern name
    $stmt = $pdo->prepare("SELECT intern_name FROM interns WHERE intern_id = ?");
    $stmt->execute([$intern_id]);
    $intern = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <div class="modal-header">
        <h5 class="modal-title">Assign Tasks to <?= htmlspecialchars($intern['intern_name']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <form id="assign_tasks_form">
            <input type="hidden" name="intern_id" value="<?= htmlspecialchars($intern_id) ?>">
            
            <?php if (empty($available_tasks)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    All available tasks are already assigned to this intern.
                </div>
            <?php else: ?>
                <div class="mb-3">
                    <label class="form-label">Select Tasks to Assign:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAllTasks">
                        <label class="form-check-label" for="selectAllTasks">
                            <strong>Select All</strong>
                        </label>
                    </div>
                </div>
                
                <div class="task-list" style="max-height: 300px; overflow-y: auto;">
                    <?php foreach ($available_tasks as $task): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input task-checkbox" type="checkbox" 
                                   name="selected_tasks[]" 
                                   value="<?= htmlspecialchars($task['task_id']) ?>" 
                                   id="task_<?= htmlspecialchars($task['task_id']) ?>">
                            <label class="form-check-label" for="task_<?= htmlspecialchars($task['task_id']) ?>">
                                <strong><?= htmlspecialchars($task['task_name']) ?></strong>
                                <br>
                                <small class="text-muted">
                                    Priority: <?= htmlspecialchars($task['priority_name']) ?>
                                    <?php if (!empty($task['task_description'])): ?>
                                        <br><?= htmlspecialchars(substr($task['task_description'], 0, 100)) ?>
                                        <?= strlen($task['task_description']) > 100 ? '...' : '' ?>
                                    <?php endif; ?>
                                </small>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </form>
    </div>
    <div class="modal-footer">
        <?php if (!empty($available_tasks)): ?>
            <button type="button" class="btn btn-warning confirm-assign">Assign Selected Tasks</button>
        <?php endif; ?>
        <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
    </div>

    <script>
        // Select all functionality
        document.getElementById('selectAllTasks').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.task-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
        
        // Update select all when individual checkboxes change
        document.querySelectorAll('.task-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const allCheckboxes = document.querySelectorAll('.task-checkbox');
                const selectAllCheckbox = document.getElementById('selectAllTasks');
                const checkedCheckboxes = document.querySelectorAll('.task-checkbox:checked');
                
                selectAllCheckbox.checked = checkedCheckboxes.length === allCheckboxes.length;
                selectAllCheckbox.indeterminate = checkedCheckboxes.length > 0 && checkedCheckboxes.length < allCheckboxes.length;
            });
        });
    </script>
<?php } ?>
