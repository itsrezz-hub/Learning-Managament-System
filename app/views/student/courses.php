<?php
// app/views/student/courses.php
// Daftar Seluruh Mata Pelajaran Kelas (Kurikulum Merdeka) - SMK Negeri 1 Takalar
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <!-- Sidebar Navigation -->
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <!-- Top Navbar -->
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-6 sm:p-8 space-y-6">
            
            <!-- Header Banner (Luminous Liquid Glass Hero Banner) -->
            <div class="rounded-3xl p-6 sm:p-8 text-white shadow-2xl border border-white/20 relative overflow-hidden bg-gradient-to-r from-slate-950/90 via-brand-950/85 to-indigo-950/90 backdrop-blur-2xl flex flex-col md:flex-row md:items-center justify-between gap-6">
                <!-- Floating Liquid Glow Sweeps Inside Banner -->
                <div class="absolute -top-32 -left-32 w-64 h-64 bg-cyan-400/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-32 -right-32 w-64 h-64 bg-amber-400/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>

                <div class="space-y-2 relative z-10">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full font-mono text-[10px] font-bold bg-takalarGold-500/20 text-takalarGold-400 border border-takalarGold-400/30 uppercase tracking-wider backdrop-blur-md">
                            Rombel <?= htmlspecialchars($studentProfile['class_name'] ?? 'XII TJKT 1') ?>
                        </span>
                        <span class="text-xs font-mono text-slate-300">TA 2026/2027 &bull; Semester Ganjil</span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 backdrop-blur-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Kurikulum Merdeka
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
                        Daftar Mata Pelajaran & 16 Pertemuan
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                        Pilih mata pelajaran untuk melihat silabus lengkap, presensi per sesi, materi ajar (PDF/Modul), kuis, dan pengumpulan tugas terstruktur 16 pertemuan.
                    </p>
                </div>

                <div class="flex items-center gap-3 relative z-10 shrink-0">
                    <div class="p-4 rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 text-xs text-right shadow-crisp">
                        <span class="text-[10px] text-takalarGold-400 font-mono font-bold block uppercase tracking-wider">Wali Kelas Anda</span>
                        <span class="font-extrabold text-white block mt-0.5"><?= htmlspecialchars($studentProfile['homeroom_teacher_name'] ?? 'Drs. Irwan Syahputra, M.T.') ?></span>
                        <span class="text-[10px] text-slate-300 font-mono block">NIP: <?= htmlspecialchars($studentProfile['homeroom_teacher_nip'] ?? '-') ?></span>
                    </div>
                </div>
            </div>

            <!-- Toolbar Pencarian & Filter Hari Jadwal (Dark Liquid Glass) -->
            <div class="card-bento rounded-3xl p-4 shadow-2xl flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 border border-white/15">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                    <input type="text" id="course-search-input" oninput="filterCourses()" placeholder="Cari nama mata pelajaran, kode, atau guru pengampu..." class="w-full pl-10 pr-4 py-2 bg-white/[0.06] border border-white/15 rounded-xl text-xs font-medium text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 focus:bg-white/[0.09] transition-all backdrop-blur-md">
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-400 whitespace-nowrap">Filter Hari:</span>
                    <select id="course-day-filter" onchange="filterCourses()" class="px-3.5 py-2 bg-slate-900/90 border border-white/15 rounded-xl text-xs font-bold text-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 transition-all backdrop-blur-md">
                        <option value="ALL">Semua Hari</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                    </select>

                    <span id="course-count-badge" class="px-3.5 py-2 bg-brand-500/20 text-sky-300 font-mono font-bold text-xs rounded-xl border border-brand-400/30 whitespace-nowrap backdrop-blur-md">
                        Total <?= count($enrolledCourses) ?> Mapel
                    </span>
                </div>
            </div>

            <!-- Grid Mata Pelajaran Siswa -->
            <div id="courses-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php if (empty($enrolledCourses)): ?>
                    <div class="col-span-full p-12 text-center bg-white rounded-2xl border border-dashed border-slate-300 space-y-2">
                        <i data-lucide="book-x" class="w-10 h-10 text-slate-400 mx-auto"></i>
                        <h4 class="font-bold text-sm text-slate-700">Belum Ada Mata Pelajaran yang Terdaftar</h4>
                        <p class="text-xs text-slate-400">Silakan hubungi bagian Tata Usaha atau Wali Kelas Anda untuk pengecekan jadwal kurikulum.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($enrolledCourses as $c): ?>
                        <div class="course-card card-bento p-6 rounded-xl flex flex-col justify-between"
                             data-title="<?= htmlspecialchars(strtolower($c['course_name'])) ?>"
                             data-code="<?= htmlspecialchars(strtolower($c['course_code'])) ?>"
                             data-teacher="<?= htmlspecialchars(strtolower($c['teacher_name'])) ?>"
                             data-day="<?= htmlspecialchars($c['schedule_day']) ?>">
                            
                            <div class="space-y-3">
                                <!-- Top Badges -->
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-brand-50 text-brand-800 border border-brand-200">
                                        <?= htmlspecialchars($c['course_code'] ?: 'MAPEL') ?>
                                    </span>
                                    <span class="inline-flex items-center gap-1 font-mono text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                        <i data-lucide="calendar" class="w-3 h-3 text-emerald-600"></i>
                                        <?= htmlspecialchars($c['schedule_day']) ?>
                                    </span>
                                </div>

                                <!-- Course Title -->
                                <div>
                                    <h3 class="font-black text-base text-slate-900 leading-snug hover:text-brand-700 transition-colors">
                                        <a href="index.php?page=course_detail&id=<?= $c['id'] ?>">
                                            <?= htmlspecialchars($c['course_name']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-1 line-clamp-2">
                                        <?= htmlspecialchars($c['description'] ?: 'Mata pelajaran kejuruan Kurikulum Merdeka UPT SMK Negeri 1 Takalar dengan capaian pembelajaran terstruktur.') ?>
                                    </p>
                                </div>

                                <!-- Teacher Info Pill -->
                                <div class="p-3 rounded-lg bg-slate-50/80 border border-slate-200/70 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-brand-800 text-takalarGold-400 font-black text-xs flex items-center justify-center shrink-0 border border-brand-700 shadow-crisp">
                                        <?= strtoupper(substr(preg_replace('/^(Drs\.|Dr\.|Hj\.|H\.|Ir\.)\s*/i', '', $c['teacher_name']), 0, 1)) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 truncate leading-none"><?= htmlspecialchars($c['teacher_name']) ?></p>
                                        <p class="text-[10px] text-slate-400 font-mono mt-0.5 truncate">NIP: <?= htmlspecialchars($c['teacher_nip'] ?: '-') ?></p>
                                    </div>
                                </div>

                                <!-- Schedule & Room Details -->
                                <div class="grid grid-cols-2 gap-2 text-[11px] font-mono text-slate-600 pt-1">
                                    <div class="flex items-center gap-1.5">
                                        <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span><?= substr($c['start_time'] ?? '08:00', 0, 5) ?> - <?= substr($c['end_time'] ?? '10:00', 0, 5) ?></span>
                                    </div>
                                    <div class="flex items-center gap-1.5 truncate">
                                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span class="truncate"><?= htmlspecialchars($c['room'] ?: 'Ruang Teori') ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom CTA -->
                            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                                <span class="text-[11px] font-bold text-slate-400 flex items-center gap-1.5">
                                    <i data-lucide="layers" class="w-3.5 h-3.5 text-brand-600"></i>
                                    <span>16 Pertemuan</span>
                                </span>
                                
                                <a href="index.php?page=course_detail&id=<?= $c['id'] ?>" class="btn-press px-4 py-2 bg-brand-800 hover:bg-brand-900 text-white rounded-lg text-xs font-black shadow-ambient flex items-center gap-1.5 border border-brand-700">
                                    <span>Buka 16 Pertemuan</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                                </a>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- No Search Results Warning -->
            <div id="no-search-results" class="hidden p-12 text-center bg-white rounded-2xl border border-dashed border-slate-300 space-y-2">
                <i data-lucide="search-x" class="w-10 h-10 text-slate-400 mx-auto"></i>
                <h4 class="font-bold text-sm text-slate-700">Tidak Ada Mata Pelajaran yang Cocok</h4>
                <p class="text-xs text-slate-400">Silakan periksa kata kunci pencarian atau ubah pilihan filter hari Anda.</p>
                <button onclick="resetCourseFilters()" class="btn-press mt-2 px-3.5 py-1.5 rounded-lg bg-brand-50 text-brand-800 text-xs font-bold border border-brand-200">
                    Reset Filter
                </button>
            </div>

        </main>
    </div>
</div>

<script>
function filterCourses() {
    const q = (document.getElementById('course-search-input')?.value || '').toLowerCase().trim();
    const day = document.getElementById('course-day-filter')?.value || 'ALL';
    const cards = document.querySelectorAll('.course-card');
    const noResults = document.getElementById('no-search-results');
    const badge = document.getElementById('course-count-badge');

    let visible = 0;
    cards.forEach(card => {
        const title = card.getAttribute('data-title') || '';
        const code = card.getAttribute('data-code') || '';
        const teacher = card.getAttribute('data-teacher') || '';
        const cardDay = card.getAttribute('data-day') || '';

        const matchText = !q || title.includes(q) || code.includes(q) || teacher.includes(q);
        const matchDay = (day === 'ALL') || (cardDay === day);

        if (matchText && matchDay) {
            card.style.display = '';
            visible++;
        } else {
            card.style.display = 'none';
        }
    });

    if (badge) {
        badge.textContent = `Menampilkan ${visible} dari ${cards.length} Mapel`;
    }

    if (noResults) {
        if (visible === 0 && cards.length > 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }
    }
}

function resetCourseFilters() {
    const s = document.getElementById('course-search-input');
    const d = document.getElementById('course-day-filter');
    if (s) s.value = '';
    if (d) d.value = 'ALL';
    filterCourses();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
