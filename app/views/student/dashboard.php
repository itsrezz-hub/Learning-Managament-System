<?php
// app/views/student/dashboard.php
if (!defined('APP_INIT')) die('Direct access not permitted');

$className = $studentProfile['class_name'] ?? 'XII TJKT 1';
$homeroomName = $studentProfile['homeroom_teacher_name'] ?? 'Drs. Irwan Syahputra, M.T.';
$homeroomInitials = strtoupper(substr(preg_replace('/^(Drs\.|Dr\.|Hj\.|H\.|Ir\.)\s*/i', '', $homeroomName), 0, 2));

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <!-- Sidebar Navigation -->
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <!-- Top Navbar -->
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <!-- Page Body -->
        <main class="p-8 space-y-8">
            
            <!-- Student Header Profile Card (Modern Maritime Editorial Bento) -->
            <div class="bg-gradient-to-r from-brand-950 via-brand-900 to-slate-900 rounded-2xl p-6 sm:p-7 text-white shadow-ambient border border-white/10 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-80 h-full bg-[radial-gradient(#ffffff08_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

                <div class="flex items-center gap-4 sm:gap-5 relative z-10">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl bg-brand-800/80 backdrop-blur-md p-1 border-2 border-takalarGold-400/40 shrink-0 flex items-center justify-center text-xl font-black uppercase text-takalarGold-400 font-mono shadow-crisp">
                        <?= strtoupper(substr($user['name'], 0, 2)) ?>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded font-mono text-[10px] font-bold bg-white/15 text-sky-200 border border-white/20 uppercase tracking-wider">
                                <?= htmlspecialchars($studentProfile['class_name'] ?? 'XII TJKT 1') ?>
                            </span>
                            <span class="text-xs font-mono text-slate-300">NISN: <?= htmlspecialchars($studentProfile['nisn'] ?? '0071234561') ?></span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Siswa Aktif
                            </span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black tracking-tight leading-tight"><?= htmlspecialchars($user['name']) ?></h2>
                        <p class="text-xs text-slate-300 mt-1 flex items-center gap-1.5">
                            <i data-lucide="compass" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Kompetensi Keahlian: <?= htmlspecialchars($studentProfile['class_name'] ?? 'TJKT') ?> &bull; SMK Negeri 1 Takalar</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 relative z-10 shrink-0">
                    <a href="index.php?page=print_report&student_id=<?= $studentId ?>" target="_blank" class="btn-press px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-md border border-white/20 transition-all flex items-center gap-2">
                        <i data-lucide="printer" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                        <span>Cetak Rapor</span>
                    </a>
                    <button onclick="openModal('modal-chat')" class="btn-press px-3.5 py-2 rounded-lg bg-takalarGold-500 hover:bg-takalarGold-600 text-slate-950 text-xs font-black shadow-crisp transition-all flex items-center gap-2">
                        <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                        <span>Konsultasi Guru</span>
                    </button>
                </div>
            </div>

            <!-- 4 Telemetry Metrics Cards (Asymmetric Bento) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1: Attendance Rate -->
                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Presensi Hadir</span>
                        <h3 class="text-2xl font-black text-slate-900 mt-0.5 font-mono"><?= $stats['attendance_rate'] ?>%</h3>
                        <p class="text-[11px] text-emerald-600 font-bold mt-1 flex items-center gap-1">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Verifikasi Guru Sah
                        </p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                        <i data-lucide="user-check" class="w-5 h-5"></i>
                    </div>
                </div>

                <!-- Card 2: Tasks Progress -->
                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Penyelesaian Tugas</span>
                        <h3 class="text-2xl font-black text-brand-700 mt-0.5 font-mono"><?= $stats['task_progress'] ?>%</h3>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">7 dari 10 tugas tuntas</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center shrink-0 border border-brand-200">
                        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                    </div>
                </div>

                <!-- Card 3: Grade Average -->
                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Indeks Prestasi</span>
                        <h3 class="text-2xl font-black text-takalarGold-600 mt-0.5 font-mono"><?= $stats['average_score'] ?></h3>
                        <p class="text-[11px] text-emerald-600 font-bold mt-1">Predikat A (Sangat Baik)</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-amber-50 text-takalarGold-600 flex items-center justify-center shrink-0 border border-amber-200">
                        <i data-lucide="award" class="w-5 h-5"></i>
                    </div>
                </div>

                <!-- Card 4: Circular Gauge / Total Semester Progress -->
                <div class="card-bento rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block font-mono">Progres Semester</span>
                        <h3 class="text-2xl font-black text-slate-900 mt-0.5 font-mono"><?= $stats['total_progress'] ?>%</h3>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">Menuju Ujian PAS</p>
                    </div>
                    <div class="relative w-12 h-12 flex items-center justify-center">
                        <svg class="w-12 h-12 transform -rotate-90">
                            <circle cx="24" cy="24" r="18" stroke="#e2e8f0" stroke-width="4" fill="none" />
                            <circle cx="24" cy="24" r="18" stroke="#005bb5" stroke-width="4" fill="none" stroke-dasharray="113" stroke-dashoffset="<?= 113 - (113 * $stats['total_progress'] / 100) ?>" stroke-linecap="round" />
                        </svg>
                        <span class="absolute text-[10px] font-mono font-bold text-slate-800"><?= $stats['total_progress'] ?>%</span>
                    </div>
                </div>
            </div>

            <!-- 2-Columns Grid Layout: Main Stream & Sidebar Widgets -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left Stream (8 Cols) -->
                <div class="lg:col-span-8 space-y-8">

                    <!-- Daftar Mata Pelajaran Kelas (16 Sesi Tiap Mapel) -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-crisp space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded font-mono text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200">
                                        <i data-lucide="book-marked" class="w-3 h-3 text-brand-600"></i>
                                        Kurikulum Merdeka SMK
                                    </span>
                                    <span class="text-xs text-slate-400">&bull; Rombel <?= htmlspecialchars($className) ?></span>
                                </div>
                                <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-1">Mata Pelajaran & 16 Pertemuan Akademik</h3>
                            </div>
                            <a href="index.php?page=student_courses" class="btn-press inline-flex items-center gap-2 px-3.5 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-xs font-bold transition-all shadow-crisp self-start sm:self-auto">
                                <span>Lihat Semua (<?= count($enrolledCourses) ?> Mapel)</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>

                        <?php if (empty($enrolledCourses)): ?>
                            <div class="text-center py-8 text-slate-500 text-xs">
                                Belum ada mata pelajaran yang dijadwalkan untuk kelas ini. Hubungi Admin Tata Usaha.
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php foreach (array_slice($enrolledCourses, 0, 4) as $c): ?>
                                    <div class="group p-4 rounded-xl border border-slate-200/90 hover:border-brand-400 bg-slate-50/40 hover:bg-white transition-all shadow-2xs hover:shadow-crisp flex flex-col justify-between">
                                        <div class="space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="px-2 py-0.5 rounded font-mono text-[10px] font-bold bg-white border border-slate-200 text-slate-700">
                                                    <?= htmlspecialchars($c['course_code']) ?>
                                                </span>
                                                <span class="text-[10px] font-semibold text-slate-500 flex items-center gap-1">
                                                    <i data-lucide="calendar" class="w-3 h-3 text-brand-500"></i>
                                                    <?= htmlspecialchars($c['schedule_day'] ?? 'Senin') ?>
                                                </span>
                                            </div>
                                            <h4 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-brand-700 transition-colors line-clamp-1">
                                                <?= htmlspecialchars($c['course_name']) ?>
                                            </h4>
                                            <p class="text-[11px] text-slate-500 flex items-center gap-1.5">
                                                <i data-lucide="user-check" class="w-3 h-3 text-slate-400"></i>
                                                <span class="truncate"><?= htmlspecialchars($c['teacher_name'] ?? 'Guru Pengampu') ?></span>
                                            </p>
                                        </div>

                                        <div class="pt-3 mt-3 border-t border-slate-200/60 flex items-center justify-between text-[11px]">
                                            <span class="font-mono text-[10px] text-slate-500">
                                                <?= htmlspecialchars($c['start_time'] ? substr($c['start_time'], 0, 5) : '08:00') ?> - <?= htmlspecialchars($c['end_time'] ? substr($c['end_time'], 0, 5) : '10:00') ?> WITA
                                            </span>
                                            <a href="index.php?page=course_detail&id=<?= $c['id'] ?>" class="font-bold text-brand-600 hover:text-brand-800 inline-flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                                <span>Buka 16 Sesi</span>
                                                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Upcoming Tasks & Assignments (To-Do List) -->
                    <div id="tasks" class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-base font-bold text-slate-900">Daftar Tugas & Praktikum (To-do List)</h3>
                                    <span id="student-task-count-badge" class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full border border-slate-200">
                                        Menampilkan <?= count($upcomingTasks) ?> tugas
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500">Selesaikan penugasan sebelum batas tenggat waktu untuk penilaian maksimal</p>
                            </div>
                        </div>

                        <!-- Search Bar & Multi-Type Filters for Tasks -->
                        <div class="flex flex-wrap items-center gap-2.5 pt-1">
                            <div class="relative flex-1 min-w-[200px]">
                                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                                <input type="text" id="student-task-search" oninput="filterStudentTasks()" placeholder="Cari judul tugas atau mata pelajaran..." class="w-full pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                                <button id="student-task-search-clear" onclick="clearStudentTaskSearch()" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5 rounded-md hover:bg-slate-200/50">
                                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>

                            <select id="student-task-filter-status" onchange="filterStudentTasks()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                                <option value="ALL">Semua Status</option>
                                <option value="PENDING">Belum Dikumpulkan</option>
                                <option value="SUBMITTED">Menunggu Penilaian</option>
                                <option value="GRADED">Sudah Dinilai</option>
                            </select>

                            <select id="student-task-filter-category" onchange="filterStudentTasks()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                                <option value="ALL">Semua Kategori</option>
                                <option value="TASK">Tugas Praktikum</option>
                                <option value="QUIZ">Kuis Online</option>
                                <option value="MID_EXAM">Ujian UTS</option>
                                <option value="FINAL_EXAM">Ujian UAS</option>
                            </select>
                        </div>

                        <div id="student-task-list" class="space-y-3">
                            <?php foreach ($upcomingTasks as $task): 
                                $statusVal = !empty($task['submission_status']) ? $task['submission_status'] : 'PENDING';
                            ?>
                                <div class="student-task-card p-4 rounded-2xl border border-slate-200/80 hover:border-sky-300 hover:bg-sky-50/20 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                                    data-title="<?= htmlspecialchars(strtolower($task['title'])) ?>"
                                    data-course="<?= htmlspecialchars(strtolower($task['course_name'])) ?>"
                                    data-category="<?= htmlspecialchars($task['category']) ?>"
                                    data-status="<?= htmlspecialchars($statusVal) ?>">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold <?= $task['category'] === 'TASK' ? 'bg-sky-100 text-sky-700' : 'bg-purple-100 text-purple-700' ?>">
                                                <?= $task['category'] === 'TASK' ? 'Tugas Praktikum' : 'Kuis Online' ?>
                                            </span>
                                            <span class="text-xs text-slate-500 font-medium"><?= htmlspecialchars($task['course_name']) ?></span>
                                        </div>
                                        <h4 class="text-sm font-bold text-slate-900"><?= htmlspecialchars($task['title']) ?></h4>
                                        <p class="text-xs text-slate-500 flex items-center gap-1.5">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>Tenggat: <?= date('d M Y, H:i', strtotime($task['due_date'])) ?> WIB</span>
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <?php if ($task['submission_status'] === 'GRADED'): ?>
                                            <div class="text-right">
                                                <span class="inline-block px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
                                                    Dinilai: <?= $task['score'] ?> / <?= $task['max_score'] ?>
                                                </span>
                                            </div>
                                        <?php elseif ($task['submission_status'] === 'SUBMITTED'): ?>
                                            <span class="inline-block px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
                                                Menunggu Penilaian
                                            </span>
                                        <?php else: ?>
                                            <button onclick="openSubmitModal(<?= $task['id'] ?>, '<?= htmlspecialchars(addslashes($task['title'])) ?>', <?= $task['requires_file'] ?? 1 ?>)" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 transition-all flex items-center gap-1.5">
                                                <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                                <span>Kumpulkan Tugas</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <!-- Empty Search Results Card -->
                            <div id="student-task-no-results" class="hidden p-8 rounded-2xl border border-dashed border-slate-200 text-center space-y-2 bg-slate-50/50">
                                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mx-auto">
                                    <i data-lucide="search-x" class="w-5 h-5"></i>
                                </div>
                                <p class="text-xs font-bold text-slate-700">Tidak ada penugasan yang sesuai</p>
                                <p class="text-[11px] text-slate-400">Coba ubah kata kunci pencarian atau ganti filter status & kategori.</p>
                                <button onclick="resetStudentTaskFilters()" class="mt-1 px-3 py-1 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-lg text-xs font-bold transition-all">
                                    Reset Filter
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right Sidebar Widgets (4 Cols) -->
                <div class="lg:col-span-4 space-y-6">
                    
                    <!-- Download Center Widget ("Pusat Unduhan Materi") -->
                    <div id="downloads" class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Pusat Unduhan Materi</h3>
                                <p class="text-[11px] text-slate-500">Modul, draf praktikum, dan silabus</p>
                            </div>
                            <i data-lucide="folder-down" class="w-5 h-5 text-sky-600"></i>
                        </div>

                        <!-- Quick Search Materi -->
                        <div class="relative">
                            <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input type="text" id="materials-search" oninput="filterMaterials()" placeholder="Cari materi / modul..." class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                        </div>

                        <div id="student-materials-list" class="space-y-3">
                            <?php foreach ($materials as $m): ?>
                                <div class="student-material-card p-3 rounded-2xl bg-slate-50 hover:bg-sky-50/50 border border-slate-200/60 transition-all flex items-center justify-between gap-3"
                                    data-title="<?= htmlspecialchars(strtolower($m['title'])) ?>"
                                    data-type="<?= htmlspecialchars(strtolower($m['file_type'])) ?>">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0 text-sky-600 font-bold text-xs">
                                            <?= htmlspecialchars($m['file_type']) ?>
                                        </div>
                                        <div class="truncate">
                                            <p class="text-xs font-bold text-slate-900 truncate"><?= htmlspecialchars($m['title']) ?></p>
                                            <span class="text-[10px] text-slate-400"><?= htmlspecialchars($m['file_size']) ?></span>
                                        </div>
                                    </div>
                                    <a href="<?= htmlspecialchars($m['file_url']) ?>" download class="p-2 rounded-xl bg-white hover:bg-sky-600 hover:text-white text-slate-600 shadow-sm border border-slate-200 transition-colors shrink-0">
                                        <i data-lucide="download" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>

                            <!-- Empty Search Item for Materials -->
                            <div id="material-no-results" class="hidden py-4 text-center text-xs text-slate-400">
                                Tidak ada materi yang cocok.
                            </div>
                        </div>
                    </div>

                    <!-- Teacher Contact & Consultation Card -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                        <h3 class="text-sm font-bold text-slate-900">Wali Kelas & Konsultasi</h3>
                        <div class="flex items-center gap-3.5 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="w-11 h-11 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center shrink-0 border border-emerald-200">
                                <?= $homeroomInitials ?: 'IS' ?>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900 leading-tight"><?= htmlspecialchars($homeroomName) ?></h4>
                                <p class="text-[11px] text-slate-500">Wali Kelas <?= htmlspecialchars($className) ?></p>
                                <span class="inline-block mt-1 text-[10px] bg-emerald-100 text-emerald-700 font-semibold px-2 py-0.5 rounded-full">Online Sekarang</span>
                            </div>
                        </div>
                        <button onclick="openModal('modal-chat')" class="w-full py-2.5 rounded-xl border border-sky-300 bg-sky-50 hover:bg-sky-100 text-sky-800 text-xs font-bold transition-all flex items-center justify-center gap-2">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Kirim Pesan Konsultasi</span>
                        </button>
                    </div>

                    <!-- Official School Report Download Quick Card -->
                    <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-3xl p-6 border border-emerald-200/80 shadow-sm space-y-3">
                        <div class="flex items-center gap-2 text-emerald-800 font-bold text-xs">
                            <i data-lucide="printer" class="w-4 h-4 text-emerald-600"></i>
                            <span>Dokumen Resmi Akademik</span>
                        </div>
                        <p class="text-xs text-emerald-900/80 leading-relaxed">
                            Cetak lembar rapor resmi semester ganjil lengkap dengan kop surat sekolah, rekap nilai mata pelajaran, catatan karakter, dan stempel kepala sekolah.
                        </p>
                        <a href="index.php?page=print_report&student_id=<?= $studentId ?>" target="_blank" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md shadow-emerald-600/20 transition-all flex items-center justify-center gap-2">
                            <i data-lucide="printer" class="w-4 h-4"></i>
                            <span>Buka Cetak Rapor (PDF)</span>
                        </a>
                    </div>

                </div>

            </div>

        </main>
    </div>
