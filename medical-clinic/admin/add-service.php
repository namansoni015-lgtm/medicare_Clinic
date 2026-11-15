<?php
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../config/database.php';

$success = "";
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icon = trim($_POST['icon'] ?? 'fas fa-heart');

    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO services (name, description, icon) VALUES (?, ?, ?)");
        $stmt->execute([$name, $description, $icon]);
        $success = "Service added successfully!";
    }
}
?>

<div class="form-container-card">
    <h2><i class="fas fa-plus-square"></i> Add New Service</h2>

    <?php if($success): ?>
        <div class="success-alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-grid">
            <div class="form-field">
                <label>Service Name *</label>
                <input type="text" name="name" required placeholder="e.g. Cardiology">
            </div>

            <div class="form-field">
                <label>Icon (Font Awesome class) *</label>
                <input type="text" name="icon" required placeholder="e.g. fas fa-heart">
            </div>

            <div class="form-field full-width">
                <label>Description</label>
                <textarea name="description" rows="5" placeholder="Enter service description..."></textarea>
            </div>
        </div>

        <button type="submit" class="btn-submit"><i class="fas fa-plus-circle"></i> Add Service</button>
    </form>
</div>