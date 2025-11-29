<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/auth/session.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Fetch user + location
$stmt = $pdo->prepare("
    SELECT u.*, loc.city, loc.state, loc.country
    FROM users u
    LEFT JOIN locations loc ON u.location_id = loc.id
    WHERE u.id = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: /LocalBazaar/public/auth/login.php");
    exit;
}

$errors = [];
$success = '';

// Handle profile update + avatar upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $new_avatar = $user['avatar'];

    // === VALIDATION ===
    if ($name === '') {
        $errors[] = "Name is required.";
    }

    // === AVATAR UPLOAD ===
    if (!empty($_FILES['avatar']['name'])) {
        $file = $_FILES['avatar'];
        if ($file['error'] === 0) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                $errors[] = "Only JPG, PNG, WEBP, GIF allowed.";
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $errors[] = "Image must be under 5MB.";
            } else {
                $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $filename = 'user_' . $user_id . '_' . uniqid() . '.' . $ext;
                $target = $uploadDir . $filename;

                if (move_uploaded_file($file['tmp_name'], $target)) {
                    // Delete old avatar
                    if ($user['avatar'] && file_exists(__DIR__ . '/../../public/' . $user['avatar'])) {
                        unlink(__DIR__ . '/../../public/' . $user['avatar']);
                    }
                    $new_avatar = 'uploads/avatars/' . $filename;
                } else {
                    $errors[] = "Failed to upload image.";
                }
            }
        }
    }

    // === SAVE TO DB ===
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, avatar = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $new_avatar, $user_id]);

        $user['name'] = $name;
        $user['phone'] = $phone;
        $user['avatar'] = $new_avatar;

        $success = "Profile updated!";
    }
}

// Count active listings
$stmt = $pdo->prepare("SELECT COUNT(*) FROM listings WHERE user_id = ? AND is_active = 1");
$stmt->execute([$user_id]);
$active_listings = $stmt->fetchColumn();

// Count unread messages
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM messages m
    JOIN message_threads mt ON m.thread_id = mt.id
    WHERE (mt.buyer_id = ? OR mt.seller_id = ?)
      AND m.sender_id != ?
      AND m.read_at IS NULL
");
$stmt->execute([$user_id, $user_id, $user_id]);
$unread_messages = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($user['name']) ?> - Profile</title>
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
                        'dark-text': '#e4e6eb',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
        .avatar-img { aspect-ratio: 1; object-fit: cover; }
        .preview-avatar { transition: all 0.2s; }
    </style>
</head>
<body class="min-h-screen">

<!-- Header -->
<header class="bg-[#242526] border-b border-gray-700 px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
    <a href="/LocalBazaar/public/index.php" class="text-primary">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-xl font-bold">Profile</h1>
</header>

<!-- Cover -->
<div class="h-40 bg-gradient-to-br from-primary to-primary-dark"></div>

<!-- Profile Card -->
<div class="relative px-4 -mt-16">
    <div class="bg-[#1c1e21] rounded-xl shadow-xl p-6 pb-8">
        <!-- Avatar -->
        <div class="absolute -top-12 left-6">
            <label for="avatar-input" class="cursor-pointer block">
                <div class="w-28 h-28 rounded-full border-4 border-[#111] overflow-hidden relative group">
                    <?php if ($user['avatar']): ?>
                        <img id="current-avatar" src="/LocalBazaar/public/<?= htmlspecialchars($user['avatar']) ?>" alt="Your Avatar" class="w-full h-full avatar-img">
                    <?php else: ?>
                        <div id="initials-avatar" class="w-full h-full bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center text-white font-bold text-3xl">
                            <?= strtoupper(substr($user['name'], 0, 2)) ?>
                        </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
            </label>
            <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden">
        </div>

        <!-- Info -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold"><?= htmlspecialchars($user['name']) ?></h2>
            <p class="text-sm text-gray-400 mt-1 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <?php if ($user['city']): ?>
                    <?= htmlspecialchars($user['city'] . ', ' . $user['state']) ?>
                <?php else: ?>
                    Nigeria
                <?php endif; ?>
            </p>

            <?php if ($user['phone']): ?>
                <p class="text-sm text-gray-300 mt-2 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <?= htmlspecialchars($user['phone']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Stats -->
        <div class="flex justify-around mt-6 pt-6 border-t border-gray-700">
            <div class="text-center">
                <p class="text-2xl font-bold text-primary"><?= $active_listings ?></p>
                <p class="text-xs text-gray-400">Active Listings</p>
            </div>
            <a href="/LocalBazaar/public/messages/inbox.php" class="text-center">
                <p class="text-2xl font-bold text-fb-blue"><?= $unread_messages ?></p>
                <p class="text-xs text-gray-400">Unread Messages</p>
            </a>
        </div>
    </div>
</div>

<!-- Edit Profile Form -->
<div class="px-4 mt-6 pb-24">
    <form method="POST" enctype="multipart/form-data" class="bg-[#1c1e21] rounded-xl p-5 space-y-4">
        <?php if ($success): ?>
            <div class="bg-green-900 text-green-100 px-4 py-2 rounded-lg text-sm text-center"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="bg-red-900 text-red-100 px-4 py-2 rounded-lg text-sm">
                <ul class="space-y-1 text-center">
                    <?php foreach ($errors as $e): ?>
                        <li>• <?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div>
            <label class="block text-sm font-medium mb-1">Full Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" 
                   class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Phone Number</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" 
                   placeholder="+234 800 000 0000"
                   class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Profile Photo</label>
            <input type="file" name="avatar" accept="image/*" 
                   class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-[#219653]">
            <p class="text-xs text-gray-500 mt-1">JPG, PNG, WEBP, GIF — Max 5MB</p>
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-[#219653] text-white font-medium py-3 rounded-lg transition transform hover:scale-105">
            Save Changes
        </button>
    </form>

    <!-- Quick Actions -->
    <div class="mt-6 space-y-3">
        <a href="/LocalBazaar/public/listings/create.php" class="flex items-center gap-3 p-4 bg-[#1c1e21] rounded-xl hover:bg-[#2d2f31] transition">
            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span class="font-medium">Sell New Item</span>
        </a>

        <a href="/LocalBazaar/public/messages/inbox.php" class="flex items-center justify-between p-4 bg-[#1c1e21] rounded-xl hover:bg-[#2d2f31] transition">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-fb-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <span class="font-medium">Messages</span>
            </div>
            <?php if ($unread_messages > 0): ?>
                <span class="bg-red-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center font-bold">
                    <?= $unread_messages > 99 ? '99+' : $unread_messages ?>
                </span>
            <?php endif; ?>
        </a>

        <a href="/LocalBazaar/public/auth/logout.php" class="flex items-center gap-3 p-4 bg-[#1c1e21] rounded-xl hover:bg-[#2d2f31] transition text-red-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            <span class="font-medium">Logout</span>
        </a>
    </div>
</div>

<script>
// Live preview
document.getElementById('avatar-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(evt) {
        const current = document.getElementById('current-avatar');
        const initials = document.getElementById('initials-avatar');
        
        if (current) {
            current.src = evt.target.result;
        } else {
            const img = document.createElement('img');
            img.id = 'current-avatar';
            img.src = evt.target.result;
            img.className = 'w-full h-full avatar-img';
            const container = document.querySelector('.group');
            container.innerHTML = '';
            container.appendChild(img);
            const overlay = document.createElement('div');
            overlay.className = 'absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition';
            overlay.innerHTML = '<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>';
            container.appendChild(overlay);
        }
    };
    reader.readAsDataURL(file);
});
</script>

</body>
</html>