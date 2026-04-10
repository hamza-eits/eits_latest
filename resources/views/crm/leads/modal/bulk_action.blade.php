<div class="modal fade" id="bulk-action">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Bulk Action</h4>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form id="bulk-action-from" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                <div class="mb-3 col-md-4">
                                    <label class="form-label">Assign To</label>
                                    <select name="agent_id" id="bulk_action_agent_id" class="form-control select2" style="width:100%">
                                        <option value="">Choose....</option>
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label">Status <span class="text-danger">*</span> </label>
                                    <select name="status_id" id="bulk_action_status_id" class="form-control select2" style="width:100%">
                                        <option value="">Choose....</option>
                                        @foreach($statuses as $status)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-md-4">
                                    <label class="form-label">Source</label>
                                    <select name="source_id" id="bulk_action_source_id" class="form-control select2" style="width:100%">
                                        <option value="">Choose....</option>
                                        @foreach($sources as $source)
                                            <option value="{{ $source->id }}">{{ $source->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

    
                            </div>
                        
                            <div class="modal-footer-btn">
                                <button type="button" class="btn btn-cancel me-2 btn-dark" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" id="submit-bulk-action-btn" class="btn btn-submit btn-primary">Apply</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>