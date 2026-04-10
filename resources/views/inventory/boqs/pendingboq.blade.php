@extends('template.tmp')
@section('title', 'All BOQs')

@section('content')

  <div class="main-content">
    <div class="page-content">
      <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
              <h3 class="mb-sm-0 font-size-18">All BOQs</h3>

              <div class="page-title-right d-flex">

                <div class="page-btn">
                  <a href="{{ route('boq.create') }}" class="btn btn-added btn-primary"><i class="bx bx-plus"></i> BOQ</a>
                </div>
              </div>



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



  <!-- Delete Item -->
  <div class="modal fade" id="delete-boq">
    <div class="modal-dialog custom-modal-two">
      <div class="modal-content">
        <div class="page-wrapper-new p-0">
          <div class="content">
            <div class="modal-header border-0 custom-modal-header">
              <div class="page-title">
                <h4>Delete Item</h4>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

              </button>
            </div>

            <div class="modal-body custom-modal-body pt-3 pb-0">
              <p class="text-center">Are you sure you want to delete this boq?</p>
            </div>
            <div class="modal-footer-btn p-3 mt-2">
              <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-submit shadow-sm btn-danger" id="submit-boq-destroy">Delete</button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- /Delete Item -->





  <!-- END: Content-->

  <script>
    var table = '';
    $(document).ready(function() {
      table = $('#table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: "{{ route('boq.pending.index') }}",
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
        $('#filter-form')[0].reset(); // Reset all form fields

        $('#filter_status').val(null).trigger('change');
        $('#filter_customer_id').val(null).trigger('change');
        $('#filter_agent_id').val(null).trigger('change');
        table.draw();
      });

      $('#submit-boq-destroy').click(function() {
        let item_id = $(this).data('id');
        var submit_btn = $('#submit-boq-destroy');

        $.ajax({
          type: 'DELETE',
          url: "{{ route('boq.destroy', ':id') }}".replace(':id', item_id), // Using route name
          data: {
            _token: "{{ csrf_token() }}" // Add CSRF token
          },
          beforeSend: function() {
            submit_btn.prop('disabled', true);
            submit_btn.html('Processing');
          },
          success: function(response) {

            submit_btn.prop('disabled', false).html('Delete Item');

            if (response.success == true) {
              $('#delete-boq').modal('hide');
              table.ajax.reload();

              notyf.success({
                message: response.message,
                duration: 3000
              });
            } else {
              notyf.error({
                message: response.message,
                duration: 5000
              });
            }
          },
          error: function(e) {
            submit_btn.prop('disabled', false).html('Delete Item');

            notyf.error({
              message: e.responseJSON.message,
              duration: 5000
            });
          }
        });
      });

    });


    function deleteBoq(id) {
      $('#submit-boq-destroy').data('id', id);
      $('#delete-boq').modal('show');
    }


    function replicateRecord(id) {
      if (confirm('Aur Your Sure ? You want to Duplicate the BOQ')) {
        $.ajax({
          type: "post",
          url: "{{ route('boq.replicateRecord', ':id') }}".replace(':id', id),
          data: {
            _token: "{{ csrf_token() }}" // Add CSRF token
          },
          success: function(response) {
            table.ajax.reload();

            notyf.success({
              message: response.message,
              duration: 3000
            });
          },
          error: function(e) {

            notyf.error({
              message: e.responseJSON.message,
              duration: 5000
            });
          }
        });
      }

    }

    function reviseRecord(id) {
      if (confirm('Are you sure you want to Revise the BOQ?')) {
        $.ajax({
          type: "post",
          url: "{{ route('boq.reviseRecord', ':id') }}".replace(':id', id),
          data: {
            _token: "{{ csrf_token() }}" // Add CSRF token
          },
          success: function(response) {
            table.ajax.reload();

            notyf.success({
              message: response.message,
              duration: 3000
            });
          },
          error: function(e) {

            notyf.error({
              message: e.responseJSON.message,
              duration: 5000
            });
          }
        });
      }

    }
  </script>


@endsection
