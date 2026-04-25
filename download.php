<?php
session_start();
require 'db.php';

$token = $_GET['token'] ?? null;
$file_id = $_GET['id'] ?? null;

if ($token) {
    // Download via share link
    $stmt = $pdo->prepare("SELECT f.* FROM files f 
                           JOIN share_links s ON f.id = s.file_id 
                           WHERE s.token = ?");
    $stmt->execute([$token]);
    $file = $stmt->fetch();
} elseif ($file_id && isset($_SESSION['user_id'])) {
    // Direct download by owner
    $stmt = $pdo->prepare("SELECT * FROM files WHERE id = ? AND user_id = ?");
    $stmt->execute([$file_id, $_SESSION['user_id']]);
    $file = $stmt->fetch();
} else {
    die("Invalid request.");
}

if (!$file) {
    die("File not found or access denied.");
}

$filePath = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $file['filename'];

if (!file_exists($filePath)) {
    die("File no longer exists on server.");
}

// Force download
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $file['original_name'] . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit();
?>