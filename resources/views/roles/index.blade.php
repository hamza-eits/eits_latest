@extends('template.tmp')
@section('title', 'Roles Management')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h3 class="mb-sm-0 font-size-18">All Roles</h3>

                            <div class="page-title-right d-flex">
                                <div class="page-btn">
                                    <a href="{{ route('roles.create') }}" class="btn btn-added btn-primary">
                                        <i class="me-2"></i>Add New Role
                                    </a>
                                </div>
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
                                            <th>Name</th>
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

    <!-- Delete Role Modal -->
    <div class="modal fade" id="delete-role" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog custom-modal-two">
            <div class="modal-content">
                <div class="page-wrapper-new p-0">
                    <div class="content">
                        <div class="modal-header border-0 custom-modal-header">
                            <div class="page-title">
                                <h4>Delete Role</h4>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body custom-modal-body pt-3 pb-0">
                            <p class="text-center">Are you sure you want to delete this role?</p>
                        </div>
                        <div class="modal-footer-btn p-3 mt-2">
                            <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-submit shadow-sm btn-danger" id="submit-role-destroy">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script>
        let notyf = new Notyf({
            duration: 3000,
            position: { x: 'right', y: 'top' },
        });

        $(document).ready(function() {
            var table = $('#table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('roles.index') }}",
                columns: [
                    { data: 'id' },
                    { data: 'name' },
                    { data: 'action', orderable: false, searchable: false },
                ],
                order: [[0, 'desc']],
            });

            // Delete Role Submit
            $('#submit-role-destroy').click(function() {
                let role_id = $(this).data('id');
                var submit_btn = $(this);
                $.ajax({
                    type: 'DELETE',
                    url: "{{ route('roles.destroy', ':id') }}".replace(':id', role_id),
                    data: { _token: "{{ csrf_token() }}" },
                    beforeSend: function() {
                        submit_btn.prop('disabled', true).html('Processing...');
                    },
                    success: function(response) {
                        submit_btn.prop('disabled', false).html('Delete');
                        if(response.success == true){
                            $('#delete-role').modal('hide');
                            table.ajax.reload();
                            notyf.success({ message: response.message, duration: 3000 });
                        } else {
                            notyf.error({ message: response.message, duration: 5000 });
                        }
                    },
                    error: function(e) {
                        submit_btn.prop('disabled', false).html('Delete');
                        notyf.error({ message: e.responseJSON.message || 'An error occurred', duration: 5000 });
                    }
                });
            });
        });

        function deleteRole(id) {
            $('#delete-role').modal('show');
            $('#submit-role-destroy').data('id', id);
        }
    </script>
@endsection