<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Job Expenses</h4>
        
        <form id="add-expense-form">
            @csrf
            
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Accounts</label>
                        <select name="chart_of_account_id"  id="chart_of_account_id" class="select2 form-control">                                                
                            <option value="">Choose...</option>
                            @foreach ($chartOfAccounts as $account)
                                <option value="{{$account->id}}">{{ $account->name }}</option>
                            @endforeach
                        </select>
                    </div>                                        
                </div>
                <div class="col-md-5">
                    <div class="mb-3">
                        <label class="form-label">Narration</label>
                        <input type="text" name="narration" class="form-control">
                    </div>                                        
                 </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" name="amount" class="form-control">
                    </div>                                        
                 </div>
                <div class="col-md-1">
                    <div class="mt-4">
                       <button type="submit" class="btn btn-primary btn-block btn-sm"><span class="fa fa-plus"></span> Add</button>
                    </div>                                        
                </div>
            </div>
        </form>
        
        <table id="expenses-table" class="table">
            <thead>
                <tr>
                    <th width="40%">Account</th>
                    <th width="50%">Narration</th>
                    <th width="20%">Amount</th>
                    <th width="10%">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>


