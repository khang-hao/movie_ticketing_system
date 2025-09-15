{{-- Author: Ng Khang Hao --}}
<div class="modal fade" id="adjustModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="adjust-form">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-stars me-2"></i> Adjust Reward Points</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="user_id" id="adjust_user_id">
                <input type="hidden" name="point_id" id="point_id">
                <input type="hidden" id="adjust_user_balance_raw" value="0">

                <div class="mb-2">
                    <label class="form-label small">User</label>
                    <input type="text" class="form-control" id="adjust_user_name" readonly>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small">Current Balance</label>
                        <input type="text" class="form-control" id="adjust_user_balance" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Adjustment</label>
                        <input type="number" class="form-control" id="adjust_adjustment" name="adjustment"
                            placeholder="+100 or -50" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Adjusted Balance</label>
                        <input type="text" class="form-control" id="adjust_result" value="0" readonly>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label small">Reason</label>
                    <input type="text" class="form-control" name="reason"
                        placeholder="Promotion / Manual correction">
                </div>

                <div class="form-text mt-2">
                    Adjusted balance = <code>current + adjustment</code>. The result will not go below 0.
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
                <button class="btn btn-warning" type="button" id="adjust_clear_btn"><i
                        class="bi bi-eraser me-1"></i> Clear (Set to 0)</button>
                <button class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i> Save</button>
            </div>
        </form>
    </div>
</div>