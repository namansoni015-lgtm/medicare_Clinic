<?php
include 'config/database.php';
$pageTitle = 'Security Policy - MediCare Clinic';
include 'includes/header.php';
?>

<section style="padding: 5rem 0; background: #f5f9ff; margin-top: 50px;">
    <div class="container" style="background: white; padding: 3rem; border-radius: 20px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05); border: 1px solid rgba(0, 123, 255, 0.05);">
        <h1 style="color: #333; margin-bottom: 2rem; border-bottom: 2px solid #f0f0f0; padding-bottom: 0.5rem;"><i class="fas fa-shield-alt"></i> Security Policy</h1>
        <p style="color: #666; font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem;">At MediCare Clinic, we take the security of your data seriously. This policy describes our security practices and measures to protect patients' information.</p>
        
        <h3 style="color: #007bff; margin-top: 2rem; margin-bottom: 1rem;"><i class="fas fa-lock"></i> 1. Data Encryption</h3>
        <p style="color: #555; line-height: 1.7; margin-bottom: 1.5rem;">All sensitive transactions and medical records transmitted through our website are protected using modern SSL/TLS encryption standards, ensuring confidential transfer of patient health information.</p>
        
        <h3 style="color: #007bff; margin-top: 2rem; margin-bottom: 1rem;"><i class="fas fa-key"></i> 2. Secure Login</h3>
        <p style="color: #555; line-height: 1.7; margin-bottom: 1.5rem;">Access to administrative control and physician dashboards is protected by strict credentials, session tokens, and cryptographic password hashing.</p>
        
        <h3 style="color: #007bff; margin-top: 2rem; margin-bottom: 1rem;"><i class="fas fa-user-shield"></i> 3. Unauthorized Access</h3>
        <p style="color: #555; line-height: 1.7; margin-bottom: 1.5rem;">We perform routine audits of our system endpoints and employ software controls (such as SQL injection preventions and secure PDO queries) to counter hacking attempts.</p>
        
        <h3 style="color: #007bff; margin-top: 2rem; margin-bottom: 1rem;"><i class="fas fa-sync"></i> 4. Regular Updates</h3>
        <p style="color: #555; line-height: 1.7; margin-bottom: 1.5rem;">Our servers and databases are kept up-to-date with security patches and access permissions are configured using strict principle-of-least-privilege guidelines.</p>
        
        <h3 style="color: #007bff; margin-top: 2rem; margin-bottom: 1rem;"><i class="fas fa-bug"></i> 5. Reporting Issues</h3>
        <p style="color: #555; line-height: 1.7;">If you discover any security vulnerability on our website, please report it immediately through our contact page so we can address it promptly.</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>