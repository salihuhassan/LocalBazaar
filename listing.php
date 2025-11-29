<?php 
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/auth/session.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid listing ID.");
}

$listing_id = (int)$_GET['id'];

// Fetch listing + distance
$stmt = $pdo->prepare("
    SELECT 
        l.*,
        u.name AS seller_name,
        loc.city, loc.state, loc.latitude, loc.longitude,
        ROUND(
            6371 * acos(
                cos(radians(4.9667)) * cos(radians(loc.latitude)) * 
                cos(radians(loc.longitude) - radians(8.3333)) + 
                sin(radians(4.9667)) * sin(radians(loc.latitude))
            ), 1
        ) AS distance_km
    FROM listings l
    JOIN users u ON l.user_id = u.id
    LEFT JOIN locations loc ON l.location_id = loc.id
    WHERE l.id = ? AND l.is_active = 1
");
$stmt->execute([$listing_id]);
$listing = $stmt->fetch();

if (!$listing) {
    die("Listing not found.");
}

// Fetch ALL images
$stmt = $pdo->prepare("SELECT path FROM listing_images WHERE listing_id = ? ORDER BY sort_order ASC");
$stmt->execute([$listing_id]);
$images = $stmt->fetchAll(PDO::FETCH_COLUMN);

$imagePaths = [];
foreach ($images as $img) {
    $path = str_starts_with($img, 'uploads/') ? $img : 'uploads/' . basename($img);
    $imagePaths[] = "/LocalBazaar/public/{$path}";
}

$totalImages = count($imagePaths);
$distance = $listing['distance_km'] ? round($listing['distance_km']) . ' km' : 'Nearby';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($listing['title']) ?> - LocalBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#27ae60',
                        'fb-blue': '#08df74ff',
                        'dark-bg': '#111',
                        'dark-card': '#1c1e21',
                        'dark-text': '#fff',
                    }
                }
            }
        }
    </script>
  <style>
    body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }

    /* ✅ Slideshow & Image Styling */
    .slideshow-container { 
        position: relative; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        background: black; 
        overflow: hidden;
    }

    .slide { 
        display: none; 
        align-items: center; 
        justify-content: center;
        width: 100%;
        height: 420px;
    }

    .slide.active { 
        display: flex; 
        animation: fade 0.5s;
    }

    /* ✅ Image size overrides Tailwind */
    .slide img.img {
        width: 30% !important;
        max-width: 700px;
        height: auto !important;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        display: block;
        margin: 0 auto;
        border-radius: 8px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.45);
    }

    /* ✅ Mobile View */
    @media (max-width: 768px) {
        .slide {
            height: auto;
            padding: 12px 0;
        }

        .slide img.img {
            width: 90% !important;
            max-width: none;
        }
    }

    /* ✅ Dots & Arrows */
    @keyframes fade { from { opacity: 0.4; } to { opacity: 1; } }
    .dots { position: absolute; bottom: 12px; left: 50%; transform: translateX(-50%); display: flex; gap: 6px; }
    .dot { width: 8px; height: 8px; background: rgba(255,255,255,0.5); border-radius: 50%; transition: all 0.3s; }
    .dot.active { background: white; width: 10px; height: 10px; }
    .prev, .next { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; user-select: none; }
    .prev { left: 12px; }
    .next { right: 12px; }
    .prev:hover, .next:hover { background: rgba(0,0,0,0.7); }

    /* ✅ Utility */
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

</head> 
<body class="min-h-screen flex flex-col">

<!-- Top Bar -->
<header class="bg-[#242526] px-4 py-3 flex items-center justify-between border-b border-gray-700 sticky top-0 z-50">
    <a href="/LocalBazaar/public/index.php" class="text-white">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-lg font-bold">Listing</h1>
    <button class="text-white">
        

    
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
        </svg>
    </button>
    
</header>

<!-- Main -->
<main class="flex-1">
    <!-- Slideshow -->
    <div class="slideshow-container bg-black">
        <?php if ($totalImages > 0): ?>
            <?php foreach ($imagePaths as $index => $path): ?>
                <div class="slide <?= $index === 0 ? 'active' : '' ?>">
                    <img 
    src="<?= htmlspecialchars($path) ?>" 
    alt="<?= htmlspecialchars($listing['title']) ?>"
    class="w-full img media-resize mx-auto"
    loading="lazy"
