<?php
// app/views/layouts/navbar.php
if (!defined('APP_INIT')) die('Direct access not permitted');
$user = currentUser();
$currentRole = $user['role'] ?? 'GUEST';

// Fetch user's unread notifications
$db = getDB();
$unreadNotifs = [];
try {
    $stmtN = $db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 5");
    $stmtN->execute([$user['id'] ?? 1]);
    $unreadNotifs = $stmtN->fetchAll();
} catch (Exception $e) {}

$roleBadge = [
    'ADMIN' => ['label' => 'Admin TU', 'class' => 'bg-amber-50 text-amber-800 border-amber-200/80'],
    'TEACHER' => ['label' => 'Dewan Guru', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200/80'],
    'STUDENT' => ['label' => 'Siswa Aktif', 'class' => 'bg-sky-50 text-sky-800 border-sky-200/80'],
    'PARENT' => ['label' => 'Wali Murid', 'class' => 'bg-purple-50 text-purple-800 border-purple-200/80'],
][$currentRole] ?? ['label' => 'Tamu', 'class' => 'bg-slate-50 text-slate-700 border-slate-200'];
?>
<header class="h-16 bg-white/60 backdrop-blur-3xl border-b border-white/60 shadow-[0_4px_24px_rgba(15,23,42,0.03),inset_0_-1px_0_rgba(255,255,255,0.8)] px-3.5 sm:px-6 lg:px-8 flex items-center justify-between gap-3 sm:gap-4 shrink-0 no-print z-30 sticky top-0">
    <!-- Left: Mobile Hamburger Toggle & Page Title -->
    <div class="flex items-center gap-2.5 sm:gap-3.5 min-w-0">
        <!-- Hamburger Menu Button (Visible only on mobile/tablet < 1024px) -->
        <button type="button" onclick="toggleSidebar()" aria-label="Buka Menu Navigasi" class="lg:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-slate-200/80 active:scale-95 transition-all shrink-0 flex items-center justify-center shadow-2xs">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        <div class="min-w-0">
            <div class="flex items-center gap-2">
                <h2 class="text-xs sm:text-sm font-extrabold text-slate-900 tracking-tight leading-none truncate"><?= htmlspecialchars($pageTitle ?? 'Portal Akademik') ?></h2>
                <span class="hidden md:inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border text-[10px] font-bold uppercase tracking-wider <?= $roleBadge['class'] ?>">
                    <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                    <?= $roleBadge['label'] ?>
                </span>
            </div>
            <p class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 truncate">SMK Negeri 1 Takalar &bull; TA 2026/2027 Ganjil</p>
        </div>
    </div>

    <!-- Center: Quick Portal Home Shortcut (Desktop only) -->
    <div class="hidden md:flex items-center gap-2">
        <a href="index.php" target="_blank" class="btn-press flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 hover:border-brand-500/40 bg-slate-50/70 hover:bg-white text-xs font-semibold text-slate-600 hover:text-brand-700 shadow-crisp transition-all">
            <i data-lucide="globe" class="w-3.5 h-3.5 text-brand-600"></i>
            <span>Portal Sekolah</span>
            <i data-lucide="external-link" class="w-3 h-3 text-slate-400"></i>
        </a>
    </div>

    <!-- Right: Notifications, Profile, Logout -->
    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <!-- Notification Dropdown -->
        <div class="relative">
            <button id="notif-toggle-btn" onclick="toggleNotifPopover()" aria-label="Buka Notifikasi" class="btn-press relative p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <i data-lucide="bell" class="w-4 h-4"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-takalarGold-500 ring-2 ring-white"></span>
            </button>

            <!-- Popover (Responsive: Full-width card with padding on mobile, right-anchored popover on desktop) -->
            <div id="notif-popover" class="hidden fixed inset-x-3 top-16 max-w-sm mx-auto sm:max-w-none sm:mx-0 sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-80 bg-white/95 backdrop-blur-2xl rounded-3xl shadow-lift border border-white/80 py-3 z-50 animate-spring-pop">
                <div class="px-4 pb-2.5 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Notifikasi Terkini</h3>
                        <span class="text-[10px] bg-sky-50 text-brand-700 font-bold px-2 py-0.5 rounded-full border border-brand-200/60">Sistem Aktif</span>
                    </div>
                    <button type="button" onclick="toggleNotifPopover()" aria-label="Tutup Notifikasi" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto custom-scrollbar">
                    <?php if (empty($unreadNotifs)): ?>
                        <div class="p-5 text-center text-xs text-slate-400">Tidak ada notifikasi baru saat ini.</div>
                    <?php else: ?>
                        <?php foreach ($unreadNotifs as $n): ?>
                            <div class="px-4 py-3 hover:bg-slate-50/80 transition-colors cursor-pointer">
                                <p class="text-xs font-bold text-slate-800 leading-snug break-words"><?= htmlspecialchars($n['title']) ?></p>
                                <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2 break-words"><?= htmlspecialchars($n['message']) ?></p>
                                <span class="text-[9px] font-mono text-slate-400 mt-1 inline-block"><?= date('d M Y, H:i', strtotime($n['created_at'])) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- User Profile Pill -->
        <div class="flex items-center gap-2 pl-2.5 sm:pl-3 border-l border-slate-200">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-brand-900 to-brand-700 text-takalarGold-400 font-extrabold flex items-center justify-center text-xs shadow-crisp border border-white/20 shrink-0">
                    <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                </div>
                <div class="hidden lg:block text-left">
                    <p class="text-xs font-bold text-slate-900 leading-none truncate max-w-[140px]"><?= htmlspecialchars($user['name'] ?? 'Pengguna') ?></p>
                    <p class="text-[10px] text-slate-400 mt-1 truncate max-w-[140px]"><?= htmlspecialchars($user['email'] ?? '') ?></p>
                </div>
            </div>
            
            <a href="index.php?action=logout" title="Keluar dari Sistem (Logout)" class="btn-press ml-0.5 p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-all">
                <i data-lucide="log-out" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</header>

<script>
function toggleNotifPopover() {
    const pop = document.getElementById('notif-popover');
    if (pop) {
        pop.classList.toggle('hidden');
        if (window.lucide) lucide.createIcons();
    }
}
document.addEventListener('click', function(e) {
    const pop = document.getElementById('notif-popover');
    const btn = document.getElementById('notif-toggle-btn');
    if (pop && btn && !pop.contains(e.target) && !btn.contains(e.target)) {
        pop.classList.add('hidden');
    }
});
</script>
