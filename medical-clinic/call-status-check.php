<?php
header('Content-Type: application/json');
include 'config/database.php';

$call_id = isset($_GET['call_id']) ? intval($_GET['call_id']) : 0;

$response = ['status' => 'unknown'];

if ($call_id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT status FROM video_calls WHERE id = ?");
        $stmt->execute([$call_id]);
        $call = $stmt->fetch();
        if ($call) {
            $response['status'] = $call['status'];
        }
    } catch (Exception $e) {
        $response['error'] = $e->getMessage();
    }
}

echo json_encode($response);
exit;
?>
