<?php
require_once 'includes/auth_check.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$username = $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reellist - Katalog Drama China</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Inter', sans-serif;
            --color-primary: #3b82f6;        /* ← BIRU */
            --color-primary-dark: #2563eb;   /* ← BIRU TUA */
            --color-dark: #0f172a;
            --color-dark-card: #1e293b;
            --color-dark-hover: #334155;
            --color-dark-border: #334155;
            --color-text-primary: #f1f5f9;
            --color-text-secondary: #94a3b8;
            --color-text-muted: #64748b;
            --color-accent: #f59e0b;
        }
    </style>
    <style>
        /* Hide scrollbar but keep functionality */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Card hover effect */
        .drama-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .drama-card:hover { transform: translateY(-4px); }

        /* Poster aspect ratio */
        .poster-ratio { aspect-ratio: 2/3; }

        /* Line clamp */
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

        /* Skeleton loading */
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        .skeleton {
            background: linear-gradient(90deg, #262626 25%, #333333 50%, #262626 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
    </style>
</head>
<body class="bg-dark font-sans text-text-primary min-h-screen">

    <!-- ========== NAVBAR ========== -->
    <nav class="sticky top-0 z-50 bg-dark/95 backdrop-blur-md border-b border-dark-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="dashboard.php" class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-primary rounded-lg flex items-center justify-center">
                        <i class="fas fa-play text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-white tracking-tight">Reellist</span>
                </a>

                <!-- Search Bar (Desktop) -->
                <div class="hidden md:flex flex-1 max-w-md mx-8">
                    <form action="search.php" method="GET" class="relative w-full">
                        <input type="text" name="q" id="searchInput" placeholder="Cari drama China..." 
                            class="w-full bg-dark-card border border-dark-border rounded-xl py-2.5 pl-11 pr-4 text-sm text-text-primary placeholder-text-muted focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                        <button type="submit" class="absolute left-4 top-1/2 -translate-y-1/2 text-text-muted text-sm hover:text-white transition-colors">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Right Side -->
                <div class="flex items-center gap-3">
                    <!-- Search Icon (Mobile) -->
                    <button id="mobileSearchBtn" class="md:hidden w-9 h-9 rounded-lg bg-dark-card flex items-center justify-center text-text-secondary hover:text-white transition-colors">
                        <i class="fas fa-search text-sm"></i>
                    </button>

                    <!-- Watchlist -->
                    <a href="watchlist.php" class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-lg bg-dark-card text-text-secondary hover:text-white hover:bg-dark-hover transition-colors text-sm">
                        <i class="fas fa-bookmark text-sm"></i>
                        <span>Watchlist</span>
                    </a>

                    <!-- Profile Dropdown -->
                    <div class="relative" id="profileDropdown">
                        <button id="profileBtn" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-dark-card hover:bg-dark-hover transition-colors">
                            <div class="w-7 h-7 rounded-full bg-primary/20 flex items-center justify-center">
                                <i class="fas fa-user text-primary text-xs"></i>
                            </div>
                            <span class="text-sm font-medium text-text-secondary hidden sm:inline"><?php echo e($username); ?></span>
                            <i class="fas fa-chevron-down text-text-muted text-xs ml-1"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="profileMenu" class="hidden absolute right-0 mt-2 w-48 bg-dark-card border border-dark-border rounded-xl shadow-xl overflow-hidden">
                            <div class="px-4 py-3 border-b border-dark-border">
                                <p class="text-sm font-medium text-white"><?php echo e($username); ?></p>
                                <p class="text-xs text-text-muted">Member</p>
                            </div>
                            <a href="profile.php" class="flex items-center gap-3 px-4 py-2.5 text-sm text-text-secondary hover:text-white hover:bg-dark-hover transition-colors">
                                <i class="fas fa-user-circle w-4"></i> Profil
                            </a>
                            <a href="watchlist.php" class="flex items-center gap-3 px-4 py-2.5 text-sm text-text-secondary hover:text-white hover:bg-dark-hover transition-colors sm:hidden">
                                <i class="fas fa-bookmark w-4"></i> Watchlist
                            </a>
                            <div class="border-t border-dark-border"></div>
                            <a href="api/logout.php" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors">
                                <i class="fas fa-sign-out-alt w-4"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Search (Hidden by default) -->
            <div id="mobileSearch" class="hidden md:hidden pb-3">
                <form action="search.php" method="GET" class="relative">
                    <input type="text" name="q" id="mobileSearchInput" placeholder="Cari drama China..." 
                        class="w-full bg-dark-card border border-dark-border rounded-xl py-2.5 pl-11 pr-4 text-sm text-text-primary placeholder-text-muted focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                    <button type="submit" class="absolute left-4 top-1/2 -translate-y-1/2 text-text-muted text-sm hover:text-white transition-colors">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- ========== MAIN CONTENT ========== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <!-- Welcome Banner -->
        <div class="mb-8 rounded-2xl bg-gradient-to-r from-primary/20 via-dark-card to-dark-card border border-dark-border p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-white mb-1">Selamat datang, <?php echo e($username); ?>! 👋</h1>
                    <p class="text-text-secondary text-sm sm:text-base">Jelajahi koleksi drama China terbaik dan kelola watchlist-mu.</p>
                </div>
                <div class="flex items-center gap-2 bg-dark/50 rounded-xl px-4 py-2 border border-dark-border">
                    <i class="fas fa-fire text-primary"></i>
                    <span class="text-sm text-text-secondary"><span id="totalDrama" class="text-white font-semibold">0</span> drama tersedia</span>
                </div>
            </div>
        </div>

        <!-- ========== POPULER (Horizontal Scroll) ========== -->
        <section class="mb-10">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-6 bg-primary rounded-full"></div>
                    <h2 class="text-xl font-bold text-white">🔥 Populer</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button id="scrollPopularLeft" class="w-8 h-8 rounded-lg bg-dark-card border border-dark-border flex items-center justify-center text-text-secondary hover:text-white hover:border-primary transition-colors">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </button>
                    <button id="scrollPopularRight" class="w-8 h-8 rounded-lg bg-dark-card border border-dark-border flex items-center justify-center text-text-secondary hover:text-white hover:border-primary transition-colors">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>

            <div id="popularContainer" class="flex gap-4 overflow-x-auto hide-scrollbar pb-2">
                <!-- Loading Skeleton -->
                <div class="flex gap-4">
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== TERBARU (Horizontal Scroll) ========== -->
        <section class="mb-10">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-6 bg-accent rounded-full"></div>
                    <h2 class="text-xl font-bold text-white">✨ Terbaru</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button id="scrollLatestLeft" class="w-8 h-8 rounded-lg bg-dark-card border border-dark-border flex items-center justify-center text-text-secondary hover:text-white hover:border-accent transition-colors">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </button>
                    <button id="scrollLatestRight" class="w-8 h-8 rounded-lg bg-dark-card border border-dark-border flex items-center justify-center text-text-secondary hover:text-white hover:border-accent transition-colors">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>

            <div id="latestContainer" class="flex gap-4 overflow-x-auto hide-scrollbar pb-2">
                <!-- Loading Skeleton -->
                <div class="flex gap-4">
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                    <div class="flex-shrink-0 w-40 sm:w-48">
                        <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                        <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                        <div class="h-3 rounded skeleton w-1/2"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== SEMUA DRAMA (Grid) ========== -->
        <section class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-6 bg-emerald-500 rounded-full"></div>
                    <h2 class="text-xl font-bold text-white">📺 Semua Drama</h2>
                </div>

                <!-- Filter & Sort -->
                <div class="flex items-center gap-2">
                    <select id="sortSelect" class="bg-dark-card border border-dark-border rounded-lg px-3 py-2 text-sm text-text-secondary focus:outline-none focus:border-primary">
                        <option value="rating">Rating Tertinggi</option>
                        <option value="latest">Terbaru</option>
                        <option value="az">A-Z</option>
                        <option value="episodes">Episode Terbanyak</option>
                    </select>
                </div>
            </div>

            <div id="allDramaGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                <!-- Loading Skeleton Grid -->
                <div class="flex-shrink-0">
                    <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                    <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                    <div class="h-3 rounded skeleton w-1/2"></div>
                </div>
                <div class="flex-shrink-0">
                    <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                    <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                    <div class="h-3 rounded skeleton w-1/2"></div>
                </div>
                <div class="flex-shrink-0">
                    <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                    <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                    <div class="h-3 rounded skeleton w-1/2"></div>
                </div>
                <div class="flex-shrink-0">
                    <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                    <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                    <div class="h-3 rounded skeleton w-1/2"></div>
                </div>
                <div class="flex-shrink-0">
                    <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                    <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                    <div class="h-3 rounded skeleton w-1/2"></div>
                </div>
                <div class="flex-shrink-0">
                    <div class="poster-ratio rounded-xl skeleton mb-2"></div>
                    <div class="h-4 rounded skeleton w-3/4 mb-1"></div>
                    <div class="h-3 rounded skeleton w-1/2"></div>
                </div>
            </div>

            <!-- No Results -->
            <div id="noResults" class="hidden text-center py-16">
                <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-dark-card flex items-center justify-center">
                    <i class="fas fa-search text-3xl text-text-muted"></i>
                </div>
                <h3 class="text-lg font-semibold text-white mb-1">Tidak ditemukan</h3>
                <p class="text-text-secondary text-sm">Coba kata kunci lain atau ubah filter pencarian.</p>
            </div>
        </section>
    </main>

    <!-- ========== FOOTER ========== -->
    <footer class="border-t border-dark-border mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-primary rounded-lg flex items-center justify-center">
                        <i class="fas fa-play text-white text-xs"></i>
                    </div>
                    <span class="font-bold text-white">Reellist</span>
                </div>
                <p class="text-text-muted text-sm">Katalog Drama China &copy; 2026</p>
            </div>
        </div>
    </footer>

    <script>
    // ==========================================
    // DASHBOARD JAVASCRIPT
    // ==========================================

    // Profile Dropdown
    const profileBtn = document.getElementById('profileBtn');
    const profileMenu = document.getElementById('profileMenu');

    profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        profileMenu.classList.toggle('hidden');
    });

    document.addEventListener('click', () => {
        profileMenu.classList.add('hidden');
    });

    // Mobile Search Toggle
    const mobileSearchBtn = document.getElementById('mobileSearchBtn');
    const mobileSearch = document.getElementById('mobileSearch');

    mobileSearchBtn.addEventListener('click', () => {
        mobileSearch.classList.toggle('hidden');
        if (!mobileSearch.classList.contains('hidden')) {
            document.getElementById('mobileSearchInput').focus();
        }
    });

    // Horizontal Scroll Buttons
    function setupScroll(containerId, leftBtnId, rightBtnId) {
        const container = document.getElementById(containerId);
        const leftBtn = document.getElementById(leftBtnId);
        const rightBtn = document.getElementById(rightBtnId);

        leftBtn.addEventListener('click', () => {
            container.scrollBy({ left: -300, behavior: 'smooth' });
        });

        rightBtn.addEventListener('click', () => {
            container.scrollBy({ left: 300, behavior: 'smooth' });
        });
    }

    setupScroll('popularContainer', 'scrollPopularLeft', 'scrollPopularRight');
    setupScroll('latestContainer', 'scrollLatestLeft', 'scrollLatestRight');

    // Create Drama Card HTML
    function createCard(drama, isHorizontal = false) {
        const genres = drama.genre_array.slice(0, 2).map(g => 
            `<span class="inline-block px-2 py-0.5 bg-dark/60 backdrop-blur-sm rounded text-[10px] text-text-secondary border border-dark-border/50">${g}</span>`
        ).join('');

        return `
            <a href="detail.php?id=${drama.id}" class="drama-card block group ${isHorizontal ? 'flex-shrink-0 w-40 sm:w-48' : ''}">
                <div class="relative poster-ratio rounded-xl overflow-hidden bg-dark-card mb-2.5">
                    <img src="${drama.poster_url}" alt="${drama.judul}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        onerror="this.src='assets/posters/default.jpg'; this.onerror=null;">
                    <div class="absolute top-2 right-2 flex items-center gap-1 bg-black/70 backdrop-blur-sm rounded-lg px-2 py-1">
                        <i class="fas fa-star text-accent text-[10px]"></i>
                        <span class="text-xs font-semibold text-white">${drama.rating_formatted}</span>
                    </div>
                    <div class="absolute top-2 left-2">
                        <span class="bg-blue-500/90 backdrop-blur-sm text-white text-[10px] font-semibold px-2 py-1 rounded-lg">${drama.year}</span>
                    </div>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <div class="w-12 h-12 rounded-full bg-blue-500/90 flex items-center justify-center transform scale-75 group-hover:scale-100 transition-transform">
                            <i class="fas fa-play text-white text-sm ml-0.5"></i>
                        </div>
                    </div>
                    <div class="absolute bottom-2 right-2">
                        <span class="bg-black/70 backdrop-blur-sm text-text-secondary text-[10px] px-2 py-1 rounded-lg">${drama.total_episodes} eps</span>
                    </div>
                </div>
                <h3 class="text-sm font-semibold text-white line-clamp-2 mb-1 group-hover:text-blue-400 transition-colors">${drama.judul}</h3>
                <div class="flex items-center justify-between">
                    <div class="flex gap-1">${genres}</div>
                    <span class="text-[10px] text-text-muted">${drama.status || 'Completed'}</span>
                </div>
            </a>
        `;
    }

    // Load Drama Data
    async function loadDramas() {
        try {
            console.log('=== DEBUG: loadDramas started ===');
            
            // Load Popular
            console.log('Fetching popular...');
            const popularRes = await fetch('api/get_dracins.php?action=popular');
            console.log('Popular response status:', popularRes.status);
            
            const popularData = await popularRes.json();
            console.log('Popular data:', popularData);

            if (popularData.success) {
                console.log('Popular success, data count:', popularData.message.length);
                const container = document.getElementById('popularContainer');
                container.innerHTML = popularData.message.map(d => createCard(d, true)).join('');
                console.log('Popular rendered');
            } else {
                console.error('Popular failed:', popularData.message);
            }

            // Load Latest
            console.log('Fetching latest...');
            const latestRes = await fetch('api/get_dracins.php?action=latest');
            const latestData = await latestRes.json();

            if (latestData.success) {
                const container = document.getElementById('latestContainer');
                container.innerHTML = latestData.message.map(d => createCard(d, true)).join('');
                console.log('Latest rendered');
            }

            // Load All
            console.log('Fetching all...');
            const allRes = await fetch('api/get_dracins.php?action=all');
            const allData = await allRes.json();

            if (allData.success) {
                window.allDramas = allData.message;
                renderAllDramas(allData.message);
                document.getElementById('totalDrama').textContent = allData.message.length;
                console.log('All rendered, count:', allData.message.length);
            }

        } catch (error) {
            console.error('=== DEBUG ERROR ===', error);
        }
    }

    // Render All Dramas Grid
    function renderAllDramas(dramas) {
        const container = document.getElementById('allDramaGrid');
        const noResults = document.getElementById('noResults');

        if (dramas.length === 0) {
            container.innerHTML = '';
            noResults.classList.remove('hidden');
            return;
        }

        noResults.classList.add('hidden');
        container.innerHTML = dramas.map(d => createCard(d, false)).join('');
    }

    // Search
    const searchInput = document.getElementById('searchInput');
    const mobileSearchInput = document.getElementById('mobileSearchInput');

    function handleSearch(query) {
        if (!query.trim()) {
            renderAllDramas(window.allDramas || []);
            return;
        }

        const filtered = (window.allDramas || []).filter(d => 
            d.judul.toLowerCase().includes(query.toLowerCase()) ||
            d.genre.toLowerCase().includes(query.toLowerCase())
        );

        renderAllDramas(filtered);
    }

    let searchTimeout;
    searchInput.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => handleSearch(e.target.value), 300);
    });

    mobileSearchInput.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => handleSearch(e.target.value), 300);
    });

    // Sort
    document.getElementById('sortSelect').addEventListener('change', (e) => {
        const sort = e.target.value;
        let sorted = [...(window.allDramas || [])];

        switch(sort) {
            case 'rating':
                sorted.sort((a, b) => b.rating - a.rating);
                break;
            case 'latest':
                sorted.sort((a, b) => b.tahun - a.tahun);
                break;
            case 'az':
                sorted.sort((a, b) => a.judul.localeCompare(b.judul));
                break;
            case 'episodes':
                sorted.sort((a, b) => b.total_episodes - a.total_episodes);
                break;
        }

        renderAllDramas(sorted);
    });

    // Initialize
    console.log('=== DEBUG: Initializing ==='); // TAMBAH INI
    loadDramas();
    console.log('=== DEBUG: loadDramas called ==='); // TAMBAH INI
    </script>
</body>
</html>