<?php
session_start();
require_once '../includes/config.php';

$error = "";

if (isset($_POST['register'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Server-side password check
    if ($password !== $confirm) {
        $error = "Passwords do not match";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Email already registered";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (name, email, phone, password)
                VALUES (?, ?, ?, ?)
            ");

            if ($stmt->execute([$name, $email, $phone, $hashedPassword])) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = "Registration failed. Try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Mobile Repair Services</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">

<style>
/* Extra polish */
.login-container{
    max-width:420px;
    margin:auto;
    margin-top:4rem;
}
.error{
    background:#ffe6e6;
    color:#c0392b;
    padding:.7rem;
    border-radius:10px;
    margin-bottom:1rem;
    text-align:center;
}
</style>
</head>

<body>

<div class="login-container">
    <h2>Create Account</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="login-form" id="registerForm">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" pattern="[0-9]{10}" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" id="password" name="password" minlength="6" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>

        <button type="submit" name="register" class="submit-btn">
            Register
        </button>

        <p class="register-link">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>
    </form>
</div>

<script>
document.getElementById("registerForm").addEventListener("submit", function(e){
    const pass = document.getElementById("password").value;
    const confirm = document.getElementById("confirm_password").value;

    if(pass !== confirm){
        e.preventDefault();
        alert("Passwords do not match!");
    }
});
</script>

</body>
</html>
