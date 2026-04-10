<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sale Invoice</title>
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
        .border-bottom{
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
            margin:30px;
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
                <td class="fw-bold wt-48-percent text-end">Invoice Details</td>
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
                <td class="text-end"><b>Total:</b> {{ config('setting.currency') . ' ' . number_format($data->details->sum('total'), 2) }}</td>
            </tr>
        </table>
 
     
        @foreach ($detailsGroupByService as $details)
            <!-- Quotation Table -->
            <table class="table">
                <thead>
                    <tr>
                        <th colspan="7" style="padding: 5px">{{ $details[0]->serviceType->name ?? '' }}</th>

                    </tr>
                    <tr>
                        <th style="width:3%">#</th>
                        {{-- <th style="width:20%" class="text-start">Item</th> --}}
                        <th style="width:20%" class="text-start">Description</th>
                        <th style="width:8%">Qty</th>
                        <th style="width:8%">Rate</th>
                        <th style="width:10%">Subtotal</th>
                        <th style="width:8%">{{ config('setting.Tax') }}</th>
                        <th style="width:16%">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($details as $value)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            {{-- <td class="text-start">{{ $value->item->name ?? 'N/A' }}</td> --}}
                            <td class="text-start">{{ $value->item->name ?? 'N/A' }}</td>
                            <td class="text-center">{{ $value->formattedQuantityValue }}</td>
                            <td class="text-end">{{ number_format($value->selling_unit_price, 2) }}</td>
                            <td class="text-end">{{ number_format($value->net_amount, 2) }}</td>
                            <td class="text-end">{{ number_format($value->tax_amount, 2) }}</td>
                            <td class="text-end">{{ number_format($value->total, 2) }}</td>
                        </tr>
                    @endforeach  
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2"></th>
                        <th class="text-center">{{ number_format($details->sum('quantity'),2) }}</td>
                        <th></th>
                        <th class="text-end">{{ number_format($details->sum('net_amount'),2) }}</th>
                        <th class="text-end">{{ number_format($details->sum('tax_amount'),2) }}</th>
                        <th class="text-end">{{ number_format($details->sum('total'),2) }}</th>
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
                <td style="width: 40%; vertical-align: top;">
                    <table class="table-summary" style="width: 100%;">
                        <thead>
                            <tr>
                                <th style="width: 70%"></th>
                                <th style="width: 30%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detailsGroupByService as $details)
                                <tr>
                                    <td>{{ $details[0]->serviceType->name ?? '' }}</td>
                                    <td style="text-align: right;">{{ number_format($details->sum('total'), 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
                {{-- section center --}}
                <td style="width: 20%; vertical-align: top;">

                </td>
                {{-- section right --}}
                <td style="width: 40%; vertical-align: top;">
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



        <table class="table" style="width: 100%">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Voucher No</th>
                    <th>Type</th>
                    <th>Narration</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>
                @forelse($receivingVouchers as $voucher)
                    <tr>
                        <td>{{ $voucher->date }}</td>
                        <td>
                            <a 
                                target="_blank"
                                href="{{ route('voucher.show',$voucher->id) }}">
                                {{ $voucher->voucher_no }}
                            </a>
                        </td>
                        <td>{{ $voucher->type }}</td>
                        <td>{{ $voucher->narration }}</td>
                        <td class="text-end">{{ $voucher->total_amount }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <th>Total</th>
                        <th class="text-end">{{ number_format($receivingVouchers->sum('total_amount'), 2) }}</th>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-warning">No Payment Received Yet...</td>
                    </tr>
                @endforelse
            
                
            </tbody>

        </table>





       <!-- Terms & Conditions -->
        {{-- <div style="width:100%" class="mt-5">
            {!! $data->customer_terms !!}
        </div> --}}
       
       

    </div>
        
</body>
</html>
