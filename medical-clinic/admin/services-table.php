<h2>All Services</h2>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Icon</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
    while($service = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>
        <tr>
            <td><?= htmlspecialchars($service['name']) ?></td>
            <td><i class="<?= htmlspecialchars($service['icon']) ?>"></i></td>
            <td><?= htmlspecialchars($service['description']) ?></td>
            <td>
                <a href="dashboard.php?page=edit-service&id=<?= $service['id'] ?>">Edit</a> |
                <a href="delete-service.php?id=<?= $service['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>