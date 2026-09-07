// Calculate total cost when qty or unit cost changes
function updateTotalCost(row) {
  var qty = parseFloat(row.find('.qty').val()) || 0;
  var unitCost = parseFloat(row.find('.unit_cost').val()) || 0;
  var total = qty * unitCost;
  // Set value without peso sign, formatting is handled by input group
  row.find('.total_cost').val(total ? total.toFixed(2) : '');
}

$(document).ready(function() {
  // On input change for existing rows
  $('#purchaseRequestTable').on('input', '.qty, .unit_cost', function() {
    var row = $(this).closest('tr');
    updateTotalCost(row);
  });

  // Remove row on click
  $(document).on('click', '.remove-row-btn', function() {
    $(this).closest('tr').remove();
  });
});