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

                <form id="sale-invoice-create-form" method="POST">
                    @csrf
                    <input type="hidden" name="invoice_master_boq_id" value="{{ $invoiceMasterBoq->id }}">


                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Sale Invoice</h4>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Customer</label>
                                        <p>{{ $invoiceMasterBoq->customer->business_name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Reference No</label>
                                        <p>{{ $invoiceMasterBoq->reference_no }}</p>
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Date</label>
                                        <p>{{ date_dmY($invoiceMasterBoq->date) }}</p>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Item Details</h4>

                            <table id="table" class="table table-border" style="border-collapse:collapse;">
                                <thead>
                                    <tr>
                                        <th class="text-start">Service</th>
                                        <th class="text-start">Item</th>
                                        <th class="text-start">Stock Qty</th>
                                        <th class="text-start">Order Qty</th>
                                        <th class="text-start">Unit Cost</th>
                                        <th class="text-start">Unit Selling Price</th>
                                        <th class="text-start">VAT Amount</th>
                                        <th class="text-start">Total Amount</th>
                                        <th class="text-start">Status</th>


                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $row)
                                        <tr>
                                            <td>{{ $row['serviceTypeName'] }}</td>
                                            <td>{{ $row['itemName'] }}</td>
                                            <td>{{ $row['currentStockQty'] }}</td>
                                            <td>{{ $row['formattedQuantityValue'] }}</td>
                                            <td>{{ $row['cost_unit_price'] }}</td>
                                            <td>{{ $row['selling_unit_price'] }}</td>
                                            <td>{{ $row['tax_amount'] }}</td>

                                            <td>{{ $row['total'] }}</td>
                                            <td>
                                                @if ($row['isOutOfStock'] == 1)
                                                    <i class="bx bx-x-circle text-danger font-size-20"></i>
                                                @else
                                                    <i class="bx bx-check-circle text-success font-size-20"></i>
                                                @endif
                                            </td>
                                        </tr>
                                        <input type="hidden" name="item_id[]" value="{{ $row['item_id'] }}">
                                        <input type="hidden" name="service_type_id[]" value="{{ $row['serviceTypeId'] }}">
                                        <input type="hidden" name="quantity[]" value="{{ $row['quantity'] }}">
                                        <input type="hidden" name="is_lump_sum[]" value="{{ $row['isLumpSum'] }}">
                                        <input type="hidden" name="cost_unit_price[]" value="{{ $row['cost_unit_price'] }}">
                                        <input type="hidden" name="selling_unit_price[]" value="{{ $row['selling_unit_price'] }}">


                                        <input type="hidden" name="net_amount[]" value="{{ $row['net_amount'] }}">
                                        <input type="hidden" name="tax_type[]" value="{{ $row['tax_type'] }}">
                                        <input type="hidden" name="tax_rate[]" value="{{ $row['tax_rate'] }}">
                                        <input type="hidden" name="tax_amount[]" value="{{ $row['tax_amount'] }}">

                                        <input type="hidden" name="cost_amount[]" class="row-cost-amount"
                                            value="{{ $row['cost_amount'] }}">
                                        <input type="hidden" name="total[]" value="{{ $row['total'] }}">
                                        <input type="hidden" name="isOutOfStock[]" value="{{ $row['isOutOfStock'] }}">
                                    @endforeach
                                </tbody>


                            </table>

                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <!-- Left Column: Cost Inputs -->
                                <div class="col-md-6">
                                    <h5 class="mb-3 text-primary">Cost Breakdown</h5>

                                    <div class="mb-3">
                                        <label class="form-label">Material Cost</label>
                                        <input name="total_material_cost" value="{{ $summaryData['total_material_cost'] }}"
                                            class="form-control" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Labour Cost</label>
                                        <input value="{{ $summaryData['labour_cost'] }}" class="form-control" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Transport Cost</label>
                                        <input value="{{ $summaryData['transport_cost'] }}" class="form-control" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Material Delivery Cost</label>
                                        <input value="{{ $summaryData['material_delivery_cost'] }}" class="form-control" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Project Cost</label>
                                        <input name="total_project_cost" value="{{ $summaryData['total_project_cost'] }}"
                                            class="form-control" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Margin</label>
                                        <div class="input-group">
                                            <input name="total_margin_amount" class="form-control" step="0.01"
                                                value="{{ $summaryData['total_margin_amount'] }}" readonly>
                                            <span class="input-group-text bg-light">%</span>
                                            <input name="total_margin_percentage"
                                                value="{{ $summaryData['total_margin_percentage'] }}"
                                                class="form-control" readonly>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Margin (sub material vat)</label>
                                        <div class="input-group">
                                            <input name="total_margin_after_vender_vat"
                                                value="{{ $summaryData['total_margin_after_vender_vat'] }}"
                                                class="form-control" readonly>
                                            <span class="input-group-text bg-light">%</span>
                                            <input name="total_margin_percentage_after_vender_vat"
                                                value="{{ $summaryData['total_margin_percentage_after_vender_vat'] }}"
                                                class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>


                                <!-- Right Column: Totals Summary -->
                                <div class="col-md-6">
                                    <h5 class="mb-3 text-success">Summary & Totals</h5>

                                    <div class="mb-3">
                                        <label class="form-label">Net Total</label>
                                        <input value="{{ $summaryData['item_total_amount'] }}" class="form-control" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Fixed Discount</label>
                                        <input value="{{ $summaryData['total_discount_amount'] }}" class="form-control" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Total After Discount</label>
                                        <input value="{{ $summaryData['total_after_discount'] }}" class="form-control" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">VAT Amount</label>
                                        <input value="{{ $summaryData['total_tax_amount'] }}" class="form-control"  readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label"><strong>Grand Total</strong></label>
                                        <input value="{{ $summaryData['grand_total'] }}" class="form-control fw-bold text-success"  readonly>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <div>
                            <button type="submit" id="submit-sale-invoice-btn"
                                class="btn btn-success w-md">Save</button>
                            <a href="{{ route('boq.index') }}"class="btn btn-secondary w-md ">Cancel</a>
                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        $('#sale-invoice-create-form').on('submit', function(e) {
            e.preventDefault();
            var submit_btn = $('#submit-sale-invoice-btn');
            let formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('boq.storeSaleInvoice') }}",
                dataType: 'json',
                contentType: false,
                processData: false,
                cache: false,
                data: formData,
                enctype: "multipart/form-data",
                beforeSend: function() {
                    submit_btn.prop('disabled', true);
                    submit_btn.html('Processing');
                },
                success: function(response) {

                    submit_btn.prop('disabled', false).html('Save');

                    if (response.success == true) {
                        $('#sale-invoice-create-form')[0].reset(); // Reset all form data

                        notyf.success({
                            message: response.message,
                            duration: 3000
                        });
                        // Redirect after success notification
                        setTimeout(function() {
                            window.location.href = '{{ route('sale-invoice.index') }}';
                        }, 200);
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
    </script>



@endsection
