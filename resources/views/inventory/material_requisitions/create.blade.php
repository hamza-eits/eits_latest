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

            <div class="col-md-8">
                <form id="material-requisition-create-form" action="{{ route('material-requisition.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        
                    </div>
                    <div class="">
                        <div class="card-body">
                            {{-- <h4 class="card-title mb-4">Material Requisition</h4> --}}
                            <h4 class="card-title mb-4">Material Requisition</h4>
        
                            <div class="row">
                                
                             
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
        
        
                    <div class="">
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
                                  
                               </tbody>
                               <tfoot>
                                    <tr>
                                        <td class="fw-bold">Total</td>
                                        <td>
                                            <input type="number" name="total_quantity" id="total-quantity" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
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
                        
                        <div class=" text-end">
                            <button type="submit" id="submit-material-requisition-btn" class="btn btn-success w-md">Save</button>
                            <a href="{{ route('material-requisition.index') }}"class="btn btn-secondary w-md ">Cancel</a>
        
                        </div>
                    </div>
                </form>
            </div>
        </div>    
    </div>    
</div>    
@include('inventory.material_requisitions.model')

<script>
    $(document).ready(function () {
        $('#add-row').trigger('click');
    });
</script>

@include('inventory.material_requisitions.js')


@endsection