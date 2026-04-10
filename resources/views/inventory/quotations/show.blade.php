@extends('template.tmp')
@section('title', 'Quotation')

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

    table tbody tr input.form-control {

      border-radius: 0rem !important;
      font-size: 11px;

    }

    #summary-table input.form-control {
      /* border: 0; */
      border-radius: 0.25rem !important;
    }

    .form-control:disabled,
    .form-control[readonly] {
      background-color: #eff2f780 !important;
      opacity: 1;
    }
  </style>
  <div class="main-content">
    <div class="page-content">
      <div class="container-fluid">

        <div class="card">
          <div class="card-body">
            <h4 class="card-title mb-4">Quotation</h4>

            <div class="row">
              <div class="col-md-4">
                <div class="mb-3">
                  <label class="form-label">Customer</label>
                  <p>{{ $data->customer->business_name ?? 'N/A' }}</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label class="form-label">Reference No</label>
                  <p>{{ $data->reference_no }}</p>
                </div>
              </div>


              <div class="col-md-4">
                <div class="mb-3">
                  <label class="form-label">Date</label>
                  <p>{{ date_dmY($data->date) }}</p>

                </div>
              </div>

            </div>
          </div>
        </div>


        @foreach ($detailsGroupByServices as $details)
          <div class="card">
            <div class="card-body">
              <h4 class="card-title mb-4">{{ $details[0]->serviceType->name }}</h4>

              <table id="table" class="table table-border" style="border-collapse:collapse;">
                <thead>
                  <tr>
                    <th style="width:4%">#</th>
                    <th style="width:40%" class="text-start">Description</th>
                    <th style="width:8%">Qty</th>
                    <th style="width:10%">Rate</th>
                    <th style="width:10%">Subtotal</th>
                    <th style="width:8%">{{ config('setting.Tax') }}</th>
                    <th style="width:20%">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($details as $value)
                    <tr>
                      <td class="text-start">{{ $loop->iteration }}</td>
                      {{-- <td class="text-start">{{ $value->item->name ?? 'N/A' }}</td> --}}
                      <td class="text-start">{{ $value->item->name ?? 'N/A' }}</td>
                      <td class="text-start">{{ $value->formattedQuantityValue }}</td>
                      <td class="text-start">{{ number_format($value->selling_unit_price, 2) }}</td>
                      <td class="text-start">{{ number_format($value->net_amount, 2) }}</td>
                      <td class="text-start">{{ number_format($value->tax_amount, 2) }}</td>
                      <td class="text-start">{{ number_format($value->total, 2) }}</td>
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <th class="text-start" class="fw-bold">Total</th>
                    <th class="text-start"></th>

                    <th class="text-start">{{ $details->sum('quantity') }}</th>

                    <th></th>
                    <th class="text-start">{{ number_format($details->sum('net_amount'), 2) }}</th>
                    <th class="text-start">{{ number_format($details->sum('tax_amount'), 2) }}</th>
                    <th class="text-start">{{ number_format($details->sum('total'), 2) }}</th>
                  </tr>
                </tfoot>

              </table>

            </div>
          </div>
        @endforeach


        <div class="card">
          <div class="card-body">
            {!! $data->customer_terms !!}
          </div>
        </div>


        <div class="card">
          <div class="card-body">

            <div class="row">
              

              <!-- Summary & Totals Table -->
              <div class="col-md-6">
                <h5 class="mb-3 text-success">Summary & Totals</h5>
                <table class="table table-bordered">
                  <tbody>
                    <tr>
                      <th>Subtotal</th>
                      <td>{{ $data->item_total_amount }}</td>
                    </tr>
                    <tr>
                      <th>Discount</th>
                      <td>{{ $data->total_discount_amount }}</td>
                    </tr>
                    <tr>
                      <th>VAT (5%)</th>
                      <td>{{ $data->total_tax_amount }}</td>
                    </tr>
                    <tr>
                      <th><strong>Grand Total</strong></th>
                      <td><strong class="text-success">{{ $data->grand_total }}</strong></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>


          </div>
        </div>


      </div>
    </div>
  </div>




@endsection
