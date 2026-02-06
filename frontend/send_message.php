<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$users = $mysqli->query("SELECT id, username FROM users WHERE id != ".$_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_id = $_SESSION['user_id'];
    $receiver_id = $_POST['receiver_id'];
    $subject = $mysqli->real_escape_string($_POST['subject']);
    $body = $mysqli->real_escape_string($_POST['body']);

    // Flask API
    $flask_url = "http://127.0.0.1:5000/predict";
    $payload = json_encode(['text' => $body]);

    $ch = curl_init($flask_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $resp = curl_exec($ch);
    curl_close($ch);

    $is_spam = 0;
    if ($resp) {
        $result = json_decode($resp, true)['result'] ?? 'ham';
        if ($result === 'spam') $is_spam = 1;
    }

    $stmt = $mysqli->prepare("INSERT INTO messages (sender_id, receiver_id, subject, body, is_spam)
                              VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iissi", $sender_id, $receiver_id, $subject, $body, $is_spam);
    if ($stmt->execute()) {
        $success = "Message Sent " . ($is_spam ? "⚠ Marked as SPAM" : "");
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>
<!doctype html>
<html>
<head>
    <title>Compose</title>
    <link rel="stylesheet" href="style.css">
    <style>

        body {
          background: #f1f3f4;
            display: flex;
            justify-content: center;
            padding: 0;
            margin: 0;
            height: 100vh;
            overflow: hidden;
            font-family: "Segoe UI", sans-serif;
        }

        .topbar {
    position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(to right, #0083b0, #00b4db);
            padding: 12px 25px;
            color: white;
            font-size: 18px;
            font-weight: 500;
            z-index: 999;
            display: flex;
            justify-content: space-between;
}



        .compose-box {
            width: 600px;
            margin: 100px auto;
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            animation: fadeIn 0.7s ease;
        }

        input, textarea, select {
            width: 90%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-top: 10px;
        }

        .btn-send {
            margin-top: 18px;
            padding: 12px;
            border-radius: 8px;
            background: #0083b0;
            color: white;
            font-size: 16px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-send:hover {
            background: #006c8f;
        }

        .msg {
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
        }

        .email-container {
            margin-top: 60px;
            width: 1000px;
            height: 85vh;
            background: white;
            border-radius: 12px;
            display: flex;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            overflow: hidden;
            animation: fadeIn 0.7s ease;
        }

        /* LEFT SIDEBAR */
        .sidebar {
            width: 240px;
            background: #ffffff;
            border-right: 1px solid #e3e3e3;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin-bottom: 8px;
            background: #e8f0fe;
            color: #1967d2;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .sidebar a:hover {
            background: #d2e3fc;
        }

        .success { color: #1b6b26; }
        .error { color: #b00020; }

    </style>
</head>

<body>

<div class="topbar">
    <div>✉ Compose Email</div>
    <div style{{margin-right:20px}}>
        <a href="inbox.php" style = "color:white; text-decoration:none;font-weight: bold;">Inbox</a>
        <a href="logout.php"style = "margin-right:40px;color:white; text-decoration:none; background:red;border-radius:5px;padding:5px;font-weight: bold;">Logout</a>
    </div>
</div>

<div class="email-container">
    <div class="sidebar">
        <a href="send_message.php">✉ Compose</a>
        <a href="inbox.php">📥 Inbox</a>
    </div>
    <div class="compose-box">
        <?php if(!empty($error)) echo "<p class='msg error'>$error</p>"; ?>
    <?php if(!empty($success)) echo "<p class='msg success'>$success</p>"; ?>

    <form method="POST">
        <label>To</label>
        <select name="receiver_id" required>
            <?php while($u = $users->fetch_assoc()): ?>
                <option value="<?= $u['id'] ?>"><?= esc($u['username']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Subject</label>
        <input type="text" name="subject" placeholder="Subject">

        <label>Message</label>
        <textarea name="body" rows="7" placeholder="Write your message..." required></textarea>

        <button class="btn-send" type="submit">Send</button>
    </form>
    </div>
</div>

</body>
</html>
