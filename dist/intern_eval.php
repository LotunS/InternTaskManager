<form id="modal_form" method="post">
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? ''; ?>
        
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

        <div class="modal-header">
            <h5 class="modal-title">Intern's Evaluation</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modal_intern_evaluation">
            <div class="card-body">
                <div class="mb-2">
                    <label class="form-label">Evaluation</label>
                    <input name="evaluation" type="text" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label">Guidance</label>
                    <input name="guidance" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="completionRange" class="form-label">Target Completion %</label>
                    <div class="d-flex align-items-center gap-2">
                        <!-- Slider -->
                        <input name="completion" id="completionRange" type="range" class="form-range flex-grow-1"
                            min="0" max="100" step="1" oninput="completionNumber.value = this.value">

                        <!-- Number input -->
                        <input type="number" id="completionNumber" class="form-control" style="width: 70px;" min="0"
                            max="100" step="1" oninput="completionRange.value = this.value">
                    </div>
                    <small class="text-muted">Drag the slider or type a number (0–100%)</small>
                </div>

                <div class="mb-2">
                    <label class="form-label">Notes</label>
                    <input name="notes" type="text" class="form-control">
                </div>
            </div>
            <div class="modal-footer mt-3">
                <button type="button" class="btn btn-warning confirm-action" data-action="eval">Update</button>
                <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    <?php }

    ?>
</form>
