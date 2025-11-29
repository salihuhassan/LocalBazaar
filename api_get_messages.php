<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/auth/session.php';
requireLogin();

header('Content-Type: application/json');

if (!isset($_GET['thread_id']) || !is_numeric($_GET['thread_id'])) {
    echo json_encode(['messages' => []]); exit;
}

$thread_id = (int)$_GET['thread_id'];
$last_id = (int)($_GET['last_id'] ?? 0);
$current_user_id = $_SESSION['user_id'];

// Verify access
$stmt = $pdo->prepare("SELECT 1 FROM message_threads WHERE id = ? AND (buyer_id = ? OR seller_id = ?)");
$stmt->execute([$thread_id, $current_user_id, $current_user_id]);
if (!$stmt->fetch()) {
    echo json_encode(['messages' => []]); exit;
}

// Fetch new messages
$stmt = $pdo->prepare("
    SELECT m.*, u.name AS sender_name
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.thread_id = ? AND m.id > ?
    ORDER BY m.created_at ASC
");
$stmt->execute([$thread_id, $last_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['messages' => $messages]);