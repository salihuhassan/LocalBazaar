<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/auth/session.php';

header('Content-Type: application/json');

$query = trim($_GET['q'] ?? '');
if (strlen($query) < 2) {
    echo json_encode(['results' => []]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT l.id, l.title, l.price, li.path AS image,
           loc.city, loc.state,
           ROUND(6371 * acos(cos(radians(4.9667)) * cos(radians(loc.latitude)) * cos(radians(loc.longitude) - radians(8.3333)) + sin(radians(4.9667)) * sin(radians(loc.latitude))), 1) AS distance_km
    FROM listings l
    LEFT JOIN listing_images li ON l.id = li.listing_id AND li.sort_order = (SELECT MIN(sort_order) FROM listing_images WHERE listing_id = l.id)
    LEFT JOIN locations loc ON l.location_id = loc.id
    WHERE l.is_active = 1
      AND (l.title LIKE ? OR loc.city LIKE ? OR loc.state LIKE ?)
    ORDER BY 
        CASE WHEN l.title LIKE ? THEN 0 ELSE 1 END,
        l.created_at DESC
    LIMIT 10
");

$like = "%{$query}%";
$stmt->execute([$like, $like, $like, $like]);
$results = $stmt->fetchAll();

echo json_encode(['results' => $results]);