<?php
header('Content-Type: application/json');
$conn = new mysqli('localhost', 'xsoxfbpq_wizard12', 'I&Lm)X4m2PxW}S2f', 'xsoxfbpq_wizard');
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}
$data = [];
$result = $conn->query("SELECT * FROM visits ORDER BY timestamp DESC LIMIT 100");
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
?> 
