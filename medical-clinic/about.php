<?php 
include 'config/database.php'; 
include 'includes/header.php'; 
$pageTitle = 'About Us';
?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(102,126,234,0.9), rgba(118,75,162,0.9)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 600%22><rect fill=%22%23f8f9fa%22 width=%221200%22 height=%22600%22/><circle fill=%22%23667eea%22 opacity=%220.3%22 cx=%22200%22 cy=%22200%22 r=%22150%22/></svg>'); margin-top: 80px; height: 60vh;">
    <div class="hero-content" style="text-align: center;">
        <h1 style="font-size: 3.5rem; margin-bottom: 1rem;">About MediCare Clinic</h1>
        <p style="font-size: 1.3rem; max-width: 700px; margin: 0 auto;">25 Years of Excellence in Healthcare</p>
    </div>
</section>

<!-- About Content -->
<section class="about" style="padding: 5rem 0; background: #f8f9fa;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <!-- Left Content -->
            <div>
                <h2 style="font-size: 2.8rem; color: #333; margin-bottom: 2rem; line-height: 1.2;">Trusted Healthcare<br><strong>Partner Since 1999</strong></h2>
                
                <p style="font-size: 1.2rem; color: #666; line-height: 1.8; margin-bottom: 2rem;">
                    MediCare Clinic has been serving the community for over 25 years with 
                    <strong>compassionate care</strong> and <strong>cutting-edge medical technology</strong>. 
                    Our team of board-certified physicians provides comprehensive healthcare services 
                    to patients of all ages.
                </p>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 3rem;">
                    <?php
                    $stats = [
                        ['icon' => 'fas fa-user-md', 'number' => $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn(), 'label' => 'Expert Doctors'],
                        ['icon' => 'fas fa-users', 'number' => $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='Completed'")->fetchColumn(), 'label' => 'Happy Patients'],
                        ['icon' => 'fas fa-award', 'number' => '98%', 'label' => 'Success Rate']
                    ];
                    foreach($stats as $stat):
                    ?>
                    <div style="text-align: center; padding: 2rem; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        <i class="<?= $stat['icon'] ?>" style="font-size: 3rem; color: #ff6b6b; margin-bottom: 1rem;"></i>
                        <div style="font-size: 2.5rem; font-weight: 700; color: #333; margin-bottom: 0.5rem;"><?= $stat['number'] ?></div>
                        <div style="color: #666; font-size: 1.1rem;"><?= $stat['label'] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Right Image -->
            <div style="text-align: center;">
                <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=600&h=500&fit=crop&crop=entropy" 
                     alt="MediCare Clinic Team" 
                     style="width: 100%; height: 500px; object-fit: cover; border-radius: 25px; box-shadow: 0 20px 60px rgba(0,0,0,0.2);">
            </div>
        </div>
    </div>
</section>

<!-- Our Mission -->
<section style="padding: 5rem 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 4rem;">
            <h2 style="font-size: 2.5rem; color: #333; margin-bottom: 1rem;">Our Mission</h2>
            <p style="font-size: 1.2rem; color: #666; max-width: 800px; margin: 0 auto;">
                To provide <strong>world-class healthcare</strong> with compassion, using the latest medical technology 
                and evidence-based practices for optimal patient outcomes.
            </p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div style="text-align: center; padding: 3rem 2rem; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 20px;">
                <div style="width: 80px; height: 80px; background: #667eea; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 2rem; color: white;">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 1rem;">Patient First</h3>
                <p style="color: #666; line-height: 1.6;">Your health and comfort are our top priority. Personalized care plans tailored to your needs.</p>
            </div>
            
            <div style="text-align: center; padding: 3rem 2rem; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 20px;">
                <div style="width: 80px; height: 80px; background: #ff6b6b; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 2rem; color: white;">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 1rem;">Expert Team</h3>
                <p style="color: #666; line-height: 1.6;">Board-certified physicians with decades of experience and continuous medical education.</p>
            </div>
            
            <div style="text-align: center; padding: 3rem 2rem; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 20px;">
                <div style="width: 80px; height: 80px; background: #4ecdc4; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; font-size: 2rem; color: white;">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 1rem;">State-of-Art</h3>
                <p style="color: #666; line-height: 1.6;">Latest diagnostic equipment and treatment technologies for accurate diagnosis and care.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Journey -->
<section style="padding: 5rem 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 4rem;">Our Journey</h2>
        
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: 1fr 3fr; gap: 3rem; margin-bottom: 3rem; align-items: center;">
                <div style="text-align: center;">
                    <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">1999</div>
                </div>
                <div>
                    <h3 style="margin-bottom: 0.5rem; font-size: 1.5rem;">Founded</h3>
                    <p style="opacity: 0.9; line-height: 1.6;">MediCare Clinic opens its doors as a small family practice with 3 doctors and a mission to serve the community.</p>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 3fr 1fr; gap: 3rem; margin-bottom: 3rem; align-items: center;">
                <div>
                    <h3 style="margin-bottom: 0.5rem; font-size: 1.5rem;">2010</h3>
                    <p style="opacity: 0.9; line-height: 1.6;">Expanded to full-service clinic with 15+ specialists and state-of-the-art diagnostic equipment.</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">2010</div>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 3fr; gap: 3rem; align-items: center;">
                <div style="text-align: center;">
                    <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 1.5rem;">2024</div>
                </div>
                <div>
                    <h3 style="margin-bottom: 0.5rem; font-size: 1.5rem;">Today</h3>
                    <p style="opacity: 0.9; line-height: 1.6;">Serving 50,000+ patients annually with 25+ specialist doctors and 24/7 emergency services.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="padding: 5rem 0; background: #f8f9fa;">
    <div class="container" style="text-align: center; max-width: 800px; margin: 0 auto;">
        <h2 style="font-size: 2.5rem; color: #333; margin-bottom: 2rem;">Ready to Experience<br>World-Class Care?</h2>
        <p style="font-size: 1.2rem; color: #666; margin-bottom: 3rem;">Join thousands of satisfied patients who trust MediCare Clinic for their healthcare needs.</p>
        <div style="display: flex; gap: 1.5rem; justify-content: center; flex-wrap: wrap;">
            <a href="appointments.php" class="btn-primary" style="padding: 1.2rem 3rem; font-size: 1.2rem;">📅 Book Appointment</a>
            <a href="doctors.php" class="btn-secondary" style="padding: 1.2rem 3rem; font-size: 1.2rem;">👨‍⚕️ Meet Our Doctors</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>