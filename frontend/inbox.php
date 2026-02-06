<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = intval($_SESSION['user_id']);
$stmt = $mysqli->prepare("
 SELECT m.id, m.subject, m.body, m.is_spam, m.created_at, u.username as sender
 FROM messages m
 JOIN users u ON m.sender_id = u.id
 WHERE m.receiver_id = ?
 ORDER BY m.created_at DESC
");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
    <title>Inbox</title>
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

        /* EMAIL LIST */
        .email-list {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .email-item {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 12px;
            border: 1px solid #e6e6e6;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            cursor: pointer;
            transition: 0.2s;
        }

        .email-item:hover {
            background: #f5f9ff;
        }

        .email-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .email-subject {
            font-weight: bold;
            font-size: 16px;
        }

        .email-time {
            font-size: 13px;
            color: #666;
        }

        .spam-badge {
            background: #ff4d4f;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 12px;
            margin-left: 10px;
        }

        .email-body {
            margin-top: 10px;
            color: #444;
            font-size: 14px;
            line-height: 1.4;
        }

        /* TOPBAR */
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

        .topbar a {
            color: white;
            font-weight: bold;
            text-decoration: none;
            margin-left: 20px;
        }

    </style>
</head>

<body>

<div class="topbar">
    <div>📩 Inbox — Logged in as: <?= esc($_SESSION['username']) ?></div>
    <div>
        <a href="send_message.php">Compose</a>
        <a href="logout.php" style="background:red;border-radius:5px;padding:5px;margin-right:40px;">Logout</a>
    </div>
</div>

<div class="email-container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="send_message.php">✉ Compose</a>
        <a href="inbox.php">📥 Inbox</a>
    </div>

    <!-- EMAIL LIST -->
    <div class="email-list">
        <?php while($row = $res->fetch_assoc()): ?>
        <div class="email-item <?= $row['is_spam'] ? 'spam-email' : '' ?>">
            <div class="email-header">
                <div class="email-subject">
                    <?= esc($row['subject'] ?: '(No subject)') ?>
                    <?php if($row['is_spam']): ?>
                        <span class="spam-badge">SPAM</span>
                    <?php endif; ?>
                </div>
                <div class="email-time"><?= esc($row['created_at']) ?></div>
            </div>

            <div class="email-body">
                <strong>From:</strong> <?= esc($row['sender']) ?><br><br>
                <?= nl2br(esc($row['body'])) ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

</div>

</body>
</html>
