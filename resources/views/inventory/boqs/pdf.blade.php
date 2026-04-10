<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>BOQ</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 12px;
      /* margin: 30px; */
      color: #000;
    }

    .container {
      width: 100%;
    }

    .row {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 20px;
    }

    .col-6 {
      width: 48%;
    }

    .wt-48-percent {
      width: 48%;
    }

    .text-end {
      text-align: right;
    }

    .text-center {
      text-align: center;
    }

    .text-start {
      text-align: left;
    }

    .border-bottom {
      border-bottom: 1px solid #333;
    }

    .table-custom {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    .table-summary {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    .table-summary td {
      font-weight: bold;
    }

    /* First td in each row */
    .table-summary td:nth-child(1) {
      text-align: left;
      border-bottom: 1px solid #333;
    }

    /* Second td in each row */
    .table-summary td:nth-child(2) {
      text-align: right;
      border-bottom: 1px solid #333;
    }

    .table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .table th,
    .table td {
      border: 1px solid #333;
      padding: 1px 3px;
      vertical-align: middle;
      line-height: 15px;

    }

    .table thead th {
      background-color: #C9DAF8;
      color: black;
    }

    .logo {
      max-height: 80px;
    }

    .text-underline {
      text-decoration: underline;
    }

    .mt-5 {
      margin-top: 40px;
    }

    .mb-1 {
      margin-bottom: 5px;
    }

    .fw-bold {
      font-weight: bold;
    }

    .v-top {
      vertical-align: text-top;
    }

    .m-1 {
      margin: 1px;
    }

    .m-2 {
      margin: 2px;
    }

    .m-3 {
      margin: 3px;
    }

    @page {
      margin: 30px;
      font-size: 14px;
      line-height: 20px;
    }
  </style>
</head>

<body>
  <div class="container">

    <!-- Header: Logo and Company Info -->

    <header style="width: 100%;height:100px">

      <!-- Left: Logo -->
      <div style="float: left; width: 40%;">
        <img src="{{ public_path('company/' . $company->logo) }}" style="max-width: 125px;" alt="Company Logo">
      </div>

      <!-- Right: Company Info -->
      <div style="float: right; width: 58%; text-align: right;">
        <address>
          <strong>{{ $company->name }}</strong><br>
          {{ $company->address }}<br>
          {{ $company->email }}<br>
          {{ $company->contact_no }}<br>
          <b>TRN:</b> {{ $company->trn_no }}
        </address>
      </div>

    </header>


    <hr>


    <!-- Client Info and Quotation Details -->
    <table class="table-custom">
      <tr>
        <td class="fw-bold wt-48-percent">Client Information</td>
        <td class="fw-bold wt-48-percent text-end">Quotation Details</td>
      </tr>
      <tr>
        <td><b>Name: </b> {{ $data->customer->business_name ?? 'N/A' }}</td>
        <td class="text-end"><b>Date:</b> {{ $data->formattedDate }}</td>
      </tr>
      <tr>
        <td><b>Location: </b>{{ $data->formattedLocation ?? '' }}</td>
        <td class="text-end"><b>Due Date:</b> {{ $data->formattedDueDate }}</td>
      </tr>
      <tr>
        <td>{{ $data->customer->tax_number ?? '' }}</td>
        <td class="text-end"><b>Total:</b>
          {{ config('setting.currency') . ' ' . number_format($data->details->sum('total'), 2) }}</td>
      </tr>
    </table>


    @foreach ($groupedDetails as $details)
      <!-- Quotation Table -->
      <table class="table">
        <thead>
          <tr>
            <th colspan="11" style="padding: 5px">{{ $details[0]->serviceType->name ?? '' }}</th>

          </tr>
          <tr>
            <th style="width:3%">#</th>
            {{-- <th style="width:20%" class="text-start">Item</th> --}}
            <th style="width:20%" class="text-start">Description</th>
            <th style="width:8%">Unit Cost</th>
            <th style="width:8%">VAT per Unit</th>
            <th style="width:8%">Unit Cost (incl. VAT)</th>
            <th style="width:9%">Unit Margin</th>
            <th style="width:9%">Selling Price</th>
            <th style="width:9%">Quantity</th>
            <th style="width:8%">Total Cost</th>
            <th style="width:8%">Total Margin</th>
            <th style="width:10%">Total Price</th>
            {{-- <th style="width:8%">{{ config('setting.Tax') }}</th>
                        <th style="width:16%">Amount</th> --}}
          </tr>
        </thead>
        <tbody>
          @foreach ($details as $value)
            <tr>
              <td class="text-center">{{ $loop->iteration }}</td>
              {{-- <td class="text-start">{{ $value->item->name ?? 'N/A' }}</td> --}}
              <td class="text-start">{{ $value->item->name ?? 'N/A' }}</td>
              <td class="text-end">{{ number_format($value->cost_unit_price, 2) }}</td>
              <td class="text-end">{{ number_format($value->tax_rate, 2) }}</td>
              <td class="text-end">{{ number_format($value->cost_unit_price + $value->tax_rate, 2) }}</td>
              <td class="text-end">{{ number_format($value->unit_margin_amount, 2) }}</td>
              <td class="text-end">{{ number_format($value->selling_unit_price, 2) }}</td>
              <td class="text-center">{{ $value->formattedQuantityValue }}</td>
              <td class="text-end">{{ number_format($value->cost_amount, 2) }}</td>
              <td class="text-end">{{ number_format($value->margin_amount, 2) }}</td>
              <td class="text-end">{{ number_format($value->total, 2) }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <th colspan="7"></th>
            <th class="text-center">{{ number_format($details->sum('quantity'), 2) }}</td>
              {{-- <th></th> --}}
            <th class="text-end">{{ number_format($details->sum('net_amount'), 2) }}</th>
            <th class="text-end">{{ number_format($details->sum('tax_amount'), 2) }}</th>
            <th class="text-end">{{ number_format($details->sum('total'), 2) }}</th>
          </tr>
        </tfoot>
        @php
          $subtotal = number_format($details->sum('net_amount'), 2);
          $discountAmount = number_format($details->sum('discount_amount'), 2);
          $taxAmount = number_format($details->sum('tax_amount'), 2);
          $grandTotal = number_format($details->sum('total'), 2);
        @endphp
      </table>
    @endforeach



    <table style="width: 100%;">
      <tr>
        {{-- section left --}}
        <td style="width: 30%; vertical-align: top;">
          <table class="table-summary" style="width: 100%;">
            <thead>
              <tr>
                <th style="width: 70%"></th>
                <th style="width: 30%"></th>
              </tr>
            </thead>
            <tbody>
              @foreach ($groupedDetails as $details)
                <tr>
                  <td>{{ $details[0]->serviceType->name ?? '' }}</td>
                  <td style="text-align: right;">{{ number_format($details->sum('total'), 2) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </td>
        <td style="width: 5%; vertical-align: top;"></td>

        {{-- section center --}}
        <td style="width: 30%; vertical-align: top;">
          <table class="table-summary" style="width: 100%">
            <thead>
              <tr>
                <th style="width: 70%"></th>
                <th style="width: 30%"></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Material Cost</td>
                <td style="text-align: right;">{{ number_format($data->total_material_cost, 2) }}</td>
              </tr>
              <tr>
                <td>Labour Cost</td>
                <td style="text-align: right;">{{ number_format($data->labour_cost, 2) }}</td>
              </tr>
              <tr>
                <td>Transport Cost</td>
                <td style="text-align: right;">{{ number_format($data->transport_cost, 2) }}</td>
              </tr>
              <tr>
                <td>Material Delivery Cost</td>
                <td style="text-align: right;">{{ number_format($data->material_delivery_cost, 2) }}</td>
              </tr>
              <tr>
                <td>Project Cost</td>
                <td style="text-align: right;">{{ number_format($data->total_project_cost, 2) }}</td>
              </tr>
              <tr>
                <td>Total Margin After Discount</td>
                <td style="text-align: right;">{{ number_format($data->total_margin_after_vender_vat, 2) }}</td>
              </tr>
              <tr>
                <td>Percentage Margin</td>
                <td style="text-align: right;">{{ number_format($data->total_margin_percentage_after_vender_vat, 2) }}</td>
              </tr>
            </tbody>
          </table>
        </td>
        <td style="width: 5%; vertical-align: top;"></td>

        {{-- section right --}}
        <td style="width: 30%; vertical-align: top;">
          <table class="table-summary" style="width: 100%">
            <thead>
              <tr>
                <th style="width: 70%"></th>
                <th style="width: 30%"></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Subtotal</td>
                <td style="text-align: right;">{{ $data->total_net_amount }}</td>
              </tr>
              <tr>
                <td>Discount</td>
                <td style="text-align: right;">{{ $data->total_discount_amount }}</td>
              </tr>
              <tr>
                <td>{{ config('setting.Tax%') }}</td>
                <td style="text-align: right;">{{ $data->total_tax_amount }}</td>
              </tr>
              <tr>
                <td>Grand Total</td>
                <td style="text-align: right;">{{ $data->grand_total }}</td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </table>


    <!-- Terms & Conditions -->
    <div style="width:100%" class="mt-5">
      {!! $data->customer_terms !!}
    </div>



  </div>

</body>

</html>


{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
        }

        .container {
            width: 100%;
            padding: 0 10px;
        }

        .title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #1a4e9c;
            margin: 20px 0;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .fw-bold { font-weight: bold; }

        /* Logo & Reference Table */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .header-table td {
            vertical-align: top;
            padding: 5px;
        }

        .reference-table {
            width: 100%;
            border-collapse: collapse;
        }

        .reference-table th, .reference-table td {
            padding: 6px;
            text-align: left;
            border: 1px solid #ccc;
            font-size: 12px;
        }

        .reference-table th {
            background-color: #d0e4fc;
            color: #000;
        }

        /* Client/Contractor Info */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .info-block {
            width: 48%;
        }

        .sub-info-table {
            width: 100%;
            border: 1px solid #ccc;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .sub-info-table th {
            background-color: #e2ecf9;
            color: #1a4e9c;
            padding: 6px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        .sub-info-table td {
            padding: 6px;
            border-top: 1px solid #ccc;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th, .items-table td {
            border: 1px solid #aaa;
            padding: 8px;
        }

        .items-table th {
            background-color: #d0e4fc;
            color: #000;
            font-weight: bold;
            text-align: center;
        }

        .items-table td.text-center {
            text-align: center;
        }

        .items-table td.text-right {
            text-align: right;
        }

        /* Section Heading */
        .section-heading {
            background-color: #1a4e9c;
            color: white;
            padding: 8px 10px;
            font-size: 14px;
            font-weight: bold;
            margin-top: 20px;
        }

    </style>
</head>
<body>
<div class="container">

    <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td class="text-left" style="width: 50%;">
                <img src="{{ asset('company/' . $company->logo) }}" alt="Company Logo" style="width: 120px;">
            </td>
            <td class="text-right" style="width: 50%;">
                <table class="reference-table">
                    <tr>
                        <th>Reference No</th>
                        <td>{{ $data->reference_no }}</td>
                    </tr>
                    <tr>
                        <th>Quotation Date</th>
                        <td>{{ $data->formattedDate }}</td>
                    </tr>
                    <tr>
                        <th>Quotation Expiry</th>
                        <td>{{ $data->formattedDueDate }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Title -->
    <div class="title">QUOTATION</div>

    <!-- Client & Contractor Info -->
    <table class="info-table">
        <tr>
            <td class="info-block">
                <table class="sub-info-table">
                    <tr><th>Service Provider</th></tr>
                    <tr>
                        <td class="fw-bold">
                            <div style="margin: 5px">{{ $company->name }}</div> 
                            <div style="margin: 5px">{{ $company->trn_no }}</div> 
                            <div style="margin: 5px">P.O. Box: 92191, Dubai, UAE</div>
                            <div style="margin: 5px">{{ $company->contact_no }}</div> 
                            <div style="margin: 5px">{{ $company->email }}</div> 

                        </td>
                    </tr>
                </table>
            </td>
            <td class="info-block">
                <table class="sub-info-table">
                    <tr><th>Client</th></tr>
                     <tr>
                       
                        <td class="fw-bold">
                            <div style="margin: 5px">{{ $data->customer->business_name ?? '-' }}</div> 
                            <div style="margin: 5px">{{ $data->customer->tax_number }}</div> 
                            <div style="margin: 5px">{{ $data->formattedLocation }}</div>
                            <div style="margin: 5px">{{ $data->customer->phone ?? '-' }}</div>
                            <div style="margin: 5px; color:white">-</div>

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Work Description Section -->
    @foreach ($groupedDetails as $serviceType => $details)

        <div class="section-heading">{{ $serviceType }}</div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 10%;">S/No</th>
                    <th style="width: 60%;">Description</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 10%;">Price</th>
                    <th style="width: 20%;">Total Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($details as $row)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $row->item->description }}</td>
                    <td class="text-center">{{ $row->quantity }}</td>
                    <td class="text-center">{{ $row->selling_unit_price }}</td>
                    <td class="text-right">{{ $row->total }}</td>
                </tr>
                @endforeach

                <tr>
                    <td></td>
                    <td></td>
                    <td class="fw-bold text-center">{{ $details->sum('quantity') }}</td>
                    <td></td>
                    <td class="fw-bold text-right">{{ number_format($details->sum('total'),2) }}</td>
                </tr>
                
            </tbody>
        </table>
    @endforeach

</div>
</body>
</html> --}}
