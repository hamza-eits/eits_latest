<!DOCTYPE html>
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
    @foreach($groupedDetails as $serviceType => $details)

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
</html>
