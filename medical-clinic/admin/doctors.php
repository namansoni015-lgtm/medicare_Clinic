<?php 
session_start();

// 🔐 SECURITY CHECK 
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

include '../config/database.php'; 

?>

<link rel="stylesheet" href="admin.css">


<?php

$pageTitle = 'Our Doctors'; 

// Only allow admin to see edit/add/delete
 $isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;


?>



<div class="container">
    <h2 class="section-title" style="text-align:center;color:#333;">Our Expert Doctors</h2>
    
    <div class="anime-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:2rem;">
        <?php
            $search = $_GET['search'] ?? '';

			$stmt = $pdo->prepare("SELECT * FROM doctors 
			WHERE name LIKE ? OR specialty LIKE ? 
			ORDER BY name");

			$stmt->execute(["%$search%", "%$search%"]);
            if($stmt):
                while($doctor = $stmt->fetch(PDO::FETCH_ASSOC)):
        ?>
        <div class="doctor-card" style="background:white; border-radius:20px; padding:2rem; text-align:center; box-shadow:0 15px 35px rgba(0,0,0,0.1);">
            <img src="../image/<?= htmlspecialchars($doctor['image'] ?: 'default.png') ?>" 
                 style="width:150px; height:150px; border-radius:50%; object-fit:cover; margin-bottom:1rem; border:5px solid #667eea;">
            <h3 style="color:#333; margin-bottom:0.5rem;"><?= $doctor['name'] ?></h3>
            <div style="color:#ff6b6b; font-weight:600; font-size:1.1rem; margin-bottom:1rem;"><?= $doctor['specialty'] ?></div>
            <p style="color:#666; margin-bottom:1rem;"><?= $doctor['experience'] ?> Years Experience</p>
            <p style="color:#666; margin-bottom:1rem;">Fees: $<?= htmlspecialchars($doctor['fees']) ?></p>
            <p style="color:#666; margin-bottom:1rem;">Timing: <?= htmlspecialchars($doctor['timing']) ?></p>

            <?php if($isAdmin): ?>
            <div style="margin-top:10px;">
                <a href="dashboard.php?page=edit-doctor&id=<?= $doctor['id'] ?>" 
                   style="background:#ff9800;color:white;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">Edit</a>
                <a href="dashboard.php?page=delete-doctor&id=<?= $doctor['id'] ?>" 
                   onclick="return confirm('Are you sure?');"
                   style="background:#e53935;color:white;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">Delete</a>
            </div>
            <?php endif; ?>
        </div>
        <?php
                endwhile;
            else:
                echo "<p>No doctors found.</p>";
            endif;
        ?>
    </div>
    <br><br>
    <?php if($isAdmin): ?>
        <center>
            <a href="dashboard.php?page=add-doctor" 
               style="background:#667eea;color:white;padding:1rem 2rem;border-radius:25px;text-decoration:none;font-weight:600;">
               ADD DOCTORS
            </a>
        </center>
    <?php endif; ?>
</div>



<script>
document.querySelectorAll('.doctor-card').forEach((card, index) => {
    
    card.style.cursor = "pointer";

    card.addEventListener('click', function(e) {
        
        // Button click ignore kare (warna double redirect hoga)
        if(e.target.tagName.toLowerCase() === 'a') return;

        // Doctor ID nikalna (hidden link se)
        let link = card.querySelector('a').getAttribute('href');
        let doctorId = link.split('doctor=')[1];

        // Redirect to video call
        window.location.href = "video-call.php?room=doctor_" + doctorId;
    });

});
</script>


