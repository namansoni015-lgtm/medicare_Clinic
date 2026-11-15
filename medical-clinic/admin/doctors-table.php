<?php
// doctors-table.php (admin dashboard include ke liye)
$stmt = $pdo->query("SELECT * FROM doctors ORDER BY name");
$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;
?>

<h2>Our Expert Doctors</h2>
<table border="1" cellpadding="10" style="width:100%; border-collapse: collapse;">
    <tr style="background:#667eea; color:white;">
        <th>ID</th>
        <th>Name</th>
        <th>Specialty</th>
        <th>Experience</th>
        <th>Fees</th>
        <th>Timing</th>
        <th>Phone</th>
		<th>Image</th>
        <?php if($isAdmin): ?><th>Actions</th><?php endif; ?>
    </tr>
    <?php while($doctor = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
    <tr>
        <td><?= $doctor['id'] ?></td>
        <td><?= htmlspecialchars($doctor['name']) ?></td>
        <td><?= htmlspecialchars($doctor['specialty']) ?></td>
        <td><?= $doctor['experience'] ?> Years</td>
        <td>$<?= htmlspecialchars($doctor['fees']) ?></td>
        <td><?= htmlspecialchars($doctor['timing']) ?></td>
        <td><?= htmlspecialchars($doctor['phone']) ?></td>
		<td>
			<?php if(!empty($doctor['image'])): ?>
				<img src="../image/<?= htmlspecialchars($doctor['image']) ?>" width="70" height="70" style="border-radius:10px;">
			<?php else: ?>
				No Image
			<?php endif; ?>
		</td>
        <?php if($isAdmin): ?>
        <td>
            <a href="dashboard.php?page=edit-doctor&id=<?= $doctor['id'] ?>">Edit</a> | 
            <a href="delete-doctor.php?id=<?= $doctor['id'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php endwhile; ?>
</table>