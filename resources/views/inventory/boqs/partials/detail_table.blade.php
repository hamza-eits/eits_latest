
 <div class="card">
     <div class="card-body">
         <div class="table-responsive">
         <table id="table" class="table table-striped table-sm" style="border-collapse:collapse;">
             <thead>
                 <tr>
                     <th width="2%" class="text-end"></th>
                     <th width="3%" class="text-end"></th>
                     <th width="20%" class="text-start">Item</th>
                     <th width="5%" class="text-center">Cost Price</th>
                     <th width="5%" class="text-center">Cost Amount</th>
                     <th width="5%" class="text-center">Stock Qty</th>
                     <th width="5%" class="text-center">L/S</th>
                     <th width="5%" class="text-center">Qty</th>
                     <th width="5%" class="text-center">Selling Price</th>
                     <th width="9%" class="text-center">Net Amount</th>
                     <th width="5%" class="text-center">Margin %</th>
                     <th width="5%" class="text-center">Unit Margin</th>
                     <th width="5%" class="text-center">Margin Amount</th>
                     <th width="10%" class="text-center">Tax %</th>
                     <th width="5%" class="text-center">Tax Amount</th>
                     <th width="10%" class="text-center">Total</th>
                     <th width="3%" class="text-center"></th>
                 </tr>
             </thead>
             <tbody id="table-body">
                 @foreach ($data->details as $detail)
                     <tr>
                        <td class="drag-handle text-center">
                            <i class="bx bx-dots-vertical-rounded bx-sm"></i>
                        </td>
                        <td class="text-start">
                            <a href="#" class="btn btn-sm btn-primary row-item-image-btn" data-item-id="" title="Edit">
                                <i class="bx bx-edit-alt fs-5"></i>
                            </a>
                        </td>
                         <td>
                            <select name="service_type_id[]" class="form-control form-control-sm row-service-type-select border-dark " style="width: 100%">
                                <option value="">Choose Service Type.....</option>
                                @foreach ($serviceTypes as $type)
                                    <option value="{{ $type->id }}"
                                        @selected($detail->service_type_id == $type->id)
                                    >{{ $type->name }}</option>
                                @endforeach
                            </select>   

                             <select name="item_id[]" class="form-control select2 row-item-select" style="width: 100%"
                                 data-item-id="">
                                 <option value="">Choose</option>
                                 @foreach ($items as $item)
                                     <option @selected($item['id'] === $detail->item_id) value="{{ $item['id'] }}"
                                         data-item-image-with-path = "{{ $item['imageWithPath'] }}"
                                         data-check-stock-qty="{{ $item['stockQtyCheck'] }}"
                                         data-stock-qty = "{{ $item['stockQty'] }}"
                                         data-unit-cost = "{{ $item['unitCost'] }}">
                                          {{ trim(($item['model'] ?? '') ? $item['model'] . ' - ' . $item['name'] : $item['name']) }}
                                     </option>
                                 @endforeach

                             </select>
                           
                            <!-- Description Input (below selects) -->
                            <textarea name="engg_description[]" rows="1" class="form-control form-control-sm" placeholder="Enter Engg Description...">{{ $detail->engg_description }}</textarea>
                         </td>
                         <td>
                             <input type="number" name="cost_unit_price[]" value="{{ $detail->cost_unit_price }}"
                                 class="form-control form-control-lg text-end row-cost-unit-price row-calculation" step="0.01">
                         </td>
                         <td>
                             <input type="number" name="cost_amount[]" value="{{ $detail->cost_amount }}"
                                 class="form-control text-end row-cost-amount row-calculation" step="0.01" readonly>
                         </td>
                         <td>
                             <input type="number" name="stock_quantity[]"
                                 class="form-control text-end row-stock-quantity" step="0.01" readonly>
                            <span class="row-low-stock-label text-danger d-none">Low Stock</span>
 
                        </td>
                         <td>
                            <select name="is_lump_sum[]" class="form-control form-select form-control-sm">
                                <option @selected($detail->is_lump_sum == 0 ) value="0">N</option>
                                <option @selected($detail->is_lump_sum == 1 ) value="1">Y</option>
                            </select>
                         </td>
                         <td>
                            
                             <input type="number" name="quantity[]" value="{{ $detail->quantity }}"
                                 class="form-control text-end row-quantity row-calculation" step="0.01">
                         </td>
                         <td>
                             <input type="number" name="selling_unit_price[]" value="{{ $detail->selling_unit_price }}"
                                 class="form-control text-end row-selling-unit-price row-calculation" step="0.01">
                         </td>
                         <td>
                             <input type="number" name="net_amount[]" class="form-control text-end row-net-amount"
                                 step="0.01" readonly>
                         </td>


                         <td>
                             <input type="number" name="unit_margin_percentage[]" class="form-control text-end row-margin-percentage row-calculation"
                                 step="0.01">
                         </td>


                         <td>
                             <input type="number" name="unit_margin_amount[]"
                                 class="form-control text-end row-unit-margin-amount row-calculation" step="0.01">
                         </td>
                         <td>
                             <input type="number" name="margin_amount[]"
                                 class="form-control text-end row-margin-amount" step="0.01" readonly>
                         </td>
                         <td>
                             <input type="hidden" name="tax_type[]" value="exclusive">

                             <select name="tax_rate[]" class="form-control form-select row-tax-select">
                                 @foreach ($taxes as $tax)
                                     <option @selected($tax->rate === $detail->tax_rate) data-tax-rate="{{ $tax->rate }}"
                                         value="{{ $tax->rate }}">
                                         {{ $tax->rate }}
                                     </option>
                                 @endforeach
                             </select>
                         </td>
                         <td>
                             <input type="number" name="tax_amount[]" class="form-control text-end row-tax-amount"
                                 step="0.01" readonly>
                         </td>
                         <td>
                             <input type="number" name="total[]" class="form-control text-end row-total" step="0.01"
                                 readonly>
                         </td>
                         <td class="text-center">
                            <a href="#" class="btn btn-sm btn-danger row-trash-btn" title="Delete">
                                <i class="bx bx-trash fs-5"></i>
                            </a>
                         </td>
                     </tr>
                 @endforeach
             </tbody>
             <tfoot>
                 <tr>
                    <td></td>
                     <td class="fw-bold">Total</td>
                     <td></td>
                     <td>
                         <input type="number" id="table-material-cost" class="form-control border-0 fw-bold text-end"
                             value="0" step="0.01">
                     </td>
                     <td></td>
                     <td></td>
                     <td></td>
                     <td>
                         <input type="number" id="total-quantity" class="form-control border-0 fw-bold text-end"
                             value="0" step="0.01">
                     </td>
                     <td></td>
                     <td>
                         <input type="number" id="table-net-total-amount"
                             class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                     </td>
                     <td></td>
                     <td></td>
                     <td>
                         <input type="number" id="table-total-margin-amount"
                             class="form-control border-0 fw-bold text-end" value="0" step="0.01">
                     </td>
                     <td></td>
                     <td>
                         <input type="number" id="table-tax-amount" class="form-control border-0 fw-bold text-end"
                             value="0" step="0.01">
                     </td>
                     <td>
                         <input type="number" id="table-item-total" class="form-control border-0 fw-bold text-end"
                             value="0" step="0.01">
                     </td>
                     <td></td>
                 </tr>
             </tfoot>

         </table>
         </div>

         <button class="btn btn-primary btn-sm" id="add-row">
             <span class="bx bx-plus"></span>
             Add Row
         </button>
     </div>
 </div>
