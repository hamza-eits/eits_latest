@extends('template.tmp')
@section('title', 'All Quotations')

@section('content')

  <div class="main-content">
    <div class="page-content">
      <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
              <h3 class="mb-sm-0 font-size-18">All Quotations</h3>


            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="">
            <div class="">
              @include('inventory.quotations.partials.filters')
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">


            <div class="card">

              <div class="card-body">
                <table id="table" class="table table-striped table-sm " style="width:100%">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Date</th>
                      <th>Agent</th>
                      <th>Invoice No</th>
                      <th>Reference No</th>
                      <th>Customer</th>
                      <th>State</th>
                      <th>Total Amount</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>







  <!-- END: Content-->

  <script>
    $(document).ready(function() {
      var table = $('#table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: "{{ route('quotation.index') }}",
          data: function(d) {
            d.filter_min_amount = $('#filter_min_amount').val();
            d.filter_max_amount = $('#filter_max_amount').val();
            d.filter_start_date = $('#filter_start_date').val();
            d.filter_end_date = $('#filter_end_date').val();
            d.filter_status = $('#filter_status').val();
            d.filter_customer_id = $('#filter_customer_id').val();
            d.filter_agent_id = $('#filter_agent_id').val();
          }
        },
        columns: [{
            data: 'id'
          },
          {
            data: 'date'
          },
          {
            data: 'agent'
          },
          {
            data: 'invoice_no'
          },
          {
            data: 'reference_no'
          },
          {
            data: 'customer_name'
          },
          {
            data: 'state'
          },
          {
            data: 'grand_total'
          },
          {
            data: 'status'
          },
          {
            data: 'action',
            orderable: false,
            searchable: false
          },
        ],
        order: [
          [0, 'desc']
        ],
      });

      $('#filter-btn').on('click', function() {
        table.draw();
      });
      $('#reset-filter-btn').on('click', function() {
        $('#filter_status').val(null).trigger('change');
        $('#filter_customer_id').val(null).trigger('change');
        $('#filter_agent_id').val(null).trigger('change');
        table.draw();
      });


    });
  </script>

@endsection

{{-- 
Items

item_id

editItem
deleteItem
boq
Item 
--}}
