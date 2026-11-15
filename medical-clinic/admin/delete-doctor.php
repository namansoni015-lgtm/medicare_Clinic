<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../config/database.php';

$id = intval($_GET['id'] ?? 0);

if($id){
    $stmt = $pdo->prepare("DELETE FROM doctors WHERE id=?");
    $stmt->execute([$id]);
}

header("Location: ../doctors.php");
exit;
?>