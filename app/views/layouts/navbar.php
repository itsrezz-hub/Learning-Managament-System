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
    'ADMIN' => ['label' => 'Admin TU', 'class' => 'bg-amber-500/20 text-takalarGold-300 border-amber-400/30 backdrop-blur-md'],
    'TEACHER' => ['label' => 'Dewan Guru', 'class' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30 backdrop-blur-md'],
    'STUDENT' => ['label' => 'Siswa Aktif', 'class' => 'bg-sky-500/20 text-sky-300 border-sky-400/30 backdrop-blur-md'],
    'PARENT' => ['label' => 'Wali Murid', 'class' => 'bg-purple-500/20 text-purple-300 border-purple-400/30 backdrop-blur-md'],
][$currentRole] ?? ['label' => 'Tamu', 'class' => 'bg-white/10 text-slate-300 border-white/15'];
?>
<header class="h-16 bg-[#030914]/80 backdrop-blur-3xl border-b border-white/10 shadow-2xl px-3.5 sm:px-6 lg:px-8 flex items-center justify-between gap-3 sm:gap-4 shrink-0 no-print z-30 sticky top-0 text-white">
    <!-- Left: Mobile Hamburger Toggle & Page Title -->
    <div class="flex items-center gap-2.5 sm:gap-3.5 min-w-0">
        <!-- Hamburger Menu Button (Visible only on mobile/tablet < 1024px) -->
        <button type="button" onclick="toggleSidebar()" aria-label="Buka Menu Navigasi" class="lg:hidden p-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 border border-white/15 active:scale-95 transition-all shrink-0 flex items-center justify-center shadow-2xs backdrop-blur-md">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        <div class="min-w-0">
            <div class="flex items-center gap-2">
                <h2 class="text-xs sm:text-sm font-extrabold text-white tracking-tight leading-none truncate"><?= htmlspecialchars($pageTitle ?? 'Portal Akademik') ?></h2>
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[10px] font-bold uppercase tracking-wider <?= $roleBadge['class'] ?>">
                    <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                    <?= $roleBadge['label'] ?>
                </span>
            </div>
            <p class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-1 truncate">SMK Negeri 1 Takalar &bull; TA 2026/2027 Ganjil</p>
        </div>
    </div>

    <!-- Center: Quick Portal Home Shortcut (Desktop only) -->
    <div class="hidden md:flex items-center gap-2">
        <a href="index.php" target="_blank" class="btn-press flex items-center gap-2 px-3 py-1.5 rounded-xl border border-white/15 hover:border-brand-400/50 bg-white/5 hover:bg-white/10 text-xs font-semibold text-slate-300 hover:text-white shadow-crisp transition-all backdrop-blur-md">
            <i data-lucide="globe" class="w-3.5 h-3.5 text-sky-400"></i>
            <span>Portal Sekolah</span>
            <i data-lucide="external-link" class="w-3 h-3 text-sky-400"></i>
        </a>
    </div>

    <!-- Right: Notifications, Profile, Logout -->
    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <!-- Notification Dropdown -->
        <div class="relative">
            <button id="notif-toggle-btn" onclick="toggleNotifPopover()" aria-label="Buka Notifikasi" class="btn-press relative p-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-colors">
                <i data-lucide="bell" class="w-4 h-4 text-takalarGold-400"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-takalarGold-400 ring-2 ring-slate-900 shadow-[0_0_8px_rgba(251,191,36,0.6)]"></span>
            </button>

            <!-- Popover (Responsive: Full-width card with padding on mobile, right-anchored popover on desktop) -->
            <div id="notif-popover" class="hidden fixed left-3 right-3 top-[68px] sm:top-full sm:mt-2 sm:left-auto sm:right-0 sm:absolute w-auto sm:w-80 max-w-sm mx-auto sm:mx-0 bg-slate-900/95 backdrop-blur-3xl rounded-3xl shadow-2xl border border-white/15 py-3 z-50 animate-spring-pop text-white">
                <div class="px-4 pb-2.5 border-b border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xs font-extrabold text-white uppercase tracking-wider">Notifikasi Terkini</h3>
                        <span class="text-[10px] bg-brand-500/20 text-sky-300 font-bold px-2 py-0.5 rounded-full border border-brand-400/30">Sistem Aktif</span>
                    </div>
                    <button type="button" onclick="toggleNotifPopover()" aria-label="Tutup Notifikasi" class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition-colors">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
                <div class="divide-y divide-white/10 max-h-72 overflow-y-auto custom-scrollbar">
                    <?php if (empty($unreadNotifs)): ?>
                        <div class="p-5 text-center text-xs text-slate-400">Tidak ada notifikasi baru saat ini.</div>
                    <?php else: ?>
                        <?php foreach ($unreadNotifs as $n): ?>
                            <div class="px-4 py-3 hover:bg-white/5 transition-colors cursor-pointer">
                                <p class="text-xs font-bold text-white leading-snug break-words"><?= htmlspecialchars($n['title']) ?></p>
                                <p class="text-[11px] text-slate-300 mt-0.5 line-clamp-2 break-words"><?= htmlspecialchars($n['message']) ?></p>
                                <span class="text-[9px] font-mono text-slate-400 mt-1 inline-block"><?= date('d M Y, H:i', strtotime($n['created_at'])) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- User Profile Pill -->
        <div class="flex items-center gap-2 pl-2.5 sm:pl-3 border-l border-white/15">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-brand-900 via-brand-800 to-sky-700 text-takalarGold-400 font-extrabold flex items-center justify-center text-xs shadow-crisp border border-white/20 shrink-0">
                    <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                </div>
                <div class="hidden lg:block text-left">
                    <p class="text-xs font-bold text-white leading-none truncate max-w-[140px]"><?= htmlspecialchars($user['name'] ?? 'Pengguna') ?></p>
                    <p class="text-[10px] text-slate-400 mt-1 truncate max-w-[140px]"><?= htmlspecialchars($user['email'] ?? '') ?></p>
                </div>
            </div>
            
            <a href="index.php?action=logout" title="Keluar dari Sistem (Logout)" class="btn-press ml-0.5 p-2 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/20 transition-all">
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