/>
                </div>
            <?php endforeach; ?>

            <!-- Navigation Arrows -->
            <?php if ($totalImages > 1): ?>
               

                <!-- Dots -->
                <div class="dots">
                    <?php for ($i = 0; $i < $totalImages; $i++): ?>
                        <span class="dot <?= $i === 0 ? 'active' : '' ?>" onclick="currentSlide(<?= $i ?>)"></span>
                    <?php endfor; ?>
                </div>

                <!-- Counter -->
                <div class="absolute bottom-3 right-3 bg-black/60 text-white px-2.5 py-1 rounded-full text-xs font-medium backdrop-blur-sm">
                    <span id="current-slide">1</span> / <?= $totalImages ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <img src="/LocalBazaar/public/assets/no-image.png" alt="No image" class="w-full img ">
        <?php endif; ?>
    </div>

    <!-- Details -->
    <div class="p-4 space-y-4 bg-[#1c1e21]">
        <!-- Title & Price -->
        <div>
            <h1 class="text-xl font-bold line-clamp-2"><?= htmlspecialchars($listing['title']) ?></h1>
            <p class="text-3xl font-bold text-primary mt-1">₦<?= number_format($listing['price']) ?></p>
        </div>

        <!-- Location -->
        <div class="flex items-center gap-2 text-sm text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Nearby • <?= $distance ?></span>
        </div>

        <!-- Seller -->
        <div class="flex items-center gap-3 pt-3 border-t border-gray-700">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center text-white font-bold text-sm">
                <?= strtoupper(substr($listing['seller_name'], 0, 2)) ?>
            </div>
            <div>
                <p class="text-sm font-medium"><?= htmlspecialchars($listing['seller_name']) ?></p>
                <p class="text-xs text-gray-400">Seller</p>
            </div>
        </div>

        <!-- Description -->
        <?php if (!empty(trim($listing['description']))): ?>
            <div class="pt-3 border-t border-gray-700">
                <p class="text-sm text-gray-300 whitespace-pre-wrap leading-relaxed">
                    <?= nl2br(htmlspecialchars($listing['description'])) ?>
                </p>
            </div>
        <?php endif; ?>

        <!-- Condition -->
        <div class="flex items-center gap-2 text-sm">
            <span class="text-gray-400">Condition:</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-medium 
                <?= $listing['condition'] === 'new' ? 'bg-green-900 text-green-300' : 
                   ($listing['condition'] === 'used' ? 'bg-yellow-900 text-yellow-300' : 'bg-blue-900 text-blue-300') ?>">
                <?= ucfirst($listing['condition']) ?>
            </span>
        </div>
    </div>
</main>


<!-- Fixed Bottom Bar -->
<div class="fixed bottom-0 left-0 right-0 bg-[#242526] p-4 border-t border-gray-700">
    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="/LocalBazaar/public/auth/login.php" class="block text-center bg-fb-blue hover:bg-[#166fe5] text-white font-medium py-3 px-6 rounded-full transition">
            Login to Message
        </a>

    <?php elseif ($_SESSION['user_id'] == $listing['user_id']): ?>
        <div class="text-center text-gray-400 py-3 text-sm">
            This is your listing
        </div>

    <?php else: ?>
        <!-- Hidden quick-send form (submits default message) -->
        <form id="quick-send-form" action="/LocalBazaar/public/messages/start_thread.php" method="POST" class="hidden">
            <input type="hidden" name="listing_id" value="<?= $listing['id'] ?>">
            <input type="hidden" name="seller_id" value="<?= $listing['user_id'] ?>">
            <input type="hidden" name="initial_message" 
                   value="Hi <?= htmlspecialchars($listing['seller_name']) ?>, is this still available?">
        </form>

        <!-- Visible UI: Custom input + Quick Send Button -->
        <div class="flex gap-2 items-center">
            <input 
                type="text" 
                id="message-input"
                placeholder="Hi <?= htmlspecialchars($listing['seller_name']) ?>, is this still available?" 
                class="flex-1 bg-[#3a3b3c] text-white px-4 py-3 rounded-full text-sm placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-fb-blue"
                autocomplete="off"
            >

            <!-- QUICK SEND BUTTON (Marketplace style) -->
            <button 
                type="button"
                onclick="quickSend()"
                class="bg-fb-blue hover:bg-[#166fe5] text-white font-medium px-6 py-3 rounded-full transition whitespace-nowrap text-sm"
            >
                Send
            </button>
        </div>

        <!-- Normal custom message form (hidden, but used when typing + Enter) -->
        <form id="custom-form" action="/LocalBazaar/public/messages/start_thread.php" method="POST" class="hidden">
            <input type="hidden" name="listing_id" value="<?= $listing['id'] ?>">
            <input type="hidden" name="seller_id" value="<?= $listing['user_id'] ?>">
            <input type="hidden" name="initial_message" id="custom-message-field">
        </form>
    <?php endif; ?>
</div>


<script>
let currentIndex = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
const counter = document.getElementById('current-slide');
let autoPlayInterval;

function showSlide(index) {
    if (index >= slides.length) index = 0;
    if (index < 0) index = slides.length - 1;

    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
    counter.textContent = index + 1;
    currentIndex = index;
}

function changeSlide(direction) {
    showSlide(currentIndex + direction);
    resetAutoPlay();
}

function currentSlide(index) {
    showSlide(index);
    resetAutoPlay();
}

function resetAutoPlay() {
    clearInterval(autoPlayInterval);
    if (slides.length > 1) {
        autoPlayInterval = setInterval(() => changeSlide(1), 5000);
    }
}

// Touch swipe support
let touchStartX = 0;
let touchEndX = 0;

document.querySelector('.slideshow-container').addEventListener('touchstart', e => {
    touchStartX = e.changedTouches[0].screenX;
});

document.querySelector('.slideshow-container').addEventListener('touchend', e => {
    touchEndX = e.changedTouches[0].screenX;
    if (touchStartX - touchEndX > 50) changeSlide(1);
    if (touchEndX - touchStartX > 50) changeSlide(-1);
});

// Initialize
if (slides.length > 0) {
    showSlide(0);
    if (slides.length > 1) {
        autoPlayInterval = setInterval(() => changeSlide(1), 5000);
    }
}
</script>

<script>
function quickSend() {
    const input = document.getElementById('message-input');
    const message = input.value.trim();

    // If user typed something → use it; else → use default
    const finalMessage = message || "Hi <?= htmlspecialchars(addslashes($listing['seller_name'])) ?>, is this still available?";

    // Set value in hidden custom form
    document.getElementById('custom-message-field').value = finalMessage;

    // Submit the custom form → goes to start_thread.php → redirects to chat.php
    document.getElementById('custom-form').submit();
}

// Allow pressing Enter in input
document.getElementById('message-input')?.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        quickSend();
    }
});
</script>

</body>
</html>