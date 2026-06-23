<?php
require_once 'includes/auth_check.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$userId = getUserId();
$username = getUsername();

// Ambil data profil pengguna
$userData = dbFetchOne($pdo, "SELECT username, created_at FROM users WHERE id = ?", [$userId]);

// Ambil statistik dengan error handling
try {
    $watchlistStats = dbFetchOne($pdo, "
        SELECT 
            COUNT(*) as total_watchlist,
            SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as rencana,
            SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as sedang,
            SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as selesai
        FROM watchlist WHERE user_id = ?
    ", [$userId]);
} catch (Exception $e) {
    $watchlistStats = ['total_watchlist' => 0, 'rencana' => 0, 'sedang' => 0, 'selesai' => 0];
}

try {
    $reviewStats = dbFetchOne($pdo, "
        SELECT COUNT(*) as total_reviews FROM reviews WHERE user_id = ?
    ", [$userId]);
} catch (Exception $e) {
    $reviewStats = ['total_reviews' => 0];
}

try {
    $episodeStats = dbFetchOne($pdo, "
        SELECT COUNT(*) as total_episodes_watched FROM episode_tracker 
        WHERE user_id = ? AND is_watched = 1
    ", [$userId]);
} catch (Exception $e) {
    $episodeStats = ['total_episodes_watched' => 0];
}

$csrfToken = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Reellist</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0A0E17; }
        .bg-dark { background-color: #0A0E17; }
        .bg-surface { background-color: #111827; }
        .bg-surface-light { background-color: #1E293B; }
        .text-primary { color: #3b82f6; }
        .border-surface { border-color: #334155; }
        
        .modal { display: none; }
        .modal.active { display: flex; }
    </style>
</head>
<body class="bg-dark text-slate-100">
    <!-- Navbar -->
    <nav class="bg-surface border-b border-surface fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="dashboard.php" class="flex items-center gap-2 text-xl font-bold hover:text-primary transition">
                    <i class="fas fa-film text-primary"></i>
                    <span>Reellist</span>
                </a>
            </div>
            <div class="flex items-center gap-4">
                <a href="dashboard.php" class="hover:text-primary transition">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="watchlist.php" class="hover:text-primary transition">
                    <i class="fas fa-bookmark"></i> Watchlist
                </a>
                <a href="profile.php" class="text-primary">
                    <i class="fas fa-user"></i> Profil
                </a>
                <a href="api/logout.php" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded transition">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="pt-20 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <!-- Header Profil -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold mb-2">Profil Pengguna</h1>
                <p class="text-slate-400">Kelola informasi akun dan lihat statistik Anda</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Sidebar - Statistik -->
                <div class="lg:col-span-1">
                    <!-- Card Statistik Utama -->
                    <div class="bg-surface rounded-lg p-6 mb-6 border border-surface-light">
                        <h2 class="text-lg font-bold mb-6 flex items-center gap-2">
                            <i class="fas fa-chart-bar text-primary"></i>
                            Statistik Anda
                        </h2>

                        <div class="space-y-4">
                            <!-- Total Watchlist -->
                            <div class="bg-surface-light rounded p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-slate-400 text-sm">Total Watchlist</span>
                                    <i class="fas fa-list text-primary"></i>
                                </div>
                                <div class="text-2xl font-bold"><?php echo $watchlistStats['total_watchlist'] ?? 0; ?></div>
                                <div class="text-xs text-slate-500 mt-2 space-y-1">
                                    <div>Rencana: <span class="text-yellow-400"><?php echo $watchlistStats['rencana'] ?? 0; ?></span></div>
                                    <div>Sedang: <span class="text-blue-400"><?php echo $watchlistStats['sedang'] ?? 0; ?></span></div>
                                    <div>Selesai: <span class="text-green-400"><?php echo $watchlistStats['selesai'] ?? 0; ?></span></div>
                                </div>
                            </div>

                            <!-- Total Review -->
                            <div class="bg-surface-light rounded p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-slate-400 text-sm">Total Review</span>
                                    <i class="fas fa-star text-amber-400"></i>
                                </div>
                                <div class="text-2xl font-bold"><?php echo $reviewStats['total_reviews'] ?? 0; ?></div>
                            </div>

                            <!-- Total Episode Ditonton -->
                            <div class="bg-surface-light rounded p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-slate-400 text-sm">Episode Ditonton</span>
                                    <i class="fas fa-play-circle text-green-400"></i>
                                </div>
                                <div class="text-2xl font-bold"><?php echo $episodeStats['total_episodes_watched'] ?? 0; ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Tambahan -->
                    <div class="bg-surface rounded-lg p-6 border border-surface-light">
                        <h3 class="font-bold mb-4">Informasi Akun</h3>
                        <div class="space-y-3 text-sm">
                            <div>
                                <span class="text-slate-400">Bergabung sejak</span>
                                <div class="font-semibold"><?php echo formatDate($userData['created_at'], 'd F Y'); ?></div>
                            </div>
                            <div>
                                <span class="text-slate-400">ID Pengguna</span>
                                <div class="font-semibold">#<?php echo $userId; ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content - Form Edit Profil -->
                <div class="lg:col-span-2">
                    <!-- Tab Navigation -->
                    <div class="flex border-b border-surface-light mb-6 gap-4">
                        <button class="tab-btn active px-4 py-3 border-b-2 border-primary font-semibold" data-tab="edit-profile">
                            <i class="fas fa-user-edit mr-2"></i>Edit Profil
                        </button>
                        <button class="tab-btn px-4 py-3 border-b-2 border-transparent font-semibold hover:border-slate-500 transition" data-tab="change-password">
                            <i class="fas fa-lock mr-2"></i>Ganti Password
                        </button>
                    </div>

                    <!-- Tab: Edit Profil -->
                    <div id="edit-profile" class="tab-content active">
                        <div class="bg-surface rounded-lg p-6 border border-surface-light">
                            <h3 class="text-lg font-bold mb-6">Edit Profil Anda</h3>

                            <form id="editProfileForm" class="space-y-6">


                                <!-- Username -->
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        <i class="fas fa-at text-primary mr-2"></i>Username
                                    </label>
                                    <input type="text" name="username" id="inputUsername" 
                                           value="<?php echo e($userData['username']); ?>" 
                                           class="w-full bg-surface-light border border-surface-light rounded px-4 py-2 text-slate-100 focus:outline-none focus:border-primary transition"
                                           placeholder="Masukkan username baru"
                                           required>
                                    <small class="text-slate-400 mt-1 block">Username hanya boleh huruf, angka, dan underscore (min. 3 karakter)</small>
                                </div>

                                <!-- Alert Messages -->
                                <div id="profileAlert" class="hidden px-4 py-3 rounded border"></div>

                                <!-- Submit Button -->
                                <div class="flex gap-3">
                                    <button type="submit" class="flex-1 bg-primary hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded transition">
                                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                                    </button>
                                    <button type="button" onclick="resetProfileForm()" class="flex-1 bg-surface-light hover:bg-slate-600 text-white font-semibold px-6 py-2 rounded transition">
                                        <i class="fas fa-redo mr-2"></i>Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tab: Ganti Password -->
                    <div id="change-password" class="tab-content hidden">
                        <div class="bg-surface rounded-lg p-6 border border-surface-light">
                            <h3 class="text-lg font-bold mb-6">Ganti Password</h3>
                            <p class="text-slate-400 mb-6 text-sm">Masukkan password lama dan password baru Anda untuk mengubah password akun.</p>

                            <form id="changePasswordForm" class="space-y-6">
                                <!-- Password Lama -->
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        <i class="fas fa-key text-primary mr-2"></i>Password Lama
                                    </label>
                                    <div class="relative">
                                        <input type="password" name="old_password" class="toggle-password w-full bg-surface-light border border-surface-light rounded px-4 py-2 text-slate-100 focus:outline-none focus:border-primary transition"
                                               placeholder="Masukkan password lama Anda"
                                               required>
                                        <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-primary transition toggle-btn"
                                                onclick="togglePassword(this)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Password Baru -->
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        <i class="fas fa-lock text-primary mr-2"></i>Password Baru
                                    </label>
                                    <div class="relative">
                                        <input type="password" name="new_password" class="toggle-password w-full bg-surface-light border border-surface-light rounded px-4 py-2 text-slate-100 focus:outline-none focus:border-primary transition"
                                               placeholder="Masukkan password baru (min. 6 karakter)"
                                               required>
                                        <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-primary transition toggle-btn"
                                                onclick="togglePassword(this)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <small class="text-slate-400 mt-1 block">Minimal 6 karakter, sebaiknya gunakan kombinasi huruf, angka, dan simbol</small>
                                </div>

                                <!-- Konfirmasi Password -->
                                <div>
                                    <label class="block text-sm font-semibold mb-2">
                                        <i class="fas fa-check-circle text-primary mr-2"></i>Konfirmasi Password Baru
                                    </label>
                                    <div class="relative">
                                        <input type="password" name="confirm_password" class="toggle-password w-full bg-surface-light border border-surface-light rounded px-4 py-2 text-slate-100 focus:outline-none focus:border-primary transition"
                                               placeholder="Ketik ulang password baru Anda"
                                               required>
                                        <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-primary transition toggle-btn"
                                                onclick="togglePassword(this)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Alert Messages -->
                                <div id="passwordAlert" class="hidden px-4 py-3 rounded border"></div>

                                <!-- Submit Button -->
                                <div class="flex gap-3">
                                    <button type="submit" class="flex-1 bg-primary hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded transition">
                                        <i class="fas fa-check mr-2"></i>Ubah Password
                                    </button>
                                    <button type="button" onclick="resetPasswordForm()" class="flex-1 bg-surface-light hover:bg-slate-600 text-white font-semibold px-6 py-2 rounded transition">
                                        <i class="fas fa-redo mr-2"></i>Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = '<?php echo $csrfToken; ?>';

        // Tab Navigation
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const tabName = btn.dataset.tab;
                
                // Hide all tabs
                document.querySelectorAll('.tab-content').forEach(tab => {
                    tab.classList.add('hidden');
                    tab.classList.remove('active');
                });
                
                // Remove active class from all buttons
                document.querySelectorAll('.tab-btn').forEach(b => {
                    b.classList.remove('border-primary');
                    b.classList.add('border-transparent');
                });
                
                // Show selected tab and set button as active
                document.getElementById(tabName).classList.remove('hidden');
                document.getElementById(tabName).classList.add('active');
                btn.classList.add('border-primary');
                btn.classList.remove('border-transparent');
            });
        });

        // Toggle Password Visibility
        function togglePassword(btn) {
            const input = btn.parentElement.querySelector('.toggle-password');
            const icon = btn.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.add('fa-eye');
                icon.classList.remove('fa-eye-slash');
            }
        }

        // Show Alert
        function showAlert(elementId, message, type = 'error') {
            const alert = document.getElementById(elementId);
            alert.textContent = message;
            alert.classList.remove('hidden');
            alert.classList.remove('bg-green-900/30', 'border-green-700', 'text-green-300', 'bg-red-900/30', 'border-red-700', 'text-red-300');
            
            if (type === 'success') {
                alert.classList.add('bg-green-900/30', 'border-green-700', 'text-green-300');
            } else {
                alert.classList.add('bg-red-900/30', 'border-red-700', 'text-red-300');
            }
        }

        // Edit Profile Form
        document.getElementById('editProfileForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            formData.append('csrf_token', csrfToken);
            
            try {
                const response = await fetch('api/profile.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showAlert('profileAlert', data.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert('profileAlert', data.message, 'error');
                }
            } catch (error) {
                showAlert('profileAlert', 'Terjadi kesalahan: ' + error.message, 'error');
            }
        });

        // Change Password Form
        document.getElementById('changePasswordForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            formData.append('csrf_token', csrfToken);
            formData.append('action', 'change_password');
            
            try {
                const response = await fetch('api/profile.php?action=change_password', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showAlert('passwordAlert', data.message, 'success');
                    document.getElementById('changePasswordForm').reset();
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert('passwordAlert', data.message, 'error');
                }
            } catch (error) {
                showAlert('passwordAlert', 'Terjadi kesalahan: ' + error.message, 'error');
            }
        });

        // Reset Forms
        function resetProfileForm() {
            document.getElementById('editProfileForm').reset();
            document.getElementById('profileAlert').classList.add('hidden');
        }

        function resetPasswordForm() {
            document.getElementById('changePasswordForm').reset();
            document.getElementById('passwordAlert').classList.add('hidden');
        }
    </script>
</body>
</html>
