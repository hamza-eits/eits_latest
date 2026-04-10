<div class="mb-3">
  <label class="form-label">Customer</label>
  <select name="filter_customer_id" id="filter_customer_id" class="select2 form-control">
    <option value="">Choose...</option>
    @foreach ($customers as $customer)
      <option value="{{ $customer->id }}">
        {{ $customer->business_name }}
      </option>
    @endforeach
  </select>
</div>
