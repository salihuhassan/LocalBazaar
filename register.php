<?php
require_once __DIR__ . '/../../src/config/database.php';

$errors = [];
$success = '';

// Prevent multiple admin registrations
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
$admin_exists = $stmt->fetchColumn() > 0;

if ($admin_exists) {
    die("Admin already exists. Contact your administrator.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (!$name || !$email || !$password) {
        $errors[] = "Name, email, and password are required.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = "Email already registered.";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, phone, password, role, email_verified_at, created_at, updated_at)
            VALUES (?, ?, ?, ?, 'admin', NOW(), NOW(), NOW())
        ");
        $stmt->execute([$name, $email, $phone, $hashed_password]);

        $success = "Admin registered successfully! You can now log in.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin - LocalBazaar</title>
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
            <h1 class="text-3xl font-bold text-white mb-2">Create Admin Account</h1>
            <p class="text-gray-400">Set up your admin panel</p>
        </div>

        <?php if ($success): ?>
            <div class="bg-green-900/50 border border-green-700 text-green-300 p-4 rounded-lg mb-4 text-center">
                <?= $success ?>
                <p class="mt-2">
                    <a href="/LocalBazaar/public/admin/login.php" class="text-primary hover:underline font-medium">
                        Go to Login →
                    </a>
                </p>
            </div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="bg-red-900/50 border border-red-700 text-red-300 p-4 rounded-lg mb-4">
                <ul class="space-y-1">
                    <?php foreach ($errors as $e): ?>
                        <li>• <?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-2">Full Name</label>
                <input type="text" name="name" placeholder="John Doe"
                       class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" 
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Email</label>
                <input type="email" name="email" placeholder="admin@localbazaar.com"
                       class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" 
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Phone (Optional)</label>
                <input type="text" name="phone" placeholder="+234 800 000 0000"
                       class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" 
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Password</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="••••••••"
                       class="w-full bg-[#3a3b3c] text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" required>
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-[#219653] text-white font-medium py-3 rounded-lg transition">
                Create Admin Account
            </button>
        </form>

        <p class="text-center text-gray-400 text-sm mt-6">
            Already have an admin? 
            <a href="/LocalBazaar/public/admin/login.php" class="text-primary hover:underline">Login here</a>
        </p>
        <?php endif; ?>
    </div>
</body>
</html>