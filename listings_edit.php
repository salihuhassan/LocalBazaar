<?php
require_once __DIR__ . '/../../src/config/database.php';

// Admin session check
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /LocalBazaar/public/admin/login.php");
    exit;
}

$listing_id = $_GET['id'] ?? 0;
if (!is_numeric($listing_id) || $listing_id <= 0) {
    die("Invalid listing ID.");
}

$success = $error = '';

// === HANDLE FORM SUBMISSION ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $price       = trim($_POST['price'] ?? '');
    $condition   = $_POST['condition'] ?? '';
    $category_id = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $is_active   = isset($_POST['is_active']) ? 1 : 0;

    // Validation
    if (empty($title)) $error = "Title is required.";
    elseif (empty($price) || !is_numeric($price) || $price < 0) $error = "Valid price is required.";
    elseif (!in_array($condition, ['new', 'used', 'refurbished'])) $error = "Invalid condition.";
    elseif ($category_id <= 0) $error = "Please select a category.";
    else {
        try {
            $stmt = $pdo->prepare("
                UPDATE listings 
                SET title = ?, price = ?, `condition` = ?, category_id = ?, description = ?, is_active = ?
                WHERE id = ?
            ");
            $stmt->execute([$title, $price, $condition, $category_id, $description, $is_active, $listing_id]);

            $success = "Listing updated successfully!";
        } catch (Exception $e) {
            $error = "Failed to update: " . $e->getMessage();
        }
    }
}

// === FETCH LISTING DATA ===
$stmt = $pdo->prepare("
    SELECT l.*, u.name AS seller_name, c.name AS category_name, c.id AS category_id
    FROM listings l
    JOIN users u ON l.user_id = u.id
    LEFT JOIN categories c ON l.category_id = c.id
    WHERE l.id = ?
");
$stmt->execute([$listing_id]);
$listing = $stmt->fetch();

if (!$listing) {
    die("Listing not found.");
}

// === FETCH FIRST IMAGE ===
$stmt = $pdo->prepare("SELECT path FROM listing_images WHERE listing_id = ? ORDER BY sort_order ASC LIMIT 1");
$stmt->execute([$listing_id]);
$image = $stmt->fetchColumn();
$imagePath = $image ? "/LocalBazaar/public/{$image}" : '/LocalBazaar/public/assets/no-image.png';

// === FETCH CATEGORIES ===
$stmt = $pdo->query("SELECT id, name, parent_id FROM categories ORDER BY name");
$categories = $stmt->fetchAll();
$catOptions = [];
foreach ($categories as $cat) {
    if ($cat['parent_id']) {
        $catOptions[$cat['id']] = "— " . htmlspecialchars($cat['name']);
    } else {
        $catOptions[$cat['id']] = htmlspecialchars($cat['name']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Listing #<?= $listing_id ?> - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
        .form-input { @apply w-full px-4 py-2 bg-[#1c1e21] border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-primary; }
        .form-label { @apply block text-sm font-medium text-gray-300 mb-1; }
    </style>
</head>
<body class="min-h-screen">

<!-- Sidebar (same as other admin pages) -->
<div class="fixed inset-y-0 left-0 w-64 bg-[#1c1e21] border-r border-gray-700 p-6">
    <h2 class="text-xl font-bold text-white mb-8">Admin Panel</h2>
    <nav class="space-y-2">
        <a href="/LocalBazaar/public/admin/dashboard.php" class="block py-2 px-3 rounded-lg hover:bg-[#2d2f31] transition">Dashboard</a>
        <a href="/LocalBazaar/public/admin/listings.php" class="block py-2 px-3 rounded-lg bg-[#2d2f31] text-primary">Listings</a>
        <a href="/LocalBazaar/public/admin/users.php" class="block py-2 px-3 rounded-lg hover:bg-[#2d2f31] transition">Users</a>
        <a href="/LocalBazaar/public/admin/logout.php" class="block py-2 px-3 rounded-lg hover:bg-[#2d2f31] transition text-red-400">Logout</a>
    </nav>
</div>

<!-- Main Content -->
<div class="ml-64 p-6">
    <div class="max-w-4xl">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Edit Listing #<?= $listing_id ?></h1>
            <a href="/LocalBazaar/public/admin/listings.php" class="text-primary hover:underline text-sm">Back to Listings</a>
        </div>

        <!-- Success / Error -->
        <?php if ($success): ?>
            <div class="bg-green-900 text-green-300 p-4 rounded-lg mb-6"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-900 text-red-300 p-4 rounded-lg mb-6"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="bg-[#1c1e21] rounded-xl p-6 space-y-6">
            <!-- Image Preview -->
            <div>
                <label class="form-label">Current Image</label>
                <img src="<?= $imagePath ?>" alt="Listing Image" class="w-48 h-48 object-cover rounded-lg border border-gray-700">
                <p class="text-xs text-gray-500 mt-2">Image editing coming soon.</p>
            </div>

            <!-- Edit Form -->
            <form method="POST" class="space-y-5">
                <!-- Title -->
                <div>
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($listing['title']) ?>" required class="form-input">
                </div>

                <!-- Price -->
                <div>
                    <label class="form-label">Price (₦)</label>
                    <input type="number" name="price" value="<?= $listing['price'] ?>" min="0" step="0.01" required class="form-input">
                </div>

                <!-- Condition -->
                <div>
                    <label class="form-label">Condition</label>
                    <select name="condition" required class="form-input">
                        <option value="new" <?= $listing['condition'] === 'new' ? 'selected' : '' ?>>New</option>
                        <option value="used" <?= $listing['condition'] === 'used' ? 'selected' : '' ?>>Used</option>
                        <option value="refurbished" <?= $listing['condition'] === 'refurbished' ? 'selected' : '' ?>>Refurbished</option>
                    </select>
                </div>

                <!-- Category -->
                <div>
                    <label class="form-label">Category</label>
                    <select name="category_id" required class="form-input">
                        <option value="">-- Select Category --</option>
                        <?php foreach ($catOptions as $id => $name): ?>
                            <option value="<?= $id ?>" <?= $id == $listing['category_id'] ? 'selected' : '' ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Description -->
                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="5" class="form-input"><?= htmlspecialchars($listing['description'] ?? '') ?></textarea>
                </div>

                <!-- Status -->
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="is_active" <?= $listing['is_active'] ? 'checked' : '' ?> class="w-5 h-5 text-primary bg-[#1c1e21] rounded focus:ring-primary">
                    <label for="is_active" class="text-sm font-medium text-gray-300">Active (Visible to users)</label>
                </div>

                <!-- Seller Info (Read-only) -->
                <div class="bg-[#2d2f31] p-4 rounded-lg">
                    <p class="text-sm text-gray-400">Seller: <span class="text-white font-medium"><?= htmlspecialchars($listing['seller_name']) ?></span></p>
                </div>

                <!-- Submit -->
                <div class="flex gap-3">
                    <button type="submit" class="bg-primary hover:bg-green-700 text-white font-medium py-2.5 px-6 rounded-lg transition">
                        Save Changes
                    </button>
                    <a href="/LocalBazaar/public/listing.php?id=<?= $listing_id ?>" target="_blank" class="bg-[#3a3b3c] hover:bg-[#4a4b4c] text-white font-medium py-2.5 px-6 rounded-lg transition">
                        View Live
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>