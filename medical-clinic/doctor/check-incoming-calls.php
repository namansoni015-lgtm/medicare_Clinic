<?php
session_start();
header('Content-Type: application/json');
include_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['doctor_id'])) {
    echo json_encode(['incoming' => false, 'error' => 'Doctor not logged in']);
    exit;
}

$doctor_id = intval($_SESSION['doctor_id']);

try {
    // Find the latest active call request in 'ringing' status for this doctor
    $stmt = $pdo->prepare("SELECT id, patient_name, patient_phone FROM video_calls WHERE doctor_id = ? AND status = 'ringing' ORDER BY id DESC LIMIT 1");
    $stmt->execute([$doctor_id]);
    $call = $stmt->fetch();
    
    if ($call) {
        echo json_encode([
            'incoming' => true,
            'call_id' => intval($call['id']),
            'patient_name' => $call['patient_name'],
            'patient_phone' => $call['patient_phone']
        ]);
    } else {
        echo json_encode(['incoming' => false]);
    }
} catch (Exception $e) {
    echo json_encode(['incoming' => false, 'error' => $e->getMessage()]);
}
exit;
?>
