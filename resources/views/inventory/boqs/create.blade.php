@extends('template.tmp')
@section('title', 'Create Boq')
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
            font-size: 10px;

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
                <div class="page-title-right d-flex justify-content-end my-2">

                    <div class="page-btn d-f">
                        <a href="#" class="btn btn-added btn-primary" data-bs-toggle="modal"
                            data-bs-target="#globel-add-customer"><i class="me-2 bx bx-plus"></i><span
                                class="text-capitalize">Customer</span></a>
                    </div>
                </div>
                <form id="boq-create-form" method="POST">
                    @csrf

                    @include('inventory.boqs.partials.information')


                    @include('inventory.boqs.partials.detail_table')

                    @include('inventory.boqs.partials.customer_terms')




                    @include('inventory.boqs.partials.summary_table')



                    <div class="d-flex justify-content-end">
                        <div>
                            <button type="submit" id="submit-boq-btn" class="btn btn-success w-md">Save</button>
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
            $('#add-row').trigger('click');
        });
    </script>
    <script>
        $('#boq-create-form').on('submit', function(e) {
            e.preventDefault();
            var submit_btn = $('#submit-boq-btn');
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('boq.store') }}",
                dataType: 'json',
                contentType: false,
                processData: false,
                cache: false,
                data: formData,
                enctype: "multipart/form-data",
                beforeSend: function() {
                    submit_btn.prop('disabled', true);
                    submit_btn.html('Processing');
                },
                success: function(response) {

                    submit_btn.prop('disabled', false).html('Save');

                    if (response.success == true) {
                        $('#boq-create-form')[0].reset(); // Reset all form data

                        notyf.success({
                            message: response.message,
                            duration: 3000
                        });
                        // Redirect after success notification
                        setTimeout(function() {
                            window.location.href = '{{ route('boq.index') }}';
                        }, 200);
                    } else {
                        notyf.error({
                            message: response.message,
                            duration: 5000
                        });
                    }
                },
                error: function(e) {
                    submit_btn.prop('disabled', false).html('Save');

                    notyf.error({
                        message: e.responseJSON.message,
                        duration: 5000
                    });
                }
            });
        });
    </script>

    @include('globel.add_customer_model')


@endsection
