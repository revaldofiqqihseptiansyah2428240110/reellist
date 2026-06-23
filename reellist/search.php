<?php
require_once 'includes/auth_check.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$username = $_SESSION['username'] ?? 'User';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $q ? 'Hasil Pencarian: ' . e($q) : 'Cari Drama'; ?> - Reellist</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Inter', sans-serif;
            --color-primary: #3b82f6;
            --color-primary-dark: #2563eb;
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
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .poster-ratio { aspect-ratio: 2/3; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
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
                <a href="dashboard.php" class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-play text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-white tracking-tight">Reellist</span>
                </a>

                <div class="hidden md:flex flex-1 max-w-md mx-8">
                    <div class="relative w-full">
                        <input type="text" id="searchInput" placeholder="Cari drama China..." value="<?php echo e($q); ?>"
                            class="w-full bg-dark-card border border-dark-border rounded-xl py-2.5 pl-11 pr-4 text-sm text-text-primary placeholder-text-muted focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-text-muted text-sm"></i>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="watchlist.php" class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-lg bg-dark-card text-text-secondary hover:text-white hover:bg-dark-hover transition-colors text-sm">
                        <i class="fas fa-bookmark text-sm"></i>
                        <span>Watchlist</span>
                    </a>
                    <div class="relative" id="profileDropdown">
                        <button id="profileBtn" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-dark-card hover:bg-dark-hover transition-colors">
                            <div class="w-7 h-7 rounded-full bg-blue-500/20 flex items-center justify-center">
                                <i class="fas fa-user text-blue-400 text-xs"></i>
                            </div>
                            <span class="text-sm font-medium text-text-secondary hidden sm:inline"><?php echo e($username); ?></span>
                            <i class="fas fa-chevron-down text-text-muted text-xs ml-1"></i>
                        </button>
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
        </div>
    </nav>

    <!-- ========== MAIN CONTENT ========== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <!-- Search Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-white mb-2">
                <?php if ($q): ?>
                    Hasil pencarian untuk "<span class="text-blue-400"><?php echo e($q); ?></span>"
                <?php else: ?>
                    Cari Drama
                <?php endif; ?>
            </h1>
            <p class="text-text-secondary text-sm"><span id="resultCount">0</span> drama ditemukan</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-6">

            <!-- ========== SIDEBAR FILTER ========== -->
            <aside class="lg:w-64 flex-shrink-0">
                <div class="bg-dark-card rounded-2xl border border-dark-border p-5 sticky top-24">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-filter text-blue-400 text-sm"></i> Filter
                        </h3>
                        <button id="resetFilter" class="text-xs text-blue-400 hover:text-blue-300 transition-colors">Reset</button>
                    </div>

                    <!-- Genre Filter -->
                    <div class="mb-5">
                        <h4 class="text-sm font-medium text-text-secondary mb-3">Genre</h4>
                        <div id="genreFilters" class="flex flex-wrap gap-2">
                            <!-- Di-render oleh JavaScript -->
                        </div>
                    </div>

                    <!-- Year Filter -->
                    <div class="mb-5">
                        <h4 class="text-sm font-medium text-text-secondary mb-3">Tahun</h4>
                        <div id="yearFilters" class="flex flex-wrap gap-2">
                            <!-- Di-render oleh JavaScript -->
                        </div>
                    </div>

                    <!-- Rating Filter -->
                    <div class="mb-5">
                        <h4 class="text-sm font-medium text-text-secondary mb-3">Rating Minimum</h4>
                        <input type="range" id="ratingRange" min="0" max="10" step="0.5" value="0"
                            class="w-full h-2 bg-dark-hover rounded-lg appearance-none cursor-pointer accent-blue-500">
                        <div class="flex justify-between text-xs text-text-muted mt-1">
                            <span>Semua</span>
                            <span id="ratingValue" class="text-blue-400 font-medium">0</span>
                            <span>10</span>
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <h4 class="text-sm font-medium text-text-secondary mb-3">Status</h4>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="status" value="" checked class="accent-blue-500">
                                <span class="text-sm text-text-secondary group-hover:text-white transition-colors">Semua</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="status" value="Completed" class="accent-blue-500">
                                <span class="text-sm text-text-secondary group-hover:text-white transition-colors">Completed</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="status" value="Ongoing" class="accent-blue-500">
                                <span class="text-sm text-text-secondary group-hover:text-white transition-colors">Ongoing</span>
                            </label>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- ========== RESULTS ========== -->
            <div class="flex-1">
                <!-- Sort Bar -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <select id="sortSelect" class="bg-dark-card border border-dark-border rounded-lg px-3 py-2 text-sm text-text-secondary focus:outline-none focus:border-primary">
                            <option value="rating">Rating Tertinggi</option>
                            <option value="latest">Terbaru</option>
                            <option value="az">A-Z</option>
                            <option value="episodes">Episode Terbanyak</option>
                        </select>
                    </div>
                    <button id="toggleFilterMobile" class="lg:hidden flex items-center gap-2 px-3 py-2 bg-dark-card border border-dark-border rounded-lg text-sm text-text-secondary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>

                <!-- Results Grid -->
                <div id="searchResults" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <!-- Skeleton Loading -->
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
                    <p class="text-text-secondary text-sm">Coba ubah kata kunci atau filter pencarian.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- ========== FOOTER ========== -->
    <footer class="border-t border-dark-border mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-blue-500 rounded-lg flex items-center justify-center">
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
    // PROFILE DROPDOWN
    // ==========================================
    const profileBtn = document.getElementById('profileBtn');
    const profileMenu = document.getElementById('profileMenu');
    profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        profileMenu.classList.toggle('hidden');
    });
    document.addEventListener('click', () => profileMenu.classList.add('hidden'));

    // ==========================================
    // CREATE CARD
    // ==========================================
    function createCard(drama) {
        const genres = drama.genre_array.slice(0, 2).map(g => 
            `<span class="inline-block px-2 py-0.5 bg-dark/60 backdrop-blur-sm rounded text-[10px] text-text-secondary border border-dark-border/50">${g}</span>`
        ).join('');

        return `
            <a href="detail.php?id=${drama.id}" class="drama-card block group">
                <div class="relative poster-ratio rounded-xl overflow-hidden bg-dark-card mb-2.5">
                    <img src="${drama.poster_url}" alt="${drama.judul}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        loading="lazy"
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

    // ==========================================
    // STATE & FILTER FUNCTIONS
    // ==========================================
    let currentFilters = {
        q: '<?php echo addslashes($q); ?>',
        genre: '',
        year: 0,
        min_rating: 0,
        status: '',
        sort: 'rating'
    };

    // Genre: bisa pilih banyak (multi-select toggle)
    let activeGenres = new Set();
    let allGenresList = [];

    // Year: hanya bisa pilih 1 (single-select toggle)
    let activeYear = 0; // 0 = tidak ada yang dipilih
    let allYearsList = [];

    // Toggle genre - multi-select
    function toggleGenre(genre) {
        if (activeGenres.has(genre)) {
            activeGenres.delete(genre);
        } else {
            activeGenres.add(genre);
        }
        updateGenreUI();
        loadSearch();
    }

    // Update genre UI
    function updateGenreUI() {
        const genreContainer = document.getElementById('genreFilters');
        genreContainer.innerHTML = allGenresList.map(g => {
            const isActive = activeGenres.has(g);
            return `
                <button type="button" 
                    onclick="toggleGenre('${g}')"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all duration-200 select-none ${
                        isActive 
                        ? 'bg-blue-500 text-white border border-blue-500 shadow-lg shadow-blue-500/30' 
                        : 'bg-dark-hover border border-dark-border text-text-secondary hover:text-white hover:border-blue-500'
                    }">
                    ${g}
                </button>
            `;
        }).join('');
    }

    // Toggle year - single-select (radio-style)
    function toggleYear(year) {
        if (activeYear === year) {
            // Kalau klik tahun yang sudah aktif, nonaktifkan (toggle off)
            activeYear = 0;
        } else {
            // Kalau klik tahun baru, ganti yang aktif
            activeYear = year;
        }
        currentFilters.year = activeYear;
        updateYearUI();
        loadSearch();
    }

    // Update year UI
    function updateYearUI() {
        const yearContainer = document.getElementById('yearFilters');
        yearContainer.innerHTML = allYearsList.map(y => {
            const isActive = activeYear === y;
            return `
                <button type="button" 
                    onclick="toggleYear(${y})"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all duration-200 select-none ${
                        isActive 
                        ? 'bg-blue-500 text-white border border-blue-500 shadow-lg shadow-blue-500/30' 
                        : 'bg-dark-hover border border-dark-border text-text-secondary hover:text-white hover:border-blue-500'
                    }">
                    ${y}
                </button>
            `;
        }).join('');
    }

    // ==========================================
    // LOAD SEARCH RESULTS
    // ==========================================
    async function loadSearch() {
        try {
            const params = new URLSearchParams();

            if (currentFilters.q) params.set('q', currentFilters.q);
            if (activeGenres.size > 0) {
                params.set('genre', Array.from(activeGenres).join(','));
            }
            if (activeYear > 0) params.set('year', activeYear);
            if (currentFilters.min_rating > 0) params.set('min_rating', currentFilters.min_rating);
            if (currentFilters.status) params.set('status', currentFilters.status);
            if (currentFilters.sort) params.set('sort', currentFilters.sort);

            const res = await fetch('api/search.php?' + params.toString());
            const data = await res.json();

            if (data.success) {
                const container = document.getElementById('searchResults');
                const noResults = document.getElementById('noResults');
                const resultCount = document.getElementById('resultCount');

                resultCount.textContent = data.message.total;

                if (data.message.dracins.length === 0) {
                    container.innerHTML = '';
                    noResults.classList.remove('hidden');
                    return;
                }

                noResults.classList.add('hidden');
                container.innerHTML = data.message.dracins.map(d => createCard(d)).join('');
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // ==========================================
    // INITIALIZE - Load filters then data
    // ==========================================
    async function init() {
        try {
            // Load filters (genre + year) dari API
            const res = await fetch('api/search.php?' + new URLSearchParams({q: currentFilters.q}));
            const data = await res.json();

            if (data.success) {
                // Simpan daftar genre dan year
                allGenresList = data.message.filters.genres;
                allYearsList = data.message.filters.years;
                // Render genre dan year
                updateGenreUI();
                updateYearUI();
            }

            // Load data
            loadSearch();
        } catch (error) {
            console.error('Init error:', error);
        }
    }

    // ==========================================
    // EVENT LISTENERS
    // ==========================================

    // Rating range
    const ratingRange = document.getElementById('ratingRange');
    const ratingValue = document.getElementById('ratingValue');
    ratingRange.addEventListener('input', (e) => {
        ratingValue.textContent = e.target.value;
        currentFilters.min_rating = e.target.value;
        loadSearch();
    });

    // Status radios
    document.querySelectorAll('input[name="status"]').forEach(rb => {
        rb.addEventListener('change', () => {
            currentFilters.status = rb.value;
            loadSearch();
        });
    });

    // Sort
    document.getElementById('sortSelect').addEventListener('change', (e) => {
        currentFilters.sort = e.target.value;
        loadSearch();
    });

    // Search input
    const searchInput = document.getElementById('searchInput');
    let searchTimeout;
    searchInput.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentFilters.q = e.target.value;
            loadSearch();
            const url = new URL(window.location);
            if (e.target.value) url.searchParams.set('q', e.target.value);
            else url.searchParams.delete('q');
            window.history.replaceState({}, '', url);
        }, 300);
    });

    // Reset filter
    document.getElementById('resetFilter').addEventListener('click', () => {
        activeGenres.clear();
        activeYear = 0;
        currentFilters = { q: currentFilters.q, genre: '', year: 0, min_rating: 0, status: '', sort: 'rating' };
        ratingRange.value = 0;
        ratingValue.textContent = '0';
        document.querySelectorAll('input[type="radio"]').forEach(el => el.checked = false);
        document.querySelector('input[name="status"][value=""]').checked = true;
        updateGenreUI();
        updateYearUI();
        loadSearch();
    });

    // Mobile filter toggle
    document.getElementById('toggleFilterMobile').addEventListener('click', () => {
        document.querySelector('aside').classList.toggle('hidden');
    });

    // Start
    init();
    </script>
</body>
</html>