<?php 
include 'config/database.php'; 
include 'includes/header.php'; 
$pageTitle = 'Contact Us';

// Fetch contact info from table
$info = $pdo->query("SELECT * FROM site_info LIMIT 1")->fetch(PDO::FETCH_ASSOC);


if ($_POST) {
    // Save contact to database (optional)
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message']]);
    $success = true;
}
?>

<section style="margin-top: 80px; padding: 5rem 0;">
    <div class="container">
        <h2 class="section-title" style="text-align: center;">Get In Touch</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; margin-top: 4rem;">
            
            <!-- Contact Info -->
            <div>
                <h3 style="color: #333; margin-bottom: 2rem; font-size: 2rem;">Contact Information</h3>
                
                <div style="margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                        <i class="fas fa-map-marker-alt" style="font-size: 1.5rem; color: #ff6b6b; margin-right: 1rem; width: 30px;"></i>
                        <div>
                            <h4 style="margin-bottom: 0.5rem; color: #333;">Address</h4>
                            <p><?= htmlspecialchars($info['address'] ?? 'Address not set') ?></p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                        <i class="fas fa-phone" style="font-size: 1.5rem; color: #ff6b6b; margin-right: 1rem; width: 30px;"></i>
                        <div>
                            <h4 style="margin-bottom: 0.5rem; color: #333;">Phone</h4>
                            <p><?= htmlspecialchars($info['phone'] ?? 'Phone not set') ?></p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center;">
                        <i class="fas fa-envelope" style="font-size: 1.5rem; color: #ff6b6b; margin-right: 1rem; width: 30px;"></i>
                        <div>
                            <h4 style="margin-bottom: 0.5rem; color: #333;">Email</h4>
                            <p><?= htmlspecialchars($info['email'] ?? 'Email not set') ?></p>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 2rem;">
                    <h4 style="color: #333; margin-bottom: 1rem;">🕒 Clinic Hours</h4>
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px;">
                        <p><?= nl2br(htmlspecialchars($info['clinic_hours'] ?? 'Hours not set')) ?></p>
                        <p style="color: #ff6b6b; font-weight: 600; margin-top: 1rem;">24/7 Emergency Services</p>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div>
                <h3 style="color: #333; margin-bottom: 2rem; font-size: 2rem;">Send Message</h3>
                
                <?php if(isset($success)): ?>
                    <div style="background:#d4edda; color:#155724; padding:2rem; border-radius:15px; margin-bottom:2rem; text-align:center;">
                        ✅ Thank you! Your message has been sent.
                    </div>
                <?php endif; ?>
                
                <form method="POST" style="background:white; padding:3rem; border-radius:20px; box-shadow:0 15px 35px rgba(0,0,0,0.1);">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                        <div>
                            <label>Full Name</label>
                            <input type="text" name="name" required style="width:100%; padding:1.2rem; border:2px solid #e9ecef; border-radius:12px;">
                        </div>
                        <div>
                            <label>Email</label>
                            <input type="email" name="email" required style="width:100%; padding:1.2rem; border:2px solid #e9ecef; border-radius:12px;">
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 2rem;">
                        <label>Subject</label>
                        <input type="text" name="subject" required style="width:100%; padding:1.2rem; border:2px solid #e9ecef; border-radius:12px;">
                    </div>
                    
                    <div style="margin-bottom: 2rem;">
                        <label>Message</label>
                        <textarea name="message" required rows="6" style="width:100%; padding:1.2rem; border:2px solid #e9ecef; border-radius:12px;"></textarea>
                    </div>
                    
                    <button type="submit" style="width:100%; background:#667eea; color:white; padding:1.3rem; border:none; border-radius:30px;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>