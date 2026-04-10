<div id="filterRow">
  <form id="filter-form">

    <div class="row">

      <div class="col-md-2">
        <div class="mb-3">
          <label class="form-label">Min. Amount</label>
          <input type="number" name="filter_min_amount" id="filter_min_amount" class="form-control">
        </div>
      </div>
      <div class="col-md-2">
        <div class="mb-3">
          <label class="form-label">Max. Amount</label>
          <input type="number" name="filter_max_amount" id="filter_max_amount" class="form-control">
        </div>
      </div>

      <div class="col-md-2">
        <div class="mb-3">
          <label class="form-label">Start Date</label>
          <input type="date" name="filter_start_date" id="filter_start_date" class="form-control">
        </div>
      </div>

      <div class="col-md-2">
        <div class="mb-3">
          <label class="form-label">End Date</label>
          <input type="date" name="filter_end_date" id="filter_end_date" class="form-control">
        </div>
      </div>


      <div class="col-md-2">
        @include('globel.filter_status_select')
      </div>

      <div class="col-md-2">
        @include('globel.filter_customer_select')
      </div>

      <div class="col-md-2">
        @include('globel.filter_agent_select')
      </div>

      <div class="col-md-10 text-end mt-4">
        <button type="button" class="btn btn-danger me-1" id="filter-btn">
          <i class="mdi mdi-filter"></i> Filter
        </button>
        <button type="button" class="btn btn-primary" id="reset-filter-btn">
          <i class="fas fa-sync-alt"></i> Reset
        </button>
      </div>

    </div>
  </form>
</div>
