<?php
// app/views/teacher/dashboard.php
if (!defined('APP_INIT')) die('Direct access not permitted');

$teacherCourses = $teacherCourses ?? $coursesTaught ?? [];
$coursesTaught = $teacherCourses;
$teacher = $teacher ?? [];
$homeroomClass = $homeroomClass ?? null;

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <!-- Sidebar -->
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Teacher Header Card (Modern Maritime Editorial Bento) -->
            <div class="bg-gradient-to-r from-brand-950 via-brand-900 to-slate-900 rounded-2xl p-6 sm:p-7 text-white shadow-ambient border border-white/10 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-80 h-full bg-[radial-gradient(#ffffff08_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

                <div class="flex items-center gap-4 sm:gap-5 relative z-10">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl bg-brand-800/80 backdrop-blur-md p-1 border-2 border-takalarGold-400/40 shrink-0 flex items-center justify-center text-xl font-black uppercase text-takalarGold-400 font-mono shadow-crisp">
                        <?= strtoupper(substr(preg_replace('/^(Drs\.|Dr\.|Hj\.|H\.|Ir\.)\s*/i', '', $user['name']), 0, 2)) ?>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded font-mono text-[10px] font-bold bg-white/15 text-sky-200 border border-white/20 uppercase tracking-wider">
                                <?= !empty($homeroomClass['name']) ? 'Wali Kelas ' . htmlspecialchars($homeroomClass['name']) : 'Dewan Pendidik' ?>
                            </span>
                            <span class="text-xs font-mono text-slate-300">NIP: <?= htmlspecialchars($teacher['nip'] ?? '-') ?></span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Guru Aktif
                            </span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black tracking-tight leading-tight"><?= htmlspecialchars($user['name']) ?></h2>
                        <p class="text-xs text-slate-300 mt-1 flex items-center gap-1.5">
                            <i data-lucide="book-open" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Bidang: <?= htmlspecialchars($teacher['specialty'] ?? 'Teknologi & Pembelajaran Vokasi') ?> &bull; SMK Negeri 1 Takalar</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 relative z-10 flex-wrap shrink-0">
                    <a href="index.php?page=teacher_sessions" class="btn-press px-3.5 py-2 rounded-lg bg-takalarGold-500 hover:bg-takalarGold-600 text-slate-950 text-xs font-black shadow-crisp flex items-center gap-2">
                        <i data-lucide="folder-up" class="w-3.5 h-3.5"></i>
                        <span>Kelola 16 Sesi & Modul</span>
                    </a>
                    <button onclick="openModal('modal-upload-material')" class="btn-press px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-md border border-white/20 flex items-center gap-2">
                        <i data-lucide="file-up" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span>Unggah Materi</span>
                    </button>
                    <button onclick="openModal('modal-create-task')" class="btn-press px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-md border border-white/20 flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-emerald-400"></i>
                        <span>Buat Tugas</span>
                    </button>
                    <a href="index.php?page=teacher_attendance_self" class="btn-press px-3 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold backdrop-blur-md border border-white/20 flex items-center gap-1.5">
                        <i data-lucide="fingerprint" class="w-3.5 h-3.5 text-sky-400"></i>
                        <span>Presensi</span>
                    </a>
                </div>
            </div>

            <!-- 4 Telemetry Metrics Cards (Asymmetric Bento) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Siswa Binaan</span>
                        <h3 class="text-2xl font-black text-slate-900 mt-0.5 font-mono"><?= $stats['total_students'] ?></h3>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">Tersebar di <?= count($coursesTaught) ?> rombel</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center shrink-0 border border-brand-200">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Mata Pelajaran</span>
                        <h3 class="text-2xl font-black text-slate-900 mt-0.5 font-mono"><?= $stats['courses_count'] ?></h3>
                        <p class="text-[11px] text-emerald-600 font-bold mt-1">Kurikulum Merdeka SMK</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Antrean Penilaian</span>
                        <h3 class="text-2xl font-black text-takalarGold-600 mt-0.5 font-mono"><?= $stats['pending_review'] ?></h3>
                        <p class="text-[11px] text-amber-600 font-bold mt-1">Perlu review & skor</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-amber-50 text-takalarGold-600 flex items-center justify-center shrink-0 border border-amber-200">
                        <i data-lucide="file-check-2" class="w-5 h-5"></i>
                    </div>
                </div>

                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Presensi Mengajar</span>
                        <h3 class="text-2xl font-black text-slate-900 mt-0.5 font-mono"><?= $stats['presence_rate'] ?>%</h3>
                        <p class="text-[11px] text-emerald-600 font-bold mt-1">Kehadiran Terverifikasi</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center shrink-0 border border-purple-200">
                        <i data-lucide="award" class="w-5 h-5"></i>
                    </div>
                </div>
            </div>

            <!-- Today's Presence Quick Action Banner (Check-In Only) -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl <?= !empty($todayAttendance['check_in_time']) ? 'bg-emerald-100 text-emerald-700' : 'bg-sky-50 text-sky-600' ?> flex items-center justify-center shrink-0 border border-slate-200/80">
                        <i data-lucide="fingerprint" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Presensi Harian Dewan Guru</span>
                        <h4 class="text-sm font-bold text-slate-900">
                            <?= !empty($todayAttendance['check_in_time']) ? "✓ Sudah Check-In: Pukul {$todayAttendance['check_in_time']} WIB (Status: HADIR)" : "Belum melakukan Check-In hari ini" ?>
                        </h4>
                        <p class="text-xs text-slate-500">Presensi masuk mandiri dipantau langsung oleh Kepala Sekolah & Staf Tata Usaha.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <?php if (empty($todayAttendance['check_in_time'])): ?>
                        <form action="index.php?action=teacher_attendance_self" method="POST">
                            <input type="hidden" name="redirect_url" value="index.php?page=teacher_dashboard">
                            <input type="hidden" name="notes" value="Hadir mengajar teori & praktikum.">
                            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-md shadow-emerald-600/20 whitespace-nowrap flex items-center gap-2">
                                <i data-lucide="fingerprint" class="w-4 h-4"></i>
                                <span>📌 Check-In Hadir Hari Ini</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="index.php?page=teacher_attendance_self" class="px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                            <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i>
                            <span>Halaman Presensi</span>
                        </a>
                        <a href="index.php?action=reset_teacher_attendance&redirect_url=<?= urlencode('index.php?page=teacher_dashboard') ?>" title="Reset status check-in untuk demo pengujian" class="p-2 bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-500 rounded-xl text-xs font-medium transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 2 Columns: Review Queue & Teaching Schedule -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left: Review Queue (8 Cols) -->
                <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Antrean Penilaian & Koreksi Tugas (Gradebook Queue)</h3>
                            <p class="text-xs text-slate-500">Koreksi tugas siswa dengan Nilai Angka, Grade A-D, atau Cekbox Tuntas Otomatis</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="index.php?page=teacher_submissions" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                                <span>Pemeriksaan Penuh</span>
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                            <a href="index.php?page=teacher_gradebook" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                                <span>Buku Nilai</span>
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <?php foreach ($reviewQueue as $q): ?>
                            <div class="p-4 rounded-2xl border border-slate-200/80 hover:border-emerald-300 hover:bg-emerald-50/20 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold <?= $q['status'] === 'GRADED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                                            <?= $q['status'] === 'GRADED' ? 'Sudah Dinilai' : 'Menunggu Review' ?>
                                        </span>
                                        <span class="text-xs font-bold text-slate-800"><?= htmlspecialchars($q['student_name']) ?></span>
                                        <span class="text-xs text-slate-400">&bull; <?= htmlspecialchars($q['class_name']) ?></span>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-900"><?= htmlspecialchars($q['assignment_title']) ?></h4>
                                    <p class="text-xs text-slate-500 flex items-center gap-2">
                                        <span>Dikirim: <?= date('d M Y, H:i', strtotime($q['submitted_at'])) ?> WIB</span>
                                        <?php if (!empty($q['file_url'])): ?>
                                            &bull; <a href="<?= htmlspecialchars($q['file_url']) ?>" target="_blank" class="text-sky-600 hover:underline flex items-center gap-1 font-medium"><i data-lucide="paperclip" class="w-3.5 h-3.5"></i> Lihat Berkas</a>
                                        <?php endif; ?>
                                    </p>
                                    <?php if (!empty($q['feedback'])): ?>
                                        <p class="text-xs text-slate-600 italic bg-slate-50 p-2 rounded-xl mt-1 border border-slate-100">
                                            "<?= htmlspecialchars($q['feedback']) ?>"
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <?php if ($q['status'] === 'GRADED'): ?>
                                        <div class="text-right">
                                            <span class="inline-block px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 font-extrabold text-sm">
                                                Nilai: <?= $q['score'] ?>
                                            </span>
                                        </div>
                                    <?php else: ?>
                                        <a href="index.php?action=quick_grade&id=<?= $q['id'] ?>&redirect_url=<?= urlencode('index.php?page=teacher_dashboard') ?>" onclick="return confirm('Tandai tugas <?= htmlspecialchars(addslashes($q['student_name'])) ?> tuntas otomatis Predikat A?')" class="px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-300 transition-all flex items-center gap-1 shadow-2xs">
                                            <i data-lucide="check-check" class="w-3.5 h-3.5 text-emerald-600"></i>
                                            <span>✓ Tuntas (A)</span>
                                        </a>
                                    <?php endif; ?>
                                    <button onclick="openGradingModal(<?= $q['id'] ?>, '<?= htmlspecialchars(addslashes($q['student_name'])) ?>', '<?= htmlspecialchars(addslashes($q['assignment_title'])) ?>', '<?= $q['score'] ?? '' ?>', '<?= htmlspecialchars(addslashes($q['feedback'] ?? '')) ?>')" class="px-4 py-2 rounded-xl <?= $q['status'] === 'GRADED' ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-600/20' ?> text-xs font-bold transition-all flex items-center gap-1.5">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                        <span><?= $q['status'] === 'GRADED' ? 'Edit Nilai' : 'Beri Nilai' ?></span>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right: Teaching Schedule & Quick Actions (4 Cols) -->
                <div class="lg:col-span-4 space-y-6">
                    
                    <!-- Today's Teaching Schedule Card -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Jadwal Mengajar Anda</h3>
                                <p class="text-[11px] text-slate-500">Ruangan kelas & tautan Zoom</p>
                            </div>
                            <i data-lucide="calendar" class="w-5 h-5 text-emerald-600"></i>
                        </div>

                        <div class="space-y-3">
                            <?php foreach ($schedules as $s): ?>
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-sky-700 bg-sky-100 px-2 py-0.5 rounded-full"><?= htmlspecialchars($s['schedule_day'] ?? 'Senin') ?></span>
                                        <span class="text-xs font-bold text-slate-700"><?= htmlspecialchars($s['start_time']) ?> - <?= htmlspecialchars($s['end_time']) ?></span>
                                    </div>
                                    <h4 class="text-xs font-bold text-slate-900"><?= htmlspecialchars($s['course_name']) ?></h4>
                                    <p class="text-[11px] text-slate-500"><?= htmlspecialchars($s['class_name']) ?> &bull; <?= htmlspecialchars($s['room']) ?></p>
                                    
                                    <div class="pt-1 flex items-center gap-2">
                                        <a href="index.php?page=teacher_attendance_class&course_id=<?= $s['id'] ?>" class="flex-1 text-center py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition-colors">
                                            Absen Siswa
                                        </a>
                                        <a href="index.php?page=teacher_contract&course_id=<?= $s['id'] ?>" class="px-2.5 py-1.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-lg text-xs font-medium" title="Atur Bobot Nilai">
                                            <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Course Contract Card -->
                    <div class="bg-gradient-to-br from-sky-50 to-indigo-50 rounded-3xl p-6 border border-sky-200/80 shadow-sm space-y-3">
                        <div class="flex items-center gap-2 text-sky-800 font-bold text-xs">
                            <i data-lucide="scale" class="w-4 h-4 text-sky-600"></i>
                            <span>Otonomi Akademik Guru</span>
                        </div>
                        <h4 class="text-sm font-bold text-sky-950">Kontrak Pembelajaran & Bobot</h4>
                        <p class="text-xs text-sky-900/80 leading-relaxed">
                            Setiap dewan guru berhak menentukan bobot nilai mata pelajarannya sendiri (Tugas, Kuis, UTS, UAS = 100%) sesuai kontrak akademik.
                        </p>
                        <a href="index.php?page=teacher_contract" class="w-full py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold shadow-md shadow-sky-600/20 transition-all flex items-center justify-center gap-2">
                            <i data-lucide="sliders" class="w-4 h-4"></i>
                            <span>Atur Bobot Nilai Kursus</span>
                        </a>
                    </div>

                </div>

            </div>

        </main>
    </div>
