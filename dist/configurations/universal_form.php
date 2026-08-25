<div class="modal-content">
    <form id="configForm">
        <div class="modal-header">
            <h5 id="modalTitle" class="modal-title"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="record_id" name="id">
            <div class="mb-3">
                <label class="form-label" id="label_name"></label>
                <input type="text" id="record_name" name="name" class="form-control" required>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-warning" type="submit">Save</button>
            <button class="btn" data-bs-dismiss="modal">Cancel</button>
        </div>
    </form>
</div>