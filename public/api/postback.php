<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$network = $_GET['network'] ?? '';
$subid = $_GET['subid'] ?? '';
$payout = $_GET['payout'] ?? '';
$country = $_GET['country'] ?? '';
// Ambil waktu UTC server
$time = gmdate('Y-m-d H:i:s');

if (!$network || !$subid || !$payout || !$country) {
    echo json_encode(['error' => 'Missing parameters.']);
    exit;
}

$conn = new mysqli('localhost', 'xsoxfbpq_wizard12', 'I&Lm)X4m2PxW}S2f', 'xsoxfbpq_wizard');
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Set timezone ke UTC
$conn->query("SET time_zone = '+00:00'");

$stmt = $conn->prepare("INSERT INTO conversions (network, subid, payout, country, time) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssdss", $network, $subid, $payout, $country, $time);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => $stmt->error]);
}

$stmt->close();
$conn->close();
?> 