</div>

<!-- ==================== MODALS GURU ==================== -->

<!-- 1. Modal: Multi-Mode Gradebook Review Modal -->
<div id="modal-grading" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Form Koreksi & Penilaian Tugas</h3>
                <p id="grade-student-title" class="text-xs text-emerald-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-grading')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=grade_submission" method="POST" class="space-y-4">
            <input type="hidden" name="submission_id" id="grade-submission-id" value="">
            <input type="hidden" name="grading_method" id="dash-grade-method" value="numeric">
            <input type="hidden" name="redirect_url" value="index.php?page=teacher_dashboard">

            <!-- 3 Grading Method Tabs -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Pilih Metode Penilaian:</label>
                <div class="grid grid-cols-3 gap-2 p-1.5 bg-slate-100 rounded-2xl border border-slate-200">
                    <button type="button" onclick="dashSelectMode('numeric')" id="dash-tab-num" class="py-2 rounded-xl text-xs font-bold transition-all bg-white text-emerald-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-1.5">
                        <span>🔢 Angka</span>
                    </button>
                    <button type="button" onclick="dashSelectMode('letter')" id="dash-tab-let" class="py-2 rounded-xl text-xs font-semibold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5">
                        <span>🔤 Grade (A-D)</span>
                    </button>
                    <button type="button" onclick="dashSelectMode('checkbox')" id="dash-tab-chk" class="py-2 rounded-xl text-xs font-semibold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5">
                        <span>☑️ Cekbox A</span>
                    </button>
                </div>
            </div>

            <!-- Mode 1: Angka -->
            <div id="dash-sec-numeric" class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-slate-700">Nilai Angka (0 s.d. 100):</label>
                    <span id="dash-live-grade" class="text-xs font-black text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">Grade: A</span>
                </div>
                <div class="relative">
                    <input type="number" step="0.5" min="0" max="100" name="score" id="grade-score" oninput="dashUpdateGrade(this.value)" required placeholder="85.0" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-base font-black text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <span class="absolute right-4 top-3 text-xs font-bold text-slate-400">/ 100</span>
                </div>
            </div>

            <!-- Mode 2: Grade Huruf (A, B, C, D) -->
            <div id="dash-sec-letter" class="hidden space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Pilih Grade Kualitatif:</label>
                <input type="hidden" name="letter_grade" id="dash-letter-input" value="A">
                <div class="grid grid-cols-4 gap-2">
                    <button type="button" onclick="dashPickLetter('A', 95)" id="dash-btn-A" class="p-2.5 rounded-2xl border-2 border-emerald-600 bg-emerald-50 text-emerald-900 text-center font-black">
                        <span class="text-base block">A</span>
                        <span class="text-[9px] text-emerald-700">95</span>
                    </button>
                    <button type="button" onclick="dashPickLetter('B', 82)" id="dash-btn-B" class="p-2.5 rounded-2xl border border-slate-200 bg-white text-slate-700 text-center font-bold">
                        <span class="text-base block">B</span>
                        <span class="text-[9px] text-slate-500">82</span>
                    </button>
                    <button type="button" onclick="dashPickLetter('C', 72)" id="dash-btn-C" class="p-2.5 rounded-2xl border border-slate-200 bg-white text-slate-700 text-center font-bold">
                        <span class="text-base block">C</span>
                        <span class="text-[9px] text-slate-500">72</span>
                    </button>
                    <button type="button" onclick="dashPickLetter('D', 55)" id="dash-btn-D" class="p-2.5 rounded-2xl border border-slate-200 bg-white text-slate-700 text-center font-bold">
                        <span class="text-base block">D</span>
                        <span class="text-[9px] text-slate-500">55</span>
                    </button>
                </div>
            </div>

            <!-- Mode 3: Cekbox Cepat (Otomatis A) -->
            <div id="dash-sec-checkbox" class="hidden space-y-1.5">
                <div class="p-3.5 bg-emerald-50 border-2 border-dashed border-emerald-300 rounded-2xl flex items-center gap-3">
                    <input type="checkbox" id="dash-checkbox-a" name="is_completed_auto_a" value="1" checked class="w-5 h-5 rounded text-emerald-600 focus:ring-emerald-500">
                    <div>
                        <span class="text-xs font-black text-emerald-950 block">✓ Sudah Selesai (Otomatis Grade A)</span>
                        <span class="text-[11px] text-emerald-800">Menetapkan skor 100 dengan Grade A secara otomatis.</span>
                    </div>
                </div>
            </div>

            <!-- Catatan Feedback -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Masukan Guru (Feedback Evaluasi)</label>
                <textarea name="feedback" id="grade-feedback" rows="3" placeholder="Tuliskan apresiasi, saran perbaikan kode, atau catatan teknis..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-grading')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20">Simpan Penilaian</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Modal: Create New Assignment -->
