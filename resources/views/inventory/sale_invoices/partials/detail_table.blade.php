  <div class="card">
                    <div class="card-body">
                        <table id="table" class="table table-border" style="border-collapse:collapse;">
                           <thead>
                                <tr>
                                    <th width="15%" class="text-start">Item</th>
                                    <th width="7%" class="text-center">Cost Price</th>
                                    <th width="7%" class="text-center">Stock Qty</th>
                                    <th width="7%" class="text-center">Qty</th>
                                    <th width="7%" class="text-center">Cost Amount</th>
                                    <th width="7%" class="text-center">Selling Price</th>
                                    <th width="10%" class="text-center">Net Amount</th>
                                    <th width="7%" class="text-center">Unit Margin</th>
                                    <th width="10%" class="text-center">Margin Amount</th>
                                    <th width="7%" class="text-center">Tax %</th>
                                    <th width="7%" class="text-center">Tax Amount</th>
                                    <th width="10%" class="text-center">Total</th>
                                </tr>
                           </thead>
                           <tbody>
                                @forelse ($invoiceMasterBoq->details as $detail)
                                <tr>
                                    <td>

                                        <input type="hidden" name="check_stock_qty[]" value="{{ $detail->item->check_stock_qty }}">

                                        <input type="text" value="{{ $detail->item->name }}" class="form-control"  readonly>
                                        <select  style="display:none" name="item_id[]" class="form-control row-item-select" invoiceMasterBoq-item-id="">
                                            <option value="">Choose</option>
                                            @foreach ($items as $item)
                                                <option 
                                                    @selected($item['id'] === $detail->item_id)
                                                    value="{{ $item['id'] }}"
                                                    invoiceMasterBoq-check-stock-qty = "{{ $item['stockQtyCheck'] }}"
                                                    invoiceMasterBoq-stock-qty = "{{ $item['stockQty'] }}"
                                                    invoiceMasterBoq-unit-cost = "{{ $item['unitCost'] }}">
                                                    {{ $item['name'] }}
                                                </option>   
                                            @endforeach
                        
                                        </select>   
                                    </td>
                                    <td>
                                        <input type="number" name="cost_unit_price[]" value="{{ $detail->cost_unit_price }}" class="form-control text-end row-cost-unit-price row-calculation" step="0.01" readonly>
                                    </td>
                                   
                                    <td>
                                        <input type="number" name="stock_quantity[]" class="form-control text-end row-stock-quantity" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="quantity[]" value="{{ $detail->quantity }}" class="form-control text-end row-quantity row-calculation" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="cost_amount[]" value="{{ $detail->cost_amount }}" class="form-control text-end row-cost-amount row-calculation" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="selling_unit_price[]" value="{{ $detail->selling_unit_price }}" class="form-control text-end row-selling-unit-price row-calculation" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="net_amount[]" class="form-control text-end row-net-amount" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="unit_margin_amount[]" class="form-control text-end row-unit-margin-amount row-calculation" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="margin_amount[]" class="form-control text-end row-margin-amount" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="hidden" name="tax_type[]" value="exclusive"> 
                                        <input type="text"  value="{{ $detail->tax_rate }}" class="form-control" readonly> 
                        
                                        <select style="display:none"  name="tax_rate[]" class="form-control form-select row-tax-select">
                                            @foreach ($taxes as $tax)
                                                <option 
                                                    @selected($tax->rate === $detail->tax_rate)
                                                    invoiceMasterBoq-tax-rate="{{ $tax->rate }}" 
                                                    value="{{ $tax->rate }}">
                                                    {{ $tax->rate }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="tax_amount[]" class="form-control text-end row-tax-amount" step="0.01" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="total[]" class="form-control text-end row-total" step="0.01" readonly>
                                    </td>
                                    
                                </tr>
                                @empty

                                @endforelse
                           </tbody>
                           <tfoot>
                                <tr>
                                    <td class="fw-bold">Total</td>
                                    <td></td>
                                   
                                    <td>
                                        <input type="number" name="total_stock_quantity" id="total-stock-quantity" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="total_quantity" id="total-quantity" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="total_cost_amount" id="total-cost-amount" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td></td>
                                    <td>
                                        <input type="number" name="total_net_amount" id="total-net-amount" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td></td>
                                    <td>
                                        <input type="number" name="total_margin_amount" id="total-margin-amount" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td></td>
                                    <td>
                                        <input type="number" name="total_tax_amount" id="total-tax-amount" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                    <td>
                                        <input type="number" name="grand_total" id="grand-total" class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                                    </td>
                                </tr>
                            </tfoot>
                            
                        </table>
                       
                    </div>
                </div>
