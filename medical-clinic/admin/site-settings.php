<?php
// admin/site-settings.php
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$message = '';
if(isset($_POST['update_site_name'])){
    $newName = trim($_POST['site_name']);
    if($newName){
        $stmt = $pdo->prepare("UPDATE settings SET site_name = ? WHERE id = 1");
        $stmt->execute([$newName]);
        $message = "Site name updated successfully!";
    }
}

// Fetch current name
$currentName = $pdo->query("SELECT site_name FROM settings WHERE id = 1")->fetchColumn();
?>

<h2>Site Settings</h2>
<?php if($message): ?>
    <div style="color:green; margin-bottom:1rem;"><?= $message ?></div>
<?php endif; ?>
<form method="POST">
    <label>Website Name:</label><br>
    <input type="text" name="site_name" value="<?= htmlspecialchars($currentName) ?>" required style="padding:0.5rem; width:300px;"><br><br>
    <button type="submit" name="update_site_name" style="padding:0.5rem 1rem;">Update</button>
</form>