<?php
include '../database/connection.php';

header('Content-Type: application/json');

$data = [
    'pr' => [
        'prepared' => [],
        'approved' => [],
        'total' => []
    ],
    'po' => [
        'processed' => [],
        'cancelled' => [],
        'delivered' => [],
        'delayed' => []
    ],
    'records' => [],
    'delivery_priority' => []
];

// Fetch Purchase Request Data (Monthly)
$query = "SELECT MONTHNAME(pr_date) as month, COUNT(*) as count FROM purchase_requests WHERE status = 'prepared' AND YEAR(pr_date) = YEAR(CURDATE()) GROUP BY MONTH(pr_date)";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $data['pr']['prepared'][$row['month']] = $row['count'];
}

$query = "SELECT MONTHNAME(pr_date) as month, COUNT(*) as count FROM purchase_requests WHERE status = 'approved' AND YEAR(pr_date) = YEAR(CURDATE()) GROUP BY MONTH(pr_date)";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $data['pr']['approved'][$row['month']] = $row['count'];
}

// Fetch Purchase Order Data (Monthly)
$query = "SELECT MONTHNAME(po_date) as month, COUNT(*) as count FROM procurement_records WHERE status = 'Processed' AND YEAR(po_date) = YEAR(CURDATE()) GROUP BY MONTH(po_date)";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $data['po']['processed'][$row['month']] = $row['count'];
}

$query = "SELECT MONTHNAME(po_date) as month, COUNT(*) as count FROM procurement_records WHERE status = 'Cancelled' AND YEAR(po_date) = YEAR(CURDATE()) GROUP BY MONTH(po_date)";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $data['po']['cancelled'][$row['month']] = $row['count'];
}

$query = "SELECT MONTHNAME(po_date) as month, COUNT(*) as count FROM procurement_records WHERE status = 'Delivered' AND YEAR(po_date) = YEAR(CURDATE()) GROUP BY MONTH(po_date)";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $data['po']['delivered'][$row['month']] = $row['count'];
}

$query = "SELECT MONTHNAME(po_date) as month, COUNT(*) as count FROM procurement_records WHERE status = 'Delayed' AND YEAR(po_date) = YEAR(CURDATE()) GROUP BY MONTH(po_date)";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $data['po']['delayed'][$row['month']] = $row['count'];
}

// Fetch Procurement Records
$query = "SELECT pr.pr_date, pr.pr_number, po.po_date, po.po_number, pr.location, pr.project, pr.status FROM purchase_requests pr LEFT JOIN procurement_records po ON pr.pr_number = po.pr_number ORDER BY pr.pr_date DESC";
$result = $conn->query($query);
while($row = $result->fetch_assoc()){
    $data['records'][] = $row;
}

// Fetch Delivery Priority Data
$query = "SELECT po_number, item_desc, deadline, priority_color FROM delivery_priority ORDER BY deadline ASC";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $data['delivery_priority'][] = $row;
}

echo json_encode($data);

$conn->close();
?>