<?php
session_start();
header('Content-Type: application/json');
include_once __DIR__ . '/../config/database.php';

$call_id = isset($_GET['call_id']) ? intval($_GET['call_id']) : 0;
$status = isset($_GET['status']) ? trim($_GET['status']) : '';

$valid_statuses = ['ringing', 'accepted', 'rejected', 'ended'];

if ($call_id <= 0 || !in_array($status, $valid_statuses)) {
    echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE video_calls SET status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$status, $call_id]);
    
    echo json_encode([
        'success' => true,
        'call_id' => $call_id,
        'status' => $status
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
exit;
?>
