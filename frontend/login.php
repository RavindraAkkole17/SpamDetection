<?php
// login.php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, username, password_hash FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: inbox.php");
            exit;
        } else {
            $error = "Invalid credentials.";
        }
    } else {
        $error = "No account found for that email.";
    }
}
$registered = isset($_GET['registered']);
?>
<!doctype html>
<html>
<head>
    <title>Spam Email Classification</title>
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
<h2 class="title">Login</h2>

<?php if($registered) echo "<p class='success'>Registration successful — you may login.</p>"; ?>
<?php if(!empty($error)) echo "<p class='error'>".esc($error)."</p>"; ?>

<form method="post">
  <label>Email</label><input name="email" type="email" required>
  <label>Password</label><input name="password" type="password" required>
  <button type="submit">Login</button>
</form>

<p style="margin-top:10px; text-align:center;">
    <a href="register.php">Don't have an account? Create new</a>
</p>

</div>

<style>
/* ---------- GLOBAL BACKGROUND ---------- */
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

/* ---------- TITLE (New) ---------- */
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
label {
    font-weight: 600;
    margin-top: 12px;
    display: block;
}

input {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    margin-top: 6px;
    border: 1px solid #d9d9d9;
    transition: 0.3s;
}

input:focus {
    border-color: #0083b0;
    box-shadow: 0 0 5px rgba(0,131,176,0.25);
}

/* ---------- BUTTON ---------- */
button {
    width: 100%;
    margin-top: 18px;
    padding: 12px;
    border-radius: 8px;
    border: none;
    background: #0083b0;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

button:hover {
    background: #006c8f;
}

/* ---------- ALERT TEXT ---------- */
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

/* ---------- ANIMATIONS ---------- */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>

</body>
</html>
