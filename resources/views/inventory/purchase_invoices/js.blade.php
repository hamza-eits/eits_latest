<script>
    $('#add-row').on('click', function(e){
        e.preventDefault();
        let row = `
        <tr>
            <td>
                <select name="item_id[]" class="form-control row-item-select" style="width: 100%">
                    <option value="">Enter Item Name</option>

                </select>   
            </td>
            <td>
                <input type="number" name="quantity[]" class="form-control text-end row-quantity row-calculation" step="0.01">
            </td>
            <td>
                <input type="number" name="purchase_unit_price[]" class="form-control text-end row-purchase-unit-price row-calculation" step="0.01">
            </td>
            <td>
                <input type="number" name="gross_amount[]" class="form-control text-end row-gross-amount" step="0.01" readonly>
            </td>
            <td>
                <input type="number" name="net_amount[]" class="form-control text-end row-net-amount" step="0.01" readonly>
            </td>
            <td>
                <input type="number" name="cost_unit_price[]" class="form-control text-end row-cost-unit-price row-calculation" step="0.01" readonly>
            </td>
            <td>
                <input type="hidden" name="tax_type[]" value="exclusive"> 

                <select name="tax_rate[]" class="form-control form-select row-tax-select">
                    @foreach ($taxes as $tax)
                        <option data-tax-rate="{{ $tax->rate }}" value="{{ $tax->rate }}">{{ $tax->rate }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="tax_amount[]" class="form-control text-end row-tax-amount" step="0.01" readonly>
            </td>
            
            <td>
                <input type="number" name="total[]" class="form-control text-end row-total" step="0.01" readonly>
            </td>
            <td class="text-center">  
                <a href="#"><span style="font-size:18px" class="bx bx-trash text-danger row-trash-btn"></span></a>
            </td>
        </tr>  `;

        
        $('#table tbody').append(row);
        
    });
</script>
<script>

    $(document).on('click', '.row-item-select', function(e) {
        var $this = $(this); // Save the reference to the select element

        // Initialize select2 only if it's not already initialized
        if (!$this.data('select2')) {
            $this.select2({
                ajax: {
                    url: '{{ route("fetchItemSelectOptions") }}',
                    dataType: 'json',
                    delay: 10,
                    processResults: function(data) {
                        return {
                            results: data.items
                        };
                    },
                    cache: true
                },
                language: {
                    noResults: function(params) {
                        return `<a id="add-item" class="btn btn-added btn-primary" data-bs-toggle="modal" data-bs-target="#add-item">
                                    <i class="bx bx-plus"></i> Add Item
                                </a>`;
                    }
                },
                escapeMarkup: function(markup) {
                    return markup;
                },
                placeholder: 'Enter Item Name',
                allowClear: true // Allow clearing the selection.
            });
            $this.select2('open');
        }
    });

    
    $(document).on('click', '#add-item', function(e) {
    e.preventDefault(); // Prevent default link behavior
        // Close the Select2 dropdown
        $('.row-item-select').select2('close');

        // Open the modal (assuming you're using Bootstrap's modal)
        $('#add-item-modal').modal('show'); // Modify this line to match your modal ID if needed
    });
</script>

