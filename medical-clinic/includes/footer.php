<footer style="background: #0b1329; color: #f8fafc; padding: 4rem 0 2rem; margin-top: 5rem; border-top: 1px solid rgba(255,255,255,0.05);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; margin-bottom: 3rem;">
            <div>
                <h3 style="color: #007bff; margin-bottom: 1.2rem; font-size: 1.5rem; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-heartbeat"></i> MediCare Clinic
                </h3>
                <p style="color: #94a3b8; line-height: 1.6; font-size: 0.95rem;">Providing world-class, compassionate healthcare services with cutting-edge medical technology for over 20 years.</p>
                <p style="color: #94a3b8; font-size: 0.95rem; margin-top: 1rem;"><i class="fas fa-map-marker-alt" style="color: #007bff;"></i> 123 Health St, Medical District<br>City, State 12345</p>
            </div>
            <div>
                <h4 style="color: #f1f5f9; margin-bottom: 1.2rem; font-size: 1.1rem; font-weight: 600;">Quick Links</h4>
                <div style="display: flex; flex-direction: column; gap: 0.8rem;">
                    <a href="index.php" style="color: #94a3b8; text-decoration: none; font-size: 0.95rem; transition: color 0.3s;"><i class="fas fa-chevron-right" style="font-size: 0.75rem; margin-right: 5px;"></i> Home</a>
                    <a href="doctors.php" style="color: #94a3b8; text-decoration: none; font-size: 0.95rem; transition: color 0.3s;"><i class="fas fa-chevron-right" style="font-size: 0.75rem; margin-right: 5px;"></i> Doctors</a>
                    <a href="appointments.php" style="color: #94a3b8; text-decoration: none; font-size: 0.95rem; transition: color 0.3s;"><i class="fas fa-chevron-right" style="font-size: 0.75rem; margin-right: 5px;"></i> Book Appointment</a>
                    <a href="services.php" style="color: #94a3b8; text-decoration: none; font-size: 0.95rem; transition: color 0.3s;"><i class="fas fa-chevron-right" style="font-size: 0.75rem; margin-right: 5px;"></i> Services</a>
                </div>
            </div>
            <div>
                <h4 style="color: #f1f5f9; margin-bottom: 1.2rem; font-size: 1.1rem; font-weight: 600;">Legal & Security</h4>
                <div style="display: flex; flex-direction: column; gap: 0.8rem;">
                    <a href="terms.php" style="color: #94a3b8; text-decoration: none; font-size: 0.95rem; transition: color 0.3s;"><i class="fas fa-shield-alt" style="font-size: 0.75rem; margin-right: 5px;"></i> Terms & Conditions</a>
                    <a href="privacy.php" style="color: #94a3b8; text-decoration: none; font-size: 0.95rem; transition: color 0.3s;"><i class="fas fa-user-shield" style="font-size: 0.75rem; margin-right: 5px;"></i> Privacy Policy</a>
                    <a href="security.php" style="color: #94a3b8; text-decoration: none; font-size: 0.95rem; transition: color 0.3s;"><i class="fas fa-lock" style="font-size: 0.75rem; margin-right: 5px;"></i> Security Policy</a>
                </div>
            </div>
        </div>
        <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; color: #64748b; font-size: 0.9rem;">
            <div>&copy; 2026 MediCare Clinic. All rights reserved.</div>
            <div style="display: flex; gap: 10px; font-weight: 500;">
                <span>Made by</span>
                <span style="color: #94a3b8;">NAMAN SONI</span>
            </div>
        </div>
    </div>
</footer>
<script>
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>
</body>
</html>