</div>

<!-- ==================== MODALS ==================== -->

<!-- 1. Modal: Submit Assignment -->
<div id="modal-submit-task" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Pengumpulan Tugas Siswa</h3>
                <p id="modal-task-title" class="text-xs text-sky-600 font-semibold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-submit-task')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Banner Dinamis Wajib File vs Opsional -->
        <div id="modal-submit-alert-required" class="p-3.5 rounded-2xl bg-amber-50 border border-amber-300 text-xs text-amber-950 flex items-start gap-2.5">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
            <div>
                <span class="font-bold block">Tugas Ini Mewajibkan Lampiran Berkas!</span>
                <span class="text-[11px] text-amber-800 leading-tight block mt-0.5">Guru mewajibkan berkas dokumen tugas (PDF / ZIP / DOCX). Anda tidak dapat mengirimkan tugas tanpa memilih file.</span>
            </div>
        </div>
        <div id="modal-submit-alert-optional" class="hidden p-3.5 rounded-2xl bg-sky-50 border border-sky-200 text-xs text-sky-950 flex items-start gap-2.5">
            <i data-lucide="info" class="w-4 h-4 text-sky-600 shrink-0 mt-0.5"></i>
            <div>
                <span class="font-bold block">Lampiran Berkas Bersifat Opsional</span>
                <span class="text-[11px] text-sky-800 leading-tight block mt-0.5">Tugas ini tidak mewajibkan file. Anda dapat mengisi catatan atau tautan link pengerjaan proyek.</span>
            </div>
        </div>

        <form action="index.php?action=submit_task" method="POST" enctype="multipart/form-data" class="space-y-4" onsubmit="return validateStudentTaskSubmit()">
            <input type="hidden" name="assignment_id" id="modal-assignment-id" value="">
            <input type="hidden" name="redirect_url" value="index.php?page=student_dashboard">
            <input type="hidden" id="modal-requires-file-flag" value="1">

            <div>
                <label id="modal-task-file-label" class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                    <span>Unggah Berkas Tugas (PDF / ZIP / DOCX)</span>
                    <span id="modal-file-badge" class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700">Wajib Diunggah</span>
                </label>
                <input type="file" name="task_file" id="modal-task-file-input" required class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 border border-slate-200 rounded-xl cursor-pointer">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                    <span>Atau Tautan Repositori GitHub / Cloud Drive</span>
                    <span class="text-[10px] font-normal text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">Opsional</span>
                </label>
                <input type="text" name="file_url" id="modal-task-url-input" placeholder="https://github.com/username/project-repo" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                    <span>Catatan Siswa / Kendala Pengerjaan</span>
                    <span class="text-[10px] font-normal text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">Opsional</span>
                </label>
                <textarea name="notes" id="modal-task-notes-input" rows="3" placeholder="Tuliskan catatan teknis atau cara menjalankan kode..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-submit-task')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20">Kirim Tugas Sekarang</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Modal: Chat Konsultasi Guru -->
