

<form id="create-sale-invoice-receipt-form" action="{{ route('sale-invoice-receipt.store') }}" method="POST">
    <input type="hidden" name="customer_id" value="{{ $data->customer_id }}">
    @csrf
    <input type="hidden" name="sale_invoice_id" value="{{ $data->id }}">

    

    <div class="row">
        <div class="col-md-8">
            
            <div class="row">
                <div class="mb-3 col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control">
                </div>
                <div class="mb-3 col-md-6">
                    <label class="form-label">Reference No</label>
                    <input type="text" name="reference_no"  class="form-control">
                </div>
                <div class="mb-3 col-md-6">
                    <label class="form-label">Voucher Type</label>
                    <select name="voucher_type" id="voucher_type" class="form-control select2" style="width:100%">
                        <option value="">Choose...</option>
                        <option value="BR">Bank Receipt</option>
                        <option value="CR">Cash Receipt</option>  
                    </select>
                </div>
                <div class="mb-3 col-md-6">
                    <label class="form-label">Chart Of Account</label>
                    <select name="chart_of_account_id" id="chart_of_account_id" class="form-control" style="width:100%">
                        <option value="">Choose...</option>
                        @foreach ($chartOfAccounts as $account)
                            <option data-category="{{ $account->category }}" value="{{ $account->id }}">{{ $account->id.'-'.$account->name }}</option>
                        @endforeach
                        
                    </select>
                </div>
                
                <div class="mb-3 col-md-6">
                    <label class="form-label">Paying Amount</label>
                    <input type="text" id="paying_amount" name="paying_amount" class="form-control">
                </div>

                <div class="mb-3 col-md-12">
                    <label class="form-label">Narration</label>
                    <textarea name="narration" class="form-control" rows="5" ></textarea>
                </div>
            </div>
        </div>



        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Invoice No</label>
                <input type="text" value="{{ $data->invoice_no }}" class="form-control" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Customer Name</label>
                <input type="text" value="{{ $data->customer->business_name ?? 'N/A' }}" class="form-control" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Total Amount</label>
                <input type="number" value="{{ $data->grand_total }}" class="form-control" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Received Amount</label>
                <input type="number"  value="{{ $receivedAmount }}" class="form-control" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Balance Amount</label>
                <input type="number" name="balance_amount" id="balance_amount" value="{{ $balanceAmount }}" class="form-control text-danger" readonly>
            </div>
        </div>
    </div>

    
    
</form>
<hr>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Date</th>
            <th>Voucher No</th>
            <th>Type</th>
            <th>Narration</th>
            <th>Amount</th>
        </tr>
    </thead>

    <tbody>
        @forelse($receivingVouchers as $voucher)
            <tr>
                <td>{{ $voucher->date }}</td>
                <td>
                    <a 
                        target="_blank"
                        href="{{ route('voucher.show',$voucher->id) }}">
                        {{ $voucher->voucher_no }}
                    </a>
                </td>
                <td>{{ $voucher->type }}</td>
                <td>{{ $voucher->narration }}</td>
                <td class="text-end">{{ $voucher->total_amount }}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <th>Total</th>
                <th class="text-end">{{ number_format($receivingVouchers->sum('total_amount'), 2) }}</th>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-warning">No Payment Received Yet...</td>
            </tr>
        @endforelse
       
        
    </tbody>

</table>

<script>
    
        
    $('#voucher_type').change(function(e) {
        var voucherType = $(this).val();
        
        // First, reset any previous 'd-none' classes
        $('#chart_of_account_id option').removeClass('d-none');
        
        // Hide the options based on voucherType
        if (voucherType == 'BR') {
            $('#chart_of_account_id option[data-category="cash"]').addClass('d-none');
        } else if (voucherType == 'CR') {
            $('#chart_of_account_id option[data-category="bank"]').addClass('d-none');
        }

        // Update the Select2 dropdown
        $('#chart_of_account_id').trigger('change.select2');
    });

    $('#paying_amount').keyup(function(e) {
        var payingAmount = $(this).val();
        var balanceAmount = {{ $balanceAmount }};
        var totalAmount = {{ $data->grand_total }};
        var receivedAmount = {{ $receivedAmount }};
        var newBalance = balanceAmount - payingAmount;
        if (newBalance < 0) {
            alert('Paying amount can not be greater than balance amount');
            $(this).val(balanceAmount);
            $('#balance_amount').val(balanceAmount);
        } else {
            $('#balance_amount').val(newBalance);
        }
    });

</script>

