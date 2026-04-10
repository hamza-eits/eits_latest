<script>
  $('#add-row').on('click', function(e) {
    e.preventDefault();
    let row = `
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
                <!-- Service Type Dropdown -->
                <select name="service_type_id[]" class="form-control form-control-sm row-service-type-select border-dark " style="width: 100%">
                    <option value="">Choose Service Type.....</option>
                    @foreach ($serviceTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>   

                <!-- Item Dropdown -->
                <select name="item_id[]" class="form-control select2 row-item-select mb-2" style="width: 100%" data-item-id="">
                    <option value="">Choose Item</option>
                    @foreach ($items as $item)
                        <option 
                            value="{{ $item['id'] }}"
                            data-item-image-with-path="{{ $item['imageWithPath'] }}"
                            data-check-stock-qty="{{ $item['stockQtyCheck'] }}"
                            data-stock-qty="{{ $item['stockQty'] }}"
                            data-unit-cost="{{ $item['unitCost'] }}">
                            {{ trim(($item['model'] ?? '') ? $item['model'] . ' - ' . $item['name'] : $item['name']) }}
                        </option>   
                    @endforeach
                </select>   

                <!-- Description Input (below selects) -->
                <textarea name="engg_description[]" rows="1" class="form-control form-control-sm" placeholder="Enter Engg Description..."></textarea>
            </td>

            <td>
                <input type="number" name="cost_unit_price[]" class="form-control text-end row-cost-unit-price row-calculation" step="0.01">
            </td>
            <td>
                <input type="number" name="cost_amount[]" class="form-control text-end row-cost-amount row-calculation" step="0.01" readonly>
            </td>
            <td>
                <input type="number" name="stock_quantity[]" class="form-control text-end row-stock-quantity" step="0.01" readonly>
                <span class="row-low-stock-label text-danger d-none">Low Stock</span>
            </td>
            <td>
                <select name="is_lump_sum[]" class="form-control form-select form-control-sm">
                    <option value="0">N</option>
                    <option value="1">Y</option>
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
                <input type="number" name="unit_margin_percentage[]" class="form-control text-end row-margin-percentage row-calculation"
                    step="0.01">
            </td>

            <td>
                <input type="number" name="unit_margin_amount[]" class="form-control text-end row-unit-margin-amount row-calculation" step="0.01" > 
            </td>
            <td>
                <input type="number" name="margin_amount[]" class="form-control text-end row-margin-amount" step="0.01" readonly>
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
                <a href="#" class="btn btn-sm btn-danger row-trash-btn" title="Delete">
                    <i class="bx bx-trash fs-5"></i>
                </a>
            </td>

        </tr>
        
        `;


    $('#table tbody').append(row);
    $('.select2').select2();

  });


  $(document).on('click', '.row-item-image-btn', function(e) {
    e.preventDefault();

    let itemId = $(this).data('item-id');

    if (itemId) {
      $.ajax({
        type: "get",
        url: "{{ route('fetchItemImage', ':id') }}".replace(':id', itemId),
        success: function(response) {

          if (response.image_wih_path) {
            $('#itemImagePreview').attr('src', response.image_wih_path);
            $('#currentItemId').val(itemId);
            $('#itemImageModal').modal('show');
          } else if (response.error) {
            notyf.error({
              message: response.error,
              duration: 3000
            });
          }

        },
        error: function(e) {

          notyf.error({
            message: e.responseJSON.message,
            duration: 3000
          });
        }
      });
    } else {
      notyf.error({
        message: "Please Select item",
        duration: 3000
      });
    }


  });
  $('#updateItemImageBtn').on('click', function() {
    let itemId = $('#currentItemId').val();
    let fileInput = $('#itemImageFile')[0];
    let file = fileInput.files[0];

    if (!file) {
      alert("Please select an image.");
      return;
    }

    let formData = new FormData();
    formData.append('item_id', itemId);
    formData.append('image', file);

    $.ajax({
      url: "{{ route('updateItemImage') }}",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      success: function(response) {
        if (response.success) {
          notyf.success({
            message: "Please Select item",
            duration: 3000
          }); ///////////////////////////////////////////////////
          $('#itemImagePreview').attr('src', response.image_with_path);
          alert(response.message);
        } else {
          alert('Upload failed.');
        }
      },
      error: function(xhr) {
        let errorMsg = xhr.responseJSON?.message || "Something went wrong.";
        alert(errorMsg);
      }
    });
  });
