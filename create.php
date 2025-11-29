<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/auth/session.php';

// === FORCE LOGIN + VALIDATE USER ===
requireLogin();

if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
    header("Location: /LocalBazaar/public/auth/login.php?error=session");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Verify user exists in DB
$stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
$stmt->execute([$user_id]);

if (!$stmt->fetch()) {
    session_destroy();
    header("Location: /LocalBazaar/public/auth/login.php?error=invalid_user");
    exit;
}
// === END SAFETY ===

$errors = [];
$success = '';

// Auto-insert categories
$pdo->exec("
    INSERT IGNORE INTO categories (id, name, slug) VALUES
    (1, 'Phones & Tablets', 'phones-tablets'),
    (2, 'Electronics', 'electronics'),
    (3, 'Fashion & Beauty', 'fashion-beauty'),
    (4, 'Home & Furniture', 'home-furniture'),
    (5, 'Vehicles', 'vehicles'),
    (6, 'Real Estate', 'real-estate'),
    (7, 'Jobs', 'jobs'),
    (8, 'Computers & Accessories', 'computers-accessories'),
    (9, 'Sports & Fitness', 'sports-fitness'),
    (10, 'Food & Groceries', 'food-groceries')
");



// Fetch data
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll();
$locations  = $pdo->query("SELECT id, city FROM locations WHERE state='Cross River' ORDER BY city ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = $_POST['price'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $condition   = $_POST['condition'] ?? '';
    $location_id = !empty($_POST['location_id']) ? $_POST['location_id'] : null;

    // === VALIDATION ===
    if (!$title) $errors[] = "Title is required.";
    if (!$price || !is_numeric($price) || $price <= 0) $errors[] = "Enter a valid price.";
    if (!$category_id || !is_numeric($category_id)) $errors[] = "Select a valid category.";
    if (!in_array($condition, ['new', 'used', 'refurbished'])) $errors[] = "Select item condition.";
    if (!empty($_FILES['images']['name'][0]) && count($_FILES['images']['name']) > 5) {
        $errors[] = "Maximum 5 images allowed.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO listings (user_id, category_id, title, description, price, `condition`, location_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$user_id, $category_id, $title, $description, $price, $condition, $location_id]);
            $listing_id = $pdo->lastInsertId();

            // === IMAGE UPLOAD ===
            $uploadDir = __DIR__ . '/../../public/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            if (!empty($_FILES['images']['name'][0])) {
                foreach ($_FILES['images']['name'] as $key => $name) {
                    if ($_FILES['images']['error'][$key] === 0) {
                        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                            $filename = uniqid('img_', true) . '.' . $ext;
                            $target = $uploadDir . $filename;
                            if (move_uploaded_file($_FILES['images']['tmp_name'][$key], $target)) {
                                $pdo->prepare("
                                    INSERT INTO listing_images (listing_id, path, sort_order)
                                    VALUES (?, ?, ?)
                                ")->execute([$listing_id, 'uploads/' . $filename, $key]);
                            }
                        }
                    }
                }
            }

            $success = "Listing created! <a href='/LocalBazaar/public/listing.php?id=$listing_id' class='underline hover:text-primary'>View it</a>";

        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell Item</title>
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
        .preview-img { aspect-ratio: 1; object-fit: cover; border-radius: 0.5rem; }
    </style>
</head>
<body class="min-h-screen">

<!-- Header -->
<header class="bg-[#242526] border-b border-gray-700 px-4 py-3 flex items-center gap-3 sticky top-0 z-50">
    <a href="/LocalBazaar/public/index.php" class="text-white">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-xl font-bold">Sell Item</h1>
</header>

<!-- Main -->
<main class="px-4 py-6 max-w-2xl mx-auto">
    <div class="bg-[#1c1e21] rounded-xl p-5 space-y-6">

        <!-- Success -->
        <?php if ($success): ?>
            <div class="bg-green-900/50 border border-green-700 text-green-300 p-4 rounded-lg text-sm leading-relaxed">
                Checkmark <?= $success ?>
            </div>
        <?php endif; ?>

        <!-- Errors -->
        <?php if ($errors): ?>
            <div class="bg-red-900/50 border border-red-700 text-red-300 p-4 rounded-lg text-sm">
                <ul class="space-y-1">
                    <?php foreach ($errors as $e): ?>
                        <li>• <?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" enctype="multipart/form-data" class="space-y-5">
            
            <!-- Title -->
            <div>
                <label class="block text-sm font-medium mb-2">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" placeholder="e.g. iPhone 13 Pro Max 256GB"
                       value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                       class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm placeholder-gray-500"
                       required>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium mb-2">Description <span class="text-gray-500">(optional)</span></label>
                <textarea name="description" rows="4" placeholder="Battery health, scratches, accessories..."
                          class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm resize-none placeholder-gray-500"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>

            <!-- Price & Condition -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Price (₦) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" step="0.01" min="1" placeholder="250000"
                           value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
                           class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm"
                           required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Condition <span class="text-red-500">*</span></label>
                    <select name="condition" class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm" required>
                        <option value="">Select</option>
                        <option value="new" <?= ($_POST['condition'] ?? '') == 'new' ? 'selected' : '' ?>>New</option>
                        <option value="used" <?= ($_POST['condition'] ?? '') == 'used' ? 'selected' : '' ?>>Used</option>
                        <option value="refurbished" <?= ($_POST['condition'] ?? '') == 'refurbished' ? 'selected' : '' ?>>Refurbished</option>
                    </select>
                </div>
            </div>

            <!-- Category & Location -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Category <span class="text-red-500">*</span></label>
                    <select name="category_id" class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm" required>
                        <option value="">Choose</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Location</label>
                    <select name="location_id" class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                        <option value="">Any LGA</option>
                        <?php foreach ($locations as $loc): ?>
                            <option value="<?= $loc['id'] ?>" <?= ($_POST['location_id'] ?? '') == $loc['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($loc['city']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Images -->
            <div>
                <label class="block text-sm font-medium mb-2">Photos (up to 5)</label>
                <input type="file" name="images[]" multiple accept="image/*" id="image-input"
                       class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-[#219653]">
                <p class="text-xs text-gray-500 mt-1">JPG, PNG, WEBP, GIF</p>
                <div id="image-preview" class="mt-3 grid grid-cols-5 gap-2"></div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-primary hover:bg-[#219653] text-white font-bold py-3 rounded-full transition transform hover:scale-105">
                    Post Listing
                </button>
                <a href="/LocalBazaar/public/index.php" class="flex-1 text-center bg-[#3a3b3c] hover:bg-[#2d2f31] text-white font-medium py-3 rounded-full transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</main>

<script>
document.getElementById('image-input').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    const files = Array.from(e.target.files).slice(0, 5);
    if (files.length === 0) return;

    files.forEach((file, i) => {
        if (file.type.match('image.*')) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                const div = document.createElement('div');
                div.className = 'relative group';
                div.innerHTML = `
                    <img src="${evt.target.result}" class="w-full preview-img">
                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 rounded-lg flex items-center justify-center transition">
                        <span class="text-white text-xs font-medium truncate px-1">${file.name}</span>
                    </div>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>

</body>
</html>