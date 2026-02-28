<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - EV Charger Share</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
    <div class="navbar">
        <div class="logo">⚡ EV Charger Share</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="view-chargers.php">View Chargers</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
             <li><a href="add-charger.php">Add Charger</a></li>
            <li><a class="btn-primary" href="login.php">Login</a></li>
        </ul>
    </div>
</header>

    <style>
        @keyframes slideInLeft { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes scaleIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
        
        .mission-section { max-width: 100%; }
        .mission-content { display: flex; flex-direction: column; gap: 3rem; align-items: center; margin-top: 2rem; text-align: center; margin-left: auto; margin-right: auto; width: 100%; }
        .mission-points { list-style: none; display: flex; flex-direction: column; gap: 1.5rem; align-items: center; max-width: 700px; margin: 0 auto; }
        .mission-points li { font-size: 1.1rem; display: flex; align-items: center; gap: 1rem; border: 2px solid var(--primary-green); padding: 1.5rem 2rem; border-radius: 8px; background: linear-gradient(135deg, rgba(16, 185, 129, 0.05) 0%, rgba(5, 150, 105, 0.05) 100%); animation: slideInLeft 0.6s ease-out forwards; transition: all 0.3s ease; }
        .mission-points li:nth-child(1) { animation-delay: 0.1s; }
        .mission-points li:nth-child(2) { animation-delay: 0.2s; }
        .mission-points li:nth-child(3) { animation-delay: 0.3s; }
        .mission-points li:nth-child(4) { animation-delay: 0.4s; }
        .mission-points li:hover { transform: translateY(-5px); border-color: var(--dark-green); background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%); box-shadow: 0 5px 15px rgba(16, 185, 129, 0.2); }
        .mission-points i { color: var(--primary-green); font-size: 1.5rem; flex-shrink: 0; }
        
        .why-section { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 3rem 5%; margin: 3rem 0; }
        .why-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem; max-width: 1200px; margin-left: auto; margin-right: auto; }
        .why-card { background: rgba(255, 255, 255, 0.1); padding: 2rem; border-radius: 10px; border-left: 4px solid white; }
        .why-card h4 { margin-bottom: 0.5rem; font-size: 1.2rem; }
        
        .timeline { max-width: 1200px; margin: 3rem auto; padding: 2rem 5%; }
        .timeline-item { display: flex; margin-bottom: 2rem; gap: 2rem; }
        .timeline-marker { flex-shrink: 0; text-align: center; }
        .timeline-circle { width: 60px; height: 60px; background: var(--primary-green); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; margin: 0 auto; }
        .timeline-content { flex: 1; background: var(--light-bg); padding: 1.5rem; border-radius: 8px; border-left: 3px solid var(--primary-green); }
        .timeline-content h4 { color: var(--primary-green); margin-bottom: 0.5rem; }
        
        .cta-section { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 4rem 5%; text-align: center; margin-top: 3rem; }
        .cta-buttons { display: flex; gap: 2rem; justify-content: center; margin-top: 2rem; flex-wrap: wrap; }
        .cta-btn { padding: 1rem 2rem; border-radius: 8px; font-size: 1.1rem; font-weight: bold; border: 2px solid white; text-decoration: none; display: inline-block; transition: 0.3s; }
        .cta-btn-primary { background: white; color: var(--dark-green); }
        .cta-btn-primary:hover { transform: scale(1.05); }
        .cta-btn-secondary { background: transparent; color: white; }
        .cta-btn-secondary:hover { background: rgba(255, 255, 255, 0.2); }
    </style>

    <section class="container mission-section">
        <h1 class="section-title">Our Mission</h1>
        <p style="font-size: 1.1rem; color: var(--text-muted); margin-bottom: 2rem; max-width: 800px; margin-left: auto; margin-right: auto;">We are dedicated to accelerating the transition to sustainable energy by creating a community-driven network of EV charging stations. Our platform makes charging accessible and profitable for everyone.</p>
        <div class="mission-content">
            <ul class="mission-points">
                <li><i class="fas fa-leaf"></i> <strong>Sustainable Future</strong> - Reducing carbon emissions through accessible EV charging</li>
                <li><i class="fas fa-users"></i> <strong>Community Driven</strong> - Empowering hosts and users to share resources</li>
                <li><i class="fas fa-lock"></i> <strong>Secure & Reliable</strong> - Safe transactions and dependable charging infrastructure</li>
                <li><i class="fas fa-chart-line"></i> <strong>Economic Growth</strong> - Creating income opportunities for EV charger owners</li>
            </ul>
        </div>
    </section>

    <section class="why-section">
        <div style="max-width: 1200px; margin-left: auto; margin-right: auto;">
            <h2 class="section-title" style="color: white; padding: 2rem 0;">Why EV Charger Sharing?</h2>
            <div class="why-grid">
                <div class="why-card">
                    <i class="fas fa-money-bill-wave" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <h4>Extra Income</h4>
                    <p>As a host, earn money by sharing your unused charging capacity with the community.</p>
                </div>
                <div class="why-card">
                    <i class="fas fa-route" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <h4>Convenience</h4>
                    <p>As a user, find nearby chargers instantly with real-time availability and secure bookings.</p>
                </div>
                <div class="why-card">
                    <i class="fas fa-globe" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <h4>Environmental Impact</h4>
                    <p>Maximize existing infrastructure utilization and reduce the need for expensive public installations.</p>
                </div>
                <div class="why-card">
                    <i class="fas fa-handshake" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <h4>Community Building</h4>
                    <p>Connect with like-minded individuals committed to sustainable transportation and energy.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container" style="background: var(--light-bg); margin-top: 3rem;">
        <h2 class="section-title">How It Works</h2>
        <div class="grid-3">
            <div class="card">
                <i class="fas fa-search"></i>
                <h3>Search</h3>
                <p>Find the nearest available private charger using our real-time map.</p>
            </div>
            <div class="card">
                <i class="fas fa-calendar-check"></i>
                <h3>Book</h3>
                <p>Reserve your slot and pay securely through our integrated payment system.</p>
            </div>
            <div class="card">
                <i class="fas fa-charging-station"></i>
                <h3>Charge</h3>
                <p>Arrive at the location, plug in, and power up your journey.</p>
            </div>
        </div>
    </section>

    <section class="timeline">
        <h2 class="section-title">Our Journey</h2>
        <div class="timeline-item">
            <div class="timeline-marker"><div class="timeline-circle">2023</div></div>
            <div class="timeline-content">
                <h4>Platform Launch</h4>
                <p>EV Charger Share goes live, connecting first hosts and users in major cities.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="timeline-marker"><div class="timeline-circle">2024</div></div>
            <div class="timeline-content">
                <h4>Rapid Growth</h4>
                <p>Expanded to 5,000+ active chargers with 20,000+ bookings per month.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="timeline-marker"><div class="timeline-circle">2025</div></div>
            <div class="timeline-content">
                <h4>Community Milestone</h4>
                <p>50,000+ users joined our platform, saving 500 tons of CO2 annually.</p>
            </div>
        </div>
        <div class="timeline-item">
            <div class="timeline-marker"><div class="timeline-circle">2026</div></div>
            <div class="timeline-content">
                <h4>Going Global</h4>
                <p>Launching international expansion with partnerships across continents.</p>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <h2>Ready to Join the EV Revolution?</h2>
        <p style="font-size: 1.1rem; margin-top: 1rem;">Whether you want to earn extra income or find convenient charging, we've got you covered.</p>
        <div class="cta-buttons">
            <a href="register.php" class="cta-btn cta-btn-primary"><i class="fas fa-user-plus"></i> Join as User</a>
            <a href="add-charger.php" class="cta-btn cta-btn-secondary"><i class="fas fa-plus"></i> Become a Host</a>
        </div>
    </section>

    <footer>
        <div class="footer-col">
            <div class="logo" style="color: white;"><i class="fas fa-bolt"></i> EV Charger Share</div>
            <p>Empowering the EV community through shared infrastructure.</p>
        </div>
        <div class="footer-col">
            <h4>Support</h4>
            <ul>
                <li><a href="#">FAQ</a></li>
                <li><a href="contact.html">Contact Us</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
    </footer>
</body>
</html>