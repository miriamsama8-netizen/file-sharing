<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM files WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$files = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - File Sharing</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; }
        .navbar { background: #2196F3; padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f5f5f5; color: #555; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; font-size: 13px; }
        .btn-blue { background: #2196F3; color: white; }
        .btn-green { background: #4CAF50; color: white; }
        .empty { text-align: center; color: #999; padding: 20px; }
    </style>
</head>
<body>

<div class="navbar">
    <strong>📁 File Sharing</strong>
    <div>
        <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="upload.php">Upload</a>
        <a href="history.php">History</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2>My Files</h2>
        <?php if (count($files) > 0): ?>
        <table>
            <tr>
                <th>Filename</th>
                <th>Size</th>
                <th>Uploaded</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($files as $file): ?>
            <tr>
                <td><?= htmlspecialchars($file['original_name']) ?></td>
                <td><?= round($file['file_size'] / 1024, 2) ?> KB</td>
                <td><?= $file['uploaded_at'] ?></td>
                <td>
                    <a href="share.php?id=<?= $file['id'] ?>" class="btn btn-blue">Share</a>
                    <a href="download.php?id=<?= $file['id'] ?>" class="btn btn-green">Download</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?>
            <p class="empty">No files uploaded yet. <a href="upload.php">Upload your first file</a></p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>