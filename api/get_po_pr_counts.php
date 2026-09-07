<?php
include '../database/connection.php';

header('Content-Type: application/json');

$poCount = 0;
$prCount = 0;

$poResult = $conn->query("SELECT COUNT(*) AS total FROM procurement_records");
if ($poResult && $row = $poResult->fetch_assoc()) {
    $poCount = (int) $row['total'];
}

$prResult = $conn->query("SELECT COUNT(*) AS total FROM purchase_requests");
if ($prResult && $row = $prResult->fetch_assoc()) {
    $prCount = (int) $row['total'];
}

echo json_encode([
    'po' => $poCount,
    'pr' => $prCount
]);

$conn->close();
?>
