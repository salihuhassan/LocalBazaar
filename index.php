<?php

require_once __DIR__ . '/includes/header.php';

// Re-include if needed (safe to have)
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/auth/session.php';

// === FILTERS ===
$selected_category    = $_GET['category'] ?? '';
$selected_subcategory = $_GET['sub'] ?? '';
$sort                 = $_GET['sort'] ?? 'newest';

// === BUILD WHERE CLAUSE ===
$where = "WHERE l.is_active = 1";
$params = [];

if ($selected_category) {
    if ($selected_subcategory) {
        $where .= " AND c.slug = ?";
        $params[] = $selected_subcategory;
    } else {
        $where .= " AND (c.slug = ? OR c.parent_id = (SELECT id FROM categories WHERE slug = ?))";
        $params[] = $selected_category;
        $params[] = $selected_category;
    }
}

// === SORT ===
$orderBy = match ($sort) {
    'price_asc'  => "ORDER BY l.price ASC",
    'price_desc' => "ORDER BY l.price DESC",
    default      => "ORDER BY l.created_at DESC"
};

// === FETCH LISTINGS ===
$stmt = $pdo->prepare("
    SELECT l.id, l.title, l.price, l.condition, li.path AS image,
           loc.city, loc.state, c.name AS category_name,
           ROUND(6371 * acos(cos(radians(4.9667)) * cos(radians(loc.latitude)) * 
           cos(radians(loc.longitude) - radians(8.3333)) + 
           sin(radians(4.9667)) * sin(radians(loc.latitude))), 1) AS distance_km
    FROM listings l
    LEFT JOIN listing_images li ON l.id = li.listing_id AND li.sort_order = (SELECT MIN(sort_order) FROM listing_images WHERE listing_id = l.id)
    LEFT JOIN locations loc ON l.location_id = loc.id
    JOIN categories c ON l.category_id = c.id
    $where
    $orderBy
    LIMIT 20
");
$stmt->execute($params);
$listings = $stmt->fetchAll();
?>

<main class="px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-white">
            <?php
            if ($selected_subcategory) {
                $stmt = $pdo->prepare("SELECT name FROM categories WHERE slug = ?");
                $stmt->execute([$selected_subcategory]);
                echo htmlspecialchars($stmt->fetchColumn() ?: ucfirst($selected_subcategory));
            } elseif ($selected_category) {
                $stmt = $pdo->prepare("SELECT name FROM categories WHERE slug = ?");
                $stmt->execute([$selected_category]);
                echo htmlspecialchars($stmt->fetchColumn() ?: ucfirst(str_replace(['-', '_'], ' ', $selected_category)));
            } else {
                echo "Today's picks";
            }
            ?>
        </h2>
        <div class="flex items-center gap-1 text-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="7"/>
                <path d="M12 8v4l3 3"/>
            </svg>
            <span class="text-sm">Calabar • 25 km</span>
        </div>
    </div>

    <?php if (empty($listings)): ?>
        <div class="text-center py-12">
            <p class="text-gray-400 mb-4">No listings in this category yet.</p>
            <a href="/LocalBazaar/public/listings/create.php" class="bg-primary text-white px-6 py-3 rounded-full font-medium">
                Sell Something
            </a>
        </div>
    <?php else: ?>
        <!-- 3D Animated Card Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            <?php foreach ($listings as $l): 
                $img = $l['image'] ? "/LocalBazaar/public/{$l['image']}" : '/LocalBazaar/public/assets/no-image.png';
                $distance = $l['distance_km'] ? round($l['distance_km']) . ' km' : 'Nearby';
            ?>
                <!-- CHANGE: Added z-0 -->
                <a href="/LocalBazaar/public/listing.php?id=<?= $l['id'] ?>" class="card-link group z-0">
                    <div class="card relative w-full h-80 bg-[#232323] rounded-2xl overflow-hidden shadow-2xl transition-all duration-500 hover:shadow-primary/50">
                        <!-- Animated Background Circle -->
                        <div class="circle"></div>

                        <!-- Brand Watermark -->
                        <div class="watermark">LocalBazaar</div>

                        <!-- Image Box -->
                        <div class="imgBx">
                            <img src="<?= $img ?>" alt="<?= htmlspecialchars($l['title']) ?>" class="shoe-img">
                        </div>

                        <!-- Content Box -->
                        <div class="contentBx">
                            <h2 class="text-lg font-bold text-white mb-1"><?= htmlspecialchars($l['title']) ?></h2>
                            <div class="price text-2xl font-extrabold text-primary mb-2">₦<?= number_format($l['price']) ?></div>
                            <div class="location text-xs text-gray-400 flex items-center justify-center gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                <span><?= $distance ?></span>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<!-- === 3D CARD STYLES === -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

* { box-sizing: border-box; }

.card-link {
    perspective: 1000px;
    display: block;
    text-decoration: none;
}

.card {
    position: relative;
    width: 100%;
    height: 320px;
    background: #232323;
    border-radius: 20px;
    overflow: hidden;
    transform-style: preserve-3d;
    transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.card:hover {
    transform: translateY(-10px) rotateX(5deg);
    box-shadow: 0 30px 60px rgba(39, 174, 96, 0.3);
}

.card .circle {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #27ae60, #1d8348);
    clip-path: circle(120px at 80% 20%);
    transition: 0.6s ease-in-out;
    z-index: 1;
}

.card:hover .circle {
    clip-path: circle(300px at 80% -20%);
}

.card .watermark {
    position: absolute;
    top: 30%;
    left: -15%;
    font-size: 7em;
    font-weight: 800;
    font-style: italic;
    color: rgba(255, 255, 255, 0.04);
    transform: rotate(-30deg);
    z-index: 2;
    pointer-events: none;
}

.card .imgBx {
    position: absolute;
    top: 60%;
    transform: translateY(-50%);
    width: 90%;
    height: 100%;
    z-index: 10;
    transition: 0.6s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card:hover .imgBx {
    top: 0;
    transform: translateY(-30%);
}

.card .imgBx .shoe-img {
    position: relative;
    width: 70%;
    max-width: 240px;
    transform: translate(-50%, -50%) rotate(-15deg) scale(1);
    left: 30%;
    transition: 0.6s;
    filter: drop-shadow(0 10px 20px rgba(0,0,0,0.4));
}

.card:hover .imgBx .shoe-img {
    transform: translate(-50%, -50%) rotate(-25deg) scale(1.1);
}

.card .contentBx {
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 100px;
    text-align: center;
    transition: 0.8s;
    z-index: 9;
    padding: 16px;
    background: linear-gradient(transparent, rgba(35, 35, 35, 0.95));
}

.card:hover .contentBx {
    height: 180px;
}

.card .contentBx h2 {
    position: relative;
    font-weight: 600;
    letter-spacing: 1px;
    color: #fff;
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.2;
    display: -webkit-box;
    -webkit-line-clamp: 2w;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.card .contentBx .price {
    font-size: 1.6rem;
    font-weight: 800;
    color: #27ae60;
    margin: 8px 0;
    letter-spacing: 1px;
}

.card .contentBx .location {
    opacity: 0;
    transform: translateY(20px);
    transition: 0.5s;
    transition-delay: 0.3s;
}

.card:hover .contentBx .location {
    opacity: 1;
    transform: translateY(0);
}

/* Responsive Adjustments */
@media (max-width: 640px) {
    .card { height: 280px; }
    .card .contentBx h2 { font-size: 0.8rem; }
    .card .contentBx .price { font-size: 1.4rem; }
    .card .imgBx .shoe-img { width: 65%; }
}
</style>

<?php include __DIR__ . '/../src/includes/footer.php'; ?>
</body>
</html>