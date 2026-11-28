<?php
// app/views/admin/sessions.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';

$isFullyClear = (count($finalGradeStudents) === 0 && count($lowerGradeStudents) === 0);
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-800 text-xs font-bold">Siklus Akademik Sekolah</span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs text-slate-500 font-medium">Pengaturan Sesi & Pembekuan Arsip</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Sesi Akademik & Konfigurasi Pergantian Semester</h2>
                    <p class="text-xs text-slate-500">Seluruh role (Guru, Siswa, Ortu) selalu berfokus pada 1 semester aktif, sementara semester lampau tersimpan aman di arsip</p>
                </div>

                <div class="flex items-center gap-3">
                    <button onclick="openModal('modal-start-session')" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 flex items-center gap-2 transition-all">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Buka / Mulai Semester Baru</span>
                    </button>
                </div>
            </div>

            <!-- Active Session Hero Banner -->
            <?php if (!empty($activeSession)): ?>
                <div class="bg-gradient-to-r from-sky-600 via-indigo-600 to-sky-800 rounded-3xl p-8 text-white shadow-xl shadow-sky-600/10 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                    <div class="space-y-2 relative z-10">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/20 text-xs font-bold text-sky-100">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>STATUS: SEDANG BERJALAN AKTIF</span>
                        </div>
                        <h3 class="text-3xl font-black tracking-tight">
                            Tahun Ajaran <?= htmlspecialchars($activeSession['name']) ?> &bull; Semester <?= htmlspecialchars($activeSession['semester']) ?>
                        </h3>
                        <p class="text-xs text-sky-100/90 max-w-xl leading-relaxed">
                            Seluruh antarmuka Siswa, Guru, dan Wali Murid saat ini berfokus menampilkan jadwal, presensi, 16 sesi materi, dan tugas pada semester ini.
                        </p>
                    </div>

                    <div class="flex items-center gap-4 relative z-10 shrink-0">
                        <div class="text-center px-4 py-3 bg-white/10 rounded-2xl backdrop-blur-md border border-white/20">
                            <span class="text-2xl font-black block"><?= $totalClasses ?></span>
                            <span class="text-[10px] text-sky-200 uppercase font-bold">Rombel Aktif</span>
                        </div>
                        <div class="text-center px-4 py-3 bg-white/10 rounded-2xl backdrop-blur-md border border-white/20">
                            <span class="text-2xl font-black block"><?= $totalStudents ?></span>
                            <span class="text-[10px] text-sky-200 uppercase font-bold">Siswa Belajar</span>
                        </div>
                        <div class="text-center px-4 py-3 bg-white/10 rounded-2xl backdrop-blur-md border border-white/20">
                            <span class="text-2xl font-black block"><?= $totalCourses ?></span>
                            <span class="text-[10px] text-sky-200 uppercase font-bold">Mata Pelajaran</span>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="p-6 rounded-3xl bg-amber-50 border border-amber-200 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <i data-lucide="alert-triangle" class="w-6 h-6 text-amber-600"></i>
                        <div>
                            <h4 class="text-sm font-bold text-amber-950">Belum Ada Sesi Semester yang Aktif!</h4>
                            <p class="text-xs text-amber-800">Silakan klik tombol "Buka / Mulai Semester Baru" untuk mengaktifkan proses akademik.</p>
                        </div>
                    </div>
                    <button onclick="openModal('modal-start-session')" class="px-4 py-2 bg-amber-600 text-white font-bold rounded-xl text-xs">Mulai Sesi Sekarang</button>
                </div>
            <?php endif; ?>

            <!-- ======================================================== -->
            <!-- GATEKEEPER READINESS AUDIT BAR (AUDIT KESIAPAN TRANSISI) -->
            <!-- ======================================================== -->
            <div class="rounded-3xl p-6 border shadow-sm transition-all <?= $isFullyClear ? 'bg-emerald-50/60 border-emerald-200' : 'bg-amber-50/70 border-amber-200' ?>">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="p-1 rounded-lg <?= $isFullyClear ? 'bg-emerald-600 text-white' : 'bg-amber-600 text-white' ?>">
                                <i data-lucide="<?= $isFullyClear ? 'shield-check' : 'alert-octagon' ?>" class="w-4 h-4"></i>
                            </span>
                            <h3 class="text-sm font-black <?= $isFullyClear ? 'text-emerald-950' : 'text-amber-950' ?>">
                                Gatekeeper Kesiapan Pergantian Semester & Tahun Ajaran
                            </h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase <?= $isFullyClear ? 'bg-emerald-200 text-emerald-900' : 'bg-amber-200 text-amber-900 animate-pulse' ?>">
                                <?= $isFullyClear ? 'Semua CLEAR' : 'Perlu Tindakan Admin' ?>
                            </span>
                        </div>
                        <p class="text-xs <?= $isFullyClear ? 'text-emerald-800' : 'text-amber-800' ?> leading-relaxed">
                            <?php if ($isFullyClear): ?>
                                Seluruh siswa kelas 12 telah diluluskan menjadi Alumni resmi dan kenaikan kelas 10 & 11 telah tuntas. Sistem 100% CLEAR untuk membuka tahun ajaran baru!
                            <?php else: ?>
                                Sebelum membuka Tahun Ajaran Baru, Admin <strong>wajib</strong> meluluskan siswa Kelas 12 dan mempromosikan siswa Kelas 10 & 11 agar rombel bersih dan tidak ada status menggantung.
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <!-- Pill Status Kelulusan -->
                        <div class="px-3.5 py-2 rounded-xl border flex items-center gap-2 text-xs font-bold <?= count($finalGradeStudents) > 0 ? 'bg-white border-amber-300 text-amber-900' : 'bg-white border-emerald-300 text-emerald-900' ?>">
                            <i data-lucide="<?= count($finalGradeStudents) > 0 ? 'alert-triangle' : 'check-circle' ?>" class="w-4 h-4 <?= count($finalGradeStudents) > 0 ? 'text-amber-600' : 'text-emerald-600' ?>"></i>
                            <span>Kelas 12: <?= count($finalGradeStudents) > 0 ? count($finalGradeStudents) . ' Belum Lulus' : '0 (CLEAR)' ?></span>
                        </div>

                        <!-- Pill Status Kenaikan Kelas -->
                        <div class="px-3.5 py-2 rounded-xl border flex items-center gap-2 text-xs font-bold <?= count($lowerGradeStudents) > 0 ? 'bg-white border-amber-300 text-amber-900' : 'bg-white border-emerald-300 text-emerald-900' ?>">
                            <i data-lucide="<?= count($lowerGradeStudents) > 0 ? 'alert-triangle' : 'check-circle' ?>" class="w-4 h-4 <?= count($lowerGradeStudents) > 0 ? 'text-amber-600' : 'text-emerald-600' ?>"></i>
                            <span>Kelas 10-11: <?= count($lowerGradeStudents) > 0 ? count($lowerGradeStudents) . ' Perlu Promosi' : '0 (CLEAR)' ?></span>
                        </div>

                        <!-- Tombol Buka Popup Konfigurasi -->
                        <button onclick="openModal('modal-start-session')" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm">
                            <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                            <span>Konfigurasi & Clear-kan Sekarang</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- PANDUAN ALUR KONFIGURASI AWAL SESI (INITIAL SETUP WIZARD) -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">📌 Panduan Konfigurasi Awal Sesi Semester Baru (Checklist Staf TU)</h3>
                        <p class="text-xs text-slate-500">Ikuti 4 langkah terstruktur berikut saat memasuki awal semester atau tahun ajaran baru</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-bold border border-sky-100">
                        Standar Prosedur Operasional
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    
                    <!-- Step 1 -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col justify-between space-y-4 hover:border-sky-300 transition-colors">
                        <div class="space-y-2">
                            <span class="w-7 h-7 rounded-lg bg-sky-600 text-white flex items-center justify-center text-xs font-black">1</span>
                            <h4 class="text-xs font-black text-slate-900">Buka Sesi Semester Baru</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Tentukan nama tahun ajaran dan semester (Ganjil/Genap), pilih apakah menyalin data kelas lama atau kenaikan kelas baru.
                            </p>
                        </div>
                        <button onclick="openModal('modal-start-session')" class="w-full py-2 bg-white hover:bg-sky-50 border border-slate-200 text-sky-700 font-bold rounded-xl text-[11px] transition-colors">
                            Buka Sesi Sekarang &rarr;
                        </button>
                    </div>

                    <!-- Step 2 -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col justify-between space-y-4 hover:border-indigo-300 transition-colors">
                        <div class="space-y-2">
                            <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-xs font-black">2</span>
                            <h4 class="text-xs font-black text-slate-900">Konfigurasi Rombel & Wali Kelas</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Buat nama rombel kelas, tunjuk dewan guru sebagai wali kelas resmi, dan alokasikan daftar siswa yang masuk di kelas tersebut.
                            </p>
                        </div>
                        <a href="index.php?page=admin_classes" class="w-full py-2 bg-white hover:bg-indigo-50 border border-slate-200 text-indigo-700 font-bold rounded-xl text-[11px] text-center transition-colors">
                            Kelola Rombel Kelas &rarr;
                        </a>
                    </div>

                    <!-- Step 3 -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col justify-between space-y-4 hover:border-emerald-300 transition-colors">
                        <div class="space-y-2">
                            <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs font-black">3</span>
                            <h4 class="text-xs font-black text-slate-900">Distribusi Mapel (Multi-Kelas)</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Tambahkan kurikulum mata pelajaran, tunjuk guru penanggung jawab, dan centang beberapa kelas sekaligus via checkbox.
                            </p>
                        </div>
                        <a href="index.php?page=admin_courses" class="w-full py-2 bg-white hover:bg-emerald-50 border border-slate-200 text-emerald-700 font-bold rounded-xl text-[11px] text-center transition-colors">
                            Kelola Mata Pelajaran &rarr;
                        </a>
                    </div>

                    <!-- Step 4 -->
                    <div class="p-5 rounded-2xl bg-emerald-50/50 border border-emerald-200 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <span class="w-7 h-7 rounded-lg bg-emerald-700 text-white flex items-center justify-center text-xs font-black">4</span>
                            <h4 class="text-xs font-black text-emerald-950">Publikasikan Sesi Aktif</h4>
                            <p class="text-[11px] text-emerald-800 leading-relaxed">
                                Sistem otomatis mengarahkan seluruh portal Guru, Siswa, dan Orang Tua ke semester aktif. Semester lalu dibekukan ke arsip.
                            </p>
                        </div>
                        <span class="text-center py-2 text-[11px] font-black text-emerald-700 bg-white rounded-xl border border-emerald-200">
                            ✓ Otomatis Tersinkron
                        </span>
                    </div>

                </div>
            </div>

            <!-- ======================================================== -->
            <!-- ======================================================== -->
            <!-- TAB ARSIP SEMESTER MASA LALU (FROZEN ARCHIVE) -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900">🗄️ Tab Arsip Riwayat Semester Masa Lalu</h3>
                            <span id="past-sessions-count-badge" class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full border border-slate-200">
                                Menampilkan <?= count($pastSessions) ?> arsip
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Daftar semester yang telah selesai dan dibekukan. Data nilai rapor dan presensi tetap tersimpan permanen</p>
                    </div>

                    <!-- Search Bar & Semester Filter -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative w-full sm:w-56">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input type="text" id="past-sessions-search" oninput="filterPastSessions()" placeholder="Cari tahun ajaran..." class="w-full pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                            <button id="past-sessions-search-clear" onclick="clearPastSessionSearch()" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5 rounded-md hover:bg-slate-200/50">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>

                        <select id="past-sessions-filter-semester" onchange="filterPastSessions()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                            <option value="ALL">Semua Semester</option>
                            <option value="GANJIL">Semester Ganjil</option>
                            <option value="GENAP">Semester Genap</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">Tahun Ajaran</th>
                                <th class="pb-3">Semester</th>
                                <th class="pb-3">Status Arsip</th>
                                <th class="pb-3 text-right">Aksi Arsip</th>
                            </tr>
                        </thead>
                        <tbody id="past-sessions-table-body" class="divide-y divide-slate-100">
                            <?php if (empty($pastSessions)): ?>
                                <tr id="past-sessions-empty-default">
                                    <td colspan="5" class="py-8 text-center text-slate-400">
                                        Belum ada riwayat semester masa lalu yang diarsipkan. Semester yang ditutup akan otomatis muncul di tabel arsip ini.
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <?php $no = 1; foreach ($pastSessions as $ps): ?>
                                <tr class="hover:bg-slate-50/50 past-session-row"
                                    data-name="<?= htmlspecialchars(strtolower($ps['name'])) ?>"
                                    data-semester="<?= htmlspecialchars($ps['semester']) ?>">
                                    <td class="py-3.5 font-semibold text-slate-400 past-session-num"><?= $no++ ?></td>
                                    <td class="py-3.5 font-bold text-slate-900 text-sm">
                                        <?= htmlspecialchars($ps['name']) ?>
                                    </td>
                                    <td class="py-3.5 font-semibold text-slate-700">
                                        <?= htmlspecialchars($ps['semester']) ?>
                                    </td>
                                    <td class="py-3.5">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-600 border border-slate-200">
                                            <i data-lucide="lock" class="w-3 h-3 text-slate-400"></i>
                                            <span>TERKUNCI & DIARSIPKAN</span>
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <a href="index.php?page=admin_promotion" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg text-xs inline-flex items-center gap-1">
                                            <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                            <span>Lihat Rekap Nilai</span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- Empty Search Row -->
                            <tr id="past-sessions-no-results-row" class="hidden">
                                <td colspan="5" class="py-10 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                            <i data-lucide="search-x" class="w-5 h-5"></i>
                                        </div>
                                        <p class="text-xs font-bold text-slate-700">Tidak ada riwayat semester yang sesuai</p>
                                        <p class="text-[11px] text-slate-400">Coba ubah kata kunci pencarian atau ganti filter semester.</p>
                                        <button onclick="resetPastSessionFilters()" class="mt-1 px-3 py-1 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-lg text-xs font-bold transition-all">
                                            Reset Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: POPUP KONFIGURASI PERGANTIAN SEMESTER & GATEKEEPER -->