</script>
<script>
  // Click Trash button : Remove Row
  $(document).on('click', '.row-trash-btn', function(e) {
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
  $(document).on('change', '.row-item-select', function(e) {
    e.preventDefault();
    let row = $(this).closest('tr');

    let selectedOption = $(this).find('option:selected');

    let itemId = parseInt(selectedOption.val());

    let stock_qty = parseFloat(selectedOption.data('stock-qty')) || 0;
    let unit_cost = parseFloat(selectedOption.data('unit-cost')) || 0;
    row.find('.row-stock-quantity').val(stock_qty.toFixed(2));
    row.find('.row-cost-unit-price').val(unit_cost.toFixed(2));
    row.find('.row-item-image-btn')
      .data('item-id', itemId) // updates jQuery's internal data cache
      .attr('data-item-id', itemId); // updates the actual HTML attribute

    let imageWithPath = selectedOption.data('item-image-with-path');
    $('#sidebar-image-preview')
      .attr('src', imageWithPath)
      .removeClass('d-none');

    // Check for common margin percentage
    let commonMarginPercentage = parseFloat($('#common_margin_percentage').val()) || 0;
    if (commonMarginPercentage > 0) {
      // Update the margin percentage
      row.find('.row-margin-percentage').val(commonMarginPercentage.toFixed(2));

      // Calculate and update selling price based on margin
      let marginMultiplier = 1 + (commonMarginPercentage / 100);
      let newSellingPrice = unit_cost * marginMultiplier;
      row.find('.row-selling-unit-price').val(newSellingPrice.toFixed(2));
    }

    calculation(row);

  });
</script>
<script>
  $(document).on('change input', '.row-calculation, .row-tax-select', function(e) {
    e.preventDefault();
    let row = $(this).closest('tr');

    let costUnitPrice = parseFloat(row.find('.row-cost-unit-price').val()) || 0;

    // If margin percentage is changed, update selling price
    if ($(this).hasClass('row-margin-percentage')) {
      let marginPercentage = parseFloat($(this).val()) || 0;
      let marginMultiplier = 1 + (marginPercentage / 100);
      let newSellingPrice = costUnitPrice * marginMultiplier;
      row.find('.row-selling-unit-price').val(newSellingPrice.toFixed(2));
    }

    // If unit margin amount is changed, update selling price
    if ($(this).hasClass('row-unit-margin-amount')) {
      let unitMarginAmount = parseFloat($(this).val()) || 0;
      let newSellingPrice = costUnitPrice + unitMarginAmount;
      row.find('.row-selling-unit-price').val(newSellingPrice.toFixed(2));
    }

    calculation(row);
  });

  function calculation(row) {

    console.log('calculation triggered');


    let cost_unit_price = parseFloat(row.find('.row-cost-unit-price').val()) || 0;
    let quantity = parseFloat(row.find('.row-quantity').val()) || 0;
    let selling_unit_price = parseFloat(row.find('.row-selling-unit-price').val()) || 0;
    let stock_quantity = parseFloat(row.find('.row-stock-quantity').val()) || 0;

    let checkStockQty = parseFloat(row.find('.row-item-select option:selected').data('check-stock-qty')) || 0;
    if (checkStockQty == 1) {
      //check stock qty if exceed make row red
      checkAvailableStockQtyWithInputQty(row, quantity, stock_quantity);
    } else {
      row.find('input').removeClass('border border-danger');
      row.find('.row-low-stock-label').addClass('d-none');
    }


    // Calculate Cost amount
    let cost_amount = calCostAmount(row, quantity, cost_unit_price);

    // Calculate net amount
    let net_amount = calNetAmount(row, quantity, selling_unit_price);

    // Calculate unit margin amount
    let unit_margin_amount = calUnitMargin(row, selling_unit_price, cost_unit_price);

    // Calculate total margin amount
    let margin_amount = calMarginAmount(row, quantity, unit_margin_amount);

    // Get tax rate and calculate tax amount
    let tax_amount = calTaxAmount(row, net_amount);

    // Calculate margin percentage based on cost and selling price
    let margin_percentage = 0;
    if (cost_unit_price > 0) {
      margin_percentage = ((selling_unit_price - cost_unit_price) / cost_unit_price) * 100;
    }
    row.find('.row-margin-percentage').val(margin_percentage.toFixed(2));

    // Calculate the total including tax
    let total = calTotal(row, net_amount, tax_amount);

    summaryCalculation();
  }



  function summaryCalculation() {
    recalculateColumnSummary('.row-cost-amount', '#total-material-cost');
    recalculateColumnSummary('.row-stock-quantity', '#total-stock-quantity');
    recalculateColumnSummary('.row-quantity', '#total-quantity');
    recalculateColumnSummary('.row-net-amount', '#net-total-amount');
    recalculateColumnSummary('.row-margin-amount', '#total-margin-amount');
    recalculateColumnSummary('.row-tax-amount', '#total-tax-amount');
    recalculateColumnSummary('.row-total', '#table-item-total');

    copyValue('#total-material-cost', '#table-material-cost');
    copyValue('#net-total-amount', '#table-net-total-amount');
    copyValue('#total-tax-amount', '#table-tax-amount');
    copyValue('#total-margin-amount', '#table-total-margin-amount');


    //Project Cost Calculation
    let material_cost = parseFloat($('#total-material-cost').val()) || 0;
    let labour_cost = parseFloat($('#labour-cost').val()) || 0;
    let transport_cost = parseFloat($('#transport-cost').val()) || 0;
    let material_delivery_cost = parseFloat($('#material-delivery-cost').val()) || 0;
    let total_project_cost = material_cost + labour_cost + transport_cost + material_delivery_cost;
    $('#total-project-cost').val(total_project_cost.toFixed(2));

    //Summary & Total
    let net_total = parseFloat($('#net-total-amount').val()) || 0;
    let discount_amount = parseFloat($('#discount-amount').val()) || 0;

    let total_after_discount = net_total - discount_amount;
    $('#total-after-discount').val(total_after_discount.toFixed(2));

    let tax_amount = parseFloat($('#total-tax-amount').val()) || 0;

    let grand_total = total_after_discount + tax_amount;
    $('#grand_total').val(grand_total.toFixed(2));


    //Prfit Margin Calcualtion excluding Marerial Cost Vat
    let total_margin_amount = total_after_discount - total_project_cost;
    $('#total-margin-amount').val(total_margin_amount.toFixed(2));

    let total_margin_percentage = 0;
   
    if (total_project_cost !== 0) {
      total_margin_percentage = (total_margin_amount / total_project_cost) * 100;
    }
    $('#total-margin-percentage').val(total_margin_percentage.toFixed(2));


    //Prfit Margin Calcualtion including Marerial Cost Vat

    //UAE 5% exclusive vat
    let marterialCostTax = material_cost * 0.05;

    let total_margin_after_vender_vat = total_margin_amount - marterialCostTax;
    $('#total-margin-after-vender-vat').val(total_margin_after_vender_vat.toFixed(2));

    let total_margin_percentage_after_vender_vat = (total_margin_after_vender_vat / total_project_cost) * 100;
    $('#total-margin-percentage-after-vender-vat').val(total_margin_percentage_after_vender_vat.toFixed(2));



  }




  function checkAvailableStockQtyWithInputQty(row, quantity, stock_quantity) {
    if (quantity > stock_quantity) {
      // row.find('input').addClass('border border-danger');
      row.find('.row-low-stock-label').removeClass('d-none');

    } else {
      // row.find('input').removeClass('border border-danger');
      row.find('.row-low-stock-label').addClass('d-none');
    }
  }

  function calCostAmount(row, quantity, selling_unit_price) {
    let cost_amount = quantity * selling_unit_price;
    row.find('.row-cost-amount').val(cost_amount.toFixed(2));
    return cost_amount;
  }

  function calNetAmount(row, quantity, selling_unit_price) {
    let net_amount = quantity * selling_unit_price;
    row.find('.row-net-amount').val(net_amount.toFixed(2));
    return net_amount;
  }

  function calUnitMargin(row, selling_unit_price, cost_unit_price) {
    let unit_margin_amount = selling_unit_price - cost_unit_price;
    row.find('.row-unit-margin-amount').val(unit_margin_amount.toFixed(2));
    return unit_margin_amount;
  }

  function calMarginAmount(row, quantity, unit_margin_amount) {
    let margin_amount = quantity * unit_margin_amount;
    row.find('.row-margin-amount').val(margin_amount.toFixed(2));

    if (margin_amount < 0) {
      row.find('.row-margin-amount').addClass('text-danger');
    } else {
      row.find('.row-margin-amount').removeClass('text-danger');

    }

    return margin_amount;
  }

  function calTaxAmount(row, net_amount) {
    let tax_rate = parseFloat(row.find('.row-tax-select option:selected').data('tax-rate'));
    let tax_amount = net_amount * (tax_rate / 100)
    row.find('.row-tax-amount').val(tax_amount.toFixed(2));
    return tax_amount;
  }

  function calTotal(row, net_amount, tax_amount) {
    let total = net_amount + tax_amount;
    row.find('.row-total').val(total.toFixed(2));
    return total;
  }
  /** 
   * className: column class name the loop will be run on this
   * id: the value generated from that loop will be assigned to id field
   **/
  function recalculateColumnSummary(className, id) {
    let value = 0;
    $(className).each(function() {
      let currentValue = parseFloat($(this).val()) || 0; // Ensure it's treated as a number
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
  function fetchCustomerTermsRecord(id) {
    $.ajax({
      type: "get",
      url: "{{ route('customer-terms.fetch-record', ':id') }}".replace(':id', id),
      success: function(response) {

        tinymce.get('customer_terms').setContent(response.data);

      }
    });
  }


  $('#customer-terms-select').on('select2:select', function() {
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

  function triggerTinymic() {
    tinymce.triggerSave();
  }

  //# sourceURL=pen.js
</script>


<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script>
  const el = document.getElementById('table-body');
  const sortable = Sortable.create(el, {
    animation: 1000,
    handle: 'td:first-child', // optional: drag handle
    onEnd: function(evt) {
      console.log('New index:', evt.newIndex);
      // You can send new order to server here
    }
  });
</script>


<script>
  // Sami
  $('#common_margin_percentage').on('input', function(e) {

    let commonMarginPercentage = parseFloat($(this).val()) || 0;

    // Update each row's margin percentage
    $('.row-margin-percentage').each(function() {
      $(this).val(commonMarginPercentage.toFixed(2));
      let row = $(this).closest('tr');


      // Recalculate the selling price based on the new margin
      let costUnitPrice = parseFloat(row.find('.row-cost-unit-price').val()) || 0;
      let marginMultiplier = 1 + (commonMarginPercentage / 100);
      let newSellingPrice = costUnitPrice * marginMultiplier;
      // Update the selling price
      row.find('.row-selling-unit-price').val(newSellingPrice.toFixed(2));



      // Trigger calculation for the row
      calculation(row);
    });

  });
</script>