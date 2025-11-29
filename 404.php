<?php
http_response_code(404);
$page_title = "404 - LocalBazaar";
require_once __DIR__ . '/../src/includes/header.php';
?>

<div style="text-align: center; padding: 4rem 1rem;">
    <h1>404</h1>
    <p>Oops! The page you're looking for doesn't exist.</p>
    <a href="/" style="color: #27ae60; font-weight: bold;">← Back to Home</a>
</div>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>