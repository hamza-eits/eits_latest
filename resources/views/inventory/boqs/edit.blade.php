@extends('template.tmp')
@section('title', 'BOQ')

@section('content')
    <style>
        /* Chrome, Safari, Edge, Opera : remove spin input type number*/
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;


        }

        .table>:not(caption)>*>* {
            padding: 0.15rem .15rem !important;
        }

        table tbody tr input.form-control {

            border-radius: 0rem !important;
            font-size: 11px;

        }

        #summary-table input.form-control {
            /* border: 0; */
            border-radius: 0.25rem !important;
        }

        .form-control:disabled,
        .form-control[readonly] {
            background-color: #eff2f780 !important;
            opacity: 1;
        }
    </style>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <form id="boq-edit-form">
                    @csrf
                    <input type="hidden" value="{{ $data->id }}" id="edit-boq-id">


                    @include('inventory.boqs.partials.information')


                    @include('inventory.boqs.partials.detail_table')

                    @include('inventory.boqs.partials.customer_terms')




                    @include('inventory.boqs.partials.summary_table')





                    <div class="row  mt-2">
                        <div class="col-md-4">

                        </div>
                        <div class="col-md-8 text-end">
                            <button type="button" id="update-boq-btn" class="btn btn-success w-md">Update</button>
                            <a href="{{ route('boq.index') }}"class="btn btn-secondary w-md ">Cancel</a>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @include('inventory.boqs.partials.item_iamge_view_upload_modal')

    @include('inventory.boqs.js')

    <script>
        $(document).ready(function(e) {

            // Convert the $data PHP variable to a JavaScript object using Blade
            let data = @json($data);
            // Check if the 'details' property is either undefined, null, or an empty array
            if (!data.details || data.details.length === 0) {
                // If 'details' is empty, trigger a click event on the element with ID 'add-row'
                // This could be used to automatically add a row in the UI
                $('#add-row').trigger('click');
            }
        });

        $('#update-boq-btn').on('click', function(e) {

          triggerTinymic();


            e.preventDefault();
            var submit_btn = $('#update-boq-btn');
            var id = $('#edit-boq-id').val(); // Get the ID of the brand being edited

            var editForm = new FormData($('#boq-edit-form')[0]);
            editForm.append('_method', 'PUT');

           

            $.ajax({
                type: "POST",
                url: "{{ route('boq.update', ':id') }}".replace(':id', id), // Using route name
                dataType: 'json',
                contentType: false,
                processData: false,
                cache: false,
                data: editForm,
                enctype: "multipart/form-data",
                beforeSend: function() {

                    submit_btn.prop('disabled', true);
                    submit_btn.html('Processing');
                },
                success: function(response) {

                    submit_btn.prop('disabled', false).html('Update');

                    if (response.success == true) {
                        $('#boq-edit-form')[0].reset(); // Reset all form data

                        notyf.success({
                            message: response.message,
                            duration: 3000
                        });


                        if(response.sale_invoice_id){

                            setTimeout(function() {
                                let editUrl = '{{ route("sale-invoice.edit", ":id") }}'.replace(':id', response.sale_invoice_id);
                                window.location.href = editUrl;

                            }, 200);

                        }else{
                            // Redirect after success notification
                            setTimeout(function() {
                                window.location.href = '{{ route('boq.index') }}';
                            }, 200);
                        }

                        
                    } else {
                        notyf.error({
                            message: response.message,
                            duration: 5000
                        });
                    }
                },
                error: function(e) {
                    submit_btn.prop('disabled', false).html('Update');

                    notyf.error({
                        message: e.responseJSON.message,
                        duration: 5000
                    });
                }
            });
        });
    </script>

    <script>
        $('#create-sale-invoice-btn').on('click', function(e) {
            e.preventDefault();
            var submit_btn = $('#create-sale-invoice-btn');

            let id = $('#edit-boq-id').val(); // Get the ID of the brand being edited

            let createForm = new FormData($('#boq-edit-form')[0]);
            createForm.append('invoice_master_id', id);

            $.ajax({
                type: "POST",
                url: "{{ route('sale-invoice.store') }}", // Using route name
                dataType: 'json',
                contentType: false,
                processData: false,
                cache: false,
                data: createForm,
                enctype: "multipart/form-data",

                beforeSend: function() {
                    submit_btn.prop('disabled', true);
                    submit_btn.html('Processing');
                },
                success: function(response) {

                    submit_btn.prop('disabled', false).html('Sale Invoice');

                    if (response.success == true) {
                        $('#boq-edit-form')[0].reset(); // Reset all form data

                        notyf.success({
                            message: response.message,
                            duration: 3000
                        });
                        // Redirect after success notification
                        setTimeout(function() {
                            window.location.href = '{{ route('sale-invoice.index') }}';
                        }, 200);
                    } else {
                        notyf.error({
                            message: response.message,
                            duration: 5000
                        });
                    }
                },
                error: function(e) {
                    submit_btn.prop('disabled', false).html('Sale Invoice');

                    notyf.error({
                        message: e.responseJSON.message,
                        duration: 5000
                    });
                }
            });
        });
    </script>




    <script>
        $(document).ready(function() {
            //loop through each record
            $('table tbody tr').each(function() {
                /**
                 * it wll update item Stock Qty and Cost Price
                 * Cost Price will only be updated if Stock Qty > 0 else retain the input cost coming from db
                 * */

                $(this).find('.row-item-select').trigger('change');

                //it will call "calculation" function 
                calculation($(this));
            });

            summaryCalculation();
        });
    </script>

@endsection
