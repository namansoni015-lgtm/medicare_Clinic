<?php
// appointments-table.php
$stmt = $pdo->query("SELECT a.id, a.patient_name, a.phone, a.email, d.name as doctor_name, a.date, a.time, a.status 
                     FROM appointments a 
                     LEFT JOIN doctors d ON a.doctor_id = d.id 
                     ORDER BY a.date DESC");
?>
<table>
    <thead>
        <tr>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= htmlspecialchars($row['patient_name']) ?></td>
            <td><?= htmlspecialchars($row['doctor_name']) ?></td>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td><?= htmlspecialchars($row['time']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>