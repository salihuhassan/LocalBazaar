<?php
require_once __DIR__ . '/../../src/config/database.php';

// Admin session check
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /LocalBazaar/public/admin/login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];

// Stats
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$total_users = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM listings WHERE is_active = 1");
$total_listings = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM message_threads");
$total_messages = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT SUM(price) FROM listings WHERE is_sold = 1");
$total_sales = $stmt->fetchColumn() ?: 0;

// Recent listings
$stmt = $pdo->query("
    SELECT l.id, l.title, l.price, u.name AS seller, l.created_at
    FROM listings l
    JOIN users u ON l.user_id = u.id
    ORDER BY l.created_at DESC
    LIMIT 5
");
$recent_listings = $stmt->fetchAll();

// Recent messages
$stmt = $pdo->query("
    SELECT mt.id, l.title, u.name AS sender, m.body, m.created_at
    FROM messages m
    JOIN message_threads mt ON m.thread_id = mt.id
    JOIN listings l ON mt.listing_id = l.id
    JOIN users u ON m.sender_id = u.id
    ORDER BY m.created_at DESC
    LIMIT 5
");
$recent_messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LocalBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#27ae60',
                        'dark-bg': '#111',
                        'dark-card': '#1c1e21',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
    </style>
</head>
<body class="min-h-screen">

<!-- Header -->
<header class="bg-[#242526] border-b border-gray-700 px-4 py-3 flex items-center justify-between sticky top-0 z-50">
    <h1 class="text-xl font-bold">Admin Dashboard</h1>
    <div class="flex items-center gap-4">
        <span class="text-sm text-gray-400">Welcome, Admin</span>
        <a href="/LocalBazaar/public/admin/logout.php" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
            Logout
        </a>
    </div>
</header>

<!-- Sidebar -->
<aside class="bg-[#1c1e21] w-64 min-h-screen fixed left-0 top-12 border-r border-gray-700 p-4 space-y-4">
    <a href="/LocalBazaar/public/admin/dashboard.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#2d2f31] transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
    </a>
    <a href="/LocalBazaar/public/admin/users.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#2d2f31] transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-4a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
        Users
    </a>
    <a href="/LocalBazaar/public/admin/listings.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#2d2f31] transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        Listings
    </a>
    <a href="/LocalBazaar/public/admin/messages.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#2d2f31] transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        Messages
    </a>
</aside>

<!-- Main Content -->
<div class="ml-64 p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <div class="bg-[#1c1e21] rounded-lg p-6 text-center">
            <svg class="w-12 h-12 text-primary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-4a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
            </svg>
            <h3 class="text-xl font-bold"><?= $total_users ?></h3>
            <p class="text-gray-400">Total Users</p>
        </div>

        <!-- Total Listings -->
        <div class="bg-[#1c1e21] rounded-lg p-6 text-center">
            <svg class="w-12 h-12 text-primary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <h3 class="text-xl font-bold"><?= $total_listings ?></h3>
            <p class="text-gray-400">Active Listings</p>
        </div>

        <!-- Total Messages -->
        <div class="bg-[#1c1e21] rounded-lg p-6 text-center">
            <svg class="w-12 h-12 text-primary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <h3 class="text-xl font-bold"><?= $total_messages ?></h3>
            <p class="text-gray-400">Total Messages</p>
        </div>

        <!-- Total Sales -->
        <div class="bg-[#1c1e21] rounded-lg p-6 text-center">
            <svg class="w-12 h-12 text-primary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="text-xl font-bold">₦<?= number_format($total_sales) ?></h3>
            <p class="text-gray-400">Total Sales</p>
        </div>
    </div>

    <!-- Recent Listings -->
    <div class="bg-[#1c1e21] rounded-xl p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Recent Listings</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-700">
                    <tr>
                        <th class="text-left py-3">Title</th>
                        <th class="text-left py-3">Price</th>
                        <th class="text-left py-3">Seller</th>
                        <th class="text-left py-3">Date</th>
                        <th class="text-left py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_listings as $l): ?>
                        <tr class="border-b border-gray-800 hover:bg-[#2d2f31] transition">
                            <td class="py-3"><?= htmlspecialchars($l['title']) ?></td>
                            <td class="py-3">₦<?= number_format($l['price']) ?></td>
                            <td class="py-3"><?= htmlspecialchars($l['seller']) ?></td>
                            <td class="py-3"><?= date('M j', strtotime($l['created_at'])) ?></td>
                            <td class="py-3">
                                <a href="/LocalBazaar/public/listing.php?id=<?= $l['id'] ?>" class="text-primary text-sm">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="bg-[#1c1e21] rounded-xl p-6">
        <h2 class="text-xl font-bold mb-4">Recent Messages</h2>
        <div class="space-y-4">
            <?php foreach ($recent_messages as $m): ?>
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white font-bold text-sm">
                        <?= strtoupper(substr($m['sender'], 0, 2)) ?>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium"><?= htmlspecialchars($m['sender']) ?></p>
                        <p class="text-sm text-gray-400 truncate"><?= htmlspecialchars($m['body']) ?></p>
                        <p class="text-xs text-gray-500"><?= date('M j, H:i', strtotime($m['created_at'])) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Logout -->
<a href="/LocalBazaar/public/admin/logout.php" class="fixed bottom-4 right-4 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
    Logout
</a>

</body>
</html>