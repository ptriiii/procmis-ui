<?php include '../database/connection.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Procurement Management Information System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href='../assets/css/style.css'>
  <script src="../database/po_delivery_5days_data.php"></script>
</head>
<body>
  <?php include '../includes/navbar.php'; ?>
  <?php $currentPage = 'dashboard'; include '../includes/sidebar.php'; ?>

<div class="main-content" id="mainContent" >
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-5">
        <div class="card shadow-sm mb-4" style="margin-top: -10px; height:508px;">
          <div class="card-body">
            <h5 class="font-weight-bold d-flex align-items-center">
    PO Delivery Status
    <select id="poDeliveryMonthFilter" class="form-control form-control-sm" style="width: 130px; margin-left: 120px;">
        <option value="1">January</option>
        <option value="2">February</option>
        <option value="3">March</option>
        <option value="4">April</option>
        <option value="5">May</option>
        <option value="6">June</option>
        <option value="7">July</option>
        <option value="8">August</option>
        <option value="9">September</option>
        <option value="10">October</option>
        <option value="11">November</option>
        <option value="12">December</option>
    </select>
</h5>
            <div class="chart-container mb-4" style="height: 150px; display: flex; align-items: center;">
              <canvas id="deliveryStatusBarChart"></canvas>
            </div>
            <hr>
            <h5 class="font-weight-bold mt-4">Status of Delivery of Purchase Order</h5>
            <div class="delivery-timeline">
              <?php
                $priorityQuery = "
                    SELECT dp.po_number, dp.item_desc, dp.deadline, dp.priority_color, pr.status
                    FROM delivery_priority dp
                    LEFT JOIN procurement_records pr ON dp.po_number = pr.po_number
                    ORDER BY 
                        FIELD(dp.priority_color, 'gray', 'red', 'orange', 'green'),
                        dp.deadline ASC
                ";
                $priorityResult = $conn->query($priorityQuery);
                if ($priorityResult && $priorityResult->num_rows > 0) {
                  while ($row = $priorityResult->fetch_assoc()) {
                    // Calculate days left
                    $deadline = new DateTime($row['deadline']);
                    $today = new DateTime();
                    $interval = $today->diff($deadline);
                    $daysLeft = (int)$interval->format('%r%a');
                    $deadlineText = '';
                    if ($daysLeft === 0) $deadlineText = 'Today';
                    elseif ($daysLeft === 1) $deadlineText = '1 day';
                    elseif ($daysLeft < 7) $deadlineText = $daysLeft . ' days';
                    elseif ($daysLeft < 14) $deadlineText = 'Next week';
                    else $deadlineText = $daysLeft . ' days';

                    // Set highlight color class and text color
                    $highlightClass = '';
                    $textColor = 'text-white'; // Force all text to white
                    if ($row['priority_color'] === 'gray') {
                        $highlightClass = 'bg-secondary';
                    } elseif ($row['priority_color'] === 'red') {
                        $highlightClass = 'bg-danger';
                    } elseif ($row['priority_color'] === 'orange') {
                        $highlightClass = 'bg-warning';
                    } elseif ($row['priority_color'] === 'green') {
                        $highlightClass = 'bg-success';
                    }

                    echo '<div class="timeline-item ' . $highlightClass . ' ' . $textColor . '" style="border-radius:8px; margin-bottom:8px; padding:8px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">';
                    echo '<div class="timeline-content">';
                    echo '<strong>' . htmlspecialchars($row['po_number']) . ':</strong> ' . htmlspecialchars($row['item_desc']);
                    echo '<small class="d-block text-white">Deadline: ' . htmlspecialchars($row['deadline']) . ' (' . $deadlineText . ')</small>';
                    echo '<small class="d-block text-white">Status: ' . ($row['priority_color'] === 'gray' ? 'Past Deadline' : htmlspecialchars($row['status'])) . '</small>';
                    echo '</div></div>';
                  }
                } else {
                  echo '<div class="text-center text-muted">No delivery priorities found</div>';
                }
              ?>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-lg-7">
        <div class="card shadow-sm mb-4" style="margin-top: -10px; height: 301px;">
          <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-1">
                  <h5 class="font-weight-bold mb-0">Delivery Schedule of Purchase Order</h5>
                  <div class="d-flex">
                      <select id="quarterFilter" class="form-control form-control-sm mr-2" style="width: 130px;">
                          <option value="1">1st Quarter</option>
                          <option value="2">2nd Quarter</option>
                          <option value="3">3rd Quarter</option>
                          <option value="4">4th Quarter</option>
                      </select>
                      <select id="monthFilter" class="form-control form-control-sm" style="width: 130px;">
                          <option value="total">Total for Quarter</option>
                          <option value="1">January</option>
                          <option value="2">February</option>
                          <option value="3">March</option>
                      </select>
                  </div>
              </div>
            <div class="chart-container" style="height: 226px;">
              <canvas id="poDeliveryBarChart"></canvas>
            </div>
          </div>
        </div>
        <div class="card shadow-sm mb-4" style="margin-top: -10px; height: 194px;">
          <div class="card-body">
            <h5 class="font-weight-bold mb-3 text-center">
    <span id="poCount" style="font-size:2rem;">0</span>
    <span style="font-size:1.5rem;">/</span>
    <span id="prCount" style="font-size:2rem;">0</span>
    <br>
    <small>Total no. of Purchase Order / Total no. of Purchase Request Process</small>
  </h5>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container-fluid px-4 mb-4">
  <div class="row">
    <div class="col-12">
      <div class="card shadow-sm mb-4" style="background: rgba(255,255,255,0.85);">
        <div class="card-body">
          <h5 class="font-weight-bold mb-3">Purchase Requests</h5>
          <div class="table-responsive">
            <table class="table table-striped table-bordered" id="purchaseRequestsTable">
              <thead>
                <tr>
                  <th>PR Number</th>
                  <th>Stock No.</th>
                  <th>Unit</th>
                  <th>Item Description</th>
                  <th>Quantity</th>
                  <th>Unit Cost</th>
                  <th>Total Cost</th>
                  <th>Date Created</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql2 = "SELECT pr_number, stock_no, unit, item_desc, qty, unit_cost, total_cost, pr_date, status FROM purchase_requests ORDER BY pr_date DESC LIMIT 10";
                $result2 = $conn->query($sql2);
                if ($result2 && $result2->num_rows > 0) {
                  while($row2 = $result2->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row2['pr_number']) . '</td>';
                    echo '<td>' . htmlspecialchars($row2['stock_no']) . '</td>';
                    echo '<td>' . htmlspecialchars($row2['unit']) . '</td>';
                    echo '<td>' . $row2['item_desc'] . '</td>';
                    echo '<td>' . htmlspecialchars($row2['qty']) . '</td>';
                    echo '<td>' . htmlspecialchars($row2['unit_cost']) . '</td>';
                    echo '<td>₱' . htmlspecialchars($row2['total_cost']) . '</td>';
                    echo '<td>' . htmlspecialchars($row2['pr_date']) . '</td>';
                    echo '<td>' . htmlspecialchars($row2['status']) . '</td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="9" class="text-center">No purchase requests found</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/countup.js@2.6.2/dist/countUp.umd.js"></script>
<script src='../assets/js/dashboard.js'></script>
<script src='../assets/js/sidebar.js'></script>
</body>
</html>
