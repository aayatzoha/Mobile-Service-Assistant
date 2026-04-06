<?php
session_start();
require_once 'includes/config.php';

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];

    // PLACEHOLDER AUTH (replace with DB logic)
    if ($email === "admin@gmail.com" && $password === "admin123" && $user_type === "admin") {
        $_SESSION['admin'] = $email;
        header("Location: admin/dashboard.php");
        exit;
    } elseif ($email === "user@gmail.com" && $password === "user123" && $user_type === "user") {
        $_SESSION['user'] = $email;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid login credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Mobile Repair Services</title>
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
    max-width:430px;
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
    font-size:2.3rem;
    margin-bottom:1.8rem;
    background:linear-gradient(135deg,#4361ee,#f72585);
    -webkit-background-clip:text;
    color:transparent;
}

/* Error */
.error{
    background:#ffe5e9;
    color:#c0392b;
    padding:.8rem 1rem;
    border-radius:20px;
    margin-bottom:1rem;
    text-align:center;
    animation:shake .4s;
    display:none;
}

@keyframes shake{
    0%{transform:translateX(0)}
    25%{transform:translateX(-5px)}
    50%{transform:translateX(5px)}
    75%{transform:translateX(-5px)}
    100%{transform:translateX(0)}
}

/* Form */
.form-group{margin-bottom:1.3rem}
label{
    font-weight:600;
    color:#333;
    margin-bottom:.3rem;
    display:block;
}

.input-wrap{position:relative}

input,select{
    width:100%;
    padding:.9rem 1.2rem;
    border-radius:30px;
    border:2px solid #e0e0e0;
    font-size:1rem;
    transition:.3s;
}

input:focus,select:focus{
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
.register-link{
    margin-top:1.4rem;
    text-align:center;
    font-size:.95rem;
}
.register-link a{
    color:#f72585;
    font-weight:600;
    text-decoration:none;
}
.register-link a:hover{text-decoration:underline}
</style>
</head>

<body>

<div class="login-container">
    <h2>Login</h2>

    <div class="error" id="errorBox"><?= $error ?></div>

    <form method="POST" id="loginForm">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-wrap">
                <input type="password" name="password" id="password" required>
                <span class="toggle-pass" onclick="togglePassword()">👁</span>
            </div>
        </div>

        <div class="form-group">
            <label>Login As</label>
            <select name="user_type" required>
                <option value="">Select Role</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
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
</div>

<script>
const form = document.getElementById("loginForm");
const loader = document.getElementById("loader");
const btnText = document.getElementById("btnText");
const errorBox = document.getElementById("errorBox");

form.addEventListener("submit", () => {
    btnText.style.display = "none";
    loader.style.display = "block";
});

function togglePassword(){
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}

<?php if ($error): ?>
errorBox.style.display = "block";
<?php endif; ?>
</script>

</body>
</html>
