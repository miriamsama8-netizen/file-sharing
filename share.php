<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$file_id = $_GET['id'] ?? null;
$shareLink = "";
$error = "";

if ($file_id) {
    // Check file belongs to user
    $stmt = $pdo->prepare("SELECT * FROM files WHERE id = ? AND user_id = ?");
    $stmt->execute([$file_id, $_SESSION['user_id']]);
    $file = $stmt->fetch();

    if ($file) {
        // Check if token already exists
        $stmt = $pdo->prepare("SELECT * FROM share_links WHERE file_id = ? AND user_id = ?");
        $stmt->execute([$file_id, $_SESSION['user_id']]);
        $existing = $stmt->fetch();

        if ($existing) {
            $token = $existing['token'];
        } else {
            // Generate new token
            $token = bin2hex(random_bytes(32));
            $stmt = $pdo->prepare("INSERT INTO share_links (file_id, user_id, token) VALUES (?, ?, ?)");
            $stmt->execute([$file_id, $_SESSION['user_id'], $token]);
        }

        $shareLink = "http://localhost/file-sharing/download.php?token=" . $token;
    } else {
        $error = "File not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Share File - File Sharing</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; }
        .navbar { background: #2196F3; padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 600px; margin: 50px auto; padding: 0 20px; }
        .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; }
        .link-box { background: #f5f5f5; padding: 15px; border-radius: 6px; word-break: break-all; margin: 20px 0; border: 1px solid #ddd; }
        button { padding: 10px 20px; background: #2196F3; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        button:hover { background: #1976D2; }
        .back { display: inline-block; margin-top: 15px; color: #2196F3; text-decoration: none; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="navbar">
    <strong>📁 File Sharing</strong>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="upload.php">Upload</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2>Share File</h2>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php elseif ($shareLink): ?>
            <p>Your shareable link is ready! Copy and send it to anyone:</p>
            <div class="link-box" id="shareLink"><?= htmlspecialchars($shareLink) ?></div>
            <button onclick="copyLink()">Copy Link</button>
            <br>
            <a href="dashboard.php" class="back">← Back to Dashboard</a>
        <?php endif; ?>
    </div>
</div>

<script>
function copyLink() {
    const link = document.getElementById('shareLink').innerText;
    navigator.clipboard.writeText(link).then(() => {
        alert('Link copied to clipboard!');
    });
}
</script>

</body>
</html>