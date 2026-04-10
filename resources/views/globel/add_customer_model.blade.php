<!-- Add Party -->
<div class="modal fade" id="globel-add-customer">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Create Customer</h4>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                        </button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form id="globel-add-customer-form" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name='type' value="business">
                            <input type="hidden" name='party_type' value="customer">
                            <div class="">
                                <div class="mb-3">
                                    <label class="form-label">Business Name</label>
                                    <input name="business_name" type="text" class="form-control">
                                </div>   
                            </div>
                            <div class="">
                                <div class="mb-3">
                                    <label class="form-label">Contact Person</label>
                                    <input name="contact_person" type="text" class="form-control">
                                </div>   
                            </div>
                            <div class="">
                                <div class="mb-3">
                                    <label class="form-label">Mobile</label>
                                    <input name="mobile" type="number" class="form-control">
                                </div>
                            </div>
                            <div class="">
                                <div class="mb-3">
                                    <label class="form-label">Alternate Number</label>
                                    <input name="alternate_number"  type="number" class="form-control">
                                </div>
                            </div>
                            <div class="">
                                <div class="mb-3">
                                    <label class="form-label">Landline</label>
                                    <input name="landline" type="number" class="form-control">
                                </div>
                            </div>
                            <div class="">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input name="email" type="text" class="form-control">
                                </div>
                            </div>
                            <div class="">
                                <div class="mb-3">
                                    <label class="form-label">City</label>
                                    <input name="city" type="text" class="form-control">
                                </div>
                            </div>
                    
                            <div class="">
                                <div class="mb-3">
                                    <label class="form-label">State</label>
                                    <input name="state" type="text" class="form-control">
                                </div>
                            </div>

                            <div class="modal-footer-btn text-end">
                                <button type="button" class="btn btn-cancel me-2 btn-dark"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit btn-primary">Create
                                    Customer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Add Party -->
<script>
$('#globel-add-customer-form').on('submit', function(e) {
    e.preventDefault();
    let createformData = new FormData(this);
    $.ajax({
        type: "POST",
        url: "{{ route('party.store') }}",
        dataType: 'json',
        contentType: false,
        processData: false,
        cache: false,
        data: createformData,
       
        success: function(response) {

            if (response.success == true) {
                $('#globel-add-customer').modal('hide');
                $('#globel-add-customer-form')[0].reset(); // Reset all form data
                location.reload();

                notyf.success({ message: response.message,duration: 3000});
            } else {
                notyf.error({ message: response.message,duration: 5000 });
            }
        },
        error: function(e) {

            notyf.error({ message: e.responseJSON.message,duration: 5000 });
        }
    });
});
</script>