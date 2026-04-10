<form id="lead-update" enctype="multipart/form-data">
    @csrf
    @method('PUT') <!-- For PUT method -->
    <input type="hidden" name="id" id="lead_id"> <!-- Hidden field to store the lead ID -->
    <div class="row">   
        <div class="mb-3 col-md-3">
            <label for="edit_status_id" class="form-label">Status <span class="text-danger">*</span></label>
            <select name="status_id" id="edit_status_id" class="form-control select2" style="width:100%">
                <option value="">Choose....</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->id }}">{{ $status->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 col-md-3">
            <label for="edit_source_id" class="form-label">Source</label>
            <select name="source_id" id="edit_source_id" class="form-control select2" style="width:100%">
                <option value="">Choose....</option>
                @foreach($sources as $source)
                    <option value="{{ $source->id }}">{{ $source->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3 col-md-3">
            <label class="form-label">Priority <span class="text-danger">*</span></label>
            <select name="priority_id" id="edit_priority_id" class="form-control select2" style="width:100%">
                @foreach($priorities as $priority)
                    <option value="{{ $priority->id }}">{{ $priority->name }}</option>
                @endforeach
                
            </select>
        </div>

        <div class="mb-3 col-md-3">
            <label for="edit_agent_id" class="form-label">Assign To</label>
            <select name="agent_id" id="edit_agent_id" class="form-control select2" style="width:100%">
                <option value="">Choose....</option>
                @foreach($agents as $agent)
                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                @endforeach
            </select>
        </div>

        <hr>

        <div class="mb-3 col-md-6">
            <label for="edit_full_name" class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="full_name" id="edit_full_name" class="form-control">
        </div>

        <div class="mb-3 col-md-6">
            <label for="edit_date" class="form-label">Date & Time</label>
            <input type="date" name="date" id="edit_date" class="form-control" value="{{ date('Y-m-d') }}">
        </div> 

        <div class="mb-3 col-md-6">
            <label for="edit_email" class="form-label">Email</label>
            <input type="email" name="email" id="edit_email" class="form-control">
        </div>

        <div class="mb-3 col-md-6">
            <label for="edit_company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
            <input type="text" name="company_name" id="edit_company_name" class="form-control">
        </div>

        <div class="mb-3 col-md-6">
            <label for="edit_phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
            <input type="tel" name="phone_number" id="edit_phone_number" class="form-control">
        </div>

        <div class="mb-3 col-md-6">
            <label for="edit_other_phone_number" class="form-label">Other Phone Number</label>
            <input type="tel" name="other_phone_number" id="edit_other_phone_number" class="form-control">
        </div>

        <div class="mb-3 col-md-6">
            <label for="edit_city" class="form-label">City</label>
            <input type="text" name="city" id="edit_city" class="form-control">
        </div>

        <div class="mb-3 col-md-6">
            <label for="edit_state" class="form-label">State</label>
            <input type="text" name="state" id="edit_state" class="form-control">
        </div>

        <div class="mb-3 col-md-6">
            <label for="edit_address" class="form-label">Address</label>
            <textarea name="address" id="edit_address" class="form-control" rows="1"></textarea>
        </div>

        <div class="mb-3 col-md-6">
            <label for="edit_country" class="form-label">Country</label>
            <input type="text" name="country" id="edit_country" class="form-control">
        </div>

        <div class="mb-3 col-md-6">
            <label for="edit_lead_value" class="form-label">Lead Value</label>
            <input type="text" name="lead_value" id="edit_lead_value" class="form-control">
        </div>

        <div class="mb-3 col-md-12">
            <label for="edit_description" class="form-label">Description</label>
            <textarea name="description" id="edit_description" class="form-control"></textarea>
        </div>

        <div class="mb-3 col-md-6" style="display: none">
            <label for="edit_custom1" class="form-label">Custom 1</label>
            <input type="text" name="custom1" id="edit_custom1" class="form-control">
        </div>

        <div class="mb-3 col-md-6" style="display: none">
            <label for="edit_custom2" class="form-label">Custom 2</label>
            <input type="text" name="custom2" id="edit_custom2" class="form-control">
        </div>

        <div class="mb-3 col-md-6" style="display: none">
            <label for="edit_custom3" class="form-label">Custom 3</label>
            <input type="text" name="custom3" id="edit_custom3" class="form-control">
        </div>

        <div class="mb-3 col-md-6" style="display: none">
            <label for="edit_custom4" class="form-label">Custom 4</label>
            <input type="text" name="custom4" id="edit_custom4" class="form-control">
        </div>

        {{-- <div class="mb-3 ">
            <label class="col-form-label">Status</label>
            <select name="is_active" id="edit_is_active" class="form-select form-control" style="width:100%">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            
            </select>
        </div> --}}
    </div> 


  
    <div class="modal-footer-btn">
        <button type="button" class="btn btn-cancel me-2 btn-dark" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" id="submit-lead-update" class="btn btn-submit btn-primary">Update Lead</button>
    </div>
</form>