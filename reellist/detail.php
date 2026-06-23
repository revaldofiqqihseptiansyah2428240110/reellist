<?php
require_once 'includes/auth_check.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$dracin_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($dracin_id <= 0) {
    header('Location: dashboard.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM dracins WHERE id = :id");
    $stmt->execute([':id' => $dracin_id]);
    $dracin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dracin) {
        header('Location: dashboard.php');
        exit;
    }

    // Handle different possible column names
    $judul = $dracin['title'] ?? $dracin['judul'] ?? 'Unknown';
    $original_title = $dracin['original_title'] ?? $dracin['alt_title'] ?? '';
    $poster_url = $dracin['poster_url'] ?? $dracin['poster'] ?? 'assets/posters/default.jpg';
    $rating = $dracin['rating'] ?? 0;
    $year = $dracin['year'] ?? '';
    $total_episodes = $dracin['total_episodes'] ?? $dracin['episodes'] ?? 0;
    $genre = $dracin['genre'] ?? '';
    $status = $dracin['status'] ?? '';
    $sinopsis = $dracin['sinopsis'] ?? $dracin['synopsis'] ?? $dracin['description'] ?? '';

    $genres = array_map('trim', explode(',', $genre));
    $rating_formatted = number_format($rating, 1);

} catch (PDOException $e) {
    die('Error: ' . $e->getMessage());
}

