<form id="modal_form" method="post">
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? ''; ?>

        <div class="modal-header">
            <h5 class="modal-title">Change Password</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modal_supervisor_edit_password">
            <div class="card-body">
                <div class="row">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                    <div class="col-12 col-sm-6 mb-2">
                        <label class="form-label">Password</label>
                        <input name="password" type="password" class="form-control" required>
                    </div>
                    <div class="col-12 col-sm-6 mb-2">
                        <label class="form-label">Confirm Password</label>
                        <input name="confirm_password" type="password" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer mt-3">
                <button type="button" class="btn btn-warning confirm-action" data-action="edit_password">Update</button>
                <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    <?php }

    ?>
</form>