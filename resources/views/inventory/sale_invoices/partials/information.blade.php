<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Sale Invoice</h4>

        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Customer</label>
                    <select name="customer_id"  id="customer_id" class="select2 form-control">                                                
                        <option value="">Choose...</option>
                        @foreach ($customers as $customer)
                            <option value="{{$customer->id}}"
                                @selected( $invoiceMasterBoq->customer_id == $customer->id)>
                                {{ $customer->id .'-'.$customer->business_name }}
                            </option>
                        @endforeach
                    </select>
                </div>                                        
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Reference No</label>
                    <div class="input-group">
                        <div class="input-group-text"><span class="bx bxs-receipt" ></span> </div>
                        <input type="text" name="reference_no" id="reference_no"
                            value="{{ $invoiceMasterBoq->reference_no  }}"
                        class="form-control" autocomplete="off">
                    </div> 
                </div> 
            </div>
            
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <div class="input-group">
                        <div class="input-group-text"><span class="bx bx-calendar" ></span> </div>
                        <input type="date" name="date" id="date" class="form-control" value="{{ $invoiceMasterBoq->date ?? date('Y-m-d') }}">
                    </div>
                    
                </div> 
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <div class="input-group">
                        <textarea name="description" class="form-control">{{ $invoiceMasterBoq->description }}</textarea>
                    </div>
                    
                </div> 
            </div>
        </div>
    </div> 
</div> 