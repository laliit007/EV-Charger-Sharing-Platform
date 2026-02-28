<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

/* Database connection */
$conn = new mysqli("localhost", "root", "", "ev_charger_share");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, email, password FROM register WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_email'] = $row['email'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid email or password";
        }
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EV Charger Share</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%); min-height: 100vh;">

<header>
    <div class="navbar">
        <div class="logo">⚡ EV Charger Share</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="view-chargers.php">Chargers</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>
</header>

<div class="form-container">
    <h2>👋 Welcome Back</h2>
    <p class="form-subtitle">Sign in to your account here to access chargers</p>

    <?php if ($error): ?>
        <div class="error-message">
            ⚠️ <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>📧 Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label>🔐 Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" class="btn-submit">Login Now</button>
    </form>

    <div class="form-footer">
        Don't have an account? <a href="register.php">Sign up here</a>
    </div>
</div>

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
        </div>
        <div>
            <h3>Support</h3>
            <a href="#">Help Center</a>
            <a href="#">FAQ</a>
            <a href="#">Contact Us</a>
        </div>
        <div>
            <h3>Contact Info</h3>
            <p>📧 support@evchargershare.com</p>
            <p>📍 Mumbai, India</p>
        </div>
    </div>
    <div class="footer-bottom">© 2026 EV Charger Share. All rights reserved.</div>
</footer>

</body>
</html>
