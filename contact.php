<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // keep empty for XAMPP default
$database = "ev_charger_share";

$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$successMsg = "";
$errorMsg = "";

// Form submit logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (!empty($full_name) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO contact_messages (full_name, email, message)
                VALUES ('$full_name', '$email', '$message')";

        if (mysqli_query($conn, $sql)) {
            $successMsg = "✅ Message sent successfully!";
        } else {
            $errorMsg = "❌ Something went wrong. Try again.";
        }
    } else {
        $errorMsg = "❌ All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - EV Charger Share</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        input,textarea{transition:all 0.3s ease;}
        input:focus,textarea:focus{outline:0;}
        .form-group div:has(input:focus),.form-group div:has(textarea:focus){border-color:var(--secondary-green)!important;box-shadow:0 0 0 3px rgba(27,196,125,0.1);}
        .btn-submit:hover{background:var(--secondary-green)!important;transform:translateY(-2px);box-shadow:0 6px 16px rgba(15,169,88,0.3);}
        .btn-submit:active{transform:translateY(0);}
        @media (max-width:768px){.container{grid-template-columns:1fr!important;}}
    </style>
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

<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 0;">
    <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; max-width: 1100px;">

        <!-- Left Section: Contact Details -->
        <div style="background:linear-gradient(135deg,var(--primary-green) 0%,var(--dark-green) 100%);color:#fff;padding:2.5rem;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
            <h1 style="color: white; margin-bottom: 1rem;">Get in Touch</h1>
            <p style="margin: 1.5rem 0; font-size: 1.05rem; opacity: 0.95;">
                Have questions about hosting or finding a charger? Our team is here to help 24/7.
            </p>

            <div style="margin-top: 2.5rem; space-y: 1.5rem;">
                <!-- Email -->
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <p style="font-size: 0.9rem; opacity: 0.9;">Email</p>
                        <p style="font-weight: bold; font-size: 1rem;">support@evchargershare.com</p>
                    </div>
                </div>

                <!-- Phone -->
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <p style="font-size: 0.9rem; opacity: 0.9;">Phone</p>
                        <p style="font-weight: bold; font-size: 1rem;">+91 1234567890</p>
                    </div>
                </div>

                <!-- Location -->
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <p style="font-size: 0.9rem; opacity: 0.9;">Location</p>
                        <p style="font-weight: bold; font-size: 1rem;">Mumbai, Maharashtra, India</p>
                    </div>
                </div>
            </div>

            <!-- Google Map Embed -->
            <div style="margin-top: 2rem; border-radius: 8px; overflow: hidden; height: 250px;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.823697443723!2d72.88261!3d19.07597!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c9faee97e6cd%3A0xfc9ba9e26f0e3e95!2sMumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1673966862556" width="100%" height="100%" style="border: none;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade;"></iframe>
            </div>
        </div>

        <!-- Right Section: Contact Form -->
        <div class="form-container" style="background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            
            <!-- SUCCESS / ERROR MESSAGE -->
            <?php if ($successMsg): ?>
                <div style="background: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.8rem;">
                    <i class="fas fa-check-circle" style="font-size: 1.3rem;"></i>
                    <p style="margin: 0; font-weight: bold;"><?php echo $successMsg; ?></p>
                </div>
            <?php endif; ?>

            <?php if ($errorMsg): ?>
                <div style="background: #fee2e2; border-left: 4px solid #ef4444; color: #7f1d1d; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.8rem;">
                    <i class="fas fa-exclamation-circle" style="font-size: 1.3rem;"></i>
                    <p style="margin: 0; font-weight: bold;"><?php echo $errorMsg; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <!-- Full Name Input with Icon -->
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="font-weight: 600; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; color: #1f2937;">
                        <i class="fas fa-user" style="color: var(--primary-green);"></i> Full Name
                    </label>
                    <div style="display: flex; align-items: center; border: 2px solid #e5e7eb; border-radius: 8px; padding-left: 0.8rem; transition: all 0.3s ease;">
                        <i class="fas fa-user-circle" style="color: var(--primary-green); font-size: 1.2rem; margin-right: 0.8rem;"></i>
                        <input type="text" name="full_name" placeholder="John Doe" required style="flex: 1; border: none; padding: 0.75rem 0; outline: none; background: transparent;">
                    </div>
                </div>

                <!-- Email Input with Icon -->
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="font-weight: 600; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; color: #1f2937;">
                        <i class="fas fa-envelope" style="color: var(--primary-green);"></i> Email Address
                    </label>
                    <div style="display: flex; align-items: center; border: 2px solid #e5e7eb; border-radius: 8px; padding-left: 0.8rem; transition: all 0.3s ease;">
                        <i class="fas fa-envelope" style="color: var(--primary-green); font-size: 1.2rem; margin-right: 0.8rem;"></i>
                        <input type="email" name="email" placeholder="john@example.com" required style="flex: 1; border: none; padding: 0.75rem 0; outline: none; background: transparent;">
                    </div>
                </div>

                <!-- Message Input with Icon -->
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="font-weight: 600; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; color: #1f2937;">
                        <i class="fas fa-comment" style="color: var(--primary-green);"></i> Message
                    </label>
                    <div style="display: flex; align-items: flex-start; border: 2px solid #e5e7eb; border-radius: 8px; padding: 0.8rem; transition: all 0.3s ease;">
                        <i class="fas fa-comment-dots" style="color: var(--primary-green); font-size: 1.2rem; margin-right: 0.8rem; margin-top: 0.5rem;"></i>
                        <textarea name="message" rows="5" placeholder="How can we help you?" required style="flex: 1; border: none; outline: none; background: transparent; resize: vertical; font-family: inherit;"></textarea>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit" style="width: 100%; padding: 1rem; font-size: 1.1rem; font-weight: bold; background: var(--primary-green); color: white; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 0.8rem;">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
