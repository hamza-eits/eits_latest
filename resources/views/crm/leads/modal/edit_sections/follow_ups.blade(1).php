
<div id="follow-up-list" style="overflow-y: scroll; max-height: 400px;">
    {{-- route('follow-up.render-list', ':lead_id') --}}
</div>


<form id="follow-up-store" enctype="multipart/form-data">
    @csrf
    @method('POST') <!-- For PUT method -->
    <input type="hidden" name="lead_id" class="lead_id"> <!-- Hidden field to store the lead ID -->
    <div class="row mt-4">   
        <div class="mb-3 col-md-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control">
        </div>   
        <div class="mb-3 col-md-3">
            <label class="form-label">Time</label>
            <input type="time" name="time" class="form-control">
        </div>   
        <div class="mb-3 col-md-6">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" class="form-control" rows="1" cols="1"></textarea>
        </div>   
        <div class="mb-3 col-md-12">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="2"></textarea>
        </div>
    </div> 
    <div class="modal-footer-btn">
        <button type="button" class="btn btn-cancel me-2 btn-dark" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" id="submit-follow-up" class="btn btn-submit btn-primary">Create</button>
    </div>
</form>