$username = $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($judul); ?> - Reellist</title>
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
        .poster-ratio { aspect-ratio: 2/3; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 100;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* Rating Star Buttons */
        .rating-star {
            transition: all 0.2s ease;
        }
        .rating-star:hover {
            transform: scale(1.1);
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

                <div class="flex items-center gap-3">
                    <a href="watchlist.php" class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-dark-card text-text-secondary text-sm transition-colors">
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
                            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-2.5 text-sm text-text-secondary hover:text-white hover:bg-dark-hover transition-colors">
                                <i class="fas fa-home w-4"></i> Dashboard
                            </a>
                            <a href="watchlist.php" class="flex items-center gap-3 px-4 py-2.5 text-sm text-text-secondary hover:text-white hover:bg-dark-hover transition-colors">
                                <i class="fas fa-bookmark w-4"></i> Watchlist
                            </a>
                            <a href="profile.php" class="flex items-center gap-3 px-4 py-2.5 text-sm text-text-secondary hover:text-white hover:bg-dark-hover transition-colors">
                                <i class="fas fa-user-circle w-4"></i> Profil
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

        <!-- Back Button -->
        <a href="dashboard.php" class="inline-flex items-center gap-2 text-text-secondary hover:text-white text-sm mb-6 transition-colors">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Dashboard</span>
        </a>

        <!-- Drama Detail -->
        <div class="grid grid-cols-1 md:grid-cols-[280px_1fr] gap-6 mb-8">
            <!-- Poster -->
            <div class="flex-shrink-0">
                <div class="poster-ratio rounded-2xl overflow-hidden bg-dark-card border border-dark-border shadow-xl">
                    <img src="<?php echo e($poster_url); ?>" alt="<?php echo e($judul); ?>" 
                        class="w-full h-full object-cover"
                        onerror="this.src='assets/posters/default.jpg'; this.onerror=null;">
                </div>
            </div>

            <!-- Info Panel -->
            <div class="flex-1">
                <h1 class="text-3xl font-bold text-white mb-2"><?php echo e($judul); ?></h1>
                <?php if ($original_title): ?>
                <p class="text-text-secondary text-sm mb-4"><?php echo e($original_title); ?></p>
                <?php endif; ?>

                <!-- Meta info -->
                <div class="flex items-center gap-4 mb-4 flex-wrap">
                    <span class="flex items-center gap-1.5 text-accent">
                        <i class="fas fa-star"></i>
                        <span class="font-semibold text-lg"><?php echo $rating_formatted; ?></span>
                    </span>
                    <span class="text-dark-border">|</span>
                    <span class="text-text-secondary"><?php echo $year; ?></span>
                    <span class="text-dark-border">|</span>
                    <span class="text-text-secondary"><?php echo $total_episodes; ?> Episode</span>
                    <span class="text-dark-border">|</span>
                    <span class="px-2 py-0.5 bg-blue-500/20 text-blue-400 text-xs rounded-full border border-blue-500/30"><?php echo $status; ?></span>
                </div>

                <!-- Genre -->
                <div class="flex flex-wrap gap-2 mb-6">
                    <?php foreach ($genres as $g): if ($g): ?>
                        <span class="px-3 py-1 bg-blue-500/20 text-blue-400 text-xs rounded-full border border-blue-500/30"><?php echo e($g); ?></span>
                    <?php endif; endforeach; ?>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-center md:justify-start gap-3 mb-6">
                    <button id="watchlistBtn" onclick="addToWatchlist(<?php echo $dracin_id; ?>)"
                        class="flex items-center gap-2 px-6 py-2.5 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-xl transition-colors">
                        <i class="fas fa-plus text-sm"></i>
                        <span>Tambah Watchlist</span>
                    </button>
                    <a href="dashboard.php" class="flex items-center gap-2 px-6 py-2.5 bg-dark-card hover:bg-dark-hover text-text-secondary font-medium rounded-xl transition-colors border border-dark-border">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>

                <!-- Sinopsis -->
                <?php if ($sinopsis): ?>
                <div class="bg-dark-card rounded-xl p-5 border border-dark-border">
                    <h3 class="text-sm font-semibold text-white mb-2">Sinopsis</h3>
                    <p class="text-text-secondary text-sm leading-relaxed"><?php echo nl2br(e($sinopsis)); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Episode Tracker -->
        <section class="bg-dark-card rounded-2xl p-6 border border-dark-border mb-6">
            <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <i class="fas fa-list-ol text-blue-400"></i> Episode Tracker
            </h2>
            <div id="episodeTracker">
                <p class="text-text-muted text-sm">Memuat data...</p>
            </div>
        </section>

        <!-- Reviews Section -->
        <section class="bg-dark-card rounded-2xl p-6 border border-dark-border">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-comments text-blue-400"></i> Ulasan
                </h2>
                <div class="flex items-center gap-2">
                    <span class="text-2xl font-bold text-accent" id="avgRating">-</span>
                    <span class="text-text-muted text-sm">/ 10</span>
                    <span class="text-text-muted text-sm ml-2" id="totalReviews">(0 ulasan)</span>
                </div>
            </div>

            <!-- Review Form -->
            <div id="reviewFormContainer" class="mb-6">
                <!-- Diisi via JavaScript -->
            </div>

            <!-- My Review -->
            <div id="myReviewContainer" class="mb-6 hidden">
                <!-- Diisi via JavaScript -->
            </div>

            <!-- All Reviews -->
            <div id="reviewsList" class="space-y-4">
                <div class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-blue-400 text-xl"></i>
                </div>
            </div>
        </section>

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

    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <div class="bg-dark-card border border-dark-border rounded-xl shadow-2xl px-5 py-4 flex items-center gap-3 min-w-[280px]">
            <div id="toastIcon" class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-check text-blue-400 text-sm"></i>
            </div>
            <div>
                <p id="toastTitle" class="text-sm font-semibold text-white">Berhasil!</p>
                <p id="toastMessage" class="text-xs text-text-secondary">Ditambahkan ke watchlist</p>
            </div>
        </div>
    </div>

    <script>
    // Profile Dropdown
    const profileBtn = document.getElementById('profileBtn');
    const profileMenu = document.getElementById('profileMenu');
    profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        profileMenu.classList.toggle('hidden');
    });
    document.addEventListener('click', () => profileMenu.classList.add('hidden'));

    // Toast function
    function showToast(title, message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastIcon = document.getElementById('toastIcon');
        const toastTitle = document.getElementById('toastTitle');
        const toastMessage = document.getElementById('toastMessage');

        if (type === 'success') {
            toastIcon.innerHTML = '<i class="fas fa-check text-blue-400 text-sm"></i>';
            toastIcon.className = 'w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center flex-shrink-0';
        } else if (type === 'error') {
            toastIcon.innerHTML = '<i class="fas fa-exclamation text-red-400 text-sm"></i>';
            toastIcon.className = 'w-8 h-8 rounded-full bg-red-500/20 flex items-center justify-center flex-shrink-0';
        } else if (type === 'info') {
            toastIcon.innerHTML = '<i class="fas fa-info text-yellow-400 text-sm"></i>';
            toastIcon.className = 'w-8 h-8 rounded-full bg-yellow-500/20 flex items-center justify-center flex-shrink-0';
        }

        toastTitle.textContent = title;
        toastMessage.textContent = message;

        toast.classList.add('show');

        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    // Add to watchlist
    async function addToWatchlist(dracinId) {
        try {
            const res = await fetch('api/watchlist.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'dracin_id=' + dracinId + '&status=Rencana'
            });
            const data = await res.json();

            if (data.success) {
                showToast('Berhasil!', 'Ditambahkan ke watchlist', 'success');
                const btn = document.getElementById('watchlistBtn');
                btn.innerHTML = '<i class="fas fa-check text-sm"></i><span>Sudah di Watchlist</span>';
                btn.disabled = true;
                btn.classList.add('opacity-50', 'cursor-not-allowed');
                btn.removeAttribute('onclick');
                loadEpisodeTracker();
            } else {
                showToast('Gagal', data.message, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Error', 'Gagal menambahkan ke watchlist', 'error');
        }
    }

    // Check if already in watchlist
    async function checkWatchlistStatus() {
        try {
            const res = await fetch('api/watchlist.php');
            const data = await res.json();
            if (data.success) {
                const item = data.message.find(w => w.dracin_id == <?php echo $dracin_id; ?>);
                if (item) {
                    const btn = document.getElementById('watchlistBtn');
                    btn.innerHTML = '<i class="fas fa-check text-sm"></i><span>Sudah di Watchlist</span>';
                    btn.disabled = true;
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                    btn.removeAttribute('onclick');
                }
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Load Episode Tracker
    async function loadEpisodeTracker() {
        try {
            const res = await fetch('api/watchlist.php');
            const data = await res.json();

            if (data.success) {
                const item = data.message.find(w => w.dracin_id == <?php echo $dracin_id; ?>);
                const container = document.getElementById('episodeTracker');

                if (!item) {
                    container.innerHTML = '<p class="text-text-muted text-sm">Tambahkan ke watchlist untuk tracking episode.</p>';
                    return;
                }

                const percent = item.total_episodes > 0 ? Math.round((item.current_episode / item.total_episodes) * 100) : 0;

                container.innerHTML = `
                    <div class="mb-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-text-secondary">Progress</span>
                            <span class="text-blue-400 font-medium">${item.current_episode} / ${item.total_episodes} eps</span>
                        </div>
                        <div class="h-3 bg-dark-hover rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500 rounded-full transition-all duration-500" style="width: ${percent}%"></div>
                        </div>
                        <div class="text-right text-xs text-text-muted mt-1">${percent}%</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <button onclick="updateTrackerEpisode(${item.id}, -1)" 
                            class="w-8 h-8 rounded-lg bg-dark-hover border border-dark-border text-text-secondary hover:text-white hover:border-blue-500 transition-colors flex items-center justify-center"
                            ${item.current_episode <= 0 ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : ''}>
                            <i class="fas fa-minus text-xs"></i>
                        </button>
                        <span class="text-sm text-white font-medium">Episode ${item.current_episode}</span>
                        <button onclick="updateTrackerEpisode(${item.id}, 1)" 
                            class="w-8 h-8 rounded-lg bg-dark-hover border border-dark-border text-text-secondary hover:text-white hover:border-blue-500 transition-colors flex items-center justify-center"
                            ${item.current_episode >= item.total_episodes ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : ''}>
                            <i class="fas fa-plus text-xs"></i>
                        </button>
                        ${item.current_episode >= item.total_episodes ? 
                            '<span class="ml-2 px-2 py-1 bg-green-500/20 text-green-400 text-xs rounded-lg border border-green-500/30"><i class="fas fa-check mr-1"></i>Selesai</span>' : ''}
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    async function updateTrackerEpisode(id, increment) {
        try {
            const res = await fetch('api/watchlist.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id + '&increment=' + increment
            });
            const data = await res.json();

            if (data.success) {
                showToast('Progress diperbarui!', '', 'success');
                loadEpisodeTracker();
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // ==========================================
    // REVIEW FUNCTIONS
    // ==========================================
    let myReviewData = null;

    async function loadReviews() {
        try {
            const res = await fetch('api/review.php?dracin_id=<?php echo $dracin_id; ?>');
            const data = await res.json();

            if (!data.success) return;

            const stats = data.message.stats;
            const reviews = data.message.reviews;
            myReviewData = data.message.my_review;

            // Update stats
            document.getElementById('avgRating').textContent = stats.avg_rating || '-';
            document.getElementById('totalReviews').textContent = '(' + stats.total_reviews + ' ulasan)';

            // My Review
            const myReviewContainer = document.getElementById('myReviewContainer');
            if (myReviewData) {
                myReviewContainer.classList.remove('hidden');
                myReviewContainer.innerHTML = `
                    <div class="bg-blue-500/10 border border-blue-500/30 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-white">Ulasan Kamu</span>
                                <span class="px-2 py-0.5 bg-blue-500/20 text-blue-400 text-xs rounded-full font-bold">${myReviewData.rating}/10</span>
                            </div>
                            <button onclick="deleteReview()" class="text-text-muted hover:text-red-400 transition-colors">
                                <i class="fas fa-trash-alt text-sm"></i>
                            </button>
                        </div>
                        <p class="text-text-secondary text-sm">${myReviewData.comment || 'Tidak ada komentar.'}</p>
                        <p class="text-text-muted text-xs mt-2">${formatDate(myReviewData.created_at)}</p>
                    </div>
                `;
            } else {
                myReviewContainer.classList.add('hidden');
            }

            // Review Form (selalu tampil kalau belum review)
            const formContainer = document.getElementById('reviewFormContainer');

            if (!myReviewData) {
                formContainer.innerHTML = `
                    <div class="bg-dark-hover rounded-xl p-4 border border-dark-border">
                        <h3 class="text-sm font-semibold text-white mb-3">Tulis Ulasan</h3>
                        <div class="mb-3">
                            <label class="text-xs text-text-secondary mb-1 block">Rating (1-10)</label>
                            <div class="flex gap-2 flex-wrap" id="starRating">
                                ${[1,2,3,4,5,6,7,8,9,10].map(i => `
                                    <button onclick="setRating(${i})" class="rating-star w-8 h-8 rounded-lg bg-dark-card border border-dark-border text-text-secondary hover:border-blue-500 hover:text-blue-400 transition-colors text-xs font-bold" data-rating="${i}">${i}</button>
                                `).join('')}
                            </div>
                            <input type="hidden" id="ratingInput" value="0">
                            <p id="ratingLabel" class="text-xs text-blue-400 mt-1 hidden">Rating: <span>0</span>/10</p>
                        </div>
                        <textarea id="reviewText" rows="3" placeholder="Tulis ulasan kamu (opsional)..." 
                            class="w-full bg-dark-card border border-dark-border rounded-xl px-4 py-3 text-sm text-white placeholder-text-muted focus:outline-none focus:border-blue-500 resize-none mb-3"></textarea>
                        <button onclick="submitReview()" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-paper-plane mr-1"></i> Kirim Ulasan
                        </button>
                    </div>
                `;
            } else {
                formContainer.innerHTML = '';
            }

            // All Reviews
            const reviewsList = document.getElementById('reviewsList');
            if (reviews.length === 0) {
                reviewsList.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-comment-slash text-text-muted text-3xl mb-3"></i>
                        <p class="text-text-secondary text-sm">Belum ada ulasan.</p>
                    </div>
                `;
            } else {
                reviewsList.innerHTML = reviews.map(r => `
                    <div class="bg-dark-hover rounded-xl p-4 border border-dark-border">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-blue-500/20 flex items-center justify-center">
                                    <i class="fas fa-user text-blue-400 text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-white">${r.username}</span>
                            </div>
                            <span class="px-2 py-0.5 bg-blue-500/20 text-blue-400 text-xs rounded-full font-bold">${r.rating}/10</span>
                        </div>
                        <p class="text-text-secondary text-sm">${r.comment || 'Tidak ada komentar.'}</p>
                        <p class="text-text-muted text-xs mt-2">${formatDate(r.created_at)}</p>
                    </div>
                `).join('');
            }

        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Set rating
    function setRating(rating) {
        document.getElementById('ratingInput').value = rating;
        document.querySelectorAll('.rating-star').forEach(btn => {
            const btnRating = parseInt(btn.dataset.rating);
            if (btnRating <= rating) {
                btn.classList.remove('bg-dark-card', 'text-text-secondary', 'border-dark-border');
                btn.classList.add('bg-blue-500', 'text-white', 'border-blue-500');
            } else {
                btn.classList.remove('bg-blue-500', 'text-white', 'border-blue-500');
                btn.classList.add('bg-dark-card', 'text-text-secondary', 'border-dark-border');
            }
        });
        document.getElementById('ratingLabel').classList.remove('hidden');
        document.getElementById('ratingLabel').querySelector('span').textContent = rating;
    }

    // Submit review
    async function submitReview() {
        const rating = parseInt(document.getElementById('ratingInput').value);
        const review = document.getElementById('reviewText').value.trim();

        if (rating < 1 || rating > 10) {
            showToast('Error', 'Pilih rating 1-10', 'error');
            return;
        }

        try {
            const res = await fetch('api/review.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'dracin_id=<?php echo $dracin_id; ?>&rating=' + rating + '&review=' + encodeURIComponent(review)
            });
            const data = await res.json();

            if (data.success) {
                showToast('Berhasil!', 'Ulasan berhasil disimpan', 'success');
                loadReviews();
            } else {
                showToast('Gagal', data.message, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Delete review
    async function deleteReview() {
        if (!confirm('Hapus ulasan kamu?')) return;

        try {
            const res = await fetch('api/review.php?dracin_id=<?php echo $dracin_id; ?>', {
                method: 'DELETE'
            });
            const data = await res.json();

            if (data.success) {
                showToast('Berhasil!', 'Ulasan dihapus', 'success');
                loadReviews();
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Format date
    function formatDate(dateString) {
        if (!dateString) return '-';
        // Handle MySQL format: 2024-06-23 12:34:56 or ISO format: 2024-06-23T12:34:56
        const date = new Date(dateString.replace(' ', 'T'));
        if (isNaN(date.getTime())) return '-';
        return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    }

    // Init
    checkWatchlistStatus();
    loadEpisodeTracker();
    loadReviews();
    </script>
</body>
</html>