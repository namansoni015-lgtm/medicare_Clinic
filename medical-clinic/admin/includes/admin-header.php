<?php
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>


<link rel="stylesheet" href="admin.css">

<div class="topbar">
    <div style="display:flex; justify-content:space-between;">
        <h3>Admin Panel</h3>
        <div>
            👤 <?= $_SESSION['admin_username']; ?> |
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>

</html>