<?php
include '../config/database.php';

$id = $_GET['id'] ?? 0;
if($id){
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
}

// Redirect back to services list
header("Location: dashboard.php?page=services");
exit;
?>