<div id="modal-chat" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center">
                    <?= $homeroomInitials ?: 'IS' ?>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900"><?= htmlspecialchars($homeroomName) ?></h3>
                    <p class="text-[11px] text-emerald-600 font-medium">Online &bull; Guru Pembimbing & Wali Kelas</p>
                </div>
            </div>
            <button onclick="closeModal('modal-chat')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="bg-slate-50 rounded-2xl p-4 h-48 overflow-y-auto space-y-3 text-xs custom-scrollbar">
            <div class="flex items-start gap-2">
                <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] font-bold shrink-0">
                    <?= $homeroomInitials ?: 'IS' ?>
                </div>
                <div class="bg-white p-2.5 rounded-2xl shadow-sm border border-slate-100 max-w-[80%]">
                    Halo <?= htmlspecialchars($user['name']) ?>, ada kendala dengan tugas praktikum server atau jaringan di Lab TJKT?
                </div>
            </div>
            <div class="flex items-start gap-2 justify-end">
                <div class="bg-sky-600 text-white p-2.5 rounded-2xl shadow-sm max-w-[80%]">
                    Selamat pagi pak, konfigurasi virtual host dan SSH key sudah berhasil diuji coba.
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <input type="text" placeholder="Ketik pesan konsultasi Anda..." class="flex-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500">
            <button onclick="alert('Pesan konsultasi terkirim ke dewan guru!')" class="p-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl shadow-md">
                <i data-lucide="send" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
