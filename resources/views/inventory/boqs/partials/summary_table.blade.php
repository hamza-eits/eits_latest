 <div class="row">
     <!-- Left Column: Cost Inputs -->
     <div class="col-md-6">
         <h5 class="mb-3 text-primary">Cost Breakdown</h5>

         <div class="mb-3">
             <label for="total-material-cost" class="form-label">Material Cost</label>
             <input name="total_material_cost" id="total-material-cost" value="{{ $data->material_cost }}" type="number"
                 class="form-control" step="0.01" readonly>
         </div>

         <div class="mb-3">
             <label for="labour-cost" class="form-label">Labour Cost</label>
             <input name="labour_cost" id="labour-cost" value="{{ $data->labour_cost }}" type="number"
                 class="form-control" step="0.01" onchange="summaryCalculation()">
         </div>

         <div class="mb-3">
             <label for="transport-cost" class="form-label">Transport Cost</label>
             <input name="transport_cost" id="transport-cost" value="{{ $data->transport_cost }}" type="number"
                 class="form-control" step="0.01" onchange="summaryCalculation()">
         </div>

         <div class="mb-3">
             <label for="material-delivery-cost" class="form-label">Material Delivery Cost</label>
             <input name="material_delivery_cost" id="material-delivery-cost"
                 value="{{ $data->material_delivery_cost }}" type="number" class="form-control" step="0.01"
                 onchange="summaryCalculation()">
         </div>

         <div class="mb-3">
             <label for="total-project-cost" class="form-label">Project Cost</label>
             <input name="total_project_cost" id="total-project-cost" value="{{ $data->project_cost }}" type="number"
                 class="form-control" step="0.01" readonly>
         </div>

         <div class="mb-3">
             <label class="form-label">Margin</label>
             <div class="input-group">
                 <input name="total_margin_amount" id="total-margin-amount" type="number" class="form-control"
                     step="0.01" readonly>
                 <span class="input-group-text bg-light">%</span>
                 <input name="total_margin_percentage" id="total-margin-percentage"
                     value="{{ $data->total_margin_percentage }}" type="number" class="form-control" step="0.01"
                     readonly>
             </div>
         </div>

         <div class="mb-3">
             <label class="form-label">Margin (sub material vat)</label>
             <div class="input-group">
                 <input id="total-margin-after-vender-vat" name="total_margin_after_vender_vat" type="number"
                     class="form-control" step="0.01" value="{{ $data->total_margin_after_vender_vat }}" readonly>
                 <span class="input-group-text bg-light">%</span>
                 <input id="total-margin-percentage-after-vender-vat" name="total_margin_percentage_after_vender_vat"
                     type="number" class="form-control" step="0.01" value="{{ $data->total_margin_percentage_after_vender_vat }}" readonly>
             </div>
         </div>
     </div>

     <!-- Right Column: Totals Summary -->
     <div class="col-md-6">
         <h5 class="mb-3 text-success">Summary & Totals</h5>

         <div class="mb-3">
             <label for="net-total-amount" class="form-label">Net Total</label>
             <input name="item_total_amount" id="net-total-amount" type="number" class="form-control" step="0.01"
                 readonly>
         </div>

         <div class="mb-3">
             <label for="discount-amount" class="form-label">Fixed Discount</label>
             <input name="total_discount_amount" id="discount-amount" type="number" class="form-control" value="0"
                 step="0.01" onchange="summaryCalculation()">
         </div>

         <div class="mb-3">
             <label for="total-after-discount" class="form-label">Total After Discount</label>
             <input name="total_after_discount" id="total-after-discount" type="number" class="form-control"
                 step="0.01" readonly>
         </div>


         <div class="mb-3">
             <label for="total-tax-amount" class="form-label">VAT Amount</label>
             <input name="total_tax_amount" id="total-tax-amount" type="number" class="form-control"
                 step="0.01" readonly>
         </div>

         <div class="mb-3">
             <label for="grand_total" class="form-label"><strong>Grand Total</strong></label>
             <input name="grand_total" id="grand_total" type="number" class="form-control fw-bold text-success"
                 step="0.01" readonly>
         </div>
     </div>
 </div>
