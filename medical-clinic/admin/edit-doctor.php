<?php
error_reporting(0);
ini_set('display_errors', 0);

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../config/database.php';

$id = intval($_GET['id'] ?? 0);

// Fetch doctor info
$stmt = $pdo->prepare("SELECT * FROM doctors WHERE id=?");
$stmt->execute([$id]);
$doctor = $stmt->fetch();

if(!$doctor) {
    echo "<div class='error-alert'>Doctor not found!</div>";
    return;
}

$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name'] ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $experience = intval($_POST['experience'] ?? 0);
    $fees = intval($_POST['fees'] ?? 0);
    $timing = trim($_POST['timing'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if($name == "" || $phone == ""){
        $error = "Name and phone are required!";
    } else {
        $stmt = $pdo->prepare("UPDATE doctors SET name=?, specialty=?, experience=?, fees=?, timing=?, phone=?, image=? WHERE id=?");
        if($stmt->execute([$name, $specialty, $experience, $fees, $timing, $phone, $image, $id])){
            $success = "Doctor updated successfully!";
            // Redirect to admin doctors table page
            header("Location: dashboard.php?page=doctors");
            exit;
        } else {
            $error = "Error updating doctor!";
        }
    }
}
?>

<div class="form-container-card">
    <h2><i class="fas fa-user-edit"></i> Edit Doctor Details</h2>

    <?php if($success) echo "<div class='success-alert'>$success</div>"; ?>
    <?php if($error) echo "<div class='error-alert'>$error</div>"; ?>

    <form method="POST">
        <div class="form-grid">
            <div class="form-field">
                <label>Doctor Name *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($doctor['name']) ?>" required>
            </div>

            <div class="form-field">
                <label>Phone *</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($doctor['phone']) ?>" required>
            </div>

            <div class="form-field">
                <label>Specialty</label>
                <input type="text" name="specialty" value="<?= htmlspecialchars($doctor['specialty']) ?>">
            </div>

            <div class="form-field">
                <label>Experience (years)</label>
                <input type="number" name="experience" value="<?= htmlspecialchars($doctor['experience']) ?>">
            </div>

            <div class="form-field">
                <label>Fees ($)</label>
                <input type="number" name="fees" value="<?= htmlspecialchars($doctor['fees']) ?>">
            </div>

            <div class="form-field">
                <label>Timing / Hours</label>
                <input type="text" name="timing" value="<?= htmlspecialchars($doctor['timing']) ?>">
            </div>

            <div class="form-field full-width">
                <label>Doctor Image Filename</label>
                <input type="text" name="image" value="<?= htmlspecialchars($doctor['image']) ?>">
                <?php if(!empty($doctor['image'])): ?>
                    <div style="margin-top: 15px;">
                        <span style="font-size: 13px; color: #666; display: block; margin-bottom: 5px;">Current Image Preview:</span>
                        <img src="../image/<?= htmlspecialchars($doctor['image']) ?>" width="100" style="border-radius:10px; border: 1px solid #ddd; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Save Changes</button>
    </form>
</div>