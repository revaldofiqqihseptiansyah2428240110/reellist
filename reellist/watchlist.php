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
    <title>Watchlist - Reellist</title>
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

        /* Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        .modal-content {
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }
        .modal-overlay.show .modal-content {
            transform: scale(1);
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
                    <a href="watchlist.php" class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-500/20 text-blue-400 text-sm">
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

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-white mb-2">
                <i class="fas fa-bookmark text-blue-400 mr-2"></i>Watchlist
            </h1>
            <p class="text-text-secondary text-sm">Kelola drama yang ingin kamu tonton</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-dark-card rounded-xl border border-dark-border p-4 text-center">
                <div class="text-2xl font-bold text-white" id="countRencana">0</div>
                <div class="text-xs text-text-secondary">Rencana</div>
            </div>
            <div class="bg-dark-card rounded-xl border border-dark-border p-4 text-center">
                <div class="text-2xl font-bold text-blue-400" id="countSedang">0</div>
                <div class="text-xs text-text-secondary">Sedang</div>
            </div>
            <div class="bg-dark-card rounded-xl border border-dark-border p-4 text-center">
                <div class="text-2xl font-bold text-green-400" id="countSelesai">0</div>
                <div class="text-xs text-text-secondary">Selesai</div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex gap-2 mb-6 overflow-x-auto pb-2">
            <button onclick="filterWatchlist('')" class="watchlist-tab px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-blue-500 text-white" data-status="">
                Semua
            </button>
            <button onclick="filterWatchlist('Rencana')" class="watchlist-tab px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-dark-card text-text-secondary hover:text-white" data-status="Rencana">
                <i class="fas fa-clock mr-1"></i> Rencana
            </button>
            <button onclick="filterWatchlist('Sedang')" class="watchlist-tab px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-dark-card text-text-secondary hover:text-white" data-status="Sedang">
                <i class="fas fa-play mr-1"></i> Sedang
            </button>
            <button onclick="filterWatchlist('Selesai')" class="watchlist-tab px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-dark-card text-text-secondary hover:text-white" data-status="Selesai">
                <i class="fas fa-check mr-1"></i> Selesai
            </button>
        </div>

        <!-- Watchlist Grid -->
        <div id="watchlistContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Loading -->
            <div class="col-span-full text-center py-16">
                <i class="fas fa-spinner fa-spin text-3xl text-blue-400 mb-4"></i>
                <p class="text-text-secondary">Memuat watchlist...</p>
            </div>
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="hidden text-center py-16">
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-dark-card flex items-center justify-center">
                <i class="fas fa-bookmark text-3xl text-text-muted"></i>
            </div>
            <h3 class="text-lg font-semibold text-white mb-1">Watchlist kosong</h3>
            <p class="text-text-secondary text-sm mb-4">Belum ada drama di watchlist kamu.</p>
            <a href="dashboard.php" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors">
                <i class="fas fa-search"></i> Jelajahi Drama
            </a>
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

    <!-- ========== TOAST NOTIFICATION ========== -->
    <div id="toast" class="toast">
        <div class="bg-dark-card border border-dark-border rounded-xl shadow-2xl px-5 py-4 flex items-center gap-3 min-w-[280px]">
            <div id="toastIcon" class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-check text-blue-400 text-sm"></i>
            </div>
            <div>
                <p id="toastTitle" class="text-sm font-semibold text-white">Berhasil!</p>
                <p id="toastMessage" class="text-xs text-text-secondary">Pesan</p>
            </div>
        </div>
    </div>

    <!-- ========== DELETE CONFIRMATION MODAL ========== -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal-content bg-dark-card border border-dark-border rounded-2xl p-6 max-w-sm w-full mx-4 shadow-2xl">
            <div class="text-center mb-6">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-red-500/20 flex items-center justify-center">
                    <i class="fas fa-trash-alt text-red-400 text-xl"></i>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Hapus dari Watchlist?</h3>
                <p class="text-text-secondary text-sm">Drama ini akan dihapus dari watchlist kamu. Tindakan ini tidak bisa dibatalkan.</p>
            </div>
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 py-2.5 bg-dark-hover hover:bg-dark-border text-text-secondary hover:text-white rounded-xl transition-colors text-sm font-medium border border-dark-border">
                    Batal
                </button>
                <button id="confirmDeleteBtn" class="flex-1 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-colors text-sm font-medium">
                    Hapus
                </button>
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

    // ==========================================
    // TOAST NOTIFICATION
    // ==========================================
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

    // ==========================================
    // DELETE MODAL
    // ==========================================
    let deleteId = null;

    function openDeleteModal(id) {
        deleteId = id;
        document.getElementById('deleteModal').classList.add('show');
    }

    function closeDeleteModal() {
        deleteId = null;
        document.getElementById('deleteModal').classList.remove('show');
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
        if (!deleteId) return;

        try {
            const res = await fetch('api/watchlist.php?id=' + deleteId, {
                method: 'DELETE'
            });
            const data = await res.json();

            if (data.success) {
                showToast('Berhasil!', 'Dihapus dari watchlist', 'success');
                loadWatchlist(currentStatus);
            } else {
                showToast('Gagal', data.message, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Error', 'Gagal menghapus dari watchlist', 'error');
        }

        closeDeleteModal();
    });

    document.getElementById('deleteModal').addEventListener('click', (e) => {
        if (e.target === document.getElementById('deleteModal')) {
            closeDeleteModal();
        }
    });

    // ==========================================
    // WATCHLIST FUNCTIONS
    // ==========================================
    let currentStatus = '';
    let allWatchlistData = [];

    async function loadWatchlist(status = '') {
        try {
            const url = status ? 'api/watchlist.php?status=' + status : 'api/watchlist.php';
            const res = await fetch(url);
            const data = await res.json();

            const container = document.getElementById('watchlistContainer');
            const emptyState = document.getElementById('emptyState');

            if (!data.success || data.message.length === 0) {
                container.innerHTML = '';
                emptyState.classList.remove('hidden');
                updateStats([]);
                return;
            }

            emptyState.classList.add('hidden');
            allWatchlistData = data.message;
            updateStats(allWatchlistData);

            container.innerHTML = data.message.map(item => {
                const isCompleted = item.current_episode >= item.total_episodes;
                const progressColor = isCompleted ? 'bg-green-500' : 'bg-blue-500';

                return `
                <div class="bg-dark-card rounded-2xl border border-dark-border p-4 flex gap-4 hover:border-blue-500/30 transition-colors">
                    <a href="detail.php?id=${item.dracin_id}" class="flex-shrink-0">
                        <div class="w-24 h-36 rounded-xl overflow-hidden bg-dark-hover">
                            <img src="${item.poster_url}" alt="${item.judul}" 
                                class="w-full h-full object-cover"
                                onerror="this.src='assets/posters/default.jpg'; this.onerror=null;">
                        </div>
                    </a>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between mb-2">
                            <a href="detail.php?id=${item.dracin_id}" class="text-base font-semibold text-white hover:text-blue-400 transition-colors line-clamp-1">
                                ${item.judul}
                            </a>
                            <button onclick="openDeleteModal(${item.id})" class="text-text-muted hover:text-red-400 transition-colors ml-2 p-1">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>

                        <div class="flex items-center gap-3 mb-3 text-xs text-text-secondary">
                            <span class="flex items-center gap-1"><i class="fas fa-star text-accent"></i> ${item.rating_formatted}</span>
                            <span>${item.year}</span>
                            <span>${item.total_episodes} eps</span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-3">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-text-secondary">Progress</span>
                                <span class="${isCompleted ? 'text-green-400' : 'text-blue-400'}">${item.current_episode} / ${item.total_episodes} eps</span>
                            </div>
                            <div class="h-2.5 bg-dark-hover rounded-full overflow-hidden">
                                <div class="h-full ${progressColor} rounded-full transition-all duration-500" style="width: ${item.progress_percent}%"></div>
                            </div>
                            <div class="text-right text-[10px] text-text-muted mt-0.5">${item.progress_percent}%</div>
                        </div>

                        <!-- Status & Episode Controls -->
                        <div class="flex items-center gap-2 flex-wrap">
                            <select onchange="updateStatus(${item.id}, this.value)" 
                                class="bg-dark-hover border border-dark-border rounded-lg px-2 py-1 text-xs text-text-secondary focus:outline-none focus:border-blue-500 cursor-pointer">
                                <option value="Rencana" ${item.status === 'Rencana' ? 'selected' : ''}>Rencana</option>
                                <option value="Sedang" ${item.status === 'Sedang' ? 'selected' : ''}>Sedang</option>
                                <option value="Selesai" ${item.status === 'Selesai' ? 'selected' : ''}>Selesai</option>
                            </select>

                            <div class="flex items-center gap-1 bg-dark-hover border border-dark-border rounded-lg px-1">
                                <button onclick="updateEpisode(${item.id}, -1)" 
                                    class="w-6 h-6 rounded text-text-secondary hover:text-white hover:bg-dark-border transition-colors flex items-center justify-center disabled:opacity-30"
                                    ${item.current_episode <= 0 ? 'disabled' : ''}>
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <span class="text-xs text-white font-medium w-12 text-center">${item.current_episode}/${item.total_episodes}</span>
                                <button onclick="updateEpisode(${item.id}, 1)" 
                                    class="w-6 h-6 rounded text-text-secondary hover:text-white hover:bg-dark-border transition-colors flex items-center justify-center disabled:opacity-30"
                                    ${item.current_episode >= item.total_episodes ? 'disabled' : ''}>
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>

                            ${isCompleted ? 
                                '<span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs rounded-lg border border-green-500/30 flex items-center gap-1"><i class="fas fa-check"></i> Selesai</span>' : ''}
                        </div>
                    </div>
                </div>
            `;
            }).join('');
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Update stats counters
    function updateStats(data) {
        const rencana = data.filter(i => i.status === 'Rencana').length;
        const sedang = data.filter(i => i.status === 'Sedang').length;
        const selesai = data.filter(i => i.status === 'Selesai').length;

        document.getElementById('countRencana').textContent = rencana;
        document.getElementById('countSedang').textContent = sedang;
        document.getElementById('countSelesai').textContent = selesai;
    }

    // Filter tabs
    function filterWatchlist(status) {
        currentStatus = status;

        document.querySelectorAll('.watchlist-tab').forEach(tab => {
            if (tab.dataset.status === status) {
                tab.className = 'watchlist-tab px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-blue-500 text-white';
            } else {
                tab.className = 'watchlist-tab px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-dark-card text-text-secondary hover:text-white';
            }
        });

        loadWatchlist(status);
    }

    // Update status
    async function updateStatus(id, status) {
        try {
            const res = await fetch('api/watchlist.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id + '&status=' + status
            });
            const data = await res.json();

            if (data.success) {
                showToast('Berhasil!', 'Status diperbarui', 'success');
                loadWatchlist(currentStatus);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Update episode (+1 atau -1)
    async function updateEpisode(id, increment) {
        try {
            const res = await fetch('api/watchlist.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id + '&increment=' + increment
            });
            const data = await res.json();

            if (data.success) {
                if (increment > 0) {
                    showToast('Episode ditonton!', 'Progress diperbarui', 'success');
                } else {
                    showToast('Episode dikurangi', 'Progress diperbarui', 'info');
                }
                loadWatchlist(currentStatus);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    // Init
    loadWatchlist();
    </script>
</body>
</html>