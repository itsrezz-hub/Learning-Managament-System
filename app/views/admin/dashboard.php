<?php
// app/views/admin/dashboard.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Admin Header (Modern Maritime Editorial Bento) -->
            <div class="bg-gradient-to-r from-brand-950 via-brand-900 to-slate-900 rounded-2xl p-6 sm:p-7 text-white shadow-ambient border border-white/10 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-80 h-full bg-[radial-gradient(#ffffff08_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

                <div class="flex items-center gap-4 sm:gap-5 relative z-10">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl bg-brand-800/80 backdrop-blur-md p-1 border-2 border-takalarGold-400/40 shrink-0 flex items-center justify-center text-xl font-black uppercase text-takalarGold-400 font-mono shadow-crisp">
                        <?= strtoupper(substr(preg_replace('/^(Drs\.|Dr\.|Hj\.|H\.|Ir\.)\s*/i', '', $user['name']), 0, 2)) ?>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded font-mono text-[10px] font-bold bg-amber-500/20 text-takalarGold-400 border border-takalarGold-400/30 uppercase tracking-wider">
                                Administrator Tata Usaha (TU)
                            </span>
                            <span class="text-xs font-mono text-slate-300">Hak Akses Penuh Sekolah</span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Super Admin
                            </span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black tracking-tight leading-tight"><?= htmlspecialchars($user['name']) ?></h2>
                        <p class="text-xs text-slate-300 mt-1 flex items-center gap-1.5">
                            <i data-lucide="shield" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Pengendali Master Data Siswa, Dewan Guru, CMS & Rombel &bull; SMKN 1 Takalar</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 relative z-10 shrink-0">
                    <a href="index.php?page=admin_promotion" class="btn-press px-3.5 py-2 rounded-lg bg-takalarGold-500 hover:bg-takalarGold-600 text-slate-950 text-xs font-black shadow-crisp flex items-center gap-2">
                        <i data-lucide="chevrons-up" class="w-3.5 h-3.5"></i>
                        <span>Kenaikan Kelas Massal</span>
                    </a>
                    <a href="index.php?page=admin_cms" class="btn-press px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-md border border-white/20 flex items-center gap-2">
                        <i data-lucide="newspaper" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span>Kelola CMS Berita</span>
                    </a>
                </div>
            </div>

            <!-- 4 Telemetry Metrics (Asymmetric Bento) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Total Siswa Aktif</span>
                        <h3 class="text-2xl font-black text-slate-900 mt-0.5 font-mono"><?= $stats['students'] ?></h3>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">Terdaftar resmi di Dapodik</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center shrink-0 border border-brand-200">
                        <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Dewan Guru</span>
                        <h3 class="text-2xl font-black text-slate-900 mt-0.5 font-mono"><?= $stats['teachers'] ?></h3>
                        <p class="text-[11px] text-emerald-600 font-bold mt-1">Pengampu 12 Jurusan</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Rombel / Kelas</span>
                        <h3 class="text-2xl font-black text-slate-900 mt-0.5 font-mono"><?= $stats['classes'] ?></h3>
                        <p class="text-[11px] text-indigo-600 font-bold mt-1">Tingkat X, XI, & XII</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0 border border-indigo-200">
                        <i data-lucide="layers" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Artikel & Berita CMS</span>
                        <h3 class="text-2xl font-black text-takalarGold-600 mt-0.5 font-mono"><?= $stats['posts'] ?></h3>
                        <p class="text-[11px] text-amber-600 font-bold mt-1">Pengumuman & Agenda</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-amber-50 text-takalarGold-600 flex items-center justify-center shrink-0 border border-amber-200">
                        <i data-lucide="newspaper" class="w-5 h-5"></i>
                    </div>
                </div>
            </div>

            <!-- 2-Columns: Teacher Daily Attendance Oversight & Quick CMS Management -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left: Teacher Presence Monitor (8 Cols) -->
                <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Pantauan Presensi Guru Hari Ini (<?= date('d M Y') ?>)</h3>
                            <p class="text-xs text-slate-500">Monitoring kehadiran dewan guru oleh Kepala Sekolah & Staf TU</p>
                        </div>
                        <a href="index.php?page=admin_teacher_attendance" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                            <span>Lihat Riwayat Penuh</span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </a>
                    </div>

                    <div class="space-y-3">
                        <?php foreach ($teacherAttendances as $ta): ?>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center shrink-0">
                                        <?= strtoupper(substr($ta['teacher_name'], 0, 2)) ?>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold text-slate-900"><?= htmlspecialchars($ta['teacher_name']) ?></h4>
                                        <p class="text-[11px] text-slate-500">NIP: <?= htmlspecialchars($ta['nip']) ?> &bull; <?= htmlspecialchars($ta['specialty']) ?></p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 text-xs">
                                    <?php if (!empty($ta['check_in_time'])): ?>
                                        <div class="text-right">
                                            <div class="flex items-center gap-1.5 justify-end">
                                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px] inline-block font-mono">
                                                    HADIR &bull; <?= $ta['check_in_time'] ?>
                                                </span>
                                                <?php if (!empty($ta['latitude']) && !empty($ta['longitude'])): ?>
                                                    <a href="https://www.google.com/maps?q=<?= $ta['latitude'] ?>,<?= $ta['longitude'] ?>" target="_blank" rel="noopener noreferrer" class="px-2 py-0.5 rounded-full bg-sky-100 hover:bg-sky-200 text-sky-800 font-bold text-[10px] inline-flex items-center gap-1 border border-sky-300 font-mono transition-colors" title="Buka Titik GPS di Google Maps">
                                                        <i data-lucide="map-pin" class="w-3 h-3 text-sky-600"></i>
                                                        <span>Maps ↗</span>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                            <span class="block text-[10px] text-slate-400 mt-0.5"><?= htmlspecialchars($ta['notes'] ?? '-') ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 font-bold text-[11px]">
                                            Belum Check-In
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right: Quick Management Links (4 Cols) -->
                <div class="lg:col-span-4 space-y-6">
                    
                    <!-- No Self Registration Info Box -->
                    <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-3xl p-6 border border-amber-200/80 shadow-sm space-y-3">
                        <div class="flex items-center gap-2 text-amber-900 font-bold text-xs">
                            <i data-lucide="shield-check" class="w-4 h-4 text-amber-600"></i>
                            <span>Sentralisasi Akun Siswa & Guru</span>
                        </div>
                        <h4 class="text-sm font-bold text-amber-950">Master Akun Terpusat</h4>
                        <p class="text-xs text-amber-900/80 leading-relaxed">
                            Pendaftaran mandiri dinonaktifkan. Seluruh kredensial akun siswa, dewan guru, dan orang tua dibuat dan dikelola langsung oleh administrator TU.
                        </p>
                        <a href="index.php?page=admin_users" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold shadow-md shadow-amber-600/20 transition-all flex items-center justify-center gap-2">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                            <span>Kelola Master Akun Pengguna</span>
                        </a>
                    </div>

                    <!-- Bulk Class Promotion Shortcut -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-3">
                        <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                            <i data-lucide="chevrons-up" class="w-4 h-4 text-sky-600"></i>
                            <span>Proses Akhir Tahun Ajaran</span>
                        </h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Pindahkan seluruh siswa ke kelas baru atau proses kelulusan siswa kelas XII menjadi alumni sekolah dalam 1 klik massal.
                        </p>
                        <a href="index.php?page=admin_promotion" class="w-full py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold shadow-md shadow-sky-600/20 transition-all flex items-center justify-center gap-2">
                            <span>Buka Modul Kenaikan Kelas</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>

                </div>

            </div>

        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
