<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? ''; ?>

    <div class="modal-header">
        <h5 class="modal-title">Intern's Evaluation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <form method="POST" id="universal_form">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <div class="card-body">
                <div class="mb-2">
                    <label class="form-label">Strength</label>
                    <input name="strength" type="text" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label">Advice</label>
                    <input name="advice" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="completionRange" class="form-label">Target Completion %</label>
                    <div class="d-flex align-items-center gap-2">
                        <!-- Slider -->
                        <input name="completion" id="completionRange" type="range" class="form-range flex-grow-1"
                            min="0" max="100" step="1"
                            value="50"
                            oninput="completionNumber.value = this.value">

                        <!-- Number input -->
                        <input type="number" id="completionNumber" class="form-control" style="width: 70px;"
                            value="50"
                            min="0" max="100" step="1"
                            oninput="completionRange.value = this.value">
                    </div>
                    <small class="text-muted">Drag the slider or type a number (0–100%)</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <input name="notes" type="text" class="form-control">
                </div>
                <div class="mb-2">
                    <input name="eligible" value="1" type="checkbox" class="form-check-input">
                    <label class="form-check-label">Eligible for Hire?</label>
                </div>
            </div>
            <div class="modal-footer mt-3">
                <button type="submit" class="btn btn-warning confirm-action"
                    data-action="eval" data-type="intern">Update</button>
                <button type="button" class="btn float-end" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
        </form>
    </div>
<?php } ?>