<?php
require_once __DIR__ . '/../../src/config/database.php';

// Admin session check
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /LocalBazaar/public/admin/login.php");
    exit;
}

$stmt = $pdo->query("
    SELECT mt.id, l.title, buyer.name AS buyer_name, seller.name AS seller_name,
           m.body, m.created_at
    FROM message_threads mt
    JOIN listings l ON mt.listing_id = l.id
    JOIN users buyer ON mt.buyer_id = buyer.id
    JOIN users seller ON mt.seller_id = seller.id
    LEFT JOIN messages m ON mt.id = m.thread_id
    ORDER BY m.created_at DESC
    LIMIT 50
");
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
    </style>
</head>
<body class="min-h-screen">
    <!-- Same header/sidebar -->

    <div class="ml-64 p-6">
        <h1 class="text-2xl font-bold mb-6">Messages Overview</h1>
        <div class="bg-[#1c1e21] rounded-xl p-6 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-700">
                    <tr>
                        <th class="text-left py-3">Listing</th>
                        <th class="text-left py-3">From</th>
                        <th class="text-left py-3">To</th>
                        <th class="text-left py-3">Last Message</th>
                        <th class="text-left py-3">Time</th>
                        <th class="text-left py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $m): ?>
                        <tr class="border-b border-gray-800 hover:bg-[#2d2f31] transition">
                            <td class="py-3 max-w-xs truncate"><?= htmlspecialchars($m['title']) ?></td>
                            <td class="py-3"><?= htmlspecialchars($m['buyer_name']) ?></td>
                            <td class="py-3"><?= htmlspecialchars($m['seller_name']) ?></td>
                            <td class="py-3 max-w-md truncate"><?= htmlspecialchars($m['body']) ?></td>
                            <td class="py-3"><?= date('M j, H:i', strtotime($m['created_at'])) ?></td>
                            <td class="py-3">
                                <a href="/LocalBazaar/public/messages/chat.php?thread_id=<?= $m['id'] ?>" class="text-primary text-sm">View Chat</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>