<!-- ======================================================== -->
<div id="modal-start-session" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full p-6 sm:p-8 space-y-6 max-h-[90vh] overflow-y-auto custom-scrollbar">
        
        <!-- Header Popup -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-800 text-[10px] font-bold">Wizard Transisi Sesi</span>
                    <span class="text-xs text-slate-400">&bull;</span>
                    <span class="text-xs text-slate-500 font-semibold">Verifikasi Wajib Staf TU</span>
                </div>
                <h3 class="text-lg font-black text-slate-900 tracking-tight">Konfigurasi Pergantian Semester & Gatekeeper</h3>
                <p class="text-xs text-slate-500">Kenaikan kelas massal dan kelulusan siswa wajib diproses CLEAR sebelum membuka tahun ajaran baru.</p>
            </div>
            <button onclick="closeModal('modal-start-session')" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- ======================================================== -->
        <!-- CHECKLIST GATEKEEPER WAJIB (MUST BE CLEAR FOR NEW YEAR) -->
        <!-- ======================================================== -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h4 class="text-xs font-black text-slate-900 uppercase tracking-wider flex items-center gap-1.5">
                    <i data-lucide="shield-alert" class="w-4 h-4 text-sky-600"></i>
                    <span>Prasyarat Gatekeeper (Wajib CLEAR untuk Tahun Ajaran Baru)</span>
                </h4>
                <span class="text-[11px] font-bold <?= $isFullyClear ? 'text-emerald-600' : 'text-amber-600' ?>">
                    <?= $isFullyClear ? '✓ Semua Prasyarat Terpenuhi' : '⚠️ Masih Ada Data Menunggu Tindakan' ?>
                </span>
            </div>

            <!-- Box 1: Kelulusan Siswa Kelas 12 -->
            <div class="p-4 rounded-2xl border transition-all <?= count($finalGradeStudents) > 0 ? 'bg-amber-50/70 border-amber-300' : 'bg-emerald-50/70 border-emerald-300' ?>">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full <?= count($finalGradeStudents) > 0 ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500' ?>"></span>
                            <span class="text-xs font-black <?= count($finalGradeStudents) > 0 ? 'text-amber-950' : 'text-emerald-950' ?>">
                                1. Kelulusan Siswa Tingkat Akhir (Kelas 12)
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= count($finalGradeStudents) > 0 ? 'bg-amber-200 text-amber-900' : 'bg-emerald-200 text-emerald-900' ?>">
                                <?= count($finalGradeStudents) > 0 ? count($finalGradeStudents) . ' Siswa Aktif' : '✓ CLEAR' ?>
                            </span>
                        </div>
                        <p class="text-[11px] <?= count($finalGradeStudents) > 0 ? 'text-amber-800' : 'text-emerald-800' ?> leading-relaxed">
                            <?php if (count($finalGradeStudents) > 0): ?>
                                Masih ada <?= count($finalGradeStudents) ?> siswa kelas 12 aktif. Wajib diluluskan menjadi Alumni dan diterbitkan nomor SKL resmi.
                            <?php else: ?>
                                Seluruh siswa kelas 12 telah diluluskan menjadi Alumni resmi (Total: <?= $alumniCount ?> Alumni terdaftar di Portal Alumni).
                            <?php endif; ?>
                        </p>
                    </div>

                    <?php if (count($finalGradeStudents) > 0): ?>
                        <form action="index.php?action=graduate_final_students" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin meluluskan seluruh <?= count($finalGradeStudents) ?> siswa Kelas 12 menjadi Alumni resmi?')">
                            <input type="hidden" name="from_wizard" value="1">
                            <button type="submit" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs flex items-center gap-1.5 shadow-sm shadow-emerald-600/20 whitespace-nowrap transition-all">
                                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                                <span>🎓 Eksekusi Kelulusan (1-Click)</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Lulus Tuntas</span>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Preview Siswa Kelas 12 jika masih ada -->
                <?php if (count($finalGradeStudents) > 0): ?>
                    <div class="mt-3 pt-3 border-t border-amber-200/60 flex flex-wrap gap-1.5">
                        <span class="text-[10px] font-bold text-amber-900 mr-1 self-center">Daftar Siswa:</span>
                        <?php foreach ($finalGradeStudents as $st): ?>
                            <span class="px-2 py-0.5 rounded-lg bg-white/80 border border-amber-200 text-[10px] font-bold text-amber-900">
                                <?= htmlspecialchars($st['student_name']) ?> (<?= htmlspecialchars($st['class_name']) ?>)
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Box 2: Kenaikan Kelas Siswa Kelas 10 & 11 -->
            <div class="p-4 rounded-2xl border transition-all <?= count($lowerGradeStudents) > 0 ? 'bg-indigo-50/70 border-indigo-300' : 'bg-emerald-50/70 border-emerald-300' ?>">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full <?= count($lowerGradeStudents) > 0 ? 'bg-indigo-500 animate-pulse' : 'bg-emerald-500' ?>"></span>
                            <span class="text-xs font-black <?= count($lowerGradeStudents) > 0 ? 'text-indigo-950' : 'text-emerald-950' ?>">
                                2. Kenaikan Kelas Siswa (Kelas 10 & 11)
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= count($lowerGradeStudents) > 0 ? 'bg-indigo-200 text-indigo-900' : 'bg-emerald-200 text-emerald-900' ?>">
                                <?= count($lowerGradeStudents) > 0 ? count($lowerGradeStudents) . ' Siswa Perlu Naik' : '✓ CLEAR' ?>
                            </span>
                        </div>
                        <p class="text-[11px] <?= count($lowerGradeStudents) > 0 ? 'text-indigo-800' : 'text-emerald-800' ?> leading-relaxed">
                            <?php if (count($lowerGradeStudents) > 0): ?>
                                Terdapat <?= count($lowerGradeStudents) ?> siswa kelas 10 & 11. Siswa kelas 11 akan naik ke kelas 12, dan kelas 10 ke kelas 11.
                            <?php else: ?>
                                Seluruh siswa kelas 10 & 11 telah dipromosikan ke jenjang rombel berikutnya.
                            <?php endif; ?>
                        </p>
                    </div>

                    <?php if (count($lowerGradeStudents) > 0): ?>
                        <form action="index.php?action=promote_lower_students" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mempromosikan seluruh <?= count($lowerGradeStudents) ?> siswa Kelas 10 & 11 ke jenjang rombel berikutnya?')">
                            <input type="hidden" name="from_wizard" value="1">
                            <button type="submit" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs flex items-center gap-1.5 shadow-sm shadow-indigo-600/20 whitespace-nowrap transition-all">
                                <i data-lucide="arrow-up-circle" class="w-4 h-4"></i>
                                <span>⚡ Eksekusi Kenaikan (1-Click)</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Kenaikan Tuntas</span>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Preview Siswa Kelas 10 & 11 jika masih ada -->
                <?php if (count($lowerGradeStudents) > 0): ?>
                    <div class="mt-3 pt-3 border-t border-indigo-200/60 flex flex-wrap gap-1.5">
                        <span class="text-[10px] font-bold text-indigo-900 mr-1 self-center">Daftar Siswa:</span>
                        <?php foreach ($lowerGradeStudents as $st): ?>
                            <span class="px-2 py-0.5 rounded-lg bg-white/80 border border-indigo-200 text-[10px] font-bold text-indigo-900">
                                <?= htmlspecialchars($st['student_name']) ?> (<?= htmlspecialchars($st['class_name']) ?> &rarr; Tingkat <?= $st['grade_level'] + 1 ?>)
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- FORM AKTIVASI SESI AKADEMIK BARU -->
        <!-- ======================================================== -->
        <form action="index.php?action=start_academic_session" method="POST" class="space-y-4 pt-2 border-t border-slate-100">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Ajaran Baru</label>
                    <input type="text" name="name" value="2027/2028" required placeholder="Contoh: 2027/2028" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Semester</label>
                    <select name="semester" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        <option value="GANJIL" selected>Semester GANJIL (Awal Tahun Ajaran)</option>
                        <option value="GENAP">Semester GENAP (Lanjutan)</option>
                    </select>
                </div>
            </div>

            <!-- Pilihan Mode Transisi Sesi -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">Pilih Tipe Transisi Sesi Akademik:</label>

                <!-- Opsi B: Tahun Ajaran Baru (Kenaikan Kelas & Kelulusan) -->
                <label class="flex items-start gap-3 p-3.5 rounded-2xl border-2 border-sky-500 bg-sky-50/50 cursor-pointer">
                    <input type="radio" name="transition_mode" value="NEW_YEAR" checked class="mt-0.5 text-sky-600 focus:ring-sky-500">
                    <div>
                        <span class="text-xs font-black text-sky-950 block">Opsi 1: Tahun Ajaran Baru (Kenaikan Kelas & Kelulusan Massal)</span>
                        <span class="text-[11px] text-sky-800 leading-relaxed block mt-0.5">
                            Siswa kelas 12 diluluskan ke status Alumni, kelas 10 & 11 dipromosikan ke jenjang berikutnya, dan sistem siap menerima pendaftaran siswa baru. Seluruh checklist di atas dipastikan <strong>CLEAR</strong>.
                        </span>
                    </div>
                </label>

                <!-- Opsi A: Semester Genap (Gunakan Data Rombel Lama) -->
                <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-slate-200 bg-white hover:border-slate-300 cursor-pointer">
                    <input type="radio" name="transition_mode" value="COPY_OLD" class="mt-0.5 text-sky-600 focus:ring-sky-500">
                    <div>
                        <span class="text-xs font-black text-slate-900 block">Opsi 2: Lanjut ke Semester Genap (Gunakan Data Rombel Lama)</span>
                        <span class="text-[11px] text-slate-600 leading-relaxed block mt-0.5">
                            Siswa tetap di rombel yang sama. Nilai rapor semester ganjil dibekukan ke arsip, dan sesi baru dimulai untuk semester genap tanpa memindahkan siswa.
                        </span>
                    </div>
                </label>
            </div>

            <!-- Action Buttons Footer -->
            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModal('modal-start-session')" class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Tutup Popup
                </button>

                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <?php if (!$isFullyClear): ?>
                        <!-- Tombol Eksekusi Serentak (Sapu Bersih Semua) -->
                        <button type="submit" onclick="return confirm('Sistem akan mengeksekusi kelulusan kelas 12 dan kenaikan kelas 10-11 sekaligus, lalu membuka tahun ajaran baru secara atomik. Lanjutkan?')" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-md shadow-amber-600/20 flex items-center justify-center gap-1.5 transition-all">
                            <i data-lucide="zap" class="w-4 h-4"></i>
                            <span>⚡ Eksekusi Serentak & Buka Tahun Ajaran Baru</span>
                        </button>
                    <?php else: ?>
                        <!-- Tombol Normal Ketika Sudah Clear -->
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 flex items-center justify-center gap-1.5 transition-all">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>Buka Sesi Semester Sekarang (Semua CLEAR)</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('open_wizard') === '1') {
        openModal('modal-start-session');
    }
});

