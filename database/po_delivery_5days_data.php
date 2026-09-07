<?php
include 'connection.php';

header('Content-Type: application/javascript');

$periods = ['5_days'=>'Q1-Jan', '15_days'=>'Q1-Feb', '30_days'=>'Q1-Mar', '60_days'=>'Q1-Apr', '120_days'=>'Q1-May'];
$priorityMap = ['Green'=>0, 'Orange'=>1, 'Red'=>2, 'Gray'=>3];
$data = [
    '5_days' => [0,0,0,0],
    '15_days' => [0,0,0,0],
    '30_days' => [0,0,0,0],
    '60_days' => [0,0,0,0],
    '120_days' => [0,0,0,0]
];
foreach ($periods as $key => $period) {
    $sql = "SELECT priority, count FROM po_delivery_5days WHERE period='$period'";
    $result = $conn->query($sql);
    if ($result) {
        while($row = $result->fetch_assoc()) {
            if(isset($priorityMap[$row['priority']])) {
                $data[$key][$priorityMap[$row['priority']]] = (int)$row['count'];
            }
        }
    }
}
echo "window.poDeliveryData = " . json_encode($data) . ";";
?>
