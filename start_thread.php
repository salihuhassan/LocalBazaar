<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/auth/session.php';
requireLogin();

$listing_id = $_POST['listing_id'] ?? null;
$seller_id = $_POST['seller_id'] ?? null;

if (!$listing_id || !$seller_id || $seller_id == $_SESSION['user_id']) {
    header("Location: /LocalBazaar/public/index.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];

// Create or get thread
$stmt = $pdo->prepare("INSERT IGNORE INTO message_threads (listing_id, buyer_id, seller_id) VALUES (?, ?, ?)");
$stmt->execute([$listing_id, $buyer_id, $seller_id]);

$stmt = $pdo->prepare("SELECT id FROM message_threads WHERE listing_id = ? AND buyer_id = ?");
$stmt->execute([$listing_id, $buyer_id]);
$thread = $stmt->fetch();

header("Location: /LocalBazaar/public/messages/chat.php?thread_id=" . $thread['id']);
exit;