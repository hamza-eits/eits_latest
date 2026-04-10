@extends('template.tmp')
@section('title', 'Edit Sale Invoice')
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
                    <a href="#" class="btn btn-added btn-primary" invoiceMaster-bs-toggle="modal"
                        invoiceMaster-bs-target="#globel-add-customer"><i class="me-2 bx bx-plus"></i><span class="text-capitalize">Customer</span></a>
                </div>
            </div>
            <form id="sale-invoice-create-form" method="POST">
                 <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Sale Invoice</h4>
    
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Customer</label>
                                     <p>{{ $invoiceMaster->customer->business_name ?? 'N/A' }}</p>   
                                </div>                                        
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Reference No</label>
                                    <p>{{ $invoiceMaster->reference_no }}</p>
                                </div> 
                            </div>
                           
                         
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Date</label>
                                    <p>{{ date_dmY($invoiceMaster->date) }}</p>
                                   
                                </div> 
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <p>{{ $invoiceMaster->description }}</p>
                                   
                                </div> 
                            </div>
                              
                        </div>
                    </div> 
                </div>
    
    
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Old invoice</h4>

                        <table id="table" class="table table-border" style="border-collapse:collapse;">
                           <thead>
                                <tr>
                                    <th  class="text-start">Item</th>
                                    <th  class="text-end">Qty</th>
                                    <th  class="text-end">Unit Price</th>
                                    <th  class="text-end">Net Amount</th>
                                    <th  class="text-end">Tax %</th>
                                    <th  class="text-end">Tax Amount</th>
                                    <th  class="text-end">Total</th>
                                </tr>
                           </thead>
                           <tbody>
                                @foreach ($invoiceMaster->details as $value)
                                <tr>
                                    <td>
                                        {{ $value->item->name ?? 'N/A' }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->quantity }}
                                    </td>
                                   
                                    <td class="text-end">
                                        {{ $value->selling_unit_price }}
                                    </td>
                                    
                                   
                                    <td class="text-end">
                                        {{ $value->net_amount }}
                                    </td>
                                    
                                    <td class="text-end">
                                        {{ $value->tax_rate }}
                                        
                                    </td>
                                    <td class="text-end">
                                        {{ $value->tax_amount }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->total }}
                                    </td>
                                    
                                </tr> 
                                @endforeach
                           </tbody>
                           <tfoot>
                                <tr>
                                    <th class="text-start" class="fw-bold">Total</th>
                                    <th class="text-end">
                                        {{ $invoiceMaster->total_quantity }}
                                    </th>
                                    <th class="text-end"></th>
                                    
                                   
                                    <th class="text-end">
                                        {{ $invoiceMaster->total_net_amount }}
                                    </th>
                                   
                                    <th class="text-end"></th>
                                    <th class="text-end">
                                        {{ $invoiceMaster->total_tax_amount }}
                                    </th>
                                    <th class="text-end">
                                        {{ $invoiceMaster->grand_total }}
                                    </th>
                                </tr>
                           </tfoot>
                            
                        </table>  
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">New Invoice</h4>

                        <table id="table" class="table table-border" style="border-collapse:collapse;">
                           <thead>
                                <tr>
                                    <th  class="text-start">Item</th>
                                    <th  class="text-end">Qty</th>
                                    <th  class="text-end">Unit Price</th>
                                    <th  class="text-end">Net Amount</th>
                                    <th  class="text-end">Tax %</th>
                                    <th  class="text-end">Tax Amount</th>
                                    <th  class="text-end">Total</th>
                                </tr>
                           </thead>
                           <tbody>
                                @foreach ($newBoq->details as $value)
                                <tr>
                                    <td>
                                        {{ $value->item->name ?? 'N/A' }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->quantity }}
                                    </td>
                                   
                                    <td class="text-end">
                                        {{ $value->selling_unit_price }}
                                    </td>
                                    
                                   
                                    <td class="text-end">
                                        {{ $value->net_amount }}
                                    </td>
                                    
                                    <td class="text-end">
                                        {{ $value->tax_rate }}
                                        
                                    </td>
                                    <td class="text-end">
                                        {{ $value->tax_amount }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->total }}
                                    </td>
                                    
                                </tr> 
                                @endforeach
                           </tbody>
                           <tfoot>
                                <tr>
                                    <th class="text-start" class="fw-bold">Total</th>
                                    <th class="text-end">
                                        {{ $invoiceMaster->total_quantity }}
                                    </th>
                                    <th class="text-end"></th>
                                    
                                   
                                    <th class="text-end">
                                        {{ $invoiceMaster->total_net_amount }}
                                    </th>
                                   
                                    <th class="text-end"></th>
                                    <th class="text-end">
                                        {{ $invoiceMaster->total_tax_amount }}
                                    </th>
                                    <th class="text-end">
                                        {{ $invoiceMaster->grand_total }}
                                    </th>
                                </tr>
                           </tfoot>
                            
                        </table>  
                    </div>
                </div>
            </form>
        </div>    
    </div>    
</div>    


<script>

</script>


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
            invoiceMaster: formData,
            enctype: "multipart/form-invoiceMaster",
            beforeSend: function() {
                submit_btn.prop('disabled', true);
                submit_btn.html('Processing');
            },
            success: function(response) {
                
                submit_btn.prop('disabled', false).html('Save');  

                if(response.success == true){
                    $('#sale-invoice-create-form')[0].reset();  // Reset all form invoiceMaster
                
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

