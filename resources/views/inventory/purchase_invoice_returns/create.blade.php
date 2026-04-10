@extends('template.tmp')
@section('title', 'Purchase Invoice Return')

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

            <form id="purchase-invoice-return-create-form" method="POST">
                @csrf
                
                <input type="hidden" value="{{ $data->id }}" id="create-purchase-invoice-return-id">

                <div class="card">
                    <div class="card-body">
                        {{-- <h4 class="card-title mb-4">Purchase Invoice</h4> --}}
                        <h4 class="card-title mb-4">Purchase Invoice Return</h4>
    
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Supplier</label>
                                    <input type="text" value="{{ $data->supplier->business_name }}" class="form-control" readonly>
                                    <input type="hidden" name="supplier_id"  value="{{ $data->supplier->id }}" class="form-control" readonly>

                                
                                </div>                                        
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Reference No</label>
                                    <div class="input-group">
                                        <div class="input-group-text"><span class="bx bxs-receipt" ></span> </div>
                                        <input type="text" name="reference_no" value="{{ $data->reference_no }}" class="form-control" readonly>
                                    </div> 
                                </div> 
                            </div>
                           
                         
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Date</label>
                                    <div class="input-group">
                                        <div class="input-group-text"><span class="bx bx-calendar" ></span> </div>
                                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}">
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
                                    <th width="5%" class="text-center">Pur. Qty</th>
                                    <th width="5%" class="text-center">Ret. Qty</th>
                                    <th width="7%" class="text-center">Pur. Unit Price</th>
                                    <th width="7%" class="text-center">Gross Amount</th>
                                    <th width="7%" class="text-center">Net Amount</th>
                                    <th width="10%" class="text-center">Cost Unit Price</th>
                                    <th width="10%" class="text-center">Tax %</th>
                                    <th width="10%" class="text-center">Tax Amount</th>
                                    <th width="10%" class="text-center">Total</th>
                                    <th width="5%" class="text-center"></th>
                                </tr>
                           </thead>
                           <tbody>
                                @foreach ($data->details as $row)
                                <tr>
                                    <td>
                                        <input type="hidden" name="item_id[]" value="{{ $row->item_id }}">
                                        <input type="text" class="form-control" value="{{ $row->item->name }}" readonly>
                                       
                                    </td>
                                    <td>
                                        <input type="number" name="purchase_quantity[]" value="{{ $row->quantity }}" class="form-control text-end row-purchase-quantity" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="return_quantity[]" value="0" class="form-control text-end row-return-quantity row-calculation" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="purchase_unit_price[]" value="{{ $row->purchase_unit_price }}" class="form-control text-end row-purchase-unit-price row-calculation" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="gross_amount[]"  class="form-control text-end row-gross-amount" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="net_amount[]"  class="form-control text-end row-net-amount" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="cost_unit_price[]" value="{{ $row->cost_unit_price }}" class="form-control text-end row-cost-unit-price row-calculation" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="hidden" name="tax_type[]" value="exclusive"> 
                                        <input type="text" name="tax_rate[]" class="form-control text-center"  value="{{ $row->tax_rate }}" readonly> 
                        
                                        <select name="tax_rate[]" class="form-control form-select row-tax-select d-none">
                                            @foreach ($taxes as $tax)
                                                <option 
                                                    @selected($tax->rate == $row->tax_rate)
                                                    data-tax-rate="{{ $tax->rate }}" 
                                                    value="{{ $tax->rate }}">
                                                    {{ $tax->rate }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="tax_amount[]"  class="form-control text-end row-tax-amount" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="total[]"  class="form-control text-end row-total" step="0.01" readonly>
                                    </td>
                                    <td class="text-center">  
                                        <a href="#"><span style="font-size:18px" class="bx bx-trash text-danger row-trash-btn"></span></a>
                                    </td>
                                </tr> 
                                @endforeach
                           </tbody>
                           <tfoot>
                                <tr>
                                    <td class="fw-bold">Total</td>
                                    <td></td>
                                    <td>
                                        <input type="number" name="total_quantity" id="total-quantity"  class="form-control border-0 fw-bold text-end" step="0.01">
                                    </td>
                                    <td></td>
                                    <td>
                                        <input type="number" name="total_gross_amount" id="total-gross-amount" class="form-control border-0 fw-bold text-end" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="total_net_amount" id="total-net-amount" class="form-control border-0 fw-bold text-end" step="0.01">
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <input type="number" name="total_tax_amount" id="total-tax-amount" class="form-control border-0 fw-bold text-end" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="grand_total" id="grand-total" class="form-control border-0 fw-bold text-end" step="0.01">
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
                        <button type="submit" id="update-purchase-invoice-return-btn" class="btn btn-success w-md">Save</button>
                        <a href="{{ route('purchase-invoice-return.index') }}"class="btn btn-secondary w-md ">Cancel</a>
    
                    </div>
                </div>
            </form>
        </div>    
    </div>    
</div>    


@include('inventory.purchase_invoice_returns.js')


@endsection