<div class="modal fade" id="followupModal" tabindex="-1">
    <div class="modal-dialog custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Edit Follow-up</h4>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        
                        <!-- Top Info -->
                        <div class="alert alert-light border mb-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-1">
                                        <strong>Customer:</strong> <span id="f_customer_name" class="text-primary">-</span>
                                    </div>
                                    <div class="mb-1">
                                        <strong>Phone:</strong> <span id="f_phone">-</span>
                                    </div>
                                    <div class="mb-1 d-none">
                                        <strong>Branch:</strong> <span id="f_branch">-</span>
                                    </div>
                                    <div class="mb-1">
                                        <strong>Agent:</strong> <span id="f_agent">-</span>
                                    </div>
                                    <div class="mb-1">
                                        <strong>Lead:</strong>
                                        <a href="#" id="f_lead_link" target="_blank">View Lead</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form id="followupForm">
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" id="f_date" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Remarks</label>
                                <textarea class="form-control" id="f_remarks" rows="3" placeholder="What was discussed?"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control" id="f_notes" rows="3" placeholder="Internal notes..."></textarea>
                            </div>

                            <div class="modal-footer-btn">
                                <button type="button" class="btn btn-cancel me-2 btn-dark" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit btn-primary">Save Changes</button>
                            </div>
                            <input type="hidden" id="current_followup_id">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
