<script>
    $('#add-row').on('click', function(e){
        e.preventDefault();
        let row = `
        <tr>
            <td>
                <select name="item_id[]" class="form-control select2 row-item-select" style="width: 100%" data-item-id="">
                    <option value="">Choose</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->name }}
                        </option>   
                    @endforeach

                </select>   
            </td>
           
            <td>
                <input type="number" name="quantity[]" class="form-control text-end row-quantity row-calculation" step="0.01">
            </td>
            <td>
                <input type="number" name="selling_unit_price[]" class="form-control text-end row-selling-unit-price row-calculation" step="0.01">
            </td>
           <td>
                <input type="number" name="net_amount[]" class="form-control text-end row-net-amount" step="0.01" readonly>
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
        </tr>
        
        `;

        
        $('#table tbody').append(row);
        $('.select2').select2();
        
    });
</script>
<script>
    // Click Trash button : Remove Row
    $(document).on('click', '.row-trash-btn', function(e){
        e.preventDefault();
        // Check if there is more than one row
        if ($(this).closest('table tbody').find('tr').length > 1) {
            // Show confirmation dialog
            if (confirm("Are you sure you want to remove this row?")) {
                $(this).closest('tr').remove(); // Remove the row if confirmed
                summaryCalculation();
            }
        } else {
            alert("You cannot remove the last row.");
        }
    });
</script>


<script>
    // On Change Item Select
    $(document).on('change', '.row-item-select', function(e){
        e.preventDefault();
        let row = $(this).closest('tr');

        let selectedOption = $(this).find('option:selected');
        
        let stock_qty = parseFloat(selectedOption.data('stock-qty'));
        let unit_cost = parseFloat(selectedOption.data('unit-cost'));
        row.find('.row-stock-quantity').val(stock_qty.toFixed(2));
        row.find('.row-cost-unit-price').val(unit_cost.toFixed(2));

        calculation(row);

    });
</script>
<script>
    $(document).on('change input', '.row-calculation, .row-tax-select', function(e){
        
        e.preventDefault();
        let row = $(this).closest('tr');
        calculation(row);
    
    });

    function calculation(row)
    {
       
        let quantity            = parseFloat(row.find('.row-quantity').val()) || 0;
        let selling_unit_price  = parseFloat(row.find('.row-selling-unit-price').val()) || 0;

      


        // Calculate Cost amount

        // Calculate net amount
        let net_amount = calNetAmount(row,quantity,selling_unit_price);


        
        // Get tax rate and calculate tax amount
        let tax_amount = calTaxAmount(row,net_amount);

        // Calculate the total including tax
        let total = calTotal(row,net_amount,tax_amount);

        summaryCalculation();
    }

    
    function summaryCalculation()
    {
        recalculateColumnSummary('.row-quantity','#total-quantity');
        recalculateColumnSummary('.row-net-amount','#total-net-amount');
        recalculateColumnSummary('.row-tax-amount','#total-tax-amount');
        recalculateColumnSummary('.row-total','#grand-total');

        copyValue('#total-cost-amount','#summary-material-cost');
        copyValue('#grand-total','#summary-subtotal');
        copyValue('#total-tax-amount','#summary-tax-amount');


       
    } 

  

    function calNetAmount(row,quantity,selling_unit_price)
    {
        let net_amount = quantity * selling_unit_price;
        row.find('.row-net-amount').val(net_amount.toFixed(2));
        return net_amount;
    }

 
  
    function calTaxAmount(row,net_amount)
    {
        let tax_rate  = parseFloat(row.find('.row-tax-select option:selected').data('tax-rate'));
        let tax_amount = net_amount * (tax_rate/100)
        row.find('.row-tax-amount').val(tax_amount.toFixed(2));
        return tax_amount;
    }

    function calTotal(row,net_amount,tax_amount)
    {
        let total = net_amount + tax_amount;
        row.find('.row-total').val(total.toFixed(2));
        return total;
    }
    /** 
     * className: column class name the loop will be run on this
     * id: the value generated from that loop will be assigned to id field
     **/
    function recalculateColumnSummary(className, id) 
    {
        let value = 0;
        $(className).each(function() {
            let currentValue = parseFloat($(this).val()) || 0;  // Ensure it's treated as a number
            value += currentValue;
        });

        $(id).val(value.toFixed(2));
    }

    function copyValue(sourceSelector, destinationSelector) {
        let value = parseFloat($(sourceSelector).val());

        if (!isNaN(value)) {
            $(destinationSelector).val(value.toFixed(2));
        } else {
            $(destinationSelector).val('0.00'); // fallback if value is not a number
        }
    }
</script>

<script>
    function fetchCustomerTermsRecord(id)
    {
        $.ajax({
            type: "get",
            url: "{{ route('customer-terms.fetch-record',':id') }}".replace(':id', id),
            success: function (response) {
               
                tinymce.get('customer_terms').setContent(response.data);

            }
        });
    }


    $('#customer-terms-select').on('select2:select', function(){
        let id = $(this).val();
        fetchCustomerTermsRecord(id);
    });


        
</script>

<script src="{{ URL('/assets/js/tinymce1.min.js') }}"></script>

    <script id="rendered-js">
        tinymce.init({

            selector: "#customer_terms", // Select all textarea exluding the mceNoEditor class

            height: 400,

            menubar: false,

            plugins: [

                'advlist autolink lists link image charmap print preview anchor textcolor',

                'searchreplace visualblocks code fullscreen',

                'insertdatetime media table contextmenu paste code help wordcount'

            ],

            mobile: {

                theme: 'mobile'

            },

            toolbar: 'insert | undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',

            content_css: [

                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',

                '//www.tiny.cloud/css/codepen.min.css'

            ],

        });

        //# sourceURL=pen.js
    </script>