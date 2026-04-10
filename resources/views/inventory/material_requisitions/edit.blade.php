@extends('template.tmp')
@section('title', 'Material Requisition')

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

            <form id="material-requisition-edit-form" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" value="{{ $data->id }}" id="edit-material-requisition-id">

                <div class="card">
                    <div class="card-body">
                        {{-- <h4 class="card-title mb-4">Material Requisition</h4> --}}
                        <h4 class="card-title mb-4">Material Requisition</h4>
    
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Date</label>
                                    <div class="input-group">
                                        <div class="input-group-text"><span class="bx bx-calendar" ></span> </div>
                                        <input type="date" name="date" id="date" class="form-control" value="{{ $data->date }}">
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
                                   
                                    <th width="5%" class="text-center"></th>
                                </tr>
                           </thead>
                           <tbody>
                                @foreach ($data->details as $value)
                                <tr>
                                    <td>
                                        <select name="item_id[]" class="form-control select2 row-item-select" style="width: 100%">
                                            @foreach ($items as $item)
                                                <option 
                                                    @selected($item->id === $value->item_id)
                                                    value="{{ $item->id }}">
                                                    {{ $item->name }}
                                                </option>
                                                
                                            @endforeach
                        
                                        </select>   
                                    </td>
                                    <td>
                                        <input type="number" name="quantity[]" value="{{ $value->quantity }}" class="form-control text-end row-quantity row-calculation" step="0.01">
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
                                    <td>
                                        <input type="number" name="total_quantity" id="total-quantity" value="{{ $data->total_quantity }}" class="form-control border-0 fw-bold text-end" step="0.01">
                                    </td>
                                    <td></td>
                                   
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
                        <button type="submit" id="update-material-requisition-btn" class="btn btn-success w-md">Save</button>
                        <a href="{{ route('material-requisition.index') }}"class="btn btn-secondary w-md ">Cancel</a>
    
                    </div>
                </div>
            </form>
        </div>    
    </div>    
</div>    

@include('inventory.purchase_orders.model')

@include('inventory.purchase_orders.js')


@endsection