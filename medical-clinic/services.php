<?php
include 'config/database.php';
include 'includes/header.php';
$pageTitle = 'Our Services';

// Fetch ALL services
$services = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
?>

<style>
/* ===== SERVICES SECTION ===== */
.services {
    padding: 60px 0;
    background: #f9fbfd;
}

.services h2 {
    text-align: center;
    margin-bottom: 40px;
}

/* GRID */
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

/* CARD */
.service-card {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.service-card:hover {
    transform: translateY(-5px);
}

/* ICON */
.service-icon {
    font-size: 40px;
    color: #0083b0;
    margin-bottom: 15px;
}

/* BUTTON */
.btn {
    display: inline-block;
    padding: 10px 20px;
    background: linear-gradient(135deg, #00b4db, #0083b0);
    color: #fff;
    border-radius: 25px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s ease;
    margin-top: 10px;
}

.btn:hover {
    background: linear-gradient(135deg, #0083b0, #00b4db);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* SHOW MORE */
.show-more {
    text-align: center;
    margin-top: 30px;
}
</style>

<section class="services">
    <div class="container">
        <h2>Our Medical Services</h2>

        <div class="services-grid">
            <?php $count = 0; ?>
            <?php foreach($services as $service): ?>
            <div class="service-card" style="<?= $count >= 8 ? 'display:none;' : '' ?>">
                <div class="service-icon">
                    <i class="<?= htmlspecialchars($service['icon']) ?>"></i>
                </div>
                <h3><?= htmlspecialchars($service['name']) ?></h3>
                <p><?= htmlspecialchars($service['description']) ?></p>
                <a href="appointments.php" class="btn">Book Now</a>
            </div>
            <?php $count++; ?>
            <?php endforeach; ?>
        </div>

        <!-- SHOW MORE BUTTON -->
        <?php if(count($services) > 8): ?>
        <div class="show-more">
            <button id="showMoreBtn" class="btn">Show More</button>
        </div>
        <?php endif; ?>

    </div>
</section>

<script>
let visible = 8;

document.getElementById("showMoreBtn")?.addEventListener("click", function() {
    let cards = document.querySelectorAll(".service-card");

    for (let i = visible; i < visible + 8 && i < cards.length; i++) {
        cards[i].style.display = "block";
    }

    visible += 8;

    if (visible >= cards.length) {
        this.style.display = "none";
    }
});
</script>

<?php include 'includes/footer.php'; ?>