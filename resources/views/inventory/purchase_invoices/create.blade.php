@extends('template.tmp')
@section('title', 'Purchase Invoices')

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
        font-size: 11px;
    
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

            <form id="purchase-invoice-create-form" action="{{ route('purchase-invoice.store') }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-body">
                        {{-- <h4 class="card-title mb-4">Purchase Invoice</h4> --}}
                        <h4 class="card-title mb-4">Purchase Invoice</h4>
    
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Supplier</label>
                                    <select name="supplier_id"  id="supplier_id" class="select2 form-control">                                                
                                        <option value="">Choose...</option>
                                        @foreach ($suppliers as $supplier)
                                            <option value="{{$supplier->id}}">
                                                {{ $supplier->id .'-'.$supplier->business_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>                                        
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Invoice No (Ref.)</label>
                                    <div class="input-group">
                                        <div class="input-group-text"><span class="bx bxs-receipt" ></span> </div>
                                        <input type="text" name="reference_no" id="reference_no" class="form-control" autocomplete="off">
                                    </div> 
                                </div> 
                            </div>
                           
                         
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Date</label>
                                    <div class="input-group">
                                        <div class="input-group-text"><span class="bx bx-calendar" ></span> </div>
                                        <input type="date" name="date" id="date" class="form-control" value="{{ date('Y-m-d') }}">
                                    </div>
                                   
                                </div> 
                            </div>
                           
                            
                          
                            
                        </div>
                    </div> 
                </div>
    
    
                <div class="card">
                    <div class="card-body">
                        <table id="table" class="table table-border" style="border-collapse:collapse;">
                           <thead>
                                <tr>
                                    <th width="30%" class="text-start">Item</th>
                                    <th width="5%" class="text-center">Qty</th>
                                    <th width="10%" class="text-center">Purchase <br> Unit Price</th>
                                    <th width="10%" class="text-center">Gross Amount</th>
                                    <th width="10%" class="text-center">Net Amount</th>
                                    <th width="10%" class="text-center">Cost Unit Price</th>
                                    <th width="10%" class="text-center">Tax %</th>
                                    <th width="10%" class="text-center">Tax Amount</th>
                                    <th width="10%" class="text-center">Total</th>
                                    <th width="5%" class="text-center"></th>
                                </tr>
                           </thead>
                           <tbody>
                           
                           </tbody>
                           <tfoot>
                                <tr>
                                    <td class="fw-bold">Total</td>
                                    <td>
                                        <input type="number" name="total_quantity" id="total-quantity" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td></td>
                                    <td>
                                        <input type="number" name="total_gross_amount" id="total-gross-amount" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="total_net_amount" id="total-net-amount" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <input type="number" name="total_tax_amount" id="total-tax-amount" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="grand_total" id="grand-total" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                </tr>
                           </tfoot>
                            
                        </table>
                        <button class="btn btn-primary btn-sm" id="add-row">
                            <span class="bx bx-plus"></span>
                            Add Row
                        </button>
                    </div>
                </div>
                <div class="row  mt-2">
                    <div class="col-md-4">
                         
                    </div>
                    <div class="col-md-8 text-end">
                        <button type="submit" id="submit-purchase-invoice-btn" class="btn btn-success w-md">Save</button>
                        <a href="{{ route('purchase-invoice.index') }}"class="btn btn-secondary w-md ">Cancel</a>
    
                    </div>
                </div>
            </form>
        </div>    
    </div>    
</div>    
@include('inventory.purchase_invoices.model')

<script>
    $(document).ready(function () {
        $('#add-row').trigger('click');
    });
</script>

@include('inventory.purchase_invoices.js')


@endsection