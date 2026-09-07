<?php
include '../database/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Function to generate the next PR Number
    function generate_pr_number($conn) {
        $current_year_month = date('ym');
        $sql = "SELECT MAX(pr_number) AS max_pr FROM purchase_requests WHERE pr_number LIKE '$current_year_month-%'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $max_pr = $row['max_pr'];

        if ($max_pr) {
            $parts = explode('-', $max_pr);
            $last_num = intval($parts[1]);
            $next_num = $last_num + 1;
        } else {
            $next_num = 1;
        }

        return $current_year_month . '-' . str_pad($next_num, 3, '0', STR_PAD_LEFT);
    }

    // Loop through submitted rows and insert into your PR table
    foreach ($_POST['stock_no'] as $i => $stock_no) {
        // Generate a new PR number for each item in the loop
        $pr_number = generate_pr_number($conn);

        // Check if pr_number already exists to avoid race conditions
        $check = $conn->prepare("SELECT COUNT(*) FROM purchase_requests WHERE pr_number = ?");
        $check->bind_param("s", $pr_number);
        $check->execute();
        $check->bind_result($exists);
        $check->fetch();
        $check->close();

        if ($exists > 0) {
            // If a duplicate is found (e.g., due to a race condition),
            // you could try generating a new number or simply log an error.
            // For now, we'll continue, but in a high-traffic app, you might want more robust handling.
            $pr_number = generate_pr_number($conn); // Try one more time
        }
        
        $unit = $_POST['unit'][$i];
        $desc = $_POST['item_desc'][$i];
        $qty = $_POST['qty'][$i];
        $unit_cost = $_POST['unit_cost'][$i];
        $total_cost = $_POST['total_cost'][$i];
        
        // Insert into your purchase_requests table
        $stmt = $conn->prepare("INSERT INTO purchase_requests (pr_number, stock_no, unit, item_desc, qty, unit_cost, total_cost, pr_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 'Prepared')");
        $stmt->bind_param("ssssidd", $pr_number, $stock_no, $unit, $desc, $qty, $unit_cost, $total_cost);
        $stmt->execute();
    }
    // Optionally redirect or show a success message
    header("Location: pr.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Purchase Request</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/46.0.0/ckeditor5.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href='../assets/css/style.css'>
</head>
<body>
  <?php include '../includes/navbar.php'; ?>
  <?php $currentPage = 'pr' ;include '../includes/sidebar.php'; ?>

<form id="prForm" method="post" action="pr.php" style="background-color: #e9f3ff; margin-top: 20px; padding: 20px; border-radius: 8px;">
  <div class="dashboard-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="font-weight-bold mb-0">Purchase Request</h4>
        <div>
            <button id="addRowBtn" type="button" class="btn btn-info"></i> Add Row</button>
            <button type="submit" class="btn btn-success">Submit </button>
        </div>
    </div>
    <div class="table-responsive">
      <table class="table table-striped table-bordered" id="purchaseRequestTable">
        <thead>
          <tr>
            <th style="width: 15%;">Stock No.</th>
            <th style="width: 10%;">Unit</th>
            <th style="width: 40%;">Item Description</th>
            <th style="width: 10%;">Quantity</th>
            <th style="width: 10%;">Unit Cost</th>
            <th style="width: 18%;">Total Cost</th>
            <th style="width: 5%; text-align: center;">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input name="stock_no[]" type="text" class="form-control"></td>
            <td><input name="unit[]" type="text" class="form-control"></td>
                <td>
                    <div id="editor">
                    </div>
                </td>
            <td><input name="qty[]" type="number" class="form-control qty"></td>
            <td><input name="unit_cost[]" type="number" class="form-control unit_cost"></td>
            <td><input name="total_cost[]" type="text" class="form-control total_cost" style="min-width: 120px;" readonly></td>
            <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row-btn" title="Remove"><i class="fa fa-trash"></i></button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/46.0.0/ckeditor5.umd.js"></script>
<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
<script src='../assets/js/sidebar.js'></script>
<script src='../assets/js/ckeditor.js'></script>
<script src='../assets/js/addrow.js'></script>
<script src='../assets/js/calcpr.js'></script>

</body>
</html>