</div>

<script>
function openSubmitModal(id, title, requiresFile) {
    document.getElementById('modal-assignment-id').value = id;
    document.getElementById('modal-task-title').innerText = title;
    
    const isRequired = (requiresFile == 1 || requiresFile === true || requiresFile === '1');
    const flagEl = document.getElementById('modal-requires-file-flag');
    if (flagEl) flagEl.value = isRequired ? '1' : '0';

    const alertReq = document.getElementById('modal-submit-alert-required');
    const alertOpt = document.getElementById('modal-submit-alert-optional');
    const fileBadge = document.getElementById('modal-file-badge');
    const fileInput = document.getElementById('modal-task-file-input');

    if (fileInput) fileInput.value = '';

    if (isRequired) {
        alertReq?.classList.remove('hidden');
        alertOpt?.classList.add('hidden');
        if (fileBadge) {
            fileBadge.textContent = 'Wajib Diunggah';
            fileBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700';
        }
        if (fileInput) fileInput.required = true;
    } else {
        alertReq?.classList.add('hidden');
        alertOpt?.classList.remove('hidden');
        if (fileBadge) {
            fileBadge.textContent = 'Opsional';
            fileBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600';
        }
        if (fileInput) fileInput.required = false;
    }

    openModal('modal-submit-task');
}

