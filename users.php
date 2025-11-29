<?php
require_once __DIR__ . '/../../src/config/database.php';

// Admin session check
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /LocalBazaar/public/admin/login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
    </style>
</head>
<body class="min-h-screen">
    <!-- Same header/sidebar as dashboard.php -->

    <div class="ml-64 p-6">
        <h1 class="text-2xl font-bold mb-6">Users Management</h1>
        <div class="bg-[#1c1e21] rounded-xl p-6 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-700">
                    <tr>
                        <th class="text-left py-3">Name</th>
                        <th class="text-left py-3">Email</th>
                        <th class="text-left py-3">Phone</th>
                        <th class="text-left py-3">Joined</th>
                        <th class="text-left py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr class="border-b border-gray-800 hover:bg-[#2d2f31] transition">
                            <td class="py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white font-bold text-sm">
                                        <?= strtoupper(substr($u['name'], 0, 2)) ?>
                                    </div>
                                    <span><?= htmlspecialchars($u['name']) ?></span>
                                </div>
                            </td>
                            <td class="py-3"><?= htmlspecialchars($u['email']) ?></td>
                            <td class="py-3"><?= htmlspecialchars($u['phone'] ?? 'N/A') ?></td>
                            <td class="py-3"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                            <td class="py-3">
                                <a href="#" class="text-primary text-sm mr-3">Edit</a>
                                <a href="#" class="text-red-500 text-sm">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>