<script>
    $(document).on('keyup', '.row-calculation', function(e){
        
        e.preventDefault();
        let row = $(this).closest('tr');
        calculation(row);
    
    });

    $(document).on('click', '.row-trash-btn', function(e){
        e.preventDefault();
    
        // Show a confirmation dialog
        if (confirm("Are you sure you want to remove this item?")) {
            $(this).closest('tr').remove();
            summaryCalculation();// Recalculate the summary
        }
    });

    $(document).on('change', '.row-tax-select', function(e){
        e.preventDefault();
        let row = $(this).closest('tr');
        calculation(row);
        summaryCalculation();

    });

  

    function calculation(row)
    {
        
        let quantity            = parseFloat(row.find('.row-quantity').val()) || 0;
        let purchase_unit_price = parseFloat(row.find('.row-purchase-unit-price').val()) || 0;
        let tax_rate            = parseFloat(row.find('.row-tax-select option:selected').data('tax-rate'));
        let base_unit_value     = parseFloat(row.find('.row-item-select option:selected').data('base-unit-value'));
        
        let tax_unit_amount = parseFloat(purchase_unit_price * (tax_rate/100));

        // let cost_unit_price = purchase_unit_price + tax_unit_amount;
        let cost_unit_price = purchase_unit_price;
        row.find('.row-cost-unit-price').val(cost_unit_price.toFixed(2));


        let gorss_amount = quantity * purchase_unit_price;
        row.find('.row-gross-amount').val(gorss_amount.toFixed(2));

        let net_amount = gorss_amount;
        row.find('.row-net-amount').val(net_amount.toFixed(2));

        let tax_amount = net_amount * (tax_rate/100)
        row.find('.row-tax-amount').val(tax_amount.toFixed(2));

        let total = net_amount + tax_amount;
        row.find('.row-total').val(total.toFixed(2));

        summaryCalculation();
    }

    function summaryCalculation()
    {
        recalculateColumnSummary('.row-quantity','#total-quantity');
        recalculateColumnSummary('.row-gross-amount','#total-gross-amount');
        recalculateColumnSummary('.row-net-amount','#total-net-amount');
        recalculateColumnSummary('.row-tax-amount','#total-tax-amount');
        recalculateColumnSummary('.row-total','#grand-total');
       
    } 


    function recalculateColumnSummary(className, id) 
    {
        let value = 0;
        $(className).each(function() {
            let currentValue = parseFloat($(this).val()) || 0;  // Ensure it's treated as a number
            value += currentValue;
        });

        $(id).val(value.toFixed(2));
    }

</script>


<script>
    $('#purchase-invoice-create-form').on('submit', function(e) {
        e.preventDefault();
        var submit_btn = $('#submit-purchase-invoice-btn');
        let formData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{ route('purchase-invoice.store') }}",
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

                if(response.success == true){
                    $('#purchase-invoice-create-form')[0].reset();  // Reset all form data
                
                    notyf.success({
                        message: response.message, 
                        duration: 3000
                    });
                     // Redirect after success notification
                     setTimeout(function() {
                        window.location.href = '{{ route("purchase-invoice.index") }}';
                    }, 200);
                }else{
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
    $('#purchase-invoice-edit-form').on('submit', function(e) {
        e.preventDefault();
        var submit_btn = $('#update-purchase-invoice-btn');
        let id = $('#edit-purchase-invoice-id').val(); // Get the ID of the brand being edited

        let editFormData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{ route('purchase-invoice.update', ':id') }}".replace(':id', id), // Using route name
            dataType: 'json',
            contentType: false,
            processData: false,
            cache: false,
            data: editFormData,
            enctype: "multipart/form-data",
            beforeSend: function() {
                submit_btn.prop('disabled', true);
                submit_btn.html('Processing');
            },
            success: function(response) {
                
                submit_btn.prop('disabled', false).html('Update');  

                if(response.success == true){
                    $('#purchase-invoice-edit-form')[0].reset();  // Reset all form data
                
                    notyf.success({
                        message: response.message, 
                        duration: 3000
                    });
                    // Redirect after success notification
                    setTimeout(function() {
                        window.location.href = '{{ route("purchase-invoice.index") }}';
                    }, 200);
                }else{
                    notyf.error({
                        message: response.message,
                        duration: 5000
                    });
                }   
            },
            error: function(e) {
                submit_btn.prop('disabled', false).html('Update');
            
                notyf.error({
                    message: e.responseJSON.message,
                    duration: 5000
                });
            }
        });
    });


    $('#item-store').on('submit', function(e) {
        e.preventDefault();
        var submit_btn = $('#submit-item-store');
        let createformData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{ route('item.store') }}",
            dataType: 'json',
            contentType: false,
            processData: false,
            cache: false,
            data: createformData,
            enctype: "multipart/form-data",
            beforeSend: function() {
                submit_btn.prop('disabled', true);
                submit_btn.html('Processing');
            },
            success: function(response) {
                
                submit_btn.prop('disabled', false).html('Create Item');  

                if(response.success == true){
                    $('#add-item-modal').modal('hide'); 
                    $('#item-store')[0].reset();  // Reset all form data
                
                    notyf.success({
                        message: response.message, 
                        duration: 3000
                    });
                }else{
                    notyf.error({
                        message: response.message,
                        duration: 5000
                    });
                }   
            },
            error: function(e) {
                submit_btn.prop('disabled', false).html('Create Item');
            
                notyf.error({
                    message: e.responseJSON.message,
                    duration: 5000
                });
            }
        });
    });
</script>
