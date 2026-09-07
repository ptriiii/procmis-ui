<?php
include 'connection.php';

header('Content-Type: application/json');

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'monthly';

function get_delivery_data($conn, $startDate, $endDate) {
    $buckets = [
        '5_days' => 0,
        '15_days' => 0,
        '30_days' => 0,
        '60_days' => 0,
        '120_days' => 0,
    ];

    $query = "
        SELECT pr.po_date, dp.deadline
        FROM procurement_records pr
        JOIN delivery_priority dp ON pr.po_number = dp.po_number
        WHERE pr.po_date BETWEEN ? AND ?
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $startDate, $endDate);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $po_date = new DateTime($row['po_date']);
        $deadline = new DateTime($row['deadline']);
        $diff = $deadline->diff($po_date)->days;

        if ($diff <= 5) {
            $buckets['5_days']++;
        } elseif ($diff <= 15) {
            $buckets['15_days']++;
        } elseif ($diff <= 30) {
            $buckets['30_days']++;
        } elseif ($diff <= 60) {
            $buckets['60_days']++;
        } elseif ($diff <= 120) {
            $buckets['120_days']++;
        }
    }
    $stmt->close();
    return $buckets;
}

$data = [];
$today = new DateTime();

if ($filter == 'monthly') {
    $startDate = $today->format('Y-m-01');
    $endDate = $today->format('Y-m-t');
    $data = get_delivery_data($conn, $startDate, $endDate);
} elseif ($filter == 'quarterly') {
    $year = $today->format('Y');
    $month = $today->format('n');
    $currentQuarter = ceil($month / 3);
    
    $q_start_month = (($currentQuarter - 1) * 3) + 1;
    $q_end_month = $currentQuarter * 3;

    $startDate = new DateTime("$year-$q_start_month-01");
    $endDate = new DateTime("$year-$q_end_month-01");
    $endDate->modify('last day of this month');

    $data = get_delivery_data($conn, $startDate->format('Y-m-d'), $endDate->format('Y-m-d'));
}

echo json_encode($data);

$conn->close();
?>