<?php
// app/views/teacher/submissions.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';

$currentStatus = $_GET['status'] ?? 'ALL';
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Header & Course Switcher -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Modul Pemeriksaan Tugas</span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs text-slate-500 font-medium"><?= htmlspecialchars($currentCourse ? ($currentCourse['course_name'] . ' (' . $currentCourse['class_name'] . ')') : 'Semua Mata Pelajaran') ?></span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Pemeriksaan & Koreksi Tugas Siswa</h2>
                    <p class="text-xs text-slate-500">Periksa hasil pekerjaan, unduh berkas tugas, dan berikan evaluasi (Angka, Grade A-D, atau Cekbox Tuntas)</p>
                </div>

                <!-- Quick Course Switcher -->
                <?php if (!empty($teacherCourses)): ?>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-400">Mapel:</span>
                        <select onchange="location.href='index.php?page=teacher_submissions&course_id=' + this.value" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 shadow-sm">
                            <option value="0" <?= $courseId == 0 ? 'selected' : '' ?>>Semua Mata Pelajaran & Kelas</option>
                            <?php foreach ($teacherCourses as $tc): ?>
                                <option value="<?= $tc['id'] ?>" <?= $courseId == $tc['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($tc['course_name']) ?> (<?= htmlspecialchars($tc['class_name']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Filter Tabs: Status Penilaian -->
            <div class="flex items-center gap-3 overflow-x-auto pb-1 custom-scrollbar">
                <a href="index.php?page=teacher_submissions&course_id=<?= $courseId ?>&status=ALL" class="px-4 py-2 rounded-xl text-xs font-bold transition-all <?= $currentStatus === 'ALL' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' ?>">
                    Semua Pengumpulan (<?= $counts['total'] ?? 0 ?>)
                </a>
                <a href="index.php?page=teacher_submissions&course_id=<?= $courseId ?>&status=SUBMITTED" class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 <?= $currentStatus === 'SUBMITTED' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-amber-800 hover:bg-amber-50 border border-amber-200' ?>">
                    <span class="w-2 h-2 rounded-full <?= $currentStatus === 'SUBMITTED' ? 'bg-white' : 'bg-amber-500' ?>"></span>
                    <span>Menunggu Koreksi (<?= $counts['pending_count'] ?? 0 ?>)</span>
                </a>
                <a href="index.php?page=teacher_submissions&course_id=<?= $courseId ?>&status=GRADED" class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 <?= $currentStatus === 'GRADED' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-emerald-800 hover:bg-emerald-50 border border-emerald-200' ?>">
                    <span class="w-2 h-2 rounded-full <?= $currentStatus === 'GRADED' ? 'bg-white' : 'bg-emerald-500' ?>"></span>
                    <span>Sudah Dinilai (<?= $counts['graded_count'] ?? 0 ?>)</span>
                </a>
            </div>

            <!-- Submissions Inspection Table / Cards -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Daftar Pengumpulan Pekerjaan Siswa (<?= count($submissions) ?> Data)</h3>
                        <p class="text-xs text-slate-500">Sinkronisasi otomatis ke Gradebook & Notifikasi Siswa</p>
                    </div>
                    <span id="sub-count-badge" class="px-3 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-full border border-slate-200 self-start sm:self-auto">
                        Menampilkan <?= count($submissions) ?> Pengumpulan
                    </span>
                </div>

                <!-- Search & Multi-Type Filter Toolbar -->
                <div class="bg-slate-50/80 rounded-2xl p-3 border border-slate-200/80 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <!-- Search Input -->
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="sub-search-input" oninput="filterSubmissions()" placeholder="Cari nama siswa, NISN, atau judul tugas..." class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all">
                        <button type="button" id="sub-search-clear" onclick="clearSubSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Filter 1: Kategori Penugasan -->
                        <select id="filter-sub-category" onchange="filterSubmissions()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="ALL">Semua Kategori Soal</option>
                            <option value="TASK">📝 Tugas Praktikum</option>
                            <option value="QUIZ">💡 Kuis Online</option>
                            <option value="MID_EXAM">🎯 Ujian Tengah Semester (UTS)</option>
                            <option value="FINAL_EXAM">🏆 Ujian Akhir Semester (UAS)</option>
                        </select>

                        <!-- Filter 2: Status Review -->
                        <select id="filter-sub-status" onchange="filterSubmissions()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="ALL">Semua Status Koreksi</option>
                            <option value="SUBMITTED">⏳ Menunggu Koreksi</option>
                            <option value="GRADED">✓ Sudah Dinilai</option>
                        </select>

                        <button type="button" onclick="resetSubFilters()" title="Reset Filter" class="p-2 bg-white hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <?php if (empty($submissions)): ?>
                    <div class="py-12 text-center space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                            <i data-lucide="inbox" class="w-6 h-6"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Tidak ada pengumpulan tugas pada filter ini.</h4>
                        <p class="text-xs text-slate-400">Semua tugas telah dikoreksi atau siswa belum mengirimkan tugas.</p>
                    </div>
                <?php else: ?>
                    <!-- Empty Search Result Card -->
                    <div id="sub-no-results" class="hidden py-10 text-center space-y-2 bg-slate-50 rounded-2xl border border-slate-200">
                        <div class="w-10 h-10 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                            <i data-lucide="search-x" class="w-5 h-5"></i>
                        </div>
                        <h4 class="text-xs font-bold text-slate-700">Tidak ada pengumpulan tugas yang cocok dengan filter.</h4>
                        <button type="button" onclick="resetSubFilters()" class="px-3 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold text-xs rounded-lg border border-emerald-200">
                            Reset Filter
                        </button>
                    </div>

                    <div id="submissions-list-wrapper" class="space-y-4">
                        <?php foreach ($submissions as $sub): 
                            $isGraded = ($sub['status'] === 'GRADED');
                            $score = $sub['score'];
                            $predicate = ($score >= 85) ? 'A' : (($score >= 75) ? 'B' : (($score >= 65) ? 'C' : 'D'));
                        ?>
                            <div class="submission-card p-5 rounded-2xl border <?= $isGraded ? 'border-slate-200 bg-slate-50/30' : 'border-amber-200 bg-amber-50/15' ?> hover:border-emerald-300 transition-all space-y-3"
                                 data-name="<?= htmlspecialchars(strtolower($sub['student_name'])) ?>"
                                 data-nisn="<?= htmlspecialchars(strtolower($sub['nisn'])) ?>"
                                 data-title="<?= htmlspecialchars(strtolower($sub['assignment_title'])) ?>"
                                 data-category="<?= $sub['category'] ?>"
                                 data-status="<?= $sub['status'] ?>"
                                 data-class="<?= htmlspecialchars(strtolower($sub['class_name'])) ?>">
                                
                                <!-- Top Row: Student & Assignment Header -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-800 font-bold flex items-center justify-center text-xs shrink-0 border border-sky-200">
                                            <?= strtoupper(substr($sub['student_name'], 0, 2)) ?>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h4 class="text-sm font-bold text-slate-900"><?= htmlspecialchars($sub['student_name']) ?></h4>
                                                <span class="text-xs text-slate-400">&bull;</span>
                                                <span class="text-xs font-mono text-slate-500">NISN: <?= htmlspecialchars($sub['nisn']) ?></span>
                                                <span class="text-xs text-slate-400">&bull;</span>
                                                <span class="text-xs text-slate-600 font-medium"><?= htmlspecialchars($sub['class_name']) ?></span>
                                            </div>
                                            <p class="text-xs font-semibold text-emerald-700 mt-0.5"><?= htmlspecialchars($sub['assignment_title']) ?></p>
                                        </div>
                                    </div>

                                    <!-- Status Badge -->
                                    <div>
                                        <?php if ($isGraded): ?>
                                            <div class="flex items-center gap-2">
                                                <span class="px-3 py-1 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-black flex items-center gap-1.5">
                                                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                                                    <span>Nilai: <?= $sub['score'] ?> (Grade <?= $predicate ?>)</span>
                                                </span>
                                            </div>
                                        <?php else: ?>
                                            <span class="px-3 py-1 rounded-xl bg-amber-100 text-amber-800 text-xs font-bold flex items-center gap-1.5">
                                                <i data-lucide="clock" class="w-4 h-4"></i>
                                                <span>Menunggu Koreksi</span>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Middle: Submitted File & Student Notes -->
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 text-xs bg-white p-3.5 rounded-xl border border-slate-200/80">
                                    
                                    <!-- Submitted File / URL (6 cols) -->
                                    <div class="md:col-span-6 space-y-1">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Berkas / Link Tugas Siswa:</span>
                                        <?php if (!empty($sub['file_url'])): ?>
                                            <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-200">
                                                <div class="flex items-center gap-2 truncate">
                                                    <i data-lucide="paperclip" class="w-4 h-4 text-sky-600 shrink-0"></i>
                                                    <span class="font-medium text-slate-800 truncate"><?= htmlspecialchars(basename($sub['file_url'])) ?></span>
                                                </div>
                                                <a href="<?= htmlspecialchars($sub['file_url']) ?>" download target="_blank" class="px-2.5 py-1 bg-sky-600 hover:bg-sky-700 text-white rounded-md text-[11px] font-bold shrink-0 flex items-center gap-1">
                                                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                                    <span>Unduh Berkas</span>
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-slate-400 italic">Tidak ada berkas terlampir.</p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Student Notes (6 cols) -->
                                    <div class="md:col-span-6 space-y-1">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Catatan Pengerjaan Siswa:</span>
                                        <p class="text-slate-700 italic bg-slate-50 p-2 rounded-lg border border-slate-200/60 leading-relaxed">
                                            <?= htmlspecialchars(!empty($sub['notes']) ? $sub['notes'] : 'Tidak ada catatan tambahan dari siswa.') ?>
                                        </p>
                                    </div>

                                </div>

                                <!-- Bottom Row: Evaluation & Actions -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                                    <div class="text-xs text-slate-500 flex items-center gap-2">
                                        <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span>Waktu Pengumpulan: <?= date('d M Y, H:i', strtotime($sub['submitted_at'])) ?> WIB</span>
                                        <?php if ($isGraded && !empty($sub['graded_at'])): ?>
                                            &bull; <span class="text-emerald-700 font-medium">Dinilai: <?= date('d M Y, H:i', strtotime($sub['graded_at'])) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex items-center gap-2">
                                        <!-- Quick 1-Click Complete Button (Otomatis A) -->
                                        <?php if (!$isGraded): ?>
                                            <a href="index.php?action=quick_grade&id=<?= $sub['id'] ?>&redirect_url=<?= urlencode("index.php?page=teacher_submissions&course_id={$courseId}&status={$currentStatus}") ?>" onclick="return confirm('Tandai tugas <?= htmlspecialchars(addslashes($sub['student_name'])) ?> tuntas dengan otomatis Predikat Grade A (Nilai 100)?')" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-300 transition-all flex items-center gap-1.5 shadow-2xs">
                                                <i data-lucide="check-check" class="w-4 h-4 text-emerald-600"></i>
                                                <span>✓ Tuntas (Otomatis A)</span>
                                            </a>
                                        <?php endif; ?>

                                        <!-- Multi-Mode Grading Modal Trigger -->
                                        <button onclick="openMultiGradeModal(<?= htmlspecialchars(json_encode($sub)) ?>)" class="px-4 py-1.5 rounded-xl <?= $isGraded ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-600/20' ?> text-xs font-bold transition-all flex items-center gap-1.5">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                            <span><?= $isGraded ? 'Ubah Penilaian' : 'Periksa & Beri Nilai' ?></span>
                                        </button>
                                    </div>
                                </div>

                                <!-- If graded and has teacher feedback -->
                                <?php if ($isGraded && !empty($sub['feedback'])): ?>
                                    <div class="p-3 bg-emerald-50/60 rounded-xl border border-emerald-200/80 text-xs space-y-1">
                                        <span class="text-[10px] uppercase font-bold text-emerald-800 block">Feedback / Catatan Evaluasi Guru:</span>
                                        <p class="text-slate-800 italic">"<?= htmlspecialchars($sub['feedback']) ?>"</p>
                                    </div>
                                <?php endif; ?>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>
</div>

<!-- ==================== MODAL MULTI-MODE PENILAIAN ==================== -->
<div id="modal-multi-grade" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-xl w-full p-6 space-y-5">
        
        <!-- Header Modal -->
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Form Koreksi & Penilaian Tugas Siswa</h3>
                <p id="grade-modal-student" class="text-xs text-emerald-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-multi-grade')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Student Submission Preview Info -->
        <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/70 text-xs space-y-2">
            <div class="flex items-center justify-between">
                <span id="grade-modal-task-title" class="font-bold text-slate-800"></span>
                <a id="grade-modal-file-link" href="#" target="_blank" download class="text-sky-600 font-bold hover:underline flex items-center gap-1">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span>Buka / Unduh Berkas Siswa</span>
                </a>
            </div>
            <p id="grade-modal-student-notes" class="text-[11px] text-slate-500 italic bg-white p-2 rounded-lg border border-slate-100"></p>
        </div>

        <!-- Form Penilaian -->
        <form action="index.php?action=grade_submission" method="POST" class="space-y-4">
            <input type="hidden" name="submission_id" id="grade-modal-submission-id" value="">
            <input type="hidden" name="grading_method" id="grade-modal-method" value="numeric">
            <input type="hidden" name="redirect_url" value="index.php?page=teacher_submissions&course_id=<?= $courseId ?>&status=<?= $currentStatus ?>">

            <!-- 3 Grading Modes Switcher (Pilihan Mode Penilaian) -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">Pilih Metode Penilaian:</label>
                <div class="grid grid-cols-3 gap-2 p-1.5 bg-slate-100 rounded-2xl border border-slate-200">
                    <button type="button" onclick="selectGradingMode('numeric')" id="tab-btn-numeric" class="py-2 rounded-xl text-xs font-bold transition-all bg-white text-emerald-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-1.5">
                        <span>🔢 Nilai Angka</span>
                    </button>
                    <button type="button" onclick="selectGradingMode('letter')" id="tab-btn-letter" class="py-2 rounded-xl text-xs font-semibold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5">
                        <span>🔤 Grade Huruf</span>
                    </button>
                    <button type="button" onclick="selectGradingMode('checkbox')" id="tab-btn-checkbox" class="py-2 rounded-xl text-xs font-semibold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5">
                        <span>☑️ Cekbox Tuntas</span>
                    </button>
                </div>
            </div>

            <!-- MODE 1: Nilai Angka (Numeric 0 - 100) -->
            <div id="section-numeric" class="space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-slate-700">Masukkan Nilai Angka (0 s.d. 100):</label>
                    <span id="numeric-live-grade" class="text-xs font-black text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">Grade: A</span>
                </div>
                <div class="relative">
                    <input type="number" step="0.5" min="0" max="100" name="score" id="input-numeric-score" oninput="updateNumericPredicate(this.value)" placeholder="90" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-lg font-black text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <span class="absolute right-4 top-3.5 text-xs font-bold text-slate-400">/ 100</span>
                </div>
            </div>

            <!-- MODE 2: Grade Huruf (A, B, C, D) -->
            <div id="section-letter" class="hidden space-y-2">
                <label class="block text-xs font-bold text-slate-700">Pilih Grade Kualitatif:</label>
                <input type="hidden" name="letter_grade" id="input-letter-grade" value="A">
                <div class="grid grid-cols-4 gap-2">
                    <button type="button" onclick="selectLetter('A', 95)" id="btn-grade-A" class="p-3 rounded-2xl border-2 border-emerald-600 bg-emerald-50 text-emerald-900 text-center font-black transition-all">
                        <span class="text-lg block">Grade A</span>
                        <span class="text-[10px] font-semibold text-emerald-700">Sangat Baik (95)</span>
                    </button>
                    <button type="button" onclick="selectLetter('B', 82)" id="btn-grade-B" class="p-3 rounded-2xl border border-slate-200 bg-white text-slate-700 text-center font-bold hover:border-sky-400 transition-all">
                        <span class="text-lg block">Grade B</span>
                        <span class="text-[10px] font-medium text-slate-500">Baik (82)</span>
                    </button>
                    <button type="button" onclick="selectLetter('C', 72)" id="btn-grade-C" class="p-3 rounded-2xl border border-slate-200 bg-white text-slate-700 text-center font-bold hover:border-amber-400 transition-all">
                        <span class="text-lg block">Grade C</span>
                        <span class="text-[10px] font-medium text-slate-500">Cukup (72)</span>
                    </button>
                    <button type="button" onclick="selectLetter('D', 55)" id="btn-grade-D" class="p-3 rounded-2xl border border-slate-200 bg-white text-slate-700 text-center font-bold hover:border-rose-400 transition-all">
                        <span class="text-lg block">Grade D</span>
                        <span class="text-[10px] font-medium text-slate-500">Remedial (55)</span>
                    </button>
                </div>
            </div>

            <!-- MODE 3: Cekbox Cepat "Sudah Selesai (Otomatis A)" -->
            <div id="section-checkbox" class="hidden space-y-2">
                <div class="p-4 bg-emerald-50 border-2 border-dashed border-emerald-300 rounded-2xl flex items-center gap-3 cursor-pointer" onclick="toggleAutoACheckbox()">
                    <input type="checkbox" id="input-checkbox-auto-a" name="is_completed_auto_a" value="1" class="w-5 h-5 rounded text-emerald-600 focus:ring-emerald-500">
                    <div>
                        <span class="text-xs font-black text-emerald-950 block">✓ Sudah Selesai Dikerjakan (Tuntas Otomatis Grade A)</span>
                        <span class="text-[11px] text-emerald-800">Menetapkan skor maksimal 100 dengan predikat A dan konfirmasi kelulusan tugas dalam 1 klik.</span>
                    </div>
                </div>
            </div>

            <!-- Catatan Masukan / Feedback Guru -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Masukan Guru (Feedback Evaluasi)</label>
                <textarea name="feedback" id="input-grade-feedback" rows="3" placeholder="Tuliskan apresiasi, koreksi baris kode, atau saran pengembangan..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-multi-grade')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Penilaian Sekarang</span>
                </button>
            </div>
        </form>

    </div>
</div>

<script>
let currentMode = 'numeric';

function openMultiGradeModal(submission) {
    document.getElementById('grade-modal-submission-id').value = submission.id;
    document.getElementById('grade-modal-student').innerText = submission.student_name + ' (NISN: ' + submission.nisn + ')';
    document.getElementById('grade-modal-task-title').innerText = submission.assignment_title;
    
    // File link
    const fileLink = document.getElementById('grade-modal-file-link');
    if (submission.file_url) {
        fileLink.href = submission.file_url;
        fileLink.classList.remove('hidden');
    } else {
        fileLink.classList.add('hidden');
    }

    // Notes
    document.getElementById('grade-modal-student-notes').innerText = submission.notes ? 'Catatan Siswa: "' + submission.notes + '"' : 'Tidak ada catatan khusus dari siswa.';
    
    // Previous Score & Feedback
    const score = submission.score ? parseFloat(submission.score) : 90;
    document.getElementById('input-numeric-score').value = score;
    updateNumericPredicate(score);
    document.getElementById('input-grade-feedback').value = submission.feedback || '';

    // Default mode
    selectGradingMode('numeric');
    openModal('modal-multi-grade');
}

function selectGradingMode(mode) {
    currentMode = mode;
    document.getElementById('grade-modal-method').value = mode;

    const btnNum = document.getElementById('tab-btn-numeric');
    const btnLet = document.getElementById('tab-btn-letter');
    const btnChk = document.getElementById('tab-btn-checkbox');

    const secNum = document.getElementById('section-numeric');
    const secLet = document.getElementById('section-letter');
    const secChk = document.getElementById('section-checkbox');

    // Reset styles
    [btnNum, btnLet, btnChk].forEach(b => {
        b.className = 'py-2 rounded-xl text-xs font-semibold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5';
    });
    [secNum, secLet, secChk].forEach(s => s.classList.add('hidden'));

    const chkAutoA = document.getElementById('input-checkbox-auto-a');

    if (mode === 'numeric') {
        btnNum.className = 'py-2 rounded-xl text-xs font-bold transition-all bg-white text-emerald-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-1.5';
        secNum.classList.remove('hidden');
        if (chkAutoA) { chkAutoA.checked = false; chkAutoA.disabled = true; }
    } else if (mode === 'letter') {
        btnLet.className = 'py-2 rounded-xl text-xs font-bold transition-all bg-white text-emerald-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-1.5';
        secLet.classList.remove('hidden');
        if (chkAutoA) { chkAutoA.checked = false; chkAutoA.disabled = true; }
    } else if (mode === 'checkbox') {
        btnChk.className = 'py-2 rounded-xl text-xs font-bold transition-all bg-white text-emerald-800 shadow-sm border border-slate-200/80 flex items-center justify-center gap-1.5';
        secChk.classList.remove('hidden');
        if (chkAutoA) { chkAutoA.checked = true; chkAutoA.disabled = false; }
    }
}

function updateNumericPredicate(val) {
    const v = parseFloat(val) || 0;
    const badge = document.getElementById('numeric-live-grade');
    if (v >= 85) {
        badge.innerText = 'Grade: A (Sangat Baik)';
        badge.className = 'text-xs font-black text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200';
    } else if (v >= 75) {
        badge.innerText = 'Grade: B (Baik)';
        badge.className = 'text-xs font-black text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded-full border border-sky-200';
    } else if (v >= 65) {
        badge.innerText = 'Grade: C (Cukup)';
        badge.className = 'text-xs font-black text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200';
    } else {
        badge.innerText = 'Grade: D (Perlu Remedial)';
        badge.className = 'text-xs font-black text-rose-700 bg-rose-50 px-2.5 py-0.5 rounded-full border border-rose-200';
    }
}

function selectLetter(letter, numericEquiv) {
    document.getElementById('input-letter-grade').value = letter;
    document.getElementById('input-numeric-score').value = numericEquiv;

    ['A', 'B', 'C', 'D'].forEach(l => {
        const btn = document.getElementById('btn-grade-' + l);
        if (l === letter) {
            btn.className = 'p-3 rounded-2xl border-2 border-emerald-600 bg-emerald-50 text-emerald-900 text-center font-black transition-all';
        } else {
            btn.className = 'p-3 rounded-2xl border border-slate-200 bg-white text-slate-700 text-center font-bold hover:border-slate-300 transition-all';
        }
    });

    // Auto set feedback if empty
    const fb = document.getElementById('input-grade-feedback');
    if (!fb.value || fb.value.startsWith('Tugas dinilai dengan predikat')) {
        fb.value = 'Tugas dinilai dengan predikat ' + letter + ' (' + (letter === 'A' ? 'Sangat Baik' : (letter === 'B' ? 'Baik' : (letter === 'C' ? 'Cukup' : 'Perlu Perbaikan'))) + ').';
    }
}

function toggleAutoACheckbox() {
    const chk = document.getElementById('input-checkbox-auto-a');
    chk.checked = !chk.checked;
}

// ==================== FILTER & SEARCH SUBMISSIONS ====================
function filterSubmissions() {
    const query = (document.getElementById('sub-search-input').value || '').trim().toLowerCase();
    const cat = document.getElementById('filter-sub-category').value;
    const status = document.getElementById('filter-sub-status').value;

    const clearBtn = document.getElementById('sub-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const cards = document.querySelectorAll('.submission-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const name = card.getAttribute('data-name') || '';
        const nisn = card.getAttribute('data-nisn') || '';
        const title = card.getAttribute('data-title') || '';
        const cardCat = card.getAttribute('data-category') || '';
        const cardStatus = card.getAttribute('data-status') || '';
        const cardClass = card.getAttribute('data-class') || '';

        const matchesQuery = query === '' || name.includes(query) || nisn.includes(query) || title.includes(query) || cardClass.includes(query);
        const matchesCat = cat === 'ALL' || cardCat === cat;
        const matchesStatus = status === 'ALL' || cardStatus === status;

        if (matchesQuery && matchesCat && matchesStatus) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    const badge = document.getElementById('sub-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Pengumpulan';

    const noResults = document.getElementById('sub-no-results');
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearSubSearch() {
    document.getElementById('sub-search-input').value = '';
    filterSubmissions();
    document.getElementById('sub-search-input').focus();
}

function resetSubFilters() {
    document.getElementById('sub-search-input').value = '';
    document.getElementById('filter-sub-category').value = 'ALL';
    document.getElementById('filter-sub-status').value = 'ALL';
    filterSubmissions();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
