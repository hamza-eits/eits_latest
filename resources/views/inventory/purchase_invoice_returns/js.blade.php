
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
    function checkPurchaseQty(row,return_quantity,purchase_quantity)
    {
        if(return_quantity > purchase_quantity)
        {
            row.find('input').addClass('border border-danger');
        }else{
            row.find('input').removeClass('border border-danger');

        }
    }
  

    function calculation(row)
    {
        
        let return_quantity      = parseFloat(row.find('.row-return-quantity').val()) || 0;
        let purchase_quantity    = parseFloat(row.find('.row-purchase-quantity').val()) || 0;
        let purchase_unit_price = parseFloat(row.find('.row-purchase-unit-price').val()) || 0;
        let tax_rate            = parseFloat(row.find('.row-tax-select option:selected').data('tax-rate'));
        let base_unit_value     = parseFloat(row.find('.row-item-select option:selected').data('base-unit-value'));
        

        checkPurchaseQty(row,return_quantity,purchase_quantity);


        let tax_unit_amount = parseFloat(purchase_unit_price * (tax_rate/100));

        let cost_unit_price = purchase_unit_price + tax_unit_amount;
        row.find('.row-cost-unit-price').val(cost_unit_price.toFixed(2));


        let gorss_amount = return_quantity * purchase_unit_price;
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
        recalculateColumnSummary('.row-return-quantity','#total-quantity');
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
    $('#purchase-invoice-return-create-form').on('submit', function(e) {
        e.preventDefault();
        var submit_btn = $('#submit-purchase-invoice-return-btn');
        let formData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{ route('purchase-invoice-return.store') }}",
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
                    $('#purchase-invoice-return-create-form')[0].reset();  // Reset all form data
                
                    notyf.success({
                        message: response.message, 
                        duration: 3000
                    });
                     // Redirect after success notification
                     setTimeout(function() {
                        window.location.href = '{{ route("purchase-invoice-return.index") }}';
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
    

 
</script>
