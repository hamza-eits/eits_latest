<div class="card">
  <div class="card-body">
    <h4 class="card-title mb-4">BOQ</h4>

    <div class="row">
      <div class="col-md-4">
        <div class="">
          <label class="form-label">Customer</label>
          <select name="customer_id" id="customer_id" class="select2 form-control" style="width: 100%">
            <option value="">Choose...</option>
            @foreach ($customers as $customer)
              <option @selected($customer->id === $data->customer_id) value="{{ $customer->id }}">
                {{ $customer->id . '-' . $customer->business_name }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="col-md-2">
        <div class="">
          <label class="form-label">Reference No</label>
          <div class="input-group">
            <div class="input-group-text"><span class="bx bxs-receipt"></span> </div>
            <input type="text" name="reference_no" id="reference_no" value="{{ $data->reference_no }}"
              class="form-control" autocomplete="off" readonly>
          </div>
        </div>
      </div>

      <div class="col-md-2">
        <div class="">
          <label class="form-label">Date</label>
          <div class="input-group">
            <div class="input-group-text"><span class="bx bx-calendar"></span> </div>
            <input type="date" name="date" id="date" class="form-control"
              value="{{ $data->date ?? date('Y-m-d') }}">
          </div>

        </div>
      </div>

      <div class="col-md-2">
        <div class="">
          <label class="form-label">Due Date</label>
          <div class="input-group">
            <div class="input-group-text"><span class="bx bx-calendar"></span> </div>
            <input type="date" name="due_date" id="due_date" class="form-control"
              value="{{ $data->due_date ?? date('Y-m-d', strtotime('+15 days')) }}">
          </div>
          <small class="text-primary">15 Days From Today Date</small>

        </div>
      </div>

      <div class="col-md-2">
    <div>
        <label class="form-label">Status</label>

        {{-- 🔹 AGENT: Sirf text show --}}
        @if(auth()->user()->hasRole('agent'))

            <input type="text"
                   class="form-control"
                   value="{{ ucfirst($data->status) }}"
                   readonly>

            <input type="hidden" name="status" value="{{ $data->status }}">

        {{-- 🔹 ADMIN: Editable dropdown --}}
        @elseif(auth()->user()->hasRole('admin'))

            <select name="status"
                    id="status"
                    class="select2 form-control"
                    style="width: 100%">

                <option value="pending"  @selected($data->status === 'pending')>
                    Pending
                </option>

                <option value="approved" @selected($data->status === 'approved')>
                    Approved
                </option>

                <option value="rejected" @selected($data->status === 'rejected')>
                    Rejected
                </option>

            </select>

        @endif
    </div>
</div>

    </div>

    <div class="row mb-3">
      <div class="col-md-8">
        <div class="">
          <label class="form-label">Location</label>
          <div class="input-group">
            <div class="input-group-text"><span class="bx bxs-receipt"></span> </div>
            <input type="text" name="location" id="location" value="{{ $data->location }}" class="form-control"
              autocomplete="off">
          </div>
        </div>
      </div>

      <div class="col-md-2">
        <div class="">
          <label class="form-label">State</label>
          <div class="input-group">
            <div class="input-group-text"><span class="bx bxs-receipt"></span> </div>
            <input type="text" name="state" id="state" value="{{ $data->state }}" class="form-control"
              autocomplete="off">
          </div>
        </div>
      </div>

      <div class="col-md-2">
        <div class="">
          <label class="form-label">Country</label>
          <div class="input-group">
            <div class="input-group-text"><span class="bx bxs-receipt"></span> </div>
            <input type="text" name="country" id="country" value="{{ $data->country }}" class="form-control"
              autocomplete="off">
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-2">
        <div class="">
          <label class="form-label">Common Margin %</label>
          <div class="input-group">
            <div class="input-group-text"><span class="bx bxs-receipt"></span> </div>
            <input type="number" step="0.01" name="common_margin_percentage" id="common_margin_percentage"
              value="" class="form-control" autocomplete="off">
          </div>
        </div>
      </div>

      <div class="col-md-2">
        <div class="">
          <label class="form-label">Agent</label>
          <select name="agent_id" id="agent_id" class="select2 form-control" style="width: 100%">
            @foreach ($agents as $agent)
              <option @selected(isset($data->agent_id) ? $agent->id === $data->agent_id : $agent->id === auth()->id()) value="{{ $agent->id }}">
                {{ $agent->name }}
              </option>
            @endforeach
          </select>
        </div>
      </div>
    </div>
  </div>
</div>
