@extends('template.tmp')
@section('title', 'All Sale Inovice')

@section('content')

  <div class="main-content">
    <div class="page-content">
      <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
              <h3 class="mb-sm-0 font-size-18">All Sale Inovices</h3>
            </div>
          </div>
        </div>
        <!-- end page title -->

        <!-- start filters -->
        <div class="row">
          <div class="col-12">
            <div class="">
              <div class="">
                <div id="filterRow">
                  <div class="row">
                    <div class="col-md-2">
                      <div class="mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="">
                      </div>
                    </div>
                    <div class="col-md-2">
                      <div class="mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="">

                      </div>
                    </div>

                    <div class="col-md-2">
                      <div class="mb-3">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" id="payment_status" class="select2 form-control">
                          <option value="">Choose...</option>
                          <option selected value="0">Pending</option>
                          <option value="1">Paid</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-2">
                      @include('globel.filter_agent_select')
                    </div>

                    <div class="col-md-2">
                      @include('globel.filter_customer_select')
                    </div>
                    <div class="col-md-2 text-end mt-4">
                      <button type="button" class="btn btn-danger me-1" id="filter-btn">
                        <i class="mdi mdi-filter"></i> Filter
                      </button>
                      <button type="button" class="btn btn-primary" id="reset-filter-btn">
                        <i class="fas fa-sync-alt"></i> Reset
                      </button>
                    </div>


                  </div>
                  {{-- <div class="row"> --}}


                  {{-- </div> --}}

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- end filters -->

      <!-- start table -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <table id="table" class="table table-striped table-sm " style="width:100%">
                <thead>
                  <tr>
                    <th>Invoice No</th>
                    <th>Agent</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Cost</th>
                    <th>Margin</th>
                    <th>Margin %</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>

        </div>
      </div>
      <!-- end table -->
    </div>
  </div>
  </div>

  <div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 95%;">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="invoiceModalLabel">Invoice</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0">
          <div style="display:flex; justify-content:center; align-items:center; height:80vh;">
            <iframe id="invoiceModalIframe" style="width:100%; height:100%; border:none;"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Delete Item -->
  <div class="modal fade" id="delete-sale-invoice">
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
              <p class="text-center">Are you sure you want to delete this sale-invoice?</p>
            </div>
            <div class="modal-footer-btn p-3 mt-2">
              <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-submit shadow-sm btn-danger"
                id="submit-sale-invoice-destroy">Delete</button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- /Delete Item -->

  <!-- Post Sale Invoice -->
  <div class="modal fade" id="post-sale-invoice">
    <div class="modal-dialog custom-modal-two">
      <div class="modal-content">
        <div class="page-wrapper-new p-0">
          <div class="content">
            <div class="modal-header border-0 custom-modal-header">
              <div class="page-title">
                <h4>Post Sale Invoice</h4>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

              </button>
            </div>

            <div class="modal-body custom-modal-body pt-3 pb-0">
              <p class="text-center">Are you sure you want to post this sale invoice?</p>
            </div>
            <div class="modal-footer-btn p-3 mt-2">
              <button type="button" class="btn btn-cancel me-2" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-submit shadow-sm btn-success"
                id="submit-sale-invoice-post">Post</button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- /Post Sale Invoice -->

  <!-- /Sale Invoice Receipt -->
  <div class="modal fade" id="create-sale-invoice-receipt">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="page-wrapper-new p-0">
          <div class="content">
            <div class="modal-header border-0 custom-modal-header">
              <div class="page-title">
                <h4>Sale Invoice Receipt</h4>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="create-receipt-form" class="modal-body custom-modal-body">

            </div>

            <div class="modal-footer-btn p-3 mt-2 d-flex justify-content-end">
              <button type="button" class="btn btn-cancel me-2 btn-dark" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-submit shadow-sm btn-primary"
                id="submit-sale-invoice-receipt-btn">Save</button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /Sale Invoice Receipt -->




  <!-- END: Content-->

  <script>
    $(document).ready(function() {
      var table = $('#table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: "{{ route('sale-invoice.index') }}",
          data: function(d) {
            d.start_date = $('#start_date').val();
            d.end_date = $('#end_date').val();
            d.payment_status = parseInt($('#payment_status').val());
            d.filter_customer_id = $('#filter_customer_id').val();
            d.filter_agent_id = $('#filter_agent_id').val();
          }
        },
        columns: [
          // { data: 'id',orderable: false, searchable: false },
          {
            data: 'invoice_no'
          },
          {
            data: 'agent'
          },
          {
            data: 'customer_name'
          },
          {
            data: 'date'
          },
          {
            data: 'grand_total'
          },
          {
            data: 'paid'
          },
          {
            data: 'balance_amount'
          },
          {
            data: 'total_material_cost'
          },
          {
            data: 'total_margin_amount'
          },
          {
            data: 'total_margin_percentage'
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
        $('#start_date').val('');
        $('#end_date').val('');
        $('#payment_status').val('').trigger('change');
        $('#filter_customer_id').val(null).trigger('change');
        $('#filter_agent_id').val(null).trigger('change');
        table.draw();
      });
      $('#start_date').on('change', function() {
        let startDate = $(this).val();

        // Set the end date to the start date if it's empty or less than the start date
        let endDate = $('#end_date').val();
        if (!endDate || endDate < startDate) {
          $('#end_date').val(startDate);
        }

        // Set the min attribute of the end date to the start date
        $('#end_date').attr('min', startDate);
      });




      $('#submit-sale-invoice-destroy').click(function() {
        let item_id = $(this).data('id');
        var submit_btn = $('#submit-sale-invoice-destroy');

        $.ajax({
          type: 'DELETE',
          url: "{{ route('sale-invoice.destroy', ':id') }}".replace(':id', item_id), // Using route name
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
              $('#delete-sale-invoice').modal('hide');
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


      $('#submit-sale-invoice-post').click(function() {
        let id = $(this).data('id');
        var submit_btn = $('#submit-sale-invoice-post');

        $.ajax({
          type: 'POST',
          url: "{{ route('sale-invoice.posting', ':id') }}".replace(':id', id), // Using route name
          data: {
            _token: "{{ csrf_token() }}" // Add CSRF token
          },
          beforeSend: function() {
            submit_btn.prop('disabled', true);
            submit_btn.html('Processing');
          },
          success: function(response) {

            submit_btn.prop('disabled', false).html('Post');

            if (response.success == true) {
              $('#post-sale-invoice').modal('hide');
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
            submit_btn.prop('disabled', false).html('Post');

            notyf.error({
              message: e.responseJSON.message,
              duration: 5000
            });
          }
        });
      });

      $('#submit-sale-invoice-receipt-btn').on('click', function(e) {
        e.preventDefault();
        var submit_btn = $('submit-sale-invoice-receipt-btn');
        let createformData = new FormData($('#create-sale-invoice-receipt-form')[0]);
        $.ajax({
          type: "POST",
          url: "{{ route('sale-invoice-receipt.store') }}",
          dataType: 'json',
          contentType: false,
          processData: false,
          cache: false,
          data: createformData,
          enctype: "multipart/form-data",
          beforeSend: function() {
            submit_btn.prop('disabled', true);
            submit_btn.html('Processing');
          },
          success: function(response) {

            submit_btn.prop('disabled', false).html('Save');

            if (response.success == true) {
              $('#create-sale-invoice-receipt').modal('hide');
              $('#create-sale-invoice-receipt-form')[0].reset(); // Reset all form data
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
            submit_btn.prop('disabled', false).html('Save');

            notyf.error({
              message: e.responseJSON.message,
              duration: 5000
            });
          }
        });
      });

    });

    function deleteSaleInvoice(id) {
      $('#submit-sale-invoice-destroy').data('id', id);
      $('#delete-sale-invoice').modal('show');
    }

    function posting(id) {
      $('#submit-sale-invoice-post').data('id', id);
      $('#post-sale-invoice').modal('show');
    }

    function createReceipt(id) {
      $.ajax({
        url: '{{ route('sale-invoice-receipt.create') }}',
        type: 'GET',
        data: {
          invoice_master_id: id
        },
        success: function(data) {
          $('#create-receipt-form').html(data);
          $('#create-sale-invoice-receipt').modal('show');
        }
      });

      $('#create-sale-invoice-receipt').modal('show');
    }
  </script>

  <script>
    $(document).ready(function() {
      $('#table thead tr').clone(true).appendTo('#table thead');
      $('#table thead tr:eq(1) th').each(function(i) {
        var title = $(this).text();
        $(this).html('<input type="text" placeholder="  ' + title +
          '"  class="form-control form-control-sm" />');


        // hide text field from any column you want too
        if (title == 'Action') {
          $(this).hide();
        }
        $('input', this).on('keyup change', function() {
          if (table.column(i).search() !== this.value) {
            table
              .column(i)
              .search(this.value)
              .draw();
          }
        });

      });
      var table = $('#table').DataTable({
        orderCellsTop: true,
        fixedHeader: true,
        retrieve: true,
        paging: false

      });
    });
  </script>
  {{-- <script>
function openInvoiceIframe(url) {
    const iframe = document.getElementById('invoice-frame');
    iframe.src = url;
    iframe.style.display = 'block';  // Show iframe
    iframe.scrollIntoView({ behavior: 'smooth' }); // Scroll to iframe
}
</script> --}}
<script>
function openInvoiceModal(url) {
    // Set iframe src
    const iframe = document.getElementById('invoiceModalIframe');
    iframe.src = url;

    // Show modal
    var myModal = new bootstrap.Modal(document.getElementById('invoiceModal'));
    myModal.show();
}
</script>
@endsection

{{-- 
Items

item_id

editItem
deleteItem
sale-invoice
Item 
--}}