<div id="modal-create-task" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Buat Penugasan Baru</h3>
                <p class="text-xs text-slate-500">Kirim instruksi tugas atau kuis untuk siswa pada sesi perkuliahan</p>
            </div>
            <button onclick="closeModal('modal-create-task')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=create_assignment" method="POST" class="space-y-4">
            <input type="hidden" name="redirect_url" value="index.php?page=teacher_dashboard">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Mata Pelajaran & Kelas <span class="text-rose-600">*</span></label>
                <select name="class_course_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    <?php if (!empty($teacherCourses)): ?>
                        <?php foreach ($teacherCourses as $tc): ?>
                            <option value="<?= $tc['id'] ?>"><?= htmlspecialchars($tc['course_name'] . ' - ' . $tc['class_name']) ?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="0">Belum ada mata pelajaran diampu</option>
                    <?php endif; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Sesi Pertemuan Ke- <span class="text-rose-600">*</span></label>
                <select name="session_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500">
                    <?php for ($i = 1; $i <= 16; $i++): ?>
                        <option value="<?= $i ?>" <?= $i === 5 ? 'selected' : '' ?>>Pertemuan <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Penugasan <span class="text-rose-600">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: Praktikum 5 - REST API & Sanctum Auth" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Penugasan <span class="text-rose-600">*</span></label>
                    <select name="category" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        <option value="TASK">Tugas Praktikum</option>
                        <option value="QUIZ">Kuis Online</option>
                        <option value="MID_EXAM">Ujian Tengah Semester (UTS)</option>
                        <option value="FINAL_EXAM">Ujian Akhir Semester (UAS)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Tenggat (Deadline) <span class="text-rose-600">*</span></label>
                    <input type="datetime-local" name="due_date" required value="<?= date('Y-m-d\TH:i', strtotime('+7 days')) ?>" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Petunjuk & Deskripsi Soal <span class="text-rose-600">*</span></label>
                <textarea name="description" rows="3" required placeholder="Tuliskan spesifikasi teknis atau kriteria pengujian tugas..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <!-- Checkbox Wajibkan Siswa Unggah Berkas -->
            <div class="p-3.5 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 space-y-1">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="requires_file" value="1" checked class="mt-0.5 w-4 h-4 text-emerald-600 focus:ring-emerald-500 rounded border-slate-300">
                    <div>
                        <span class="text-xs font-bold text-emerald-950 block">Wajibkan Siswa Mengunggah Berkas / File Tugas (PDF / ZIP / Dokumen)</span>
                        <span class="text-[11px] text-emerald-800/90 block leading-tight">Jika dicentang, siswa TIDAK BISA mengumpulkan tugas tanpa memilih file. Jika tidak dicentang, siswa dapat mengumpulkan berupa catatan teks atau link saja.</span>
                    </div>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-create-task')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20">Publikasikan Tugas</button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Modal: Upload Material (Modul / Materi Pembelajaran) -->
