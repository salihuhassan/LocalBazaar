<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/auth/session.php';
requireLogin();

if (!isset($_GET['thread_id']) || !is_numeric($_GET['thread_id'])) {
    die("Invalid thread.");
}

$thread_id = (int)$_GET['thread_id'];
$current_user_id = $_SESSION['user_id'];

// Fetch thread + participants + avatars + listing status + phone
$stmt = $pdo->prepare("
    SELECT mt.*, l.title AS listing_title, l.is_sold, l.id AS listing_id,
           buyer.name AS buyer_name, buyer.avatar AS buyer_avatar, buyer.phone AS buyer_phone,
           seller.name AS seller_name, seller.avatar AS seller_avatar, seller.phone AS seller_phone,
           buyer.id AS buyer_id, seller.id AS seller_id
    FROM message_threads mt
    JOIN listings l ON mt.listing_id = l.id
    JOIN users buyer ON mt.buyer_id = buyer.id
    JOIN users seller ON mt.seller_id = seller.id
    WHERE mt.id = ? AND (mt.buyer_id = ? OR mt.seller_id = ?)
");
$stmt->execute([$thread_id, $current_user_id, $current_user_id]);
$thread = $stmt->fetch();

if (!$thread) {
    die("Thread not found or access denied.");
}

$is_seller = ($thread['seller_id'] == $current_user_id);
$partner_name = $is_seller ? $thread['buyer_name'] : $thread['seller_name'];
$partner_avatar = $is_seller ? $thread['buyer_avatar'] : $thread['seller_avatar'];
$partner_phone = $is_seller ? $thread['buyer_phone'] : $thread['seller_phone'];
$listing_title = $thread['listing_title'];
$listing_id = $thread['listing_id'];
$is_sold = (bool)$thread['is_sold'];

// Mark messages as read
$pdo->prepare("UPDATE messages SET read_at = NOW() WHERE thread_id = ? AND sender_id != ? AND read_at IS NULL")
    ->execute([$thread_id, $current_user_id]);

// Handle new message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['body'])) {
    $body = trim($_POST['body']);
    if ($body) {
        $stmt = $pdo->prepare("INSERT INTO messages (thread_id, sender_id, body) VALUES (?, ?, ?)");
        $stmt->execute([$thread_id, $current_user_id, $body]);
    }
    exit;
}

