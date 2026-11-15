<?php
session_start();
include_once __DIR__ . '/../config/database.php';

$call_id = isset($_GET['call_id']) ? intval($_GET['call_id']) : 0;

if ($call_id <= 0) {
    die("<div style='font-family: sans-serif; text-align: center; padding: 3rem; color: red;'><h2>Invalid Call Request</h2><p>The call request reference is invalid.</p></div>");
}

try {
    // Fetch call details
    $stmt = $pdo->prepare("SELECT * FROM video_calls WHERE id = ?");
    $stmt->execute([$call_id]);
    $call = $stmt->fetch();
    
    if (!$call) {
        die("<div style='font-family: sans-serif; text-align: center; padding: 3rem; color: red;'><h2>Call Request Not Found</h2><p>The requested video call does not exist or has expired.</p></div>");
    }
    
    // Fetch doctor details
    $docStmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
    $docStmt->execute([$call['doctor_id']]);
    $doctor = $docStmt->fetch();
    
    if (!$doctor) {
        die("<div style='font-family: sans-serif; text-align: center; padding: 3rem; color: red;'><h2>Doctor Profile Not Found</h2><p>Associated doctor profile was not found.</p></div>");
    }
    
    // Automatically log the doctor in
    $_SESSION['doctor'] = true;
    $_SESSION['doctor_id'] = $doctor['id'];
    $_SESSION['doctor_name'] = $doctor['name'];
    
    // Update call status to accepted if it is still ringing
    if ($call['status'] === 'ringing') {
        $updateStmt = $pdo->prepare("UPDATE video_calls SET status = 'accepted', updated_at = NOW() WHERE id = ?");
        $updateStmt->execute([$call_id]);
    }
    
    // Redirect to the video room page
    header("Location: ../video-room.php?call_id=" . $call_id . "&role=doctor");
    exit;
    
} catch (Exception $e) {
    die("<div style='font-family: sans-serif; text-align: center; padding: 3rem; color: red;'><h2>System Error</h2><p>" . htmlspecialchars($e->getMessage()) . "</p></div>");
}
?>
