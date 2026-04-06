<?php
session_start();
require_once '../includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirectWith('dashboard.php');
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = 'user';

            session_regenerate_id(true);
            redirectWith('dashboard.php', 'Login successful', 'success');
        } else {
            $error = "Invalid email or password";
        }
    } catch (PDOException $e) {
        $error = "Database error. Try again later.";
        error_log($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Login | Mobile Repair</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{
    font-family:'Segoe UI',Tahoma,sans-serif;
    min-height:100vh;
    background:linear-gradient(135deg,#4361ee,#f72585);
    display:flex;
    align-items:center;
    justify-content:center;
}

/* Card */
.login-container{
    background:#fff;
    width:100%;
    max-width:420px;
    padding:2.5rem;
    border-radius:20px;
    box-shadow:0 25px 50px rgba(0,0,0,.25);
    animation:fadeIn .6s ease;
}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(30px)}
    to{opacity:1;transform:translateY(0)}
}

.login-container h2{
    text-align:center;
    font-size:2.2rem;
    margin-bottom:1.6rem;
    background:linear-gradient(135deg,#4361ee,#f72585);
    -webkit-background-clip:text;
    color:transparent;
}

/* Messages */
.error, .success{
    padding:.8rem 1rem;
    border-radius:20px;
    margin-bottom:1rem;
    text-align:center;
    animation:shake .4s;
}
.error{background:#ffe5e9;color:#c0392b}
.success{background:#e8f9f1;color:#27ae60}

@keyframes shake{
    0%{transform:translateX(0)}
    25%{transform:translateX(-5px)}
    50%{transform:translateX(5px)}
    75%{transform:translateX(-5px)}
    100%{transform:translateX(0)}
}

/* Form */
.form-group{margin-bottom:1.2rem}
label{
    font-weight:600;
    color:#333;
    margin-bottom:.3rem;
    display:block;
}
.input-wrap{position:relative}
input{
    width:100%;
    padding:.9rem 1.2rem;
    border-radius:30px;
    border:2px solid #e0e0e0;
    font-size:1rem;
    transition:.3s;
}
input:focus{
    outline:none;
    border-color:#4361ee;
    box-shadow:0 0 0 4px #4361ee20;
}

/* Show password */
.toggle-pass{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    font-size:.9rem;
    color:#666;
}

/* Button */
.submit-btn{
    width:100%;
    padding:1rem;
    border:none;
    border-radius:30px;
    background:#4361ee;
    color:#fff;
    font-size:1.1rem;
    font-weight:600;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    transition:.3s;
}
.submit-btn:hover{
    background:#3a56d4;
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(67,97,238,.35);
}

/* Loader */
.loading{
    display:none;
    width:22px;
    height:22px;
    border:3px solid #fff;
    border-top:3px solid transparent;
    border-radius:50%;
    animation:spin 1s linear infinite;
}
@keyframes spin{to{transform:rotate(360deg)}}

/* Links */
.register-link,.back-link{
    margin-top:1.2rem;
    text-align:center;
    font-size:.95rem;
}
.register-link a,.back-link a{
    color:#f72585;
    font-weight:600;
    text-decoration:none;
}
.register-link a:hover,.back-link a:hover{text-decoration:underline}
</style>
</head>

<body>

<div class="login-container">
    <h2>User Login</h2>

    <?php if (isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="<?= $_SESSION['message_type'] ?>">
            <?= htmlspecialchars($_SESSION['message']) ?>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>

    <form method="POST" id="loginForm">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-wrap">
                <input type="password" name="password" id="password" required>
                <span class="toggle-pass" onclick="togglePassword()">👁</span>
            </div>
        </div>

        <button type="submit" name="login" class="submit-btn">
            <span id="btnText">Login</span>
            <div class="loading" id="loader"></div>
        </button>

        <p class="register-link">
            Don’t have an account?
            <a href="register.php">Register here</a>
        </p>
    </form>

    <div class="back-link">
        <a href="../index.php">← Back to Home</a>
    </div>
</div>

<script>
const form = document.getElementById("loginForm");
const loader = document.getElementById("loader");
const btnText = document.getElementById("btnText");

form.addEventListener("submit", () => {
    btnText.style.display = "none";
    loader.style.display = "block";
});

function togglePassword(){
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
