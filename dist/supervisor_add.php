<form id="modal_form" method="post">
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? '';

        if (empty($id)) { ?>
            <div class="modal-header">
                <h5 class="modal-title">Add Supervisor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal_add_supervisor">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-6 mb-2">
                            <label class="form-label">Supervisor Name</label>
                            <input name="name" type="text" class="form-control" required>
                        </div>
                        <div class="col-12 col-sm-6 mb-2">
                            <label class="form-label">Supervisor Email</label>
                            <input name="email" type="email" class="form-control" required>
                        </div>
                        <div class="col-12 col-sm-6 mb-2">
                            <label class="form-label">Phone</label>
                            <input name="phone" type="tel" class="form-control" required>
                        </div>
                        <div class="col-12 col-sm-6 mb-2">
                            <label class="form-label">Role</label>
                            <select class="form-select" name="role_id" data-source="roles" required>
                            </select>
                        </div>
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
                    <button type="button" class="btn btn-warning confirm-action" data-action="add">Add Supervisor</button>
                    <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        <?php } else { ?>
            <div class="modal-header">
                <h5 class="modal-title">Edit Supervisor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal_edit_supervisor">
                <div class="card-body">
                    <input type="hidden" name="id">
                    <div class="row">
                        <div class="col-12 col-sm-6 mb-2">
                            <label class="form-label">Supervisor Name</label>
                            <input name="name" type="text" class="form-control" required>
                        </div>
                        <div class="col-12 col-sm-6 mb-2">
                            <label class="form-label">Supervisor Email</label>
                            <input name="email" type="email" class="form-control" required>
                        </div>
                        <div class="col-12 col-sm-6 mb-2">
                            <label class="form-label">Phone</label>
                            <input name="phone" type="tel" class="form-control" required>
                        </div>
                        <div class="col-12 col-sm-6 mb-2">
                            <label class="form-label">Role</label>
                            <select class="form-select" name="role_id" data-source="roles" required>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer mt-3">
                    <button type="submit" class="btn btn-warning confirm-action" data-action="add">Update</button>
                    <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
    <?php }
    }

    ?>
</form>