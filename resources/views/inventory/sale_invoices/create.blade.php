@extends('template.tmp')
@section('title', 'Create Sale Invoice')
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

    table tbody tr input.form-control{
    
        border-radius: 0rem !important;
        font-size: 10px;
    
    }

    #summary-table input.form-control{
        /* border: 0; */
        border-radius: 0.25rem !important;
    }

    .form-control:disabled, .form-control[readonly] {
        background-color: #eff2f780 !important;
        opacity: 1;
    }

</style>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="page-title-right d-flex">

                <div class="page-btn">
                    <a href="#" class="btn btn-added btn-primary" data-bs-toggle="modal"
                        data-bs-target="#globel-add-customer"><i class="me-2 bx bx-plus"></i><span class="text-capitalize">Customer</span></a>
                </div>
            </div>
            <form id="sale-invoice-create-form" method="POST">
                @csrf
                <input type="hidden" name="boq_id" value="{{ $invoiceMasterBoq->id }}">
                <input type="hidden" name="invoice_master_id" />

                
                @include('inventory.sale_invoices.partials.information')

                @include('inventory.sale_invoices.partials.detail_table')
                        
                @include('inventory.sale_invoices.partials.customer_terms')                                 
               


              
               


                <div class="d-flex justify-content-end">
                    <div>
                        <button type="submit" id="submit-sale-invoice-btn" class="btn btn-success w-md">Save</button>
                        <a href="{{ route('sale-invoice.index') }}"class="btn btn-secondary w-md ">Cancel</a>
                    </div>
                    
                </div>
            </form>
        </div>    
    </div>    
</div>    





@include('inventory.sale_invoices.js')

<script>
    $(document).ready(function () {
        $('#add-row').trigger('click');
    });

    
</script>
<script>
    $('#sale-invoice-create-form').on('submit', function(e) {
        e.preventDefault();
        var submit_btn = $('#submit-sale-invoice-btn');
        let formData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{ route('sale-invoice.store') }}",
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

                if(response.success == true){
                    $('#sale-invoice-create-form')[0].reset();  // Reset all form data
                
                    notyf.success({
                        message: response.message, 
                        duration: 3000
                    });
                     // Redirect after success notification
                     setTimeout(function() {
                        window.location.href = '{{ route("sale-invoice.index") }}';
                    }, 200);
                }else{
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

