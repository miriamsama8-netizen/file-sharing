<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$success = "";
$error = "";

// Get current user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get stats
$stmt2 = $pdo->prepare("SELECT COUNT(*) as total_files, SUM(file_size) as total_size FROM files WHERE user_id = ?");
$stmt2->execute([$_SESSION['user_id']]);
$stats = $stmt2->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];

    try {
        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
            $stmt->execute([$username, $email, $hashed, $_SESSION['user_id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            $stmt->execute([$username, $email, $_SESSION['user_id']]);
        }
        $_SESSION['username'] = $username;
        $success = "Profile updated successfully!";

        // Refresh user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

    } catch (PDOException $e) {
        $error = "Email or username already taken.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - File Sharing</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; }
        .navbar { background: #2196F3; padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 600px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2 { color: #333; }
        .stats { display: flex; gap: 20px; margin-bottom: 20px; }
        .stat-box { flex: 1; background: #f0f7ff; padding: 20px; border-radius: 8px; text-align: center; }
        .stat-box h3 { margin: 0; font-size: 28px; color: #2196F3; }
        .stat-box p { margin: 5px 0 0; color: #555; font-size: 13px; }
        input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2196F3; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        button:hover { background: #1976D2; }
        .success { color: green; margin-bottom: 10px; }
        .error { color: red; margin-bottom: 10px; }
        small { color: #999; }
    </style>
</head>
<body>

<div class="navbar">
    <strong>📁 File Sharing</strong>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="upload.php">Upload</a>
        <a href="history.php">History</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <!-- Stats -->
    <div class="card">
        <h2>My Stats</h2>
        <div class="stats">
            <div class="stat-box">
                <h3><?= $stats['total_files'] ?? 0 ?></h3>
                <p>Total Files</p>
            </div>
            <div class="stat-box">
                <h3><?= round(($stats['total_size'] ?? 0) / 1024, 2) ?> KB</h3>
                <p>Total Storage Used</p>
            </div>
        </div>
    </div>

    <!-- Edit Profile -->
    <div class="card">
        <h2>Edit Profile</h2>
        <?php if ($success): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            <input type="password" name="new_password" placeholder="New password (leave blank to keep current)">
            <small>Only fill password if you want to change it</small>
            <br><br>
            <button type="submit">Update Profile</button>
        </form>
    </div>

</div>

</body>
</html>