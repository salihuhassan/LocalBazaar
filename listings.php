<?php
require_once __DIR__ . '/../../src/config/database.php';

// Admin session check
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /LocalBazaar/public/admin/login.php");
    exit;
}

$stmt = $pdo->query("
    SELECT l.*, u.name AS seller, c.name AS category
    FROM listings l
    JOIN users u ON l.user_id = u.id
    JOIN categories c ON l.category_id = c.id
    ORDER BY l.created_at DESC
");
$listings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listings - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
    </style>
</head>
<body class="min-h-screen">
    <!-- Same header/sidebar -->

    <div class="ml-64 p-6">
        <h1 class="text-2xl font-bold mb-6">Listings Management</h1>
        <div class="bg-[#1c1e21] rounded-xl p-6 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-700">
                    <tr>
                        <th class="text-left py-3">Title</th>
                        <th class="text-left py-3">Price</th>
                        <th class="text-left py-3">Seller</th>
                        <th class="text-left py-3">Category</th>
                        <th class="text-left py-3">Status</th>
                        <th class="text-left py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listings as $l): ?>
                        <tr class="border-b border-gray-800 hover:bg-[#2d2f31] transition">
                            <td class="py-3 max-w-xs truncate"><?= htmlspecialchars($l['title']) ?></td>
                            <td class="py-3">₦<?= number_format($l['price']) ?></td>
                            <td class="py-3"><?= htmlspecialchars($l['seller']) ?></td>
                            <td class="py-3"><?= htmlspecialchars($l['category']) ?></td>
                            <td class="py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-medium <?= $l['is_active'] ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' ?>">
                                    <?= $l['is_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td class="py-3">
                                <a href="/LocalBazaar/public/listing.php?id=<?= $l['id'] ?>" class="text-primary text-sm mr-3">View</a>
<a href="/LocalBazaar/public/admin/listings_edit.php?id=<?= $l['id'] ?>" class="text-orange-400 hover:underline text-sm mr-3">Edit</a>                                <a href="#" class="text-red-500 text-sm">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>