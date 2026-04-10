@extends('template.tmp')
@section('title', 'Jobs')

@section('content')

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h3 class="mb-sm-0 font-size-18">All Jobs</h3>

                            <div class="page-title-right d-flex">

                                {{-- <div class="page-btn">
                                    <a href="#" class="btn btn-added btn-primary" data-bs-toggle="modal" data-bs-target="#add-job"><i class="me-2"></i>Add New Brand</a>
                                </div>   --}}
                            </div>



                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">  

                        <div class="card">

                            <div class="card-body">
                                <table id="table" class="table table-striped table-sm " style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Customer</th>
                                            <th>BOQ</th>
                                            <th>Invoice</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Progress Status</th>
                                            <th>Completion Status</th>
                                            
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

      

    <!-- Delete Brand -->
        <div class="modal fade" id="delete-job">
            <div class="modal-dialog custom-modal-two">
                <div class="modal-content">
                    <div class="page-wrapper-new p-0">
                        <div class="content">
                            <div class="modal-header border-0 custom-modal-header">
                                <div class="page-title">
                                    <h4>Delete Brand</h4>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    
                                </button>
                            </div>
                            
                                <div class="modal-body custom-modal-body pt-3 pb-0">
                                    <p class="text-center">Are you sure you want to delete this job?</p>
                                </div>
                                <div class="modal-footer-btn p-3 mt-2">
                                    <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-submit shadow-sm btn-danger" id="submit-job-destroy">Delete</button>
                                </div>
                                
                        </div>
                    </div>
                </div>
            </div>
        </div>
     
    <!-- /Delete Brand -->

    <script>

        $(document).ready(function(e) {
            var table = $('#table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('job.index') }}",
                columns: [
                    { data: 'id' },
                    { data: 'customer' },
                    { data: 'boq_no' },
                    { data: 'sale_invoice_no' },
                    { data: 'start_date' },
                    { data: 'end_date' },
                    { data: 'jobStatus' },
                    { data: 'completionStatus' },
                   
                    { data: 'action', orderable: false, searchable: false },
                ],
                order: [[0, 'desc']],
            });

          
           

            $('#submit-job-destroy').click(function() {
                let brand_id = $(this).data('id');
                var submit_btn = $('#submit-job-destroy');

                $.ajax({
                    type: 'DELETE',
                    url: "{{ route('job.destroy', ':id') }}".replace(':id', brand_id), // Using route name
                    data: {
                        _token: "{{ csrf_token() }}" // Add CSRF token
                    },
                    beforeSend: function() {
                            submit_btn.prop('disabled', true);
                            submit_btn.html('Processing');
                        },
                    success: function(response) {
                        
                        submit_btn.prop('disabled', false).html('Delete Brand');  

                        if(response.success == true){
                            $('#delete-job').modal('hide'); 
                            table.ajax.reload();
                        
                            notyf.success({
                                message: response.message, 
                                duration: 3000
                            });
                        }else{
                            notyf.error({
                                message: response.message,
                                duration: 5000
                            });
                        }   
                    },
                    error: function(e) {
                        submit_btn.prop('disabled', false).html('Delete Brand');
                    
                        notyf.error({
                            message: e.responseJSON.message,
                            duration: 5000
                        });
                    }
                });
            });

        });

        // Handle the delete button click
       

        function editBrand(id) {
            $.get("{{ route('job.edit', ':id') }}".replace(':id', id), function(response) {
                $('#brand_id').val(response.id);
                $('#edit_name').val(response.name);
                $('#edit_is_active').val(response.is_active).trigger('change');              


                $('#edit-job').modal('show');
            }).fail(function(xhr) {
                alert('Error fetching job details: ' + xhr.responseText);
            });
        }

        function deleteBrand(id) {
            $('#submit-job-destroy').data('id', id);
            $('#delete-job').modal('show');
        }

    </script>

    <script>
        $(document).ready(function() {
            $('#table thead tr').clone(true).appendTo('#table thead');
            $('#table thead tr:eq(1) th').each(function(i) {
                var title = $(this).text();
                $(this).html('<input type="text" placeholder="  ' + title +
                    '"  class="form-control form-control-sm" />');


                // hide text field from any column you want too
                if (title == 'Action') {
                    $(this).hide();
                }





                $('input', this).on('keyup change', function() {
                    if (table.column(i).search() !== this.value) {
                        table
                            .column(i)
                            .search(this.value)
                            .draw();
                    }
                });

            });
            var table = $('#table').DataTable({
                orderCellsTop: true,
                fixedHeader: true,
                retrieve: true,
                paging: false

            });
        });
    </script>
@endsection

{{-- 
Brands

brand_id

editBrand
deleteBrand
job
Brand 
--}}