<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['file'];

    $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'docx', 'txt', 'zip'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $maxSize = 10 * 1024 * 1024; // 10MB

    if (!in_array($ext, $allowed)) {
        $error = "File type not allowed.";
    } elseif ($file['size'] > $maxSize) {
        $error = "File is too large. Max 10MB.";
    } else {
        $newName = uniqid() . '.' . $ext;
        $destination = __DIR__ . '/uploads/' . $newName;
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $stmt = $pdo->prepare("INSERT INTO files (user_id, filename, original_name, file_size) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $newName, $file['name'], $file['size']]);
            $success = "File uploaded successfully! <a href='dashboard.php'>View files</a>";
        } else {
            $error = "Upload failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload - File Sharing</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; }
        .navbar { background: #2196F3; padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 600px; margin: 50px auto; padding: 0 20px; }
        .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; margin-bottom: 20px; }
        input[type="file"] { width: 100%; padding: 10px; margin: 10px 0; border: 2px dashed #ccc; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2196F3; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        button:hover { background: #1976D2; }
        .error { color: red; margin-bottom: 10px; }
        .success { color: green; margin-bottom: 10px; }
        small { color: #999; }
    </style>
</head>
<body>

<div class="navbar">
    <strong>📁 File Sharing</strong>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="history.php">History</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2>Upload a File</h2>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <?php if ($success): ?>
            <p class="success"><?= $success ?></p>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="file" required>
            <small>Allowed: jpg, jpeg, png, pdf, docx, txt, zip | Max: 10MB</small>
            <br><br>
            <button type="submit">Upload File</button>
        </form>
    </div>
</div>

</body>
</html>