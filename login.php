<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/auth/session.php';


$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!$email || !$password) {
        $errors[] = "Email and password required.";
    } else {
        $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            header("Location: /LocalBazaar/public/admin/dashboard.php");
            exit;
        } else {
            $errors[] = "Invalid admin credentials.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - LocalBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#27ae60',
                        'dark-bg': '#111',
                        'dark-card': '#1c1e21',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-[#1c1e21] rounded-xl shadow-xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Admin Panel</h1>
            <p class="text-gray-400">Sign in to manage LocalBazaar</p>
        </div>

        <?php if ($errors): ?>
            <div class="bg-red-900/50 border border-red-700 text-red-300 p-4 rounded-lg mb-4">
                <ul class="space-y-1">
                    <?php foreach ($errors as $e): ?>
                        <li>• <?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-2">Email</label>
                <input type="email" name="email" placeholder="admin@localbazaar.com"
                       class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Password</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-[#219653] text-white font-medium py-3 rounded-lg transition">
                Sign In
            </button>
        </form>
<p class="text-center text-gray-400 text-sm mt-6">
    First time? 
    <a href="/LocalBazaar/public/admin/register.php" class="text-primary hover:underline font-medium">
        Create Admin Account
    </a>
</p>
        <p class="text-center text-gray-400 text-sm mt-4">
            <a href="/LocalBazaar/public/auth/login.php" class="text-primary hover:underline">Back to User Login</a>
        </p>
    </div>
</body>
</html>