// Handle "Mark as SOLD"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_sold']) && $is_seller && !$is_sold) {
    $pdo->prepare("UPDATE listings SET is_sold = 1 WHERE id = ? AND user_id = ?")
        ->execute([$listing_id, $current_user_id]);
    $is_sold = true;
    $success = "Listing marked as SOLD!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with <?= htmlspecialchars($partner_name) ?> - LocalBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#27ae60',
                        'bubble-me': '#27ae60',
                        'bubble-other': '#374151',
                        'bg-chat': '#111',
                        'dark-text': '#e4e6eb',
                        'fb-gray': '#3a3b3c',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
        .msg-time { font-size: 0.7rem; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .chat-container { max-height: calc(100vh - 200px); }
        .avatar-img { aspect-ratio: 1; object-fit: cover; }
    </style>
</head>
<body class="bg-bg-chat text-dark-text min-h-screen flex flex-col">

<!-- Header -->
<div class="bg-[#242526] border-b border-gray-700 px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
    <a href="/LocalBazaar/public/messages/inbox.php" class="text-primary">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <div class="flex-1">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-[#111]">
                <?php if ($partner_avatar): ?>
                    <img src="/LocalBazaar/public/<?= htmlspecialchars($partner_avatar) ?>" alt="<?= htmlspecialchars($partner_name) ?>" class="w-full h-full avatar-img">
                <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center text-white font-bold text-sm">
                        <?= strtoupper(substr($partner_name, 0, 2)) ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-sm truncate"><?= htmlspecialchars($partner_name) ?></p>
                <p class="text-xs text-gray-400">Active seller and buyer</p>
            </div>
        </div>
    </div>
    <button class="text-gray-400">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    </button>
</div>

<!-- Listing Info -->
<div class="bg-[#1c1e21] px-4 py-3 border-b border-gray-700">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 text-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <span>LocalBazaar listing</span>
        </div>
        <?php if ($is_sold): ?>
            <span class="bg-red-600 text-white text-xs px-2 py-1 rounded-full font-medium">SOLD</span>
        <?php endif; ?>
    </div>
    <p class="text-sm font-medium mt-1 truncate"><?= htmlspecialchars($listing_title) ?></p>

    <div class="flex gap-2 mt-3">
        <button class="flex-1 bg-fb-gray hover:bg-[#2d2f31] text-white text-sm font-medium py-2 rounded-lg transition">
            Rate seller
        </button>
        <button class="flex-1 bg-fb-gray hover:bg-[#2d2f31] text-white text-sm font-medium py-2 rounded-lg transition">
            More options
        </button>
    </div>

    <?php if (isset($success)): ?>
        <div class="mt-3 bg-green-900 text-green-100 px-3 py-2 rounded-lg text-sm text-center">
            <?= $success ?>
        </div>
    <?php endif; ?>
</div>

<!-- Call + Mark as SOLD -->
<div class="bg-[#1c1e21] px-4 py-3 border-b border-gray-700 space-y-3">
    <?php if ($partner_phone): ?>
        <a href="tel:<?= htmlspecialchars($partner_phone) ?>" class="w-full bg-primary hover:bg-[#219653] text-white font-medium py-2.5 rounded-lg transition flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            Call <?= htmlspecialchars($partner_phone) ?>
        </a>
    <?php endif; ?>

    <?php if ($is_seller && !$is_sold): ?>
        <form method="POST" class="w-full">
            <input type="hidden" name="mark_sold" value="1">
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 rounded-lg transition">
                Mark as SOLD
            </button>
        </form>
    <?php endif; ?>
</div>

<!-- Messages -->
<div id="messages-container" class="flex-1 overflow-y-auto px-4 py-4 space-y-3 scrollbar-hide chat-container">
    <div id="messages"></div>
</div>

<!-- Input -->
<form id="message-form" class="bg-[#242526] border-t border-gray-700 p-3 flex gap-2">
    <button type="button" class="text-primary">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
    </button>
    <input 
        type="text" 
        name="body" 
        placeholder="Message" 
        autocomplete="off"
        class="flex-1 bg-[#3a3b3c] text-white rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-sm"
        required
    >
    <button type="submit" class="text-primary">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
    </button>
</form>

<script>
const threadId = <?= $thread_id ?>;
const currentUserId = <?= $current_user_id ?>;
let lastMsgId = 0;

function formatTime(datetime) {
    const date = new Date(datetime + ' UTC');
    const now = new Date();
    const isToday = date.toDateString() === now.toDateString();
    const options = isToday 
        ? { hour: 'numeric', minute: '2-digit', hour12: true }
        : { month: 'short', day: 'numeric' };
    return date.toLocaleString('en-US', options).replace(',', '');
}

function loadMessages() {
    fetch(`/LocalBazaar/public/messages/api_get_messages.php?thread_id=${threadId}&last_id=${lastMsgId}`)
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('messages');
            let html = '';
            data.messages.forEach(msg => {
                const isMe = msg.sender_id == currentUserId;
                const bubbleClass = isMe ? 'bg-bubble-me text-white ml-auto' : 'bg-bubble-other text-white mr-auto';
                const alignClass = isMe ? 'items-end' : 'items-start';

                html += `
                <div class="flex flex-col ${alignClass} max-w-xs gap-1">
                    <div class="${bubbleClass} rounded-2xl px-3 py-2 shadow-sm">
                        <p class="text-sm leading-tight">${msg.body.replace(/\n/g, '<br>')}</p>
                    </div>
                    <p class="msg-time text-gray-400 px-1">
                        ${formatTime(msg.created_at)}
                        ${msg.read_at && isMe ? ' · Seen' : ''}
                    </p>
                </div>`;
                lastMsgId = Math.max(lastMsgId, msg.id);
            });

            if (html) {
                const wasAtBottom = container.scrollHeight - container.scrollTop <= container.clientHeight + 50;
                container.insertAdjacentHTML('beforeend', html);
                if (wasAtBottom) container.scrollTop = container.scrollHeight;
            }
        });
}

document.getElementById('message-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const input = this.querySelector('input');
    const body = input.value.trim();
    if (!body) return;

    fetch('/LocalBazaar/public/messages/chat.php?thread_id=' + threadId, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'body=' + encodeURIComponent(body)
    }).then(() => {
        input.value = '';
        loadMessages();
    });
});

setInterval(loadMessages, 2000);
loadMessages();
</script>

</body>
</html>