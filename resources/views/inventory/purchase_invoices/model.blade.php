<div class="modal fade" id="add-item-modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Create Item</h4>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body custom-modal-body">
                        <form id="item-store" enctype="multipart/form-data">
                            @csrf
                            {{-- <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Model</label>
                                    <input type="text" name="model" class="form-control">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control">
                                </div>
                               
                             
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Link</label>
                                    <input type="url" name="link" class="form-control">
                                </div>
                                
                                
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control"></textarea>
                                </div>
                                <div class="modal-footer-btn">
                                    <button type="button" class="btn btn-cancel me-2 btn-dark" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" id="submit-item-store" class="btn btn-submit btn-primary">Create Item</button>
                                </div>
                            </div> --}}

                            <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Item Type</label>
                                        <select name="item_type_id" id="item_type_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($itemTypes as $itemType)
                                                <option value="{{ $itemType->id }}">{{ $itemType->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Revenue Account</label>
                                        <select name="revenue_coa_id" id="revenue_coa_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($revenueAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Purchase Account</label>
                                        <select name="purchase_coa_id" id="purchase_coa_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($purchaseAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Cogs Account</label>
                                        <select name="cogs_coa_id" id="cogs_coa_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($cogsAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Model</label>
                                        <input type="text" name="model" class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Description</label>
                                        <input type="text" name="name" class="form-control">
                                    </div>


                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Link</label>
                                        <input type="url" name="link" class="form-control">
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Category</label>
                                        <select name="category_id" id="category_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Unit</label>
                                        <select name="unit_id" id="unit_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($units as $unit)
                                                <option value="{{ $unit->id }}">
                                                    {{ 'Purchase: ' . $unit->base_unit . ' | Sale: ' . $unit->child_unit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Brand</label>
                                        <select name="brand_id" id="brand_id" class="select2 form-select"
                                            style="width:100%">
                                            <option value="">Choose...</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Tax Percentage</label>
                                        <input type="number" name="tax_percentage" id="tax_percentage"
                                            class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="image" id="image" class="form-control">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label">Status</label>
                                        <select name="is_active" id="is_active" class="form-select form-control"
                                            style="width:100%">
                                            <option selected value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="col-form-label">Check Stock Qty</label>
                                        <select name="check_stock_qty" id="check_stock_qty"
                                            class="form-select form-control" style="width:100%">
                                            <option selected value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Description Additional</label>
                                        <textarea name="description" class="form-control"></textarea>
                                    </div>
                                    <div class="modal-footer-btn">
                                        <button type="button" class="btn btn-cancel me-2 btn-dark"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" id="submit-item-store"
                                            class="btn btn-submit btn-primary">Create Item</button>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
