<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/auth/session.php';
requireLogin();

$current_user_id = $_SESSION['user_id'];

// Fetch all threads where user is buyer OR seller
$stmt = $pdo->prepare("
    SELECT 
        mt.id AS thread_id,
        mt.listing_id,
        l.title AS listing_title,
        li.path AS listing_image,
        CASE 
            WHEN mt.buyer_id = ? THEN mt.seller_id
            ELSE mt.buyer_id
        END AS partner_id,
        CASE 
            WHEN mt.buyer_id = ? THEN seller.name
            ELSE buyer.name
        END AS partner_name,
        m.body AS last_message,
        m.created_at AS last_time,
        m.read_at IS NULL AND m.sender_id != ? AS is_unread
    FROM message_threads mt
    JOIN listings l ON mt.listing_id = l.id
    JOIN users buyer ON mt.buyer_id = buyer.id
    JOIN users seller ON mt.seller_id = seller.id
    LEFT JOIN messages m ON mt.id = m.thread_id 
        AND m.id = (
            SELECT MAX(id) FROM messages WHERE thread_id = mt.id
        )
    LEFT JOIN listing_images li ON l.id = li.listing_id AND li.sort_order = 0
    WHERE mt.buyer_id = ? OR mt.seller_id = ?
    ORDER BY m.created_at DESC
");
$stmt->execute([$current_user_id, $current_user_id, $current_user_id, $current_user_id, $current_user_id]);
$threads = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - LocalBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#27ae60',
                        'fb-blue': '#1877f2',
                        'dark-bg': '#111',
                        'dark-card': '#1c1e21',
                    }
                }
            }
        }
    </script>




    
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
        .unread { font-weight: 600; }
    </style>




</head>
<body class="min-h-screen">

<!-- Top Bar -->
<header class="bg-[#242526] px-4 py-3 flex items-center gap-3 border-b border-gray-700 sticky top-0 z-50">
    <a href="/LocalBazaar/public/index.php" class="text-white">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-xl font-bold">Chats</h1>
</header>

<!-- Inbox List -->
<div class="divide-y divide-gray-800">
    <?php if (empty($threads)): ?>
        <div class="text-center py-10 text-gray-500">
            <svg class="mx-auto w-16 h-16 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            <p>No messages yet</p>
        </div>
    <?php else: ?>
        <?php foreach ($threads as $t): 
            $img = $t['listing_image'] 
                ? '/LocalBazaar/public/' . (str_starts_with($t['listing_image'], 'uploads/') ? $t['listing_image'] : 'uploads/' . basename($t['listing_image']))
                : '/LocalBazaar/public/assets/no-image.png';
            $time = $t['last_time'] ? date('M j', strtotime($t['last_time'])) : '';
            $preview = $t['last_message'] ?? 'No messages yet';
        ?>
            <a href="/LocalBazaar/public/messages/chat.php?thread_id=<?= $t['thread_id'] ?>" 
               class="flex items-center gap-3 p-4 hover:bg-[#2d2f31] transition <?= $t['is_unread'] ? 'unread' : '' ?>">
                <img src="<?= $img ?>" alt="" class="w-14 h-14 rounded-full object-cover">
                <div class="flex-1 min-w-0">
                    <p class="font-semibold truncate"><?= htmlspecialchars($t['partner_name']) ?> • <?= htmlspecialchars($t['listing_title']) ?></p>
                    <p class="text-sm text-gray-400 truncate"><?= htmlspecialchars($preview) ?></p>
                </div>
                <div class="text-right text-xs text-gray-500">
                    <?= $time ?>
                    <?php if ($t['is_unread']): ?>
                        <div class="w-2 h-2 bg-fb-blue rounded-full mt-1 mx-auto"></div>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Bottom Nav -->
<div class="fixed bottom-0 left-0 right-0 bg-[#242526] border-t border-gray-700 flex justify-around py-2">
    <a href="/LocalBazaar/public/messages/inbox.php" class="text-fb-blue p-3">
        <svg class="w-6 h-6 mx-auto" fill="currentColor" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        <span class="text-xs">Chats</span>
    </a>
    <a href="#" class="text-gray-400 p-3">
        <svg class="w-6 h-6 mx-auto" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        <span class="text-xs">Stories</span>
    </a>
    <a href="#" class="text-gray-400 p-3">
        <svg class="w-6 h-6 mx-auto" fill="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        <span class="text-xs">Menu</span>
    </a>
</div>

</body>
</html>