<?php
require_once __DIR__ . '/../../src/auth/session.php';
require_once __DIR__ . '/../../src/config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /LocalBazaar/public/auth/login.php");
    exit;
}

$sender_id = $_SESSION['user_id'];
$thread_id = $_POST['thread_id'] ?? null;
$body = trim($_POST['body'] ?? '');

if ($thread_id && $body !== '') {
    $stmt = $pdo->prepare("INSERT INTO messages (thread_id, sender_id, body) VALUES (?, ?, ?)");
    $stmt->execute([$thread_id, $sender_id, $body]);
}

header("Location: chat.php?thread_id=" . $thread_id);
exit;
?>
