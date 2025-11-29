<?php
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/auth/session.php';
requireLogin();

$current_user_id = $_SESSION['user_id'];

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_listing'])) {
    $listing_id = (int)$_POST['listing_id'];
    $stmt = $pdo->prepare("DELETE FROM listings WHERE id = ? AND user_id = ?");
    $stmt->execute([$listing_id, $current_user_id]);
    $success = "Listing deleted!";
}

// Fetch user's listings
$stmt = $pdo->prepare("
    SELECT l.id, l.title, l.price, l.is_sold, li.path AS image
    FROM listings l
    LEFT JOIN listing_images li ON l.id = li.listing_id AND li.sort_order = (SELECT MIN(sort_order) FROM listing_images WHERE listing_id = l.id)
    WHERE l.user_id = ? AND l.is_active = 1
    ORDER BY l.created_at DESC
");
$stmt->execute([$current_user_id]);
$listings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Listings - LocalBazaar</title>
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
        .listing-img { aspect-ratio: 1; object-fit: cover; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        
        /* Image/Video Resize: 50% on desktop, 100% on mobile */
        .media-resize {
            max-width: 100%;
            height: auto;
        }
        @media (min-width: 768px) {
            .media-resize {
                max-width: 50%;
            }
        }
    </style>

    <style>
    .media-resize {
        max-width: 100%;
        height: auto;
    }
    @media (min-width: 768px) {
        .media-resize {
            max-width: 50%;
        }
    }
</style>
</head>
<body class="min-h-screen">

<!-- Header -->
<header class="bg-[#242526] border-b border-gray-700 px-4 py-3 flex items-center justify-between sticky top-0 z-50">
    <a href="/LocalBazaar/public/index.php" class="text-white">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-lg font-bold">My Listings</h1>
    <a href="/LocalBazaar/public/listings/create.php" class="text-primary">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
    </a>
</header>

<!-- Main -->
<main class="p-4">
    <?php if (isset($success)): ?>
        <div class="bg-green-900 text-green-100 px-4 py-3 rounded-lg mb-4 text-center">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <?php if (empty($listings)): ?>
        <div class="text-center py-12">
            <p class="text-gray-400 mb-4">You haven't posted any listings yet.</p>
            <a href="/LocalBazaar/public/listings/create.php" class="bg-primary text-white px-6 py-3 rounded-full font-medium">
                Sell Something
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($listings as $l): 
                $img = $l['image'] ? "/LocalBazaar/public/{$l['image']}" : '/LocalBazaar/public/assets/no-image.png';
            ?>
                <div class="bg-[#1c1e21] rounded-lg overflow-hidden">
                    <div class="flex">
                        <!-- Image -->
                        <a href="/LocalBazaar/public/listing.php?id=<?= $l['id'] ?>" class="block w-32 h-32 flex-shrink-0">
                            <img src="<?= $img ?>" alt="<?= htmlspecialchars($l['title']) ?>" class="w-full h-full listing-img">
                        </a>

                        <!-- Details -->
                        <div class="flex-1 p-4 flex flex-col justify-between">
                            <div>
                                <a href="/LocalBazaar/public/listing.php?id=<?= $l['id'] ?>" class="block">
                                    <h3 class="font-bold text-lg line-clamp-2"><?= htmlspecialchars($l['title']) ?></h3>
                                    <p class="text-xl font-bold text-primary mt-1">₦<?= number_format($l['price']) ?></p>
                                </a>
                                <?php if ($l['is_sold']): ?>
                                    <span class="inline-block bg-red-600 text-white text-xs px-2 py-1 rounded-full mt-2">SOLD</span>
                                <?php endif; ?>
                            </div>

                            <!-- Actions -->
                            <div class="flex gap-2 mt-3">
                                <a href="/LocalBazaar/public/listings/edit.php?id=<?= $l['id'] ?>" 
                                   class="flex-1 bg-fb-blue hover:bg-[#166fe5] text-white text-center py-2 rounded-lg text-sm font-medium transition">
                                    Edit
                                </a>
                                <form method="POST" class="flex-1" onsubmit="return confirm('Delete this listing?')">
                                    <input type="hidden" name="delete_listing" value="1">
                                    <input type="hidden" name="listing_id" value="<?= $l['id'] ?>">
                                    <button type="submit" 
                                            class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-sm font-medium transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../src/includes/footer.php'; ?>
</body>
</html>