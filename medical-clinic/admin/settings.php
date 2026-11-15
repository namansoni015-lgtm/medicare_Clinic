<?php
session_start();
include '../config/database.php';

if($_POST){
    $stmt = $pdo->prepare("UPDATE settings SET site_name=?, address=?, phone=? WHERE id=1");
    $stmt->execute([$_POST['site_name'], $_POST['address'], $_POST['phone']]);
}

$data = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch();
?>

<link rel="stylesheet" href="admin.css">
<?php include '../includes/sidebar.php'; ?>

<div class="main">
<?php include '../includes/header.php'; ?>

<h2>Settings</h2>

<form method="POST">
    Site Name: <input name="site_name" value="<?= $data['site_name'] ?>"><br>
    Address: <input name="address" value="<?= $data['address'] ?>"><br>
    Phone: <input name="phone" value="<?= $data['phone'] ?>"><br>
    <button>Save</button>
</form>

</div>