<div id="modal-upload-material" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Unggah Materi / Modul Pembelajaran</h3>
                <p class="text-xs text-slate-500">Pilih mata pelajaran & pertemuan sesi pembelajaran</p>
            </div>
            <button onclick="closeModal('modal-upload-material')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=upload_material" method="POST" enctype="multipart/form-data" class="space-y-4" onsubmit="return validateMaterialUpload('dash')">
            <input type="hidden" name="redirect_url" value="index.php?page=teacher_dashboard">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Mata Pelajaran & Kelas <span class="text-rose-600">*</span></label>
                <select name="class_course_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    <?php if (!empty($teacherCourses)): ?>
                        <?php foreach ($teacherCourses as $tc): ?>
                            <option value="<?= $tc['id'] ?>"><?= htmlspecialchars($tc['course_name'] . ' - ' . $tc['class_name']) ?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="0">Belum ada mata pelajaran diampu</option>
                    <?php endif; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pertemuan Sesi Ke- <span class="text-rose-600">*</span></label>
                <select name="session_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                    <?php for ($i = 1; $i <= 16; $i++): ?>
                        <option value="<?= $i ?>" <?= $i === 4 ? 'selected' : '' ?>>Pertemuan <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Materi / Modul <span class="text-rose-600">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: Modul 4: Form Request Validation & Upload Handling.pdf" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat Materi <span class="text-rose-600">*</span></label>
                <textarea name="description" rows="2" required placeholder="Jelaskan ringkasan materi atau tujuan modul ini..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <!-- Checkbox Pilihan Upload Berkas File -->
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="upload_file_toggle" id="dash-material-has-file" value="1" checked onchange="toggleMaterialFileInput('dash')" class="mt-0.5 w-4 h-4 text-emerald-600 focus:ring-emerald-500 rounded border-slate-300">
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Lampirkan Berkas Dokumen Modul (PDF, PPT, DOCX, XLS, ZIP)</span>
                        <span class="text-[11px] text-slate-500 block leading-tight">Wajib melampirkan file jika dicentang. Jika tidak dicentang, materi hanya berupa ringkasan teks atau tautan web online.</span>
                    </div>
                </label>

                <!-- Container Berkas File -->
                <div id="dash-material-file-container" class="pt-2 border-t border-slate-200/80">
                    <label class="block text-[11px] font-bold text-slate-700 mb-1 flex items-center justify-between">
                        <span>Pilih Berkas File <span class="text-rose-600">* Wajib Diunggah</span></span>
                        <span class="text-[10px] text-emerald-600 font-mono font-bold">Maks. 30 MB &bull; Cloud Optimized</span>
                    </label>
                    <input type="file" name="material_file" id="dash-material-file-input" required class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-200 rounded-xl cursor-pointer bg-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                    <span>Atau Tautan Modul / Video Pembelajaran / Link Meet</span>
                    <span class="text-[10px] font-normal text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">Opsional</span>
                </label>
                <input type="text" name="file_url" placeholder="https://drive.google.com/... atau https://youtube.com/..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-upload-material')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20">Unggah Materi Sekarang</button>
            </div>
        </form>
    </div>
