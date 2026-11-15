<footer style="background: #333; color: white; padding: 3rem 0 1rem; margin-top: 5rem;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
            <div>
                <h3 style="color: #ff6b6b; margin-bottom: 1rem;">MediCare Clinic</h3>
                <p>123 Health St, Medical District<br>City, State 12345</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <a href="../index.php" style="color: #ccc; display: block; margin-bottom: 0.5rem;">Home</a>
                <a href="../doctors.php" style="color: #ccc; display: block; margin-bottom: 0.5rem;">Doctors</a>
                <a href="../appointments.php" style="color: #ccc; display: block; margin-bottom: 0.5rem;">Book</a>
            </div>
        </div>
        <div style="border-top: 1px solid #555; padding-top: 2rem; text-align: center; color: #aaa;">
            © 2026 MediCare Clinic. All rights reserved. <br>
			 MADE BY.....   <font face="Algerian"><h2>NAMAN SONI</h2></font>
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