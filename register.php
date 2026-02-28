<?php
session_start();

/* Database connection */
$conn = mysqli_connect("localhost", "root", "", "ev_charger_share");

if (!$conn) {
    die("Database connection failed");
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $role       = $_POST['role'];
    $password   = trim($_POST['password']);

    if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        // Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM register WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email already registered. Please login.";
        } else {
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO register (first_name, last_name, email, role, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $first_name, $last_name, $email, $role, $hashed_password);

            if ($stmt->execute()) {
                // --- PERFORM AUTO-LOGIN ---
                $_SESSION['user_email'] = $email;
                $_SESSION['first_name'] = $first_name;
                
                header("Location: index.php"); // Redirect to home/dashboard
                exit();
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: #f7f7f7;">
<div class="form-container" style="max-width: 450px; margin: 50px auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; margin-bottom: 0.5rem;">Join the Network</h2>
    <?php if ($error): ?><p style="color: red; text-align: center;"><?= $error ?></p><?php endif; ?>

    <form method="POST" action="">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" required style="width:100%; padding:0.5rem; border:1px solid #ccc;">
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" required style="width:100%; padding:0.5rem; border:1px solid #ccc;">
            </div>
        </div>
        <div class="form-group" style="margin-top:1rem;">
            <label>Email Address</label>
            <input type="email" name="email" required style="width:100%; padding:0.5rem; border:1px solid #ccc;">
        </div>
        <div class="form-group" style="margin-top:1rem;">
            <label>User Role</label>
            <select name="role" required style="width:100%; padding:0.5rem; border:1px solid #ccc;">
                <option value="driver">EV Driver</option>
                <option value="owner">Charger Owner</option>
            </select>
        </div>
        <div class="form-group" style="margin-top:1rem;">
            <label>Password</label>
            <input type="password" name="password" required style="width:100%; padding:0.5rem; border:1px solid #ccc;">
        </div>
        <button type="submit" style="margin-top:1.5rem; width:100%; background:#28a745; color:#fff; padding:0.75rem; border:none; cursor:pointer;">Create Account</button>
    </form>
</div>
</body>
</html>