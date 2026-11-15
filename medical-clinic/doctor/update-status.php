<?php
include('../config/database.php');

$id = $_GET['id'];
$status = $_GET['status'];

if($status == "Rejected"){
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id=?");
    $stmt->execute([$id]);

    header("Location: dashboard.php?msg=rejected");
    exit;
} else {
    if ($status == 'Confirmed') {
        $stmt = $pdo->prepare("UPDATE appointments SET status=?, confirmed_at=NOW() WHERE id=?");
        $stmt->execute([$status, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE appointments SET status=? WHERE id=?");
        $stmt->execute([$status, $id]);
    }

    header("Location: dashboard.php?msg=confirmed");
    exit;
}
?>