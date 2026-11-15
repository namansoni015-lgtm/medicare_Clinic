<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management SaaS - Premium Showcase</title>
    <!-- Google Font & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #0f172a;
            color: #f8fafc;
            overflow-x: hidden;
        }

        /* ===== NAVIGATION ===== */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        nav h2 {
            font-weight: 700;
            color: #38bdf8;
            font-size: 1.6rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        nav .nav-link-btn {
            background: rgba(56, 189, 248, 0.1);
            color: #38bdf8;
            padding: 0.6rem 1.5rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            border: 1px solid rgba(56, 189, 248, 0.2);
            transition: all 0.3s;
        }

        nav .nav-link-btn:hover {
            background: #38bdf8;
            color: #0f172a;
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.4);
        }

        /* ===== HERO SECTION ===== */
        .hero {
            text-align: center;
            padding: 8rem 2rem 5rem;
            position: relative;
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.15) 0%, transparent 60%);
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            background: linear-gradient(to right, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.25rem;
            color: #cbd5e1;
            max-width: 800px;
            margin: 0 auto 2.5rem;
            line-height: 1.6;
        }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 1.2rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.9rem 2.2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            color: #0f172a;
            color: #fff;
            box-shadow: 0 8px 25px rgba(56, 189, 248, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(56, 189, 248, 0.4);
        }

        .btn-outline {
            border: 2px solid #38bdf8;
            color: #38bdf8;
        }

        .btn-outline:hover {
            background: rgba(56, 189, 248, 0.08);
            transform: translateY(-3px);
        }

        /* ===== CONTAINER ===== */
        .section-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 6rem 2rem;
        }

        .section-title {
            text-align: center;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 3.5rem;
            position: relative;
        }

        .section-title::after {
            content: "";
            display: block;
            width: 60px;
            height: 4px;
            background: #38bdf8;
            margin: 0.8rem auto 0;
            border-radius: 2px;
        }

        /* ===== FEATURES GRID ===== */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: #1e293b;
            padding: 2.5rem;
            border-radius: 20px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.03);
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, #38bdf8, #818cf8);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            background: #243147;
            border-color: rgba(56, 189, 248, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon {
            font-size: 2.2rem;
            color: #38bdf8;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.35rem;
            margin-bottom: 0.8rem;
            color: #f1f5f9;
        }

        .feature-card p {
            color: #94a3b8;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        /* ===== PRICING PLANS ===== */
        .pricing-grid {
            display: flex;
            justify-content: center;
            gap: 2.5rem;
            flex-wrap: wrap;
            align-items: stretch;
        }

        .price-card {
            background: #1e293b;
            padding: 3rem 2.5rem;
            border-radius: 20px;
            width: 340px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s;
            position: relative;
        }

        .price-card.featured {
            border-color: rgba(56, 189, 248, 0.4);
            background: #222f46;
            box-shadow: 0 15px 35px rgba(56, 189, 248, 0.1);
        }

        .price-card.featured::after {
            content: "POPULAR";
            position: absolute;
            top: 15px;
            right: 15px;
            background: #38bdf8;
            color: #0f172a;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.2rem 0.8rem;
            border-radius: 20px;
        }

        .price-card:hover {
            transform: scale(1.03);
            border-color: rgba(56, 189, 248, 0.3);
        }

        .price-card h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #f1f5f9;
        }

        .price-card .cost {
            font-size: 2.8rem;
            font-weight: 700;
            color: #38bdf8;
            margin: 1.5rem 0;
        }

        .price-card .cost span {
            font-size: 1rem;
            color: #94a3b8;
            font-weight: 400;
        }

        .price-card ul {
            list-style: none;
            text-align: left;
            margin-bottom: 2.5rem;
        }

        .price-card ul li {
            padding: 0.6rem 0;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
        }

        .price-card ul li i {
            color: #38bdf8;
        }

        .price-card .btn-pricing {
            width: 100%;
            text-align: center;
            justify-content: center;
            padding: 0.8rem;
            border-radius: 25px;
            font-weight: 600;
        }

        /* ===== CALL TO ACTION ===== */
        .cta-section {
            background: linear-gradient(135deg, #0284c7 0%, #4f46e5 100%);
            padding: 5rem 2rem;
            text-align: center;
            position: relative;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .cta-section p {
            font-size: 1.15rem;
            margin-bottom: 2.5rem;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-section .btn-cta {
            background: white;
            color: #4f46e5;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .cta-section .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
            background: #f8fafc;
        }

        /* ===== FOOTER ===== */
        footer {
            background: #0b1329;
            padding: 3rem 2rem;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        footer p {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
        }

        footer .credits {
            color: #475569;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 1rem;
            border-top: 1px dashed rgba(255, 255, 255, 0.05);
            padding-top: 1rem;
        }

        footer .credits span {
            background: rgba(255, 255, 255, 0.02);
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.03);
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .hero p { font-size: 1.1rem; }
            .section-title { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

    <!-- NAV -->
    <nav>
        <h2><i class="fas fa-heartbeat"></i> Clinic SaaS</h2>
        <a class="nav-link-btn" href="https://api.whatsapp.com/send?phone=918103099408" target="_blank">
            <i class="fab fa-whatsapp"></i> Chat Now
        </a>
    </nav>

    <!-- HERO -->
    <div class="hero">
        <h1>All-in-One Clinic Management System</h1>
        <p>Streamline your healthcare operations with professional administrator, specialist doctor, and patient booking portals designed to maximize clinic efficiency.</p>
        <div class="btn-group">
            <a class="btn btn-primary" href="https://api.whatsapp.com/send?phone=918103099408" target="_blank">
                <i class="fas fa-bolt"></i> Get Started
            </a>
            <a class="btn btn-outline" href="index.php">
                <i class="fas fa-desktop"></i> View Main Site
            </a>
        </div>
    </div>

    <!-- FEATURES -->
    <div class="section-container">
        <h2 class="section-title">Core System Features</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                <h3>Appointment Scheduling</h3>
                <p>Allow patients to check doctor timings and book slots directly. Prevent double-booking with instant confirmation guards.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-user-md"></i></div>
                <h3>Doctor Dashboard</h3>
                <p>Personalized panel for medical specialists to review incoming schedules, confirm appointments, or reject and trigger patient updates.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-sliders-h"></i></div>
                <h3>Admin Control Panel</h3>
                <p>Centralized hub to manage site settings, update service items, edit specialists directories, and oversee clinic booking metrics.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-file-medical-alt"></i></div>
                <h3>Patient Reviews & Rating</h3>
                <p>Provide patients an interactive section to share treatment reviews and rate medical experts directly on their profiles.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Secure & Sanitized DB</h3>
                <p>Built with MySQL and secure PHP PDO query architectures, safeguarding client records and preventing database vulnerabilities.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                <h3>Fully Mobile Responsive</h3>
                <p>Fluid user layouts styled with CSS Flexbox & Grid, ensuring smooth responsiveness across tablets, iOS, and Android platforms.</p>
            </div>
        </div>
    </div>

    <!-- PRICING -->
    <div class="section-container" style="padding-top: 0;">
        <h2 class="section-title">Pricing Plans</h2>
        <div class="pricing-grid">
            
            <div class="price-card">
                <div>
                    <h3>Basic Setup</h3>
                    <p style="color:#64748b; font-size:0.9rem;">Perfect for small local practices</p>
                    <div class="cost">$199<span>/one-time</span></div>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Booking Frontend</li>
                        <li><i class="fas fa-check-circle"></i> Up to 5 Doctor Profiles</li>
                        <li><i class="fas fa-check-circle"></i> Basic Admin Panel</li>
                        <li><i class="fas fa-check-circle"></i> Mobile-Responsive Layout</li>
                        <li style="opacity: 0.5;"><i class="fas fa-times-circle" style="color:#ef4444;"></i> Custom SaaS Domain</li>
                    </ul>
                </div>
                <a class="btn btn-outline btn-pricing" href="https://api.whatsapp.com/send?phone=918103099408" target="_blank">Deploy Basic</a>
            </div>

            <div class="price-card featured">
                <div>
                    <h3>Professional Suite</h3>
                    <p style="color:#94a3b8; font-size:0.9rem;">Best for multi-specialty clinics</p>
                    <div class="cost">$499<span>/one-time</span></div>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Full Booking System</li>
                        <li><i class="fas fa-check-circle"></i> Unlimited Doctor Accounts</li>
                        <li><i class="fas fa-check-circle"></i> Doctor Panels & Dashboards</li>
                        <li><i class="fas fa-check-circle"></i> Full Service CRUD System</li>
                        <li><i class="fas fa-check-circle"></i> Standard SMS/Email Alerts</li>
                    </ul>
                </div>
                <a class="btn btn-primary btn-pricing" href="https://api.whatsapp.com/send?phone=918103099408" target="_blank">Deploy Pro</a>
            </div>

            <div class="price-card">
                <div>
                    <h3>Enterprise Cloud</h3>
                    <p style="color:#64748b; font-size:0.9rem;">Custom medical networks</p>
                    <div class="cost">Custom<span>/contact</span></div>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Dedicated Server Setup</li>
                        <li><i class="fas fa-check-circle"></i> Custom EHR/EMR Integration</li>
                        <li><i class="fas fa-check-circle"></i> 24/7 Priority SLA Support</li>
                        <li><i class="fas fa-check-circle"></i> Daily Automated DB Backups</li>
                        <li><i class="fas fa-check-circle"></i> Multi-Clinic Support</li>
                    </ul>
                </div>
                <a class="btn btn-outline btn-pricing" href="https://api.whatsapp.com/send?phone=918103099408" target="_blank">Contact Sales</a>
            </div>

        </div>
    </div>

    <!-- CTA -->
    <div class="cta-section">
        <h2>Launch Your Clinic Website Today</h2>
        <p>Get your fully working patient booking system online within 24 hours. Contact our deployment specialists now.</p>
        <a class="btn btn-cta" href="https://api.whatsapp.com/send?phone=918103099408" target="_blank">
            <i class="fab fa-whatsapp"></i> Deploy in 24 Hours
        </a>
    </div>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 Clinic SaaS. All rights reserved.</p>
        <div class="credits">
            <span>Made with <i class="fas fa-heart" style="color:#ef4444;"></i> by</span>
            <span>NAMAN SONI</span>
            <span>UDIT SONI</span>
        </div>
    </footer>

</body>
</html>