</div>

<script>
function openGradingModal(id, studentName, title, score, feedback) {
    document.getElementById('grade-submission-id').value = id;
    document.getElementById('grade-student-title').innerText = studentName + ' - ' + title;
    const numScore = score ? parseFloat(score) : 90;
    document.getElementById('grade-score').value = numScore;
    dashUpdateGrade(numScore);
    document.getElementById('grade-feedback').value = feedback || '';
    dashSelectMode('numeric');
    openModal('modal-grading');
}

function dashSelectMode(mode) {
    document.getElementById('dash-grade-method').value = mode;
    const btnNum = document.getElementById('dash-tab-num');
    const btnLet = document.getElementById('dash-tab-let');
    const btnChk = document.getElementById('dash-tab-chk');

    const secNum = document.getElementById('dash-sec-numeric');
    const secLet = document.getElementById('dash-sec-letter');
    const secChk = document.getElementById('dash-sec-checkbox');

    [btnNum, btnLet, btnChk].forEach(b => {
        b.className = 'py-2 rounded-xl text-xs font-semibold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5';
    });
    [secNum, secLet, secChk].forEach(s => s.classList.add('hidden'));

    if (mode === 'numeric') {
        btnNum.className = 'py-2 rounded-xl text-xs font-bold transition-all bg-white text-emerald-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-1.5';
        secNum.classList.remove('hidden');
    } else if (mode === 'letter') {
        btnLet.className = 'py-2 rounded-xl text-xs font-bold transition-all bg-white text-emerald-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-1.5';
        secLet.classList.remove('hidden');
    } else if (mode === 'checkbox') {
        btnChk.className = 'py-2 rounded-xl text-xs font-bold transition-all bg-white text-emerald-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-1.5';
        secChk.classList.remove('hidden');
        document.getElementById('dash-checkbox-a').checked = true;
    }
}

