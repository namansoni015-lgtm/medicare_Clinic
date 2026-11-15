<?php

include '../config/database.php';

// Only admin
if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== true){
    header('Location: ../login.php');
    exit;
}

// Handle Delete
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM site_info WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    $message = "Contact info deleted successfully!";
}

// Handle Update
if($_POST){
    $stmt = $pdo->prepare("UPDATE site_info SET address=?, phone=?, email=?, clinic_hours=? WHERE id=1");
    $stmt->execute([
        $_POST['address'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['clinic_hours']
    ]);
    $message = "Contact info updated successfully!";
}

// Fetch info
$info = $pdo->query("SELECT * FROM site_info WHERE id=1")->fetch(PDO::FETCH_ASSOC);
?>

<h2>Contact Information</h2>

<?php if(isset($message)): ?>
    <div style="padding:1rem; background:#d4edda; color:#155724; border-radius:10px; margin-bottom:1rem;">
        ✅ <?= $message ?>
    </div>
<?php endif; ?>

<?php if($info): ?>
<form method="POST" style="max-width:600px;">
    <label>Address</label>
    <textarea name="address" required style="width:100%; padding:0.5rem; margin-bottom:1rem;"><?= htmlspecialchars($info['address']) ?></textarea>

    <label>Phone</label>
    <input type="text" name="phone" required style="width:100%; padding:0.5rem; margin-bottom:1rem;" value="<?= htmlspecialchars($info['phone']) ?>">

    <label>Email</label>
    <input type="email" name="email" required style="width:100%; padding:0.5rem; margin-bottom:1rem;" value="<?= htmlspecialchars($info['email']) ?>">

    <label>Clinic Hours</label>
    <textarea name="clinic_hours" required style="width:100%; padding:0.5rem; margin-bottom:1rem;"><?= htmlspecialchars($info['clinic_hours']) ?></textarea>

    <button type="submit" style="padding:0.7rem 1.5rem; background:#667eea; color:white; border:none; border-radius:10px; cursor:pointer;">Update</button>
    <a href="dashboard.php?page=contact-settings&delete=<?= $info['id'] ?>" 
       onclick="return confirm('Are you sure you want to delete?');"
       style="padding:0.7rem 1.5rem; background:#e53935; color:white; border-radius:10px; text-decoration:none; margin-left:1rem;">
       Delete
    </a>
</form>
<?php else: ?>
<p>No contact info found.</p>
<?php endif; ?>