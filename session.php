<?php
// src/auth/session.php

session_start();

function requireLogin() {
    if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
        header("Location: /LocalBazaar/public/auth/login.php");
        exit;
    }
}

// Optional: Debug (remove in production)
function debugSession() {
    echo "<pre>SESSION: " . print_r($_SESSION, true) . "</pre>";
}