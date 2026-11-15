<?php
error_reporting(0);
ini_set('display_errors', 0);

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../config/database.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $experience = intval($_POST['experience'] ?? 0);
    $fees = intval($_POST['fees'] ?? 0);
    $timing = trim($_POST['timing'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if ($name == "" || $phone == "") {
        $error = "Name and Phone are required!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO doctors (name, specialty, experience, fees, timing, phone, image) VALUES (?, ?, ?, ?, ?, ?, ?)");

        if ($stmt->execute([$name, $specialty, $experience, $fees, $timing, $phone, $image])) {
            $success = "Doctor added successfully!";
        } else {
            $error = "Error adding doctor!";
        }
    }
}
?>

<div class="form-container-card">
    <h2><i class="fas fa-user-md"></i> Add New Doctor</h2>

    <?php if ($success): ?>
        <div class="success-alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error-alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-grid">
            <div class="form-field">
                <label>Doctor Name *</label>
                <input type="text" name="name" required placeholder="e.g. Dr. John Doe">
            </div>

            <div class="form-field">
                <label>Phone *</label>
                <input type="text" name="phone" required placeholder="e.g. 9876543210">
            </div>

            <div class="form-field">
                <label>Specialty</label>
                <input type="text" name="specialty" placeholder="e.g. Cardiologist">
            </div>

            <div class="form-field">
                <label>Experience (years)</label>
                <input type="number" name="experience" placeholder="e.g. 12">
            </div>

            <div class="form-field">
                <label>Consultation Fees ($)</label>
                <input type="number" name="fees" placeholder="e.g. 150">
            </div>

            <div class="form-field">
                <label>Timings</label>
                <input type="text" name="timing" placeholder="e.g. Mon - Fri (10 AM - 4 PM)">
            </div>

            <div class="form-field full-width">
                <label>Doctor Image Filename</label>
                <input type="text" name="image" placeholder="e.g. doctor 1.jpg">
            </div>
        </div>

        <button type="submit" class="btn-submit"><i class="fas fa-plus-circle"></i> Add Doctor</button>
    </form>
</div>