function dashUpdateGrade(val) {
    const v = parseFloat(val) || 0;
    const badge = document.getElementById('dash-live-grade');
    if (!badge) return;
    if (v >= 85) {
        badge.innerText = 'Grade: A (Sangat Baik)';
        badge.className = 'text-xs font-black text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200';
    } else if (v >= 75) {
        badge.innerText = 'Grade: B (Baik)';
        badge.className = 'text-xs font-black text-sky-700 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-200';
    } else if (v >= 65) {
        badge.innerText = 'Grade: C (Cukup)';
        badge.className = 'text-xs font-black text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200';
    } else {
        badge.innerText = 'Grade: D (Perlu Perbaikan)';
        badge.className = 'text-xs font-black text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200';
    }
}

function dashPickLetter(letter, score) {
    document.getElementById('dash-letter-input').value = letter;
    document.getElementById('grade-score').value = score;
    ['A', 'B', 'C', 'D'].forEach(l => {
        const btn = document.getElementById('dash-btn-' + l);
        if (l === letter) {
            btn.className = 'p-2.5 rounded-2xl border-2 border-emerald-600 bg-emerald-50 text-emerald-900 text-center font-black';
        } else {
            btn.className = 'p-2.5 rounded-2xl border border-slate-200 bg-white text-slate-700 text-center font-bold';
        }
    });
}

function toggleMaterialFileInput(prefix) {
    const chk = document.getElementById(prefix + '-material-has-file');
    const container = document.getElementById(prefix + '-material-file-container');
    const fileInput = document.getElementById(prefix + '-material-file-input');
    if (!chk || !container || !fileInput) return;

    if (chk.checked) {
        container.classList.remove('hidden');
        fileInput.required = true;
    } else {
        container.classList.add('hidden');
        fileInput.required = false;
        fileInput.value = '';
    }
}

function validateMaterialUpload(prefix) {
    const chk = document.getElementById(prefix + '-material-has-file');
    const fileInput = document.getElementById(prefix + '-material-file-input');
    if (chk && chk.checked) {
        if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
            alert('⚠️ PERINGATAN: Anda mencentang opsi untuk melampirkan berkas dokumen modul!\n\nHarap pilih berkas file (PDF, PPT, DOCX, ZIP) terlebih dahulu sebelum menekan tombol Unggah Materi.');
            fileInput?.focus();
            return false;
        }
    }
    return true;
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
