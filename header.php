 <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#27ae60',
                        'fb-blue': '#1877f2',
                        'dark-bg': '#111',
                        'dark-card': '#1c1e21',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #111; color: #e4e6eb; }
        .listing-img { aspect-ratio: 1; object-fit: cover; }
        .avatar-img { aspect-ratio: 1; object-fit: cover; }
        .search-results { max-height: 70vh; overflow-y: auto; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="min-h-screen">

<!-- Header -->
<header class="bg-[#242526] border-b border-gray-700 px-4 py-3 flex items-center justify-between sticky top-0 z-50">
    <h1 class="text-2xl font-bold text-white">LocalBazaar</h1>

    <!-- Search Bar -->
    <div class="relative flex-1 max-w-md mx-4">
        <input 
            type="text" 
            id="search-input"
            placeholder="Search LocalBazaar" 
            class="w-full bg-[#3a3b3c] text-white pl-10 pr-4 py-2 rounded-full focus:outline-none focus:ring-2 focus:ring-primary text-sm"
            autocomplete="off"
        >
        <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>

        <!-- Live Results Dropdown -->
        <div id="search-results" class="absolute top-full left-0 right-0 mt-1 bg-[#1c1e21] rounded-lg shadow-xl overflow-hidden hidden z-50">
            <div class="p-2 text-center text-gray-400 text-sm">Type to search...</div>
        </div>
    </div>

    <!-- Right Icons -->
    <div class="flex items-center gap-3">
       

        <!-- Profile Picture -->
        <a href="/LocalBazaar/public/auth/profile.php" class="block">
            <div class="w-9 h-9 rounded-full overflow-hidden border-2 border-transparent hover:border-primary transition">
                <?php if ($user_avatar): ?>
                    <img src="/LocalBazaar/public/<?= htmlspecialchars($user_avatar) ?>" alt="Profile" class="w-full h-full avatar-img">
                <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center text-white font-bold text-sm">
                        <?= $user_name_initials ?>
                    </div>
                <?php endif; ?>
            </div>
        </a>

        <!-- Messages -->
        <a href="/LocalBazaar/public/messages/inbox.php" class="relative text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <?php if ($unread_count > 0): ?>
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                    <?= $unread_count > 99 ? '99+' : $unread_count ?>
                </span>
            <?php endif; ?>
        </a>
    </div>
</header>