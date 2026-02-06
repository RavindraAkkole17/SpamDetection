<?php
// register.php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $mysqli->real_escape_string($_POST['username']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    if (!$username || !$email || !$password) {
        $error = "All fields required.";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $mysqli->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hash);
        if ($stmt->execute()) {
            header("Location: login.php?registered=1");
            exit;
        } else {
            $error = "Registration failed: " . $stmt->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <title>Register | Spam Email Classification</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- App Title -->
<div class="app-title">
    <i class="fa-solid fa-shield-halved icon"></i>
    <span>Spam Email Classification</span>
</div>

<div class="card">
<h2 class="title">Create Account</h2>

<?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>

<form method="post">
  <label>Username</label>
  <input name="username" required>

  <label>Email</label>
  <input name="email" type="email" required>

  <label>Password</label>
  <input name="password" type="password" required>

  <button type="submit">Register</button>
</form>

<p style="text-align:center; margin-top:10px;">
    <a href="login.php">Already have an account? Login</a>
</p>
</div>

<style>
/* ---------- BACKGROUND ---------- */
body {
    margin: 0;
    padding: 0;
    height: 100vh;
    background: linear-gradient(to right, #0083b0, #00b4db);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-family: "Segoe UI", sans-serif;
}

/* ---------- APPLICATION TITLE ---------- */
.app-title {
    color: white;
    font-size: 32px;
    font-weight: 800;
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
    animation: fadeIn 0.8s ease;
    text-shadow: 0 3px 8px rgba(0,0,0,0.3);
}

.app-title .icon {
    font-size: 38px;
    color: #ffffff;
}

/* ---------- CARD ---------- */
.card {
    width: 400px;
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    animation: fadeIn 0.7s ease;
}

.title {
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 15px;
}

/* ---------- INPUT FIELDS ---------- */
input {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    margin-top: 6px;
    border: 1px solid #d9d9d9;
    transition: 0.3s ease;
}

input:focus {
    border-color: #0083b0;
    outline: none;
    box-shadow: 0 0 5px rgba(0,131,176,0.25);
}

label {
    font-weight: 600;
    margin-top: 12px;
    display: block;
}

/* ---------- BUTTON ---------- */
button {
    width: 100%;
    margin-top: 18px;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #0083b0;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #006c8f;
}

/* ---------- ALERTS ---------- */
.error {
    color: #b00020;
    text-align: center;
    font-weight: bold;
}

.success {
    color: #1b6b26;
    text-align: center;
    font-weight: bold;
}

/* ---------- ANIMATION ---------- */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

</style>

</body>
</html>
