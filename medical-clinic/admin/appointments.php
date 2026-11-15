<?php

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../config/database.php';

$stmt = $pdo->query("
    SELECT a.*, d.name as doctor_name 
    FROM appointments a 
    LEFT JOIN doctors d ON a.doctor_id = d.id
");
?>

<link rel="stylesheet" href="admin.css">

<?php
// Sidebar include
include __DIR__ . '/../includes/sidebar.php';

// Admin header include
include __DIR__ . '/../includes/admin-header.php';
?>

<h2>Appointments</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
</tr>

<?php while($row = $stmt->fetch()): ?>
<tr>
    <td><?= $row['patient_name'] ?></td>
    <td><?= $row['doctor_name'] ?></td>
    <td><?= $row['date'] ?></td>
    <td><?= $row['time'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>