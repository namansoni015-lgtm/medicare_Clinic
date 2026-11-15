<?php 
include 'config/database.php'; 
include 'includes/header.php'; 
$pageTitle = 'Our Doctors'; 
?>

<section style="margin-top: 80px; padding: 5rem 0; background: #f8f9fa;">
    <div class="container">
        <h2 class="section-title" style="text-align: center; color: #333;">Our Expert Doctors</h2>
        
        <div class="anime-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
            <?php
                $stmt = $pdo->query("SELECT * FROM doctors ORDER BY name");
                if($stmt && $stmt->rowCount() > 0):
                    while($doctor = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
            <div class="doctor-card" style="background: white; border-radius: 20px; padding: 2rem; text-align: center; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
                
                <img src="image/<?php echo !empty($doctor['image']) ? htmlspecialchars($doctor['image']) : 'default.png'; ?>" 
                    style="width:150px; height:150px; border-radius:50%; object-fit:cover; margin-bottom:1rem; border:5px solid #667eea;">
                
                <h3 style="color: #333; margin-bottom: 0.5rem;">
                    <?= htmlspecialchars($doctor['name']) ?>
                </h3>
                
                <div style="color: #ff6b6b; font-weight: 600; font-size: 1.1rem; margin-bottom: 1rem;">
                    <?= htmlspecialchars($doctor['specialty']) ?>
                </div>
                
                <p style="color: #666; margin-bottom: 1rem;">
                    <?= htmlspecialchars($doctor['experience']) ?> Years Experience
                </p>
                
                <p style="color: #666; margin-bottom: 1rem;">
                    Fees: $<?= htmlspecialchars($doctor['fees']) ?>
                </p>
                
                <p style="color: #666; margin-bottom: 1rem;">
                    Timing: <?= htmlspecialchars($doctor['timing']) ?>
                </p>

                <a href="doctor-profile.php?id=<?= intval($doctor['id']) ?>" class="btn">
                    View Profile
                </a>
            </div>
            <?php
                    endwhile;
                else:
                    echo "<p style='text-align:center;'>No doctors available.</p>";
                endif;
            ?>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.doctor-card').forEach((card) => {
    card.style.cursor = "pointer";

    card.addEventListener('click', function(e) {
        if(e.target.tagName.toLowerCase() === 'a') return;
        let link = card.querySelector('a').getAttribute('href');
        window.location.href = link;
    });
});
</script>

<?php include 'includes/footer.php'; ?>