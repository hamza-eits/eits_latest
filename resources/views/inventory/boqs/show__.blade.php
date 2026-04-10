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

            <form>
              
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">BOQ Order</h4>
    
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Customer</label>
                                     <p>{{ $data->customer->business_name ?? 'N/A' }}</p>   
                                </div>                                        
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Reference No</label>
                                    <p>{{ $data->reference_no }}</p>
                                </div> 
                            </div>
                           
                         
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Date</label>
                                    <p>{{ date_dmY($data->date) }}</p>
                                   
                                </div> 
                            </div>
                              
                        </div>
                    </div> 
                </div>
    
    
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Item Details</h4>

                        <table id="table" class="table table-border" style="border-collapse:collapse;">
                           <thead>
                                <tr>
                                    <th  class="text-start">Item</th>
                                    <th  class="text-end">Qty</th>
                                    <th  class="text-end">Cost Unit Price</th>
                                    <th  class="text-end">Selling Unit Price</th>
                                    <th  class="text-end">Unit Margin Price</th>
                                    <th  class="text-end">Cost Amount</th>
                                    <th  class="text-end">Margin Amount</th>
                                    <th  class="text-end">Net Amount</th>
                                    <th  class="text-end">Tax %</th>
                                    <th  class="text-end">Tax Amount</th>
                                    <th  class="text-end">Total</th>
                                </tr>
                           </thead>
                           <tbody>
                                @foreach ($data->details as $value)
                                <tr>
                                    <td>
                                        {{ $value->item->name ?? 'N/A' }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->quantity }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->cost_unit_price }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->selling_unit_price }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->unit_margin_amount }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->cost_amount }}
                                    </td>
                                    <td class="text-end">
                                        {{ $value->margin_amount }}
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
                                        {{ $data->total_quantity }}
                                    </th>
                                    <th class="text-end"></th>
                                    <th class="text-end"></th>
                                    <th class="text-end"></th>
                                    
                                    <th class="text-end">
                                        {{ $data->total_cost_amount }}
                                    </th>
                                    <th class="text-end">
                                        {{ $data->total_margin_amount }}
                                    </th>
                                    <th class="text-end">
                                        {{ $data->total_net_amount }}
                                    </th>
                                   
                                    <th class="text-end"></th>
                                    <th class="text-end">
                                        {{ $data->total_tax_amount }}
                                    </th>
                                    <th class="text-end">
                                        {{ $data->grand_total }}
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




@endsection



