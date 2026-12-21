<?php
header('Content-Type: application/json');
$conn = new mysqli('localhost', 'xsoxfbpq_wizard12', 'I&Lm)X4m2PxW}S2f', 'xsoxfbpq_wizard');
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}
$res1 = $conn->query("SELECT COUNT(*) as total_clicks FROM visits");
$row1 = $res1->fetch_assoc();
$res2 = $conn->query("SELECT COUNT(DISTINCT ip) as total_unique FROM visits");
$row2 = $res2->fetch_assoc();
$res3 = $conn->query("SELECT COUNT(*) as total_conversions FROM conversions");
$row3 = $res3->fetch_assoc();
$res4 = $conn->query("SELECT SUM(payout) as total_earning FROM conversions");
$row4 = $res4->fetch_assoc();
echo json_encode([
  "totalClicks" => intval($row1['total_clicks']),
  "totalUnique" => intval($row2['total_unique']),
  "totalConversions" => intval($row3['total_conversions']),
  "totalEarning" => floatval($row4['total_earning'])
]);
?> 
