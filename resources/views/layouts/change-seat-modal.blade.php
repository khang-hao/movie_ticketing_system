<div class="modal fade" id="changeSeatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="change-seat-form">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-chair me-2"></i> Change Seats</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="booking_id" id="change_booking_id">

                <div class="mb-2">
                    <label class="form-label small">User</label>
                    <input type="text" class="form-control" id="change_user_name" readonly>
                </div>

                <div class="mb-2">
                    <label class="form-label small">Current Seats</label>
                    <input type="text" class="form-control" id="change_current_seats" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label small">New Seats</label>
                    <input type="text" class="form-control" id="change_new_seats" name="seats"
                        placeholder="E.g. A01, A02" required>
                </div>

                <div class="form-text mt-2">
                    Enter seat codes separated by commas. Example: <code>A01,A02,B03</code>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i> Save
                </button>
            </div>
        </form>
    </div>
</div>
