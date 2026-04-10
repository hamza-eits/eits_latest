@extends('template.tmp')
@section('title', 'BOQ')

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
                        <h4 class="card-title mb-4">BOQ Order</h4>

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
                                        <th class="text-start">Modal</th>
                                        <th class="text-start">description</th>
                                        <th class="text-end">Qty</th>
                                        <th class="text-end">Unit Cost</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Unit Margin</th>
                                        <th class="text-end">Tot. Cost</th>
                                        <th class="text-end">Tot. Margin</th>
                                        <th class="text-end">Net Amount</th>
                                        <th class="text-end">Tax %</th>
                                        <th class="text-end">Tax Amount</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($details as $value)
                                        <tr>
                                            <td>{{ $value->item->model ?? 'N/A' }}</td>
                                            <td>{{ $value->item->name ?? 'N/A' }}</td>
                                            <td class="text-end">
                                                {{ $value->quantity }}
                                            </td>
                                            <td class="text-end">
                                                {{ $value->cost_unit_price }}
                                            </td>
                                            <td class="text-end">
                                                {{ $value->selling_unit_price }}
                                            </td>
                                            <td class="text-end">
                                                {{ $value->unit_margin_amount }}
                                            </td>
                                            <td class="text-end">
                                                {{ $value->cost_amount }}
                                            </td>
                                            <td class="text-end">
                                                {{ $value->margin_amount }}
                                            </td>
                                            <td class="text-end">
                                                {{ $value->net_amount }}
                                            </td>

                                            <td class="text-end">
                                                {{ $value->tax_rate }}

                                            </td>
                                            <td class="text-end">
                                                {{ $value->tax_amount }}
                                            </td>
                                            <td class="text-end">
                                                {{ $value->total }}
                                            </td>
                                        </tr>
                                        @if($value->engg_description != '')
                                        <tr class="">
                                            <td colspan="12" class="text-dark" ><b>Engg Description: </b>  {{ $value->engg_description }}</td>
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-start" class="fw-bold">Total</th>
                                        <th class="text-end"></th>

                                        <th class="text-end">
                                            {{ $details->sum('quantity') }}
                                        </th>
                                        <th class="text-end"></th>
                                        <th class="text-end"></th>
                                        <th class="text-end"></th>

                                        <th class="text-end">
                                            {{ $details->sum('cost_amount') }}
                                        </th>
                                        <th class="text-end">
                                            {{ $details->sum('margin_amount') }}
                                        </th>
                                        <th class="text-end">
                                            {{ $details->sum('net_amount') }}
                                        </th>

                                        <th class="text-end"></th>
                                        <th class="text-end">
                                            {{ $details->sum('tax_amount') }}
                                        </th>
                                        <th class="text-end">
                                            {{ $details->sum('total') }}
                                        </th>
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
                            <!-- Cost Breakdown Table -->
                            <div class="col-md-6">
                                <h5 class="mb-3 text-primary">Cost Breakdown</h5>
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th>Material Cost</th>
                                            <td>{{ $data->total_material_cost }}</td>
                                        </tr>
                                        <tr>
                                            <th>Labour Cost</th>
                                            <td>{{ $data->labour_cost }}</td>
                                        </tr>
                                        <tr>
                                            <th>Transport Cost</th>
                                            <td>{{ $data->transport_cost }}</td>
                                        </tr>
                                        <tr>
                                            <th>Material Delivery Cost</th>
                                            <td>{{ $data->material_delivery_cost }}</td>
                                        </tr>
                                        <tr>
                                            <th>Project Cost</th>
                                            <td>{{ $data->total_project_cost }}</td>
                                        </tr>
                                        <tr>
                                            <th>Margin</th>
                                            <td>
                                                {{ $data->total_margin_amount }}
                                                <span class="text-muted">({{ $data->total_margin_percentage }}%)</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Margin (Sub Material VAT)</th>
                                            <td>
                                                {{ $data->total_margin_after_vender_vat }}
                                                <span
                                                    class="text-muted">({{ $data->total_margin_percentage_after_vender_vat }}%)</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Summary & Totals Table -->
                            <div class="col-md-6">
                                <h5 class="mb-3 text-success">Summary & Totals</h5>
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th>Net Total</th>
                                            <td>{{ $data->item_total_amount }}</td>
                                        </tr>
                                        <tr>
                                            <th>Fixed Discount</th>
                                            <td>{{ $data->total_discount_amount }}</td>
                                        </tr>
                                        <tr>
                                            <th>Total After Discount</th>
                                            <td>{{ $data->total_after_discount }}</td>
                                        </tr>
                                        <tr>
                                            <th>VAT Amount</th>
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
