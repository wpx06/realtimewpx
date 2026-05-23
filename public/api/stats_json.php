<?php
header('Content-Type: application/json');
$conn = new mysqli('localhost', 'uufvwqxx_wpx', '.kXts4dmGSrh', 'uufvwqxx_realtimewpx');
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
