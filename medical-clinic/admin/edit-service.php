<?php
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../config/database.php';

if(!isset($_GET['id'])) {
    echo "<div class='error-alert'>Invalid Request</div>";
    return;
}

$id = intval($_GET['id']);

// Fetch service data
$stmt = $pdo->prepare("SELECT * FROM services WHERE id=?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if(!$service) {
    echo "<div class='error-alert'>Service not found</div>";
    return;
}

$success = "";
$error = "";

// Update logic
if(isset($_POST['update'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icon = trim($_POST['icon'] ?? '');

    if(empty($name) || empty($icon)) {
        $error = "Please fill all required fields!";
    } else {
        $stmt = $pdo->prepare("UPDATE services SET name=?, description=?, icon=? WHERE id=?");
        if($stmt->execute([$name, $description, $icon, $id])) {
            $success = "Service updated successfully!";
            // Redirect to services table page
            header("Location: dashboard.php?page=services");
            exit;
        } else {
            $error = "Error updating service!";
        }
    }
}
?>

<div class="form-container-card">
    <h2><i class="fas fa-edit"></i> Edit Service Details</h2>

    <?php if($error) echo "<div class='error-alert'>$error</div>"; ?>
    <?php if($success) echo "<div class='success-alert'>$success</div>"; ?>

    <form method="POST">
        <div class="form-grid">
            <div class="form-field">
                <label>Service Name *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($service['name']) ?>" required>
            </div>

            <div class="form-field">
                <label>Icon (Font Awesome class) *</label>
                <input type="text" id="iconInput" name="icon" value="<?= htmlspecialchars($service['icon']) ?>" required>
                <div style="margin-top: 10px; font-size: 14px; color: #555;">
                    Live Icon Preview: <i id="iconPreview" class="<?= htmlspecialchars($service['icon']) ?>" style="color: #00bcd4; font-size: 20px; vertical-align: middle; margin-left: 5px;"></i>
                </div>
            </div>

            <div class="form-field full-width">
                <label>Description</label>
                <textarea name="description" rows="5"><?= htmlspecialchars($service['description']) ?></textarea>
            </div>
        </div>

        <button type="submit" name="update" class="btn-submit"><i class="fas fa-save"></i> Update Service</button>
    </form>
</div>

<script>
    // Live icon preview
    const iconInput = document.getElementById('iconInput');
    const iconPreview = document.getElementById('iconPreview');

    if (iconInput && iconPreview) {
        iconInput.addEventListener('input', function() {
            iconPreview.className = this.value;
        });
    }
</script>