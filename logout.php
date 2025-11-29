<?php
session_start();
session_destroy();
header("Location: /LocalBazaar/public/admin/login.php");
exit;
?>