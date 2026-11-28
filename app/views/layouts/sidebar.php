<?php
// app/views/layouts/sidebar.php
if (!defined('APP_INIT')) die('Direct access not permitted');
$user = currentUser();
$role = $user['role'] ?? 'GUEST';
$currentPage = $_GET['page'] ?? '';

$roleBadges = [
    'STUDENT' => ['label' => 'Siswa Aktif', 'color' => 'bg-sky-50 text-sky-800 border-sky-200'],
    'TEACHER' => ['label' => 'Dewan Guru', 'color' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
    'ADMIN'   => ['label' => 'Tata Usaha / TU', 'color' => 'bg-amber-50 text-amber-800 border-amber-200'],
    'PARENT'  => ['label' => 'Wali Murid', 'color' => 'bg-purple-50 text-purple-800 border-purple-200'],
][$role] ?? ['label' => 'Tamu', 'color' => 'bg-slate-50 text-slate-700 border-slate-200'];
?>

<!-- Mobile Sidebar Backdrop Overlay -->
<div id="sidebar-backdrop" onclick="closeSidebar()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 transition-opacity duration-300 opacity-0 pointer-events-none lg:hidden"></div>

<!-- Sidebar Component (Responsive Drawer on Mobile, Static on Desktop - Dark Liquid Glass) -->
<aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] bg-[#030914]/85 backdrop-blur-3xl border-r border-white/10 flex flex-col shrink-0 no-print select-none transition-transform duration-300 ease-in-out -translate-x-full shadow-2xl lg:translate-x-0 lg:static lg:w-64 lg:z-auto lg:shadow-none text-slate-200">
    
    <!-- Brand / Logo Header -->
    <div class="h-16 flex items-center justify-between px-5 border-b border-white/10 bg-white/[0.03] backdrop-blur-md shrink-0">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-9 h-9 rounded-xl p-1 bg-white/10 border border-white/20 shadow-crisp flex items-center justify-center shrink-0 backdrop-blur-md">
                <img src="assets/img/logo_smkn1takalar.png" alt="Logo SMKN 1 Takalar" class="w-7 h-7 object-contain">
            </div>
            <div class="min-w-0">
                <h1 class="font-black text-white text-xs leading-none tracking-tight truncate uppercase">SMKN 1 TAKALAR</h1>
                <p class="text-[10px] font-bold text-sky-400 mt-1 flex items-center gap-1.5 leading-none">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse-dot"></span>
                    <span>LMS & CMS Terpadu</span>
                </p>
            </div>
        </div>

        <!-- Mobile Drawer Close Button -->
        <button type="button" onclick="closeSidebar()" aria-label="Tutup Menu Navigasi" class="lg:hidden p-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-white/10 transition-colors shrink-0">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Navigation Menu Items -->
    <div class="flex-1 overflow-y-auto px-3.5 py-4 custom-scrollbar space-y-6">
        <div>
            <p class="px-2.5 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Navigasi Utama</p>
            <nav class="space-y-0.5">
                <?php if ($role === 'STUDENT'): ?>
                    <a href="index.php?page=student_dashboard" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'student_dashboard' || empty($currentPage)) ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-sky-400"></i>
                        <span>Dashboard Siswa</span>
                    </a>
                    <a href="index.php?page=student_courses" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'student_courses' || $currentPage === 'course_detail') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="book-open-check" class="w-4 h-4 <?= ($currentPage === 'student_courses' || $currentPage === 'course_detail') ? 'text-sky-300' : 'text-indigo-400' ?>"></i>
                        <span>Mata Pelajaran & 16 Sesi</span>
                    </a>
                    <a href="index.php?page=student_dashboard#tasks" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5 transition-all">
                        <i data-lucide="check-square" class="w-4 h-4 text-amber-400"></i>
                        <span>Tugas & Praktikum</span>
                    </a>
                    <a href="index.php?page=print_report&student_id=1" target="_blank" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-emerald-400 hover:bg-emerald-500/10 border border-transparent hover:border-emerald-400/30 transition-all mt-1">
                        <i data-lucide="printer" class="w-4 h-4 text-emerald-400"></i>
                        <span>Cetak Rapor Resmi</span>
                    </a>

                <?php elseif ($role === 'TEACHER'): ?>
                    <a href="index.php?page=teacher_dashboard" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'teacher_dashboard' || empty($currentPage)) ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-sky-400"></i>
                        <span>Dashboard Guru</span>
                    </a>
                    <a href="index.php?page=teacher_submissions" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'teacher_submissions') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="file-check-2" class="w-4 h-4 text-emerald-400"></i>
                        <span>Koreksi Tugas Siswa</span>
                    </a>
                    <a href="index.php?page=teacher_sessions" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'teacher_sessions') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="folder-up" class="w-4 h-4 text-sky-400"></i>
                        <span>Kelola Sesi & Materi</span>
                    </a>
                    <a href="index.php?page=teacher_attendance_self" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'teacher_attendance_self') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="fingerprint" class="w-4 h-4 text-sky-400"></i>
                        <span>Presensi Mandiri Guru</span>
                    </a>
                    <a href="index.php?page=teacher_attendance_class" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'teacher_attendance_class') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="user-check" class="w-4 h-4 text-emerald-400"></i>
                        <span>Presensi Kelas Siswa</span>
                    </a>
                    <a href="index.php?page=teacher_gradebook" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'teacher_gradebook') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="award" class="w-4 h-4 text-takalarGold-400"></i>
                        <span>Gradebook & Penilaian</span>
                    </a>
                    <a href="index.php?page=teacher_contract" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'teacher_contract') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="sliders" class="w-4 h-4 text-amber-400"></i>
                        <span>Kontrak Bobot Nilai</span>
                    </a>
                    <a href="index.php?page=teacher_homeroom_reports" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'teacher_homeroom_reports') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="book-open-check" class="w-4 h-4 text-emerald-400"></i>
                        <span>Buku Rapor Wali Kelas</span>
                    </a>
                    <a href="index.php?page=print_attendance" target="_blank" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-emerald-400 hover:bg-emerald-500/10 border border-transparent hover:border-emerald-400/30 transition-all mt-1">
                        <i data-lucide="printer" class="w-4 h-4 text-emerald-400"></i>
                        <span>Cetak Rekap Presensi</span>
                    </a>

                <?php elseif ($role === 'ADMIN'): ?>
                    <a href="index.php?page=admin_dashboard" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'admin_dashboard' || empty($currentPage)) ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-sky-400"></i>
                        <span>Dashboard Admin</span>
                    </a>
                    <a href="index.php?page=admin_sessions" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'admin_sessions') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="calendar-clock" class="w-4 h-4 text-sky-400"></i>
                        <span>Sesi & Semester Aktif</span>
                    </a>
                    <a href="index.php?page=admin_classes" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'admin_classes' || $currentPage === 'admin_class_detail') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="layers" class="w-4 h-4 text-indigo-400"></i>
                        <span>Kelola Kelas & Rombel</span>
                    </a>
                    <a href="index.php?page=admin_courses" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'admin_courses') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="book-open" class="w-4 h-4 text-cyan-400"></i>
                        <span>Mata Pelajaran & Guru</span>
                    </a>
                    <a href="index.php?page=admin_users" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'admin_users') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="users" class="w-4 h-4 text-amber-400"></i>
                        <span>Master Akun Sekolah</span>
                    </a>
                    <a href="index.php?page=admin_promotion" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'admin_promotion') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="chevrons-up" class="w-4 h-4 text-sky-400"></i>
                        <span>Kenaikan Kelas Massal</span>
                    </a>
                    <a href="index.php?page=admin_teacher_attendance" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'admin_teacher_attendance') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="clipboard-check" class="w-4 h-4 text-emerald-400"></i>
                        <span>Pantauan Presensi Guru</span>
                    </a>
                    <a href="index.php?page=admin_cms" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'admin_cms') ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="newspaper" class="w-4 h-4 text-takalarGold-400"></i>
                        <span>CMS & Portal Berita</span>
                    </a>

                <?php elseif ($role === 'PARENT'): ?>
                    <a href="index.php?page=parent_dashboard" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all <?= ($currentPage === 'parent_dashboard' || empty($currentPage)) ? 'bg-brand-600/30 text-sky-300 border border-brand-400/40 shadow-[0_0_15px_rgba(56,189,248,0.2)]' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' ?>">
                        <i data-lucide="heart-handshake" class="w-4 h-4 text-sky-400"></i>
                        <span>Dashboard Monitoring</span>
                    </a>
                    <a href="index.php?page=parent_dashboard#grades" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5 transition-all">
                        <i data-lucide="file-text" class="w-4 h-4 text-indigo-400"></i>
                        <span>Rincian Nilai Anak</span>
                    </a>
                    <a href="index.php?page=parent_dashboard#invoices" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5 transition-all">
                        <i data-lucide="credit-card" class="w-4 h-4 text-amber-400"></i>
                        <span>Status Pembayaran SPP</span>
                    </a>
                    <a href="index.php?page=print_report&student_id=2" target="_blank" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-emerald-400 hover:bg-emerald-500/10 border border-transparent hover:border-emerald-400/30 transition-all mt-1">
                        <i data-lucide="printer" class="w-4 h-4 text-emerald-400"></i>
                        <span>Cetak Rapor Anak</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>

        <div>
            <p class="px-2.5 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Informasi Instansi</p>
            <div class="px-3.5 py-3 rounded-2xl bg-white/[0.04] border border-white/10 text-[11px] space-y-1 text-slate-300 backdrop-blur-md">
                <p class="font-bold text-white">SMKN 1 Takalar</p>
                <p>NPSN: <span class="font-mono text-takalarGold-400 font-semibold">40301565</span></p>
                <p>Akreditasi: <span class="font-bold text-emerald-400">A (Unggul)</span></p>
                <p class="text-[10px] text-slate-400 pt-1.5 border-t border-white/10">Galesong, Sulawesi Selatan</p>
            </div>
        </div>
    </div>

    <!-- User Profile & Logout Bottom Card -->
    <div class="p-3.5 border-t border-white/10 bg-white/[0.03] shrink-0 backdrop-blur-md">
        <div class="flex items-center justify-between gap-2.5">
            <div class="flex items-center gap-2 min-w-0">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-brand-900 via-brand-800 to-sky-700 text-takalarGold-400 font-extrabold flex items-center justify-center text-[11px] shrink-0 border border-white/20 shadow-crisp">
                    <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
                </div>
                <div class="truncate">
                    <p class="text-xs font-bold text-white truncate leading-none"><?= htmlspecialchars($user['name'] ?? 'Pengguna') ?></p>
                    <span class="inline-block mt-1 text-[9px] px-1.5 py-0.5 rounded-md font-bold uppercase tracking-wider border <?= $roleBadges['color'] ?>">
                        <?= $roleBadges['label'] ?>
                    </span>
                </div>
            </div>
            <a href="index.php?action=logout" title="Keluar Akun" class="btn-press text-rose-400 hover:text-rose-300 p-2 rounded-xl hover:bg-rose-500/15 transition-colors border border-rose-500/20">
                <i data-lucide="log-out" class="w-4 h-4 text-rose-400"></i>
            </a>
        </div>
    </div>
