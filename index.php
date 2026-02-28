<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EV Charger Share - Share & Earn</title>
 <link rel="stylesheet" href="style.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
 <style>
    @keyframes slideIn { from { opacity: 0; transform: translateX(-30px); } to { opacity: 1; transform: translateX(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
    @keyframes counter { from { opacity: 0; } to { opacity: 1; } }

    .hero-container { animation: slideIn 0.8s ease-out; }
    .hero p { font-size: 1.3rem !important; margin-bottom: 1.5rem; animation: fadeInUp 1s ease-out 0.2s both; }
    .hero-buttons { animation: fadeInUp 1s ease-out 0.4s both; }

    .cta-primary { 
        background: var(--primary-green) !important; 
        color: white !important; 
        padding: 1.2rem 2.5rem !important; 
        font-size: 1.2rem !important;
        border-radius: 8px !important;
        font-weight: bold !important;
        display: inline-block !important;
        animation: pulse 2s infinite;
        transition: all 0.3s ease !important;
    }
    .cta-primary:hover { background: var(--dark-green) !important; transform: scale(1.05); }

    .hero-img { animation: fadeInUp 1.2s ease-out 0.6s both; }

    .stats-container { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); 
        gap: 2rem; 
        margin: 3rem 5%; 
        padding: 2rem 0;
    }
    .stat-card { 
        background: linear-gradient(135deg, #10b981 0%, #059669 100%); 
        color: white; 
        padding: 2rem; 
        border-radius: 12px; 
        text-align: center;
        animation: fadeInUp 0.8s ease-out both;
    }
    .stat-card:nth-child(1) { animation-delay: 0.2s; }
    .stat-card:nth-child(2) { animation-delay: 0.4s; }
    .stat-card:nth-child(3) { animation-delay: 0.6s; }
    .stat-number { font-size: 2.5rem; font-weight: bold; margin-bottom: 0.5rem; }
    .stat-label { font-size: 1rem; opacity: 0.9; }

    section { padding-top: 2rem !important; padding-bottom: 2rem !important; }
    .section-title { padding: 2rem 0 1.5rem !important; }
    .card-grid { margin-top: 1.5rem; }
    .steps { margin-top: 1.5rem; }
 </style>
</head>

<body>

<header>
        <div class="navbar">
        <div class="logo">⚡ EV Charger Share</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="view-chargers.php">Chargers</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
             <li><a href="add-charger.php">Add Charger</a></li>
            <li id="auth-item">
                <?php if (isset($_SESSION['user_email'])): ?>
                    <span class="nav-user">👤 <?php echo htmlspecialchars(explode('@', $_SESSION['user_email'])[0]); ?></span>
                    <a class="btn-primary" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn-primary" href="login.php">Login</a>
                <?php endif; ?>
            </li>
        </ul>
    </div>
</header>

<section class="hero">
    <div class="hero-container" id="first">
        <div>
            <h1>Share Your EV Charger,<br>Power the Future</h1>
            <p>Connect EV owners with private charging stations. Earn money by sharing your charger or find convenient charging spots near you.</p>
            <div class="hero-buttons">
                <a class="cta-primary" href="view-chargers.php"><i class="fas fa-location-dot"></i> Find Nearby Charger</a>
            </div>
        </div>
        <div class="hero-img">
            <img id="evimg" src="https://media.istockphoto.com/id/1211508774/vector/electric-car-in-a-city-electric-car-is-charging-front-view-vector-flat-style-illustration.jpg?s=612x612&w=0&k=20&c=Po_ce41bXyJU6s7AtabklsVdz4xDcBxUksNq0qVBlvs=" alt="EV Charging">
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-number" data-target="500">0</div>
            <div class="stat-label">🔌 Total Chargers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="1000">0</div>
            <div class="stat-label">👤 Active Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="5000">0</div>
            <div class="stat-label">⚡ Total Bookings</div>
        </div>
    </div>
</section>

<section>
    <h2 class="section-title">Why Choose EV Charger Share?</h2>
    <div class="card-grid">
        <div class="card">
            <h3>📍 Find Nearby Chargers</h3>
            <p>Discover available EV chargers near your location with detailed information and real-time availability.</p>
        </div>
        <div class="card">
            <h3>💰 Earn Money</h3>
            <p>Share your private charger and earn passive income with every booking.</p>
        </div>
        <div class="card">
            <h3>🔒 Secure Payments</h3>
            <p>Safe and transparent payment system for users and owners with verified reviews.</p>
        </div>
        <div class="card">
            <h3>🌱 Eco Friendly</h3>
            <p>Promotes green energy and sustainable transportation for a better tomorrow.</p>
        </div>
    </div>
</section>

<section>
    <h2 class="section-title">How It Works</h2>
    <div class="steps">
        <div class="step">🔍 Search Chargers</div>
        <div class="step">📅 Book Slot</div>
        <div class="step">⚡ Charge EV</div>
        <div class="step">💳 Pay Securely</div>
    </div>
</section>


<section>
    <h2 class="section-title">What Users Say</h2>
    <div class="card-grid">
        <div class="card">
            <p>⭐⭐⭐⭐⭐<br>"Very easy to find nearby chargers!"</p>
        </div>
        <div class="card">
            <p>⭐⭐⭐⭐⭐<br>"Earned money by sharing my charger."</p>
        </div>
        <div class="card">
            <p>⭐⭐⭐⭐⭐<br>"Great concept for sustainable future."</p>
        </div>
    </div>
</section>

<section class="cta">
    <h2>Ready to Power the Future?</h2>
    <p>Join thousands of users sharing EV chargers today</p>
    <a class="btn-primary" href="register.php">Get Started Now</a>
    <a class="btn-primary" href="add-charger.php">List Your Charger</a>
</section>

<footer>
    <div class="footer-container">
        <div>
            <h3>⚡ EV Charger Share</h3>
            <p>Revolutionizing EV charging infrastructure through community sharing.</p>
        </div>
        <div>
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="view-chargers.php">View Chargers</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </div>
        <div>
            <h3>Support</h3>
            <a href="#">Help Center</a>
            <a href="#">FAQ</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Privacy Policy</a>
        </div>
        <div>
            <h3>Contact Info</h3>
            <p>📧 support@evchargershare.com</p>
            <p>📍 Mumbai, India</p>
            <p>🕐 Available 24/7</p>
        </div>
    </div>
    <div class="footer-bottom">© 2026 EV Charger Share. All rights reserved. | Final Year Engineering Project</div>
</footer>

<script>
// Animated Counter Function
function animateCounters() {
    const counters = document.querySelectorAll('.stat-number');
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        let current = 0;
        const increment = target / 100;
        
        const updateCounter = () => {
            if (current < target) {
                current += increment;
                counter.textContent = Math.floor(current).toLocaleString();
                setTimeout(updateCounter, 20);
            } else {
                counter.textContent = target.toLocaleString();
            }
        };
        updateCounter();
    });
}

// Trigger animation when page loads
window.addEventListener('load', animateCounters);
</script>
</body>
</html>