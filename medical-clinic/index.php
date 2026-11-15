<?php 
include 'config/database.php'; 
include 'includes/header.php'; 
$pageTitle = 'Home'; 
?>

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <div class="hero-content">

        <!-- LEFT IMAGE SLIDER -->
        <div class="image-slider">
            <img src="image/doctor team.jpg" class="img-slide active">
            <img src="image/patient care.jpg" class="img-slide">
            <img src="image/technology.jpg" class="img-slide">
        </div>

        <!-- RIGHT TEXT CONTENT -->
        <div class="text-content">

            <div class="slide active">
                <h1>Your Health, Our Priority</h1>
                <p>Comprehensive medical care with experienced doctors</p>
            </div>

            <div class="slide">
                <h1>24/7 Emergency Service</h1>
                <p>We are always ready to help you anytime</p>
            </div>

            <div class="slide">
                <h1>Expert Doctors</h1>
                <p>Best specialists for your treatment</p>
            </div>

            <div class="cta-buttons">
                <a href="appointments.php" class="btn-primary">Book Appointment</a>
                <a href="doctors.php" class="btn-secondary">Meet Doctors</a>
            </div>

        </div>

    </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="services">
    <div class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            <?php
            $stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC LIMIT 3");
            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if($services):
                foreach($services as $service):
                $title = htmlspecialchars($service['name'] ?? 'No Title');
                $description = htmlspecialchars($service['description'] ?? 'No Description');
                $icon = htmlspecialchars($service['icon'] ?? 'fa-capsules');
            ?>
            <div class="service-card <?php
                static $styles = ['primary','secondary','tertiary'];
                echo $styles[array_rand($styles)];
            ?>">
                <i class="fas <?= $icon ?> service-icon"></i>
                <h3><?= $title ?></h3>
                <p><?= $description ?></p>
            </div>
            <?php endforeach; else: ?>
                <p>No services available.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== ABOUT ===== -->
<section class="about">
    <div class="about-container container">
        <div class="about-text">
            <h2>20+ Years of Excellence</h2>
            <?php
            $doctors = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
            $patients = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='Completed'")->fetchColumn();
            ?>
            <div class="stats">
                <div class="stat">
                    <div class="stat-number"><?= $doctors ?>+</div>
                    <div>Expert Doctors</div>
                </div>
                <div class="stat">
                    <div class="stat-number"><?= $patients ?>+</div>
                    <div>Happy Patients</div>
                </div>
                <div class="stat">
                    <div class="stat-number">24/7</div>
                    <div>Emergency</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- ===== FINAL IMPROVED CSS ===== -->
<style>
.hero {
    padding: 60px 20px;
    background: linear-gradient(135deg, #0d6efd, #0b5ed7, #0dcaf0);
    color: white;
    position: relative;
    overflow: hidden;
}

/* Overlay for smooth blending */
.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.15);
}

/* Soft glow */
.hero::after {
    content: "";
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    top: -100px;
    right: -100px;
    filter: blur(100px);
}

.hero-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 50px;
    max-width: 1100px;
    margin: auto;
    position: relative;
    z-index: 2;
}

/* Image Card */
.image-slider {
    flex: 1;
    padding: 12px;
    border-radius: 18px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.25);
}

.img-slide {
    width: 100%;
    height: 320px;
    object-fit: cover;
    border-radius: 14px;
    display: none;
    transition: transform 0.5s ease;
}

.img-slide.active {
    display: block;
    animation: zoom 3s ease-in-out;
}

@keyframes zoom {
    from { transform: scale(1); }
    to { transform: scale(1.05); }
}

/* Text */
.text-content {
    flex: 1;
}

.slide {
    display: none;
    animation: fade 0.8s ease-in-out;
}

.slide.active {
    display: block;
}

.hero-content h1 {
    font-size: 2.8rem;
    margin-bottom: 15px;
    text-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.hero-content p {
    font-size: 1.1rem;
    margin-bottom: 20px;
    opacity: 0.95;
}

/* Buttons */
.cta-buttons {
    margin-top: 20px;
}

.btn-primary,
.btn-secondary {
    padding: 10px 22px;
    border-radius: 8px;
    text-decoration: none;
    margin-right: 10px;
    display: inline-block;
    transition: 0.3s;
}

.btn-primary {
    background: white;
    color: #0d6efd;
    font-weight: bold;
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

.btn-primary:hover {
    transform: translateY(-3px);
}

.btn-secondary {
    border: 2px solid white;
    color: white;
}

.btn-secondary:hover {
    background: white;
    color: #0d6efd;
}

/* Animation */
@keyframes fade {
    from { opacity: 0; transform: translateY(15px);}
    to { opacity: 1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 768px) {
    .hero-content {
        flex-direction: column;
        text-align: center;
    }

    .img-slide {
        height: 250px;
    }

    .hero-content h1 {
        font-size: 2rem;
    }
}
</style>

<!-- ===== JS ===== -->
<script>
let textSlides = document.querySelectorAll(".slide");
let imgSlides = document.querySelectorAll(".img-slide");

let index = 0;

function showSlide() {
    textSlides.forEach(s => s.classList.remove("active"));
    imgSlides.forEach(s => s.classList.remove("active"));

    textSlides[index].classList.add("active");
    imgSlides[index].classList.add("active");

    index++;
    if(index >= textSlides.length) index = 0;
}

setInterval(showSlide, 3000);
</script>