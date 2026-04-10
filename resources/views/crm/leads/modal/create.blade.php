<div class="modal fade" id="add-lead">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Create Lead</h4>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form id="lead-store" enctype="multipart/form-data">
                            @csrf

                            <div class="row">

                                <div class="mb-3 col-md-3">
                                    <label class="form-label">Status <span class="text-danger">*</span> </label>
                                    <select name="status_id" id="status_id" class="form-control form-select" style="width:100%">
                                        @foreach($statuses as $status)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-md-3">
                                    <label class="form-label">Source <span class="text-danger">*</span></label>
                                    <select name="source_id" id="source_id" class="form-control form-select" style="width:100%">
                                        <option value="">Choose....</option>
                                        @foreach($sources as $source)
                                            <option value="{{ $source->id }}">{{ $source->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label class="form-label">Priority <span class="text-danger">*</span></label>
                                    <select name="priority_id" id="priority_id" class="form-control form-select" style="width:100%">
                                        @foreach($priorities as $priority)
                                            <option value="{{ $priority->id }}">{{ $priority->name }}</option>
                                        @endforeach
                                        
                                    </select>
                                </div>

                                <div class="mb-3 col-md-3">
                                    <label class="form-label">Assign To <span class="text-danger">*</span></label>
                                    <select name="agent_id" id="agent_id" class="form-control form-select" style="width:100%">
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <hr>


                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="full_name" id="full_name" class="form-control">
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Date & Time</label>
                                    <input type="date" name="date" id="date" class="form-control" value="{{ date('Y-m-d') }}">
                                </div> 

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" id="email" class="form-control">
                                </div>
                                
                               
                                
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="company_name" id="company_name" class="form-control">
                                </div>
                                
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone_number" id="phone_number" class="form-control">
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Other Phone Number</label>
                                    <input type="tel" name="other_phone_number" id="other_phone_number" class="form-control">
                                </div>


                                <div class="mb-3 col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" id="city" class="form-control">
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">State</label>
                                    <input type="text" name="state" id="state" class="form-control">
                                </div>
                                
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" id="address" class="form-control" rows="1"></textarea>
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="country" id="country" class="form-control">
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Lead Value</label>
                                    <input type="text" name="lead_value" id="lead_value" class="form-control">
                                </div>
                                
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control"></textarea>
                                </div>
                                    

                                <div class="mb-3 col-md-6" style="display: none">
                                    <label class="form-label">Custom 1</label>
                                    <input type="text" name="custom1" id="custom1" class="form-control">
                                </div>
                                
                                <div class="mb-3 col-md-6" style="display: none">
                                    <label class="form-label">Custom 2</label>
                                    <input type="text" name="custom2" id="custom2" class="form-control">
                                </div>
                                
                                <div class="mb-3 col-md-6" style="display: none">
                                    <label class="form-label">Custom 3</label>
                                    <input type="text" name="custom3" id="custom3" class="form-control">
                                </div>
                                
                                <div class="mb-3 col-md-6" style="display: none">
                                    <label class="form-label">Custom 4</label>
                                    <input type="text" name="custom4" id="custom4" class="form-control">
                                </div>
                              
                                {{-- <div class="mb-3 col-md-6">
                                    <label class="form-label">is Active</label>
                                    <select name="is_active" id="is_active" class="form-select form-control" style="width:100%">
                                        <option selected value="1" >Active</option>
                                        <option value="0">Inactive</option>
                                       
                                    </select>
                                </div> --}}
    
                            </div>
                        
                            <div class="modal-footer-btn">
                                <button type="button" class="btn btn-cancel me-2 btn-dark" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" id="submit-lead-store" class="btn btn-submit btn-primary">Create Lead</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>