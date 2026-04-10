@extends('template.tmp')
@section('title', 'Quotation')

@section('content')
     <style>
        .table th,
        .table td {
            vertical-align: middle;
        }

        .company-info {
            text-align: right;
        }

        .table thead th {
            background-color: #343a40;
            color: white;
        }

        .logo {
            max-height: 90px;
        }

        .form-control-plaintext {
            border-bottom: 1px solid #ccc;
            border-radius: 0;
        }
    </style>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="container bg-white p-4 shadow-sm rounded">
                    <!-- Company Info and Logo -->
                    <div class="row align-items-center mb-4">
                        <div class="col-md-6">
                            <img src="{{ asset('company/' . $company->logo) }}" alt="Company Logo" style="max-height: 80px;">
                        </div>
                        <div class="col-md-6 text-md-end text-start">
                            <address class="mb-0">
                                <strong>{{ $company->name }}</strong><br>
                                {{ $company->address }}<br>
                                {{ $company->email }}<br>
                                {{ $company->contact_no }}<br>
                                <b>TRN:</b> {{ $company->trn_no }}
                            </address>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row align-items-start mb-4">
                        <!-- Client Information -->
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold mb-2">Client Information</h6>
                            <div>
                                <div class="mb-1">{{ $data->customer->business_name ?? 'N/A' }}</div>
                                <div class="mb-1">{{ $data->formattedLocation ?? '' }}</div>
                                <div class="mb-1">{{ $data->customer->tax_number ?? '' }}</div>


                            </div>
                        </div>

                        <!-- Quotation Details -->
                        <div class="col-md-6 mb-3 text-md-end text-start">
                            <h6 class="fw-bold mb-2">Quotation Details</h6>
                            <div>
                                <div class="mb-1">
                                    <b>Date:</b> {{ $data->formattedDate }}
                                </div>
                                <div class="mb-1">
                                    <b>Due Date:</b> {{ $data->formattedDueDate }}
                                </div>
                                <div class="mb-1">
                                    <b>Total:</b>
                                    {{ config('setting.currency') . ' ' . number_format($data->details->sum('total'), 2) }}
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="text-center">
                                <tr>
                                    <th>Item</th>
                                    <th>Description</th>
                                    <th>Quantity</th>
                                    <th>Rate </th>
                                    <th>Subtotal</th>
                                    <th>{{ config('setting.Tax') }} </th>
                                    <th>Amount </th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ($data->details as $value)
                                    <tr>
                                        <td>
                                            {{ $value->item->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $value->item->name ?? 'N/A' }}
                                        </td>
                                        <td class="text-end">
                                            {{ $value->quantity }}
                                        </td>
                                        <td class="text-end">
                                            {{ $value->selling_unit_price }}
                                        </td>
                                        <td class="text-end">
                                            {{ $value->net_amount }}
                                        </td>


                                        <td class="text-end">
                                            {{ $value->tax_amount }}
                                        </td>
                                        <td class="text-end">
                                            {{ $value->total }}
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="6" class="text-end">Subtotal</th>
                                    <th class="text-end">{{ $data->details->sum('net_amount') }}</th>
                                </tr>
                                @if ($data->details->sum('discount_amount') > 0)
                                    <tr>
                                        <th colspan="6" class="text-end">Discount</th>
                                        <th class="text-end">{{ $data->details->sum('discount_amount') }}</th>
                                    </tr>
                                @endif
                                @if ($data->details->sum('vat_amount') > 0)
                                    <tr>
                                        <th colspan="6" class="text-end">{{ config('setting.Tax%') }}</th>
                                        <th class="text-end">{{ $data->details->sum('vat_amount') }}</th>
                                    </tr>
                                @endif

                                <tr>
                                    <th colspan="6" class="text-end">Grand Total</th>
                                    <th class="text-end">{{ $data->details->sum('total') }}</th>
                                </tr>

                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-5">
                        <h5 class="text-decoration-underline">Terms & Conditions</h5>
                        {!! $data->customer_terms !!}
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
