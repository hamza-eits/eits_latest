@extends('template.tmp')
@section('title', 'Items')

@section('content')

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h3 class="mb-sm-0 font-size-18">All Items</h3>

                            <div class="page-title-right d-flex">

                                <div class="page-btn">
                                    <a href="#" class="btn btn-added btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#add-item"><i class="bx bx-plus"></i> Item</a>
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
                                            <th>Item Type</th>
                                            <th>Model</th>
                                            <th>Description</th>
                                            <th>Category</th>
                                            <th>Unit</th>
                                            <th>Tax %</th>
                                            <th>Image</th>
                                            <th>Status</th>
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

    <!-- Add Item -->
    <div class="modal fade" id="add-item">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="page-wrapper-new p-0">
                    <div class="content">
                        <div class="modal-header border-0 custom-modal-header">
                            <div class="page-title">
                                <h4>Create Item</h4>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body custom-modal-body">
                            <form id="item-store" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Item Type <span class="text-danger">*</span></label>
                                        <select name="item_type_id" id="item_type_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($itemTypes as $itemType)
                                                <option value="{{ $itemType->id }}">{{ $itemType->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Revenue Account <span class="text-danger">*</span></label>
                                        <select name="revenue_coa_id" id="revenue_coa_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($revenueAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Purchase Account</label>
                                        <select name="purchase_coa_id" id="purchase_coa_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($purchaseAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Cogs Account</label>
                                        <select name="cogs_coa_id" id="cogs_coa_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($cogsAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Model</label>
                                        <input type="text" name="model" class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Description <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control">
                                    </div>


                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Link</label>
                                        <input type="url" name="link" class="form-control">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Category</label>
                                        <select name="category_id" id="category_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Unit</label>
                                        <select name="unit_id" id="unit_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($units as $unit)
                                                <option value="{{ $unit->id }}">
                                                    {{ 'Purchase: ' . $unit->base_unit . ' | Sale: ' . $unit->child_unit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Brand</label>
                                        <select name="brand_id" id="brand_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Tax Percentage</label>
                                        <input type="number" name="tax_percentage" id="tax_percentage"
                                            class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="image" id="image" class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label">Status</label>
                                        <select name="is_active" id="is_active" class="form-select form-control"
                                            style="width:100%">
                                            <option selected value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label">Check Stock Qty</label>
                                        <select name="check_stock_qty" id="check_stock_qty"
                                            class="form-select form-control" style="width:100%">
                                            <option selected value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Description Additional</label>
                                        <textarea name="description" class="form-control"></textarea>
                                    </div>
                                    <div class="modal-footer-btn">
                                        <button type="button" class="btn btn-cancel me-2 btn-dark"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" id="submit-item-store"
                                            class="btn btn-submit btn-primary">Create Item</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Item -->




    <!-- Edit Item -->
    <div class="modal fade" id="edit-item">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="page-wrapper-new p-0">
                    <div class="content">
                        <div class="modal-header border-0 custom-modal-header">
                            <div class="page-title">
                                <h4>Edit Item</h4>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body custom-modal-body">
                            <form id="item-update" enctype="multipart/form-data">
                                @csrf
                                @method('PUT') <!-- For PUT method -->
                                <input type="hidden" name="id" id="item_id">
                                <!-- Hidden field to store the item ID -->
                                <div class="row">

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Item Type <span class="text-danger">*</span></label>
                                        <select name="item_type_id" id="edit_item_type_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($itemTypes as $itemType)
                                                <option value="{{ $itemType->id }}">{{ $itemType->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Revenue Account <span class="text-danger">*</span></label>
                                        <select name="revenue_coa_id" id="edit_revenue_coa_id"
                                            class="select2 form-select" style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($revenueAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Purchase Account</label>
                                        <select name="purchase_coa_id" id="edit_purchase_coa_id"
                                            class="select2 form-select" style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($purchaseAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Cogs Account</label>
                                        <select name="cogs_coa_id" id="edit_cogs_coa_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($cogsAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Model</label>
                                        <input type="text" name="model" id="edit_model" class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Description <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="edit_name" class="form-control">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="image" id="edit_image" class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Link</label>
                                        <input type="url" name="link" id="edit_link" class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Category</label>
                                        <select name="category_id" id="edit_category_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Unit</label>
                                        <select name="unit_id" id="edit_unit_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($units as $unit)
                                                <option value="{{ $unit->id }}">
                                                    {{ 'Purchase: ' . $unit->base_unit . ' | Sale: ' . $unit->child_unit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Brand</label>
                                        <select name="brand_id" id="edit_brand_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Tax Percentage</label>
                                        <input type="number" name="tax_percentage" id="edit_tax_percentage"
                                            class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label">Status</label>
                                        <select name="is_active" id="edit_is_active" class="form-select form-control"
                                            style="width:100%">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label">Check Stock Qty</label>
                                        <select name="check_stock_qty" id="edit_check_stock_qty"
                                            class="form-select form-control" style="width:100%">
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Description Additional</label>
                                        <textarea name="description" id="edit_description" class="form-control"></textarea>
                                    </div>
                                    <div class="modal-footer-btn">
                                        <button type="button" class="btn btn-cancel me-2 btn-dark"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" id="submit-item-update"
                                            class="btn btn-submit btn-primary">Update Item</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Edit Item -->

    <!-- Delete Item -->
    <div class="modal fade" id="delete-item">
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
                            <p class="text-center">Are you sure you want to delete this item?</p>
                        </div>
                        <div class="modal-footer-btn p-3 mt-2">
                            <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-submit shadow-sm btn-danger"
                                id="submit-item-destroy">Delete</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- /Delete Item -->





    <!-- END: Content-->




    <script>
        $(document).ready(function() {
            var table = $('#table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('item.index') }}",
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'item_type'
                    },
                    {
                        data: 'model'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'category'
                    },
                    {
                        data: 'unit'
                    },
                    {
                        data: 'tax_percentage'
                    },
                    {
                        data: 'image',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'is_active',
                        className: 'text-center', // This applies the text-center class to the entire column
                        render: function(data, type, row) {

                            if (data == 1)
                                return '<span class="badge bg-success font-size-12 text-center">Active</span>';
                            else
                                return '<span class="badge bg-danger font-size-12">Inactive</span>';

                        }

                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                order: [
                    [0, 'desc']
                ],
            });


            $('#item-store').on('submit', function(e) {
                e.preventDefault();
                var submit_btn = $('#submit-item-store');
                let createformData = new FormData(this);
                $.ajax({
                    type: "POST",
                    url: "{{ route('item.store') }}",
                    dataType: 'json',
                    contentType: false,
                    processData: false,
                    cache: false,
                    data: createformData,
                    enctype: "multipart/form-data",
                    beforeSend: function() {
                        submit_btn.prop('disabled', true);
                        submit_btn.html('Processing');
                    },
                    success: function(response) {

                        submit_btn.prop('disabled', false).html('Create Item');

                        if (response.success == true) {
                            $('#add-item').modal('hide');
                            $('#item-store')[0].reset(); // Reset all form data
                            // Reset all select2 fields in the form
                            $('#item-store .select2').val(null).trigger('change');
                            table.ajax.reload();

                            notyf.success({
                                message: response.message,
                                duration: 3000
                            });
                        } else {
                            notyf.error({
                                message: response.message,
                                duration: 5000
                            });
                        }
                    },
                    error: function(e) {
                        submit_btn.prop('disabled', false).html('Create Item');

                        notyf.error({
                            message: e.responseJSON.message,
                            duration: 5000
                        });
                    }
                });
            });

            $('#item-update').on('submit', function(e) {
                e.preventDefault();
                var submit_btn = $('#submit-item-update');
                let item_id = $('#item_id').val(); // Get the ID of the item being edited

                let editFormData = new FormData(this);
                $.ajax({
                    type: "POST",
                    url: "{{ route('item.update', ':id') }}".replace(':id',
                        item_id), // Using route name
                    dataType: 'json',
                    contentType: false,
                    processData: false,
                    cache: false,
                    data: editFormData,
                    enctype: "multipart/form-data",
                    beforeSend: function() {
                        submit_btn.prop('disabled', true);
                        submit_btn.html('Processing');
                    },
                    success: function(response) {

                        submit_btn.prop('disabled', false).html('Update Item');

                        if (response.success == true) {
                            $('#edit-item').modal('hide');
                            $('#item-update')[0].reset(); // Reset all form data
                            table.ajax.reload();

                            notyf.success({
                                message: response.message,
                                duration: 3000
                            });
                        } else {
                            notyf.error({
                                message: response.message,
                                duration: 5000
                            });
                        }
                    },
                    error: function(e) {
                        submit_btn.prop('disabled', false).html('Update Item');

                        notyf.error({
                            message: e.responseJSON.message,
                            duration: 5000
                        });
                    }
                });
            });


            $('#submit-item-destroy').click(function() {
                let item_id = $(this).data('id');
                var submit_btn = $('#submit-item-destroy');

                $.ajax({
                    type: 'DELETE',
                    url: "{{ route('item.destroy', ':id') }}".replace(':id',
                        item_id), // Using route name
                    data: {
                        _token: "{{ csrf_token() }}" // Add CSRF token
                    },
                    beforeSend: function() {
                        submit_btn.prop('disabled', true);
                        submit_btn.html('Processing');
                    },
                    success: function(response) {

                        submit_btn.prop('disabled', false).html('Delete Item');

                        if (response.success == true) {
                            $('#delete-item').modal('hide');
                            table.ajax.reload();

                            notyf.success({
                                message: response.message,
                                duration: 3000
                            });
                        } else {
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

        });

        // Handle the delete button click


        function editItem(id) {
            $.get("{{ route('item.edit', ':id') }}".replace(':id', id), function(response) {
                $('#item_id').val(response.id);
                $('#edit_item_type_id').val(response.item_type_id).trigger('change');
                $('#edit_revenue_coa_id').val(response.revenue_coa_id).trigger('change');
                $('#edit_purchase_coa_id').val(response.purchase_coa_id).trigger('change');
                $('#edit_cogs_coa_id').val(response.cogs_coa_id).trigger('change');

                $('#edit_model').val(response.model);
                $('#edit_name').val(response.name);
                $('#edit_description').val(response.description);
                // $('#edit_image').val(response.image);
                $('#edit_link').val(response.link);
                $('#edit_unit_id').val(response.unit_id).trigger('change');
                $('#edit_brand_id').val(response.brand_id).trigger('change');
                $('#edit_category_id').val(response.category_id).trigger('change');
                $('#edit_tax_percentage').val(response.tax_percentage);

                $('#edit_is_active').val(response.is_active).trigger('change');
                $('#edit_check_stock_qty').val(response.check_stock_qty).trigger('change');


                $('#edit-item').modal('show');
            }).fail(function(xhr) {
                alert('Error fetching item details: ' + xhr.responseText);
            });
        }

        function deleteItem(id) {
            $('#submit-item-destroy').data('id', id);
            $('#delete-item').modal('show');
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
Items

item_id

editItem
deleteItem
item
Item 
--}}
