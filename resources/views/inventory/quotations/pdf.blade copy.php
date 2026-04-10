<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation</title>
    <style>

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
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

        .table-custom {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #333;
            padding: 8px;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #343a40;
            color: white;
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
        .v-top{
            vertical-align: text-top;
        }
        .m-1{
            margin:1px;
        }
        .m-2{
            margin:2px;
        }
        .m-3{
            margin:3px;
        }
        @page{
            margin:20px;
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Header: Logo and Company Info -->
       
        <header style="width: 100%;height:90px">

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
        @for($i=0;$i<10;$i++)

        <!-- Client Info and Quotation Details -->
        <table class="table-custom">
            <tr>
                <td class="fw-bold wt-48-percent">Client Information</td>
                <td class="fw-bold wt-48-percent text-end">Quotation Details</td>
            </tr>
            <tr>
                <td>{{ $data->customer->business_name ?? 'N/A' }}</td>
                <td class="text-end">Date:</b> {{ $data->formattedDate }}</td>
            </tr>
            <tr>
                <td>{{ $data->formattedLocation ?? '' }}</td>
                <td class="text-end"><b>Due Date:</b> {{ $data->formattedDueDate }}</td>
            </tr>
            <tr>
                <td>{{ $data->customer->tax_number ?? '' }}</td>
                <td class="text-end"><b>Total:</b> {{ config('setting.currency') . ' ' . number_format($data->details->sum('total'), 2) }}</td>
            </tr>
        </table>
 
     
        <!-- Quotation Table -->
        <table class="table">
            <thead class="text-center">
                <tr>
                    <th>Item</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Rate</th>
                    <th>Subtotal</th>
                    <th>{{ config('setting.Tax') }}</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->details as $value)
                    <tr>
                        <td>{{ $value->item->name ?? 'N/A' }}</td>
                        <td>{{ $value->item->name ?? 'N/A' }}</td>
                        <td class="text-end">{{ $value->quantity }}</td>
                        <td class="text-end">{{ number_format($value->selling_unit_price, 2) }}</td>
                        <td class="text-end">{{ number_format($value->net_amount, 2) }}</td>
                        <td class="text-end">{{ number_format($value->tax_amount, 2) }}</td>
                        <td class="text-end">{{ number_format($value->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-end">Subtotal</th>
                    <th class="text-end">{{ number_format($data->details->sum('net_amount'), 2) }}</th>
                </tr>
                @if ($data->details->sum('discount_amount') > 0)
                    <tr>
                        <th colspan="6" class="text-end">Discount</th>
                        <th class="text-end">{{ number_format($data->details->sum('discount_amount'), 2) }}</th>
                    </tr>
                @endif
                @if ($data->details->sum('vat_amount') > 0)
                    <tr>
                        <th colspan="6" class="text-end">{{ config('setting.Tax%') }}</th>
                        <th class="text-end">{{ number_format($data->details->sum('vat_amount'), 2) }}</th>
                    </tr>
                @endif
                <tr>
                    <th colspan="6" class="text-end">Grand Total</th>
                    <th class="text-end">{{ number_format($data->details->sum('total'), 2) }}</th>
                </tr>
            </tfoot>
        </table>
        @endfor
        <!-- Terms & Conditions -->
        <div class="mt-5">
            <h5 class="text-underline">Terms & Conditions</h5>
            {!! $data->customer_terms !!}
        </div>

    </div>
    
</body>
</html>
