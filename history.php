<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT f.original_name, f.file_size, f.uploaded_at, 
           s.token, s.created_at as shared_at
    FROM files f
    LEFT JOIN share_links s ON f.id = s.file_id
    WHERE f.user_id = ?
    ORDER BY f.uploaded_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$history = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>History - File Sharing</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; }
        .navbar { background: #2196F3; padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f5f5f5; color: #555; }
        .badge-shared { background: #4CAF50; color: white; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
        .badge-not { background: #ccc; color: #555; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
        .empty { text-align: center; color: #999; padding: 20px; }
    </style>
</head>
<body>

<div class="navbar">
    <strong>📁 File Sharing</strong>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="upload.php">Upload</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2>Upload & Share History</h2>
        <?php if (count($history) > 0): ?>
        <table>
            <tr>
                <th>Filename</th>
                <th>Size</th>
                <th>Uploaded</th>
                <th>Shared</th>
                <th>Shared On</th>
            </tr>
            <?php foreach ($history as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['original_name']) ?></td>
                <td><?= round($item['file_size'] / 1024, 2) ?> KB</td>
                <td><?= $item['uploaded_at'] ?></td>
                <td>
                    <?php if ($item['token']): ?>
                        <span class="badge-shared">Shared</span>
                    <?php else: ?>
                        <span class="badge-not">Not Shared</span>
                    <?php endif; ?>
                </td>
                <td><?= $item['shared_at'] ?? '—' ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?>
            <p class="empty">No history yet. <a href="upload.php">Upload a file</a></p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>