</aside>

<!-- Universal Mobile Sidebar Drawer Controller -->
<script>
window.openSidebar = function() {
    const sb = document.getElementById('app-sidebar');
    const bd = document.getElementById('sidebar-backdrop');
    if (sb && bd) {
        sb.classList.remove('-translate-x-full');
        sb.classList.add('translate-x-0');
        bd.classList.remove('opacity-0', 'pointer-events-none');
        bd.classList.add('opacity-100', 'pointer-events-auto');
        document.body.classList.add('overflow-hidden');
    }
};

window.closeSidebar = function() {
    const sb = document.getElementById('app-sidebar');
    const bd = document.getElementById('sidebar-backdrop');
    if (sb && bd) {
        sb.classList.remove('translate-x-0');
        sb.classList.add('-translate-x-full');
        bd.classList.remove('opacity-100', 'pointer-events-auto');
        bd.classList.add('opacity-0', 'pointer-events-none');
        document.body.classList.remove('overflow-hidden');
    }
};

window.toggleSidebar = function() {
    const sb = document.getElementById('app-sidebar');
    if (sb) {
        if (sb.classList.contains('translate-x-0')) {
            window.closeSidebar();
        } else {
            window.openSidebar();
        }
    }
};

// Auto-close on navigation link click on mobile devices
document.addEventListener('DOMContentLoaded', () => {
    const sb = document.getElementById('app-sidebar');
    if (sb) {
        sb.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    window.closeSidebar();
                }
            });
        });
    }
    if (window.lucide) {
        lucide.createIcons();
    }
});

// Close on Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        window.closeSidebar();
    }
});

// Auto-close when resizing to desktop viewport (>= 1024px)
window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) {
        window.closeSidebar();
    }
});
</script>
