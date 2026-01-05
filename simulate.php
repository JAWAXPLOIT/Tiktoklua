<?php
// simulate.php - Backend untuk pemrosasan simulasi (contoh)
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$target = $data['target'] ?? '';
$count = intval($data['count'] ?? 0);
$threads = intval($data['threads'] ?? 1);

// Validasi sederhana
if (empty($target) || $count < 1) {
    echo json_encode(['error' => 'Invalid parameters']);
    exit;
}

// Simulasi ID pekerjaan
$jobId = uniqid('job_', true);

// Simulasi respons
$response = [
    'status' => 'accepted',
    'job_id' => $jobId,
    'message' => "Simulation job created for {$count} views on {$target}",
    'estimated_time' => ceil($count / max($threads, 1) * 0.5) . ' seconds',
    'monitor_endpoint' => "/monitor.php?id={$jobId}"
];

echo json_encode($response);
?>