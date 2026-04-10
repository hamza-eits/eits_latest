
<div id="lead-activity-list" style="overflow-y: scroll; max-height: 400px;">
    {{-- route('lead-activity.render-list', ':lead_id') --}}
</div>


<form id="lead-activity-store" enctype="multipart/form-data">
    @csrf
    @method('POST') <!-- For PUT method -->
    <input type="hidden" name="lead_id" class="lead_id"> <!-- Hidden field to store the lead ID -->
    <div class="row">   
        <div class="mb-3 col-md-12">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" id="remarks" class="form-control"></textarea>
        </div>   
    </div> 
    <div class="modal-footer-btn">
        <button type="button" class="btn btn-cancel me-2 btn-dark" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" id="submit-lead-activity" class="btn btn-submit btn-primary">Create</button>
    </div>
</form>