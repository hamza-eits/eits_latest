@extends('template.tmp')
@section('title', 'All Purchase Invoice Returns')

@section('content')

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h3 class="mb-sm-0 font-size-18">All Purchase Invoice Returns</h3>

                            <div class="page-title-right d-flex">

                                <div class="page-btn d-none">
                                    <a href="{{ route('purchase-invoice-return.create') }}" class="btn btn-added btn-primary"><i class="bx bx-plus"></i> Purchase Return</a>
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
                                            <th>Date</th>
                                            <th>Invoice No</th>
                                            <th>Supplier</th>
                                            <th>Total Qty</th>
                                            <th>Total Amount</th>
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


     
     <!-- Delete Item -->
        <div class="modal fade" id="delete-purchase-invoice-return">
            <div class="modal-dialog custom-modal-two">
                <div class="modal-content">
                    <div class="page-wrapper-new p-0">
                        <div class="content">
                            <div class="modal-header border-0 custom-modal-header">
                                <div class="page-title">
                                    <h4>Delete Item</h4>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    
                                </button>
                            </div>
                            
                                <div class="modal-body custom-modal-body pt-3 pb-0">
                                    <p class="text-center">Are you sure you want to delete this purchase-invoice-return?</p>
                                </div>
                                <div class="modal-footer-btn p-3 mt-2">
                                    <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-submit shadow-sm btn-danger" id="submit-purchase-invoice-return-destroy">Delete</button>
                                </div>
                                
                        </div>
                    </div>
                </div>
            </div>
        </div>
     
    <!-- /Delete Item -->

     <!-- Post Item -->
        <div class="modal fade" id="post-purchase-invoice-return">
            <div class="modal-dialog custom-modal-two">
                <div class="modal-content">
                    <div class="page-wrapper-new p-0">
                        <div class="content">
                            <div class="modal-header border-0 custom-modal-header">
                                <div class="page-title">
                                    <h4>Post Purchase Invoice</h4>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    
                                </button>
                            </div>
                            
                                <div class="modal-body custom-modal-body pt-3 pb-0">
                                    <p class="text-center">Are you sure you want to post this purchase invoice?</p>
                                </div>
                                <div class="modal-footer-btn p-3 mt-2">
                                    <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-submit shadow-sm btn-success" id="submit-purchase-invoice-return-post">Post</button>
                                </div>
                                
                        </div>
                    </div>
                </div>
            </div>
        </div>
     
    <!-- /Post Item -->


 


    <!-- END: Content-->

    <script>

        $(document).ready(function() {
            var table = $('#table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('purchase-invoice-return.index') }}",
                columns: [
                    { data: 'id' },
                    { data: 'date' },
                    { data: 'invoice_no' },
                    { data: 'supplier_name' },
                    { data: 'total_quantity' },
                    { data: 'grand_total' },
                    { data: 'action', orderable: false, searchable: false },
                ],
                invoice: [[0, 'desc']],
            });

          
           
            $('#submit-purchase-invoice-return-destroy').click(function() {
                let item_id = $(this).data('id');
                var submit_btn = $('#submit-purchase-invoice-return-destroy');

                $.ajax({
                    type: 'DELETE',
                    url: "{{ route('purchase-invoice-return.destroy', ':id') }}".replace(':id', item_id), // Using route name
                    data: {
                        _token: "{{ csrf_token() }}" // Add CSRF token
                    },
                    beforeSend: function() {
                            submit_btn.prop('disabled', true);
                            submit_btn.html('Processing');
                        },
                    success: function(response) {
                        
                        submit_btn.prop('disabled', false).html('Delete Item');  

                        if(response.success == true){
                            $('#delete-purchase-invoice-return').modal('hide'); 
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
                        submit_btn.prop('disabled', false).html('Delete Item');
                    
                        notyf.error({
                            message: e.responseJSON.message,
                            duration: 5000
                        });
                    }
                });
            });

            $('#submit-purchase-invoice-return-post').click(function (){
                let id = $(this).data('id');
                var submit_btn = $('#submit-purchase-invoice-return-post');

                $.ajax({
                    type: 'POST',
                    url: "{{ route('purchase-invoice-return.posting', ':id') }}".replace(':id', id), // Using route name
                    data: {
                        _token: "{{ csrf_token() }}" // Add CSRF token
                    },
                    beforeSend: function() {
                            submit_btn.prop('disabled', true);
                            submit_btn.html('Processing');
                        },
                    success: function(response) {
                        
                        submit_btn.prop('disabled', false).html('Post');  

                        if(response.success == true){
                            $('#post-purchase-invoice-return').modal('hide'); 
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
                        submit_btn.prop('disabled', false).html('Post');
                    
                        notyf.error({
                            message: e.responseJSON.message,
                            duration: 5000
                        });
                    }
                });
            });
        });


        function deletePurchaseInvoice(id) {
            $('#submit-purchase-invoice-return-destroy').data('id', id);
            $('#delete-purchase-invoice-return').modal('show');
        }

        function posting(id) {
            $('#submit-purchase-invoice-return-post').data('id', id);
            $('#post-purchase-invoice-return').modal('show');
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
                }       $('input', this).on('keyup change', function() {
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
Items

item_id

editItem
deleteItem
purchase-invoice-return
Item 
--}}