function validateStudentTaskSubmit() {
    const isRequired = document.getElementById('modal-requires-file-flag')?.value === '1';
    const fileInput = document.getElementById('modal-task-file-input');
    const notesInput = document.getElementById('modal-task-notes-input');
    const urlInput = document.getElementById('modal-task-url-input');

    if (isRequired) {
        if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
            alert('⚠️ PERINGATAN: Guru mewajibkan pengumpulan berkas file untuk tugas ini!\n\nSilakan pilih dan lampirkan berkas dokumen Anda (PDF / ZIP / DOCX) sebelum menekan tombol Kirim Tugas.');
            fileInput?.focus();
            return false;
        }
    } else {
        const hasFile = fileInput && fileInput.files && fileInput.files.length > 0;
        const hasNotes = notesInput && notesInput.value.trim().length > 0;
        const hasUrl = urlInput && urlInput.value.trim().length > 0;

        if (!hasFile && !hasNotes && !hasUrl) {
            alert('Silakan lampirkan file atau isi catatan/tautan pengerjaan tugas terlebih dahulu.');
            return false;
        }
    }
    return true;
}

function filterStudentTasks() {
    const query = (document.getElementById('student-task-search')?.value || '').toLowerCase().trim();
    const filterStatus = document.getElementById('student-task-filter-status')?.value || 'ALL';
    const filterCat = document.getElementById('student-task-filter-category')?.value || 'ALL';
    const clearBtn = document.getElementById('student-task-search-clear');
    if (clearBtn) {
        clearBtn.classList.toggle('hidden', query.length === 0);
    }

    const cards = document.querySelectorAll('.student-task-card');
    const noResultsCard = document.getElementById('student-task-no-results');
    const badge = document.getElementById('student-task-count-badge');

    let visibleCount = 0;

    cards.forEach(card => {
        const title = card.getAttribute('data-title') || '';
        const course = card.getAttribute('data-course') || '';
        const cat = card.getAttribute('data-category') || '';
        const status = card.getAttribute('data-status') || '';

        const matchQuery = !query || title.includes(query) || course.includes(query);
        const matchStatus = (filterStatus === 'ALL') || (status === filterStatus);
        const matchCat = (filterCat === 'ALL') || (cat === filterCat);

        if (matchQuery && matchStatus && matchCat) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    if (badge) {
        badge.textContent = `Menampilkan ${visibleCount} dari ${cards.length} tugas`;
    }

    if (noResultsCard) {
        if (visibleCount === 0 && cards.length > 0) {
            noResultsCard.classList.remove('hidden');
        } else {
            noResultsCard.classList.add('hidden');
        }
    }
}

function clearStudentTaskSearch() {
    const searchInput = document.getElementById('student-task-search');
    if (searchInput) {
        searchInput.value = '';
        filterStudentTasks();
        searchInput.focus();
    }
}

function resetStudentTaskFilters() {
    const searchInput = document.getElementById('student-task-search');
    const filterStatus = document.getElementById('student-task-filter-status');
    const filterCat = document.getElementById('student-task-filter-category');
    if (searchInput) searchInput.value = '';
    if (filterStatus) filterStatus.value = 'ALL';
    if (filterCat) filterCat.value = 'ALL';
    filterStudentTasks();
}

function filterMaterials() {
    const query = (document.getElementById('materials-search')?.value || '').toLowerCase().trim();
    const cards = document.querySelectorAll('.student-material-card');
    const noResults = document.getElementById('material-no-results');

    let visibleCount = 0;
    cards.forEach(card => {
        const title = card.getAttribute('data-title') || '';
        const type = card.getAttribute('data-type') || '';
        if (!query || title.includes(query) || type.includes(query)) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    if (noResults) {
        if (visibleCount === 0 && cards.length > 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