function filterPastSessions() {
    const query = (document.getElementById('past-sessions-search')?.value || '').toLowerCase().trim();
    const filterSemester = document.getElementById('past-sessions-filter-semester')?.value || 'ALL';
    const clearBtn = document.getElementById('past-sessions-search-clear');
    if (clearBtn) {
        clearBtn.classList.toggle('hidden', query.length === 0);
    }

    const rows = document.querySelectorAll('.past-session-row');
    const noResultsRow = document.getElementById('past-sessions-no-results-row');
    const badge = document.getElementById('past-sessions-count-badge');
    const emptyDefault = document.getElementById('past-sessions-empty-default');

    if (emptyDefault) return; // Tidak ada data sama sekali

    let visibleCount = 0;

    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const semester = row.getAttribute('data-semester') || '';

        const matchQuery = !query || name.includes(query) || semester.toLowerCase().includes(query);
        const matchSemester = (filterSemester === 'ALL') || (semester === filterSemester);

        if (matchQuery && matchSemester) {
            row.style.display = '';
            visibleCount++;
            const numCell = row.querySelector('.past-session-num');
            if (numCell) numCell.textContent = visibleCount;
        } else {
            row.style.display = 'none';
        }
    });

    if (badge) {
        badge.textContent = `Menampilkan ${visibleCount} dari ${rows.length} arsip`;
    }

    if (noResultsRow) {
        if (visibleCount === 0 && rows.length > 0) {
            noResultsRow.classList.remove('hidden');
        } else {
            noResultsRow.classList.add('hidden');
        }
    }
}

function clearPastSessionSearch() {
    const searchInput = document.getElementById('past-sessions-search');
    if (searchInput) {
        searchInput.value = '';
        filterPastSessions();
        searchInput.focus();
    }
}

function resetPastSessionFilters() {
    const searchInput = document.getElementById('past-sessions-search');
    const filterSemester = document.getElementById('past-sessions-filter-semester');
    if (searchInput) searchInput.value = '';
    if (filterSemester) filterSemester.value = 'ALL';
    filterPastSessions();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
