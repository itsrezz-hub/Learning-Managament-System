<?php
// app/views/student/dashboard.php
if (!defined('APP_INIT')) die('Direct access not permitted');

$className = $studentProfile['class_name'] ?? 'XII TJKT 1';
$studentNisn = $studentProfile['nisn'] ?? '-';
$homeroomName = $studentProfile['homeroom_teacher_name'] ?? 'Drs. Irwan Syahputra, M.T.';
$homeroomPhone = $studentProfile['homeroom_teacher_phone'] ?? '081287125572';
$homeroomNip = $studentProfile['homeroom_teacher_nip'] ?? '-';
$homeroomInitials = strtoupper(substr(preg_replace('/^(Drs\.|Dr\.|Hj\.|H\.|Ir\.)\s*/i', '', $homeroomName), 0, 2));

$defaultWaUrl = formatWhatsAppUrl($homeroomPhone, $homeroomName, $user['name'], $studentNisn, $className);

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
            
            <!-- Student Header Profile Card (Luminous Liquid Glass Hero Banner) -->
            <div class="rounded-3xl p-6 sm:p-8 text-white shadow-2xl border border-white/20 relative overflow-hidden bg-gradient-to-r from-slate-950/90 via-brand-950/85 to-indigo-950/90 backdrop-blur-2xl flex flex-col md:flex-row md:items-center justify-between gap-6">
                <!-- Floating Liquid Glow Sweeps Inside Banner -->
                <div class="absolute -top-32 -left-32 w-64 h-64 bg-cyan-400/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-32 -right-32 w-64 h-64 bg-amber-400/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>

                <div class="flex items-center gap-4 sm:gap-6 relative z-10">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-3xl bg-gradient-to-tr from-brand-800 to-indigo-700 p-1 border-2 border-takalarGold-400/50 shrink-0 flex items-center justify-center text-2xl font-black uppercase text-takalarGold-400 font-mono shadow-[0_0_25px_rgba(251,191,36,0.25)]">
                        <?= strtoupper(substr($user['name'], 0, 2)) ?>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold bg-white/15 text-sky-200 border border-white/20 uppercase tracking-wider backdrop-blur-md">
                                <?= htmlspecialchars($studentProfile['class_name'] ?? 'XII TJKT 1') ?>
                            </span>
                            <span class="text-xs font-mono text-slate-300">NISN: <?= htmlspecialchars($studentProfile['nisn'] ?? '0071234561') ?></span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 backdrop-blur-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Siswa Aktif
                            </span>
                        </div>
                        <h2 class="text-xl sm:text-3xl font-black tracking-tight leading-tight"><?= htmlspecialchars($user['name']) ?></h2>
                        <p class="text-xs text-slate-300 mt-1 flex items-center gap-1.5">
                            <i data-lucide="compass" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                            <span>Kompetensi Keahlian: <?= htmlspecialchars($studentProfile['class_name'] ?? 'TJKT') ?> &bull; SMK Negeri 1 Takalar</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 relative z-10 shrink-0">
                    <a href="index.php?page=print_report&student_id=<?= $studentId ?>" target="_blank" class="btn-press px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-xl border border-white/20 shadow-crisp transition-all flex items-center gap-2">
                        <i data-lucide="printer" class="w-4 h-4 text-takalarGold-400"></i>
                        <span>Cetak Rapor</span>
                    </a>
                    <button onclick="openModal('modal-whatsapp-consultation')" class="btn-press px-4 py-3 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white text-xs font-black shadow-[0_10px_25px_-5px_rgba(16,185,129,0.5),inset_0_1px_1px_rgba(255,255,255,0.4)] transition-all flex items-center gap-2 border border-white/20">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                        <span>Konsultasi WhatsApp</span>
                    </button>
                </div>
            </div>

            <!-- 4 Telemetry Metrics Cards (Frosted Liquid Glass Bento) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1: Attendance Rate -->
                <div class="card-bento rounded-3xl p-6 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest block font-mono">Presensi Hadir</span>
                        <h3 class="text-3xl font-black text-white mt-0.5 font-mono"><?= $stats['attendance_rate'] ?>%</h3>
                        <p class="text-[11px] text-emerald-400 font-bold mt-1 flex items-center gap-1">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Verifikasi Guru Sah
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0 border border-emerald-400/30 shadow-inner">
                        <i data-lucide="user-check" class="w-6 h-6"></i>
                    </div>
                </div>

                <!-- Card 2: Tasks Progress -->
                <div class="card-bento rounded-3xl p-6 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest block font-mono">Penyelesaian Tugas</span>
                        <h3 class="text-3xl font-black text-sky-400 mt-0.5 font-mono"><?= $stats['task_progress'] ?>%</h3>
                        <p class="text-[11px] text-slate-300 font-medium mt-1">7 dari 10 tugas tuntas</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-sky-500/20 text-sky-300 flex items-center justify-center shrink-0 border border-sky-400/30 shadow-inner">
                        <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                    </div>
                </div>

                <!-- Card 3: Grade Average -->
                <div class="card-bento rounded-3xl p-6 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest block font-mono">Indeks Prestasi</span>
                        <h3 class="text-3xl font-black text-takalarGold-400 mt-0.5 font-mono"><?= $stats['average_score'] ?></h3>
                        <p class="text-[11px] text-emerald-400 font-bold mt-1">Predikat A (Sangat Baik)</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-takalarGold-400 flex items-center justify-center shrink-0 border border-amber-400/30 shadow-inner">
                        <i data-lucide="award" class="w-6 h-6"></i>
                    </div>
                </div>

                <!-- Card 4: Circular Gauge / Total Semester Progress -->
                <div class="card-bento rounded-3xl p-6 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest block font-mono">Progres Semester</span>
                        <h3 class="text-3xl font-black text-white mt-0.5 font-mono"><?= $stats['total_progress'] ?>%</h3>
                        <p class="text-[11px] text-slate-300 font-medium mt-1">Menuju Ujian PAS</p>
                    </div>
                    <div class="relative w-14 h-14 flex items-center justify-center shrink-0">
                        <svg class="w-14 h-14 transform -rotate-90">
                            <circle cx="28" cy="28" r="22" stroke="rgba(255,255,255,0.12)" stroke-width="4.5" fill="none" />
                            <circle cx="28" cy="28" r="22" stroke="#38bdf8" stroke-width="4.5" fill="none" stroke-dasharray="138" stroke-dashoffset="<?= 138 - (138 * $stats['total_progress'] / 100) ?>" stroke-linecap="round" />
                        </svg>
                        <span class="absolute text-xs font-mono font-bold text-white"><?= $stats['total_progress'] ?>%</span>
                    </div>
                </div>
            </div>

            <!-- 2-Columns Grid Layout: Main Stream & Sidebar Widgets -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left Stream (8 Cols) -->
                <div class="lg:col-span-8 space-y-8">

                    <!-- Daftar Mata Pelajaran Kelas (Frosted Liquid Glass Container) -->
                    <div class="card-bento rounded-3xl p-6 sm:p-7 space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-white/10">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-mono text-[10px] font-bold bg-brand-500/20 text-sky-300 border border-brand-400/30">
                                        <i data-lucide="book-marked" class="w-3 h-3 text-sky-400"></i>
                                        Kurikulum Merdeka SMK
                                    </span>
                                    <span class="text-xs text-slate-300 font-mono">&bull; Rombel <?= htmlspecialchars($className) ?></span>
                                </div>
                                <h3 class="text-base sm:text-lg font-black text-white tracking-tight mt-1">Mata Pelajaran & 16 Pertemuan Akademik</h3>
                            </div>
                            <a href="index.php?page=student_courses" class="btn-press inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-500 hover:to-indigo-500 text-white rounded-2xl text-xs font-bold transition-all shadow-crisp self-start sm:self-auto border border-white/20">
                                <span>Lihat Semua (<?= count($enrolledCourses) ?> Mapel)</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>

                        <?php if (empty($enrolledCourses)): ?>
                            <div class="text-center py-8 text-slate-400 text-xs">
                                Belum ada mata pelajaran yang dijadwalkan untuk kelas ini. Hubungi Admin Tata Usaha.
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php foreach (array_slice($enrolledCourses, 0, 4) as $c): ?>
                                    <div class="group p-5 rounded-2xl border border-white/10 hover:border-sky-400/40 bg-white/[0.05] hover:bg-white/[0.09] backdrop-blur-md transition-all shadow-xl flex flex-col justify-between text-white">
                                        <div class="space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold bg-white/10 border border-white/15 text-takalarGold-400 shadow-2xs">
                                                    <?= htmlspecialchars($c['course_code']) ?>
                                                </span>
                                                <span class="text-[10px] font-semibold text-slate-300 flex items-center gap-1 font-mono">
                                                    <i data-lucide="calendar" class="w-3 h-3 text-sky-400"></i>
                                                    <?= htmlspecialchars($c['schedule_day'] ?? 'Senin') ?>
                                                </span>
                                            </div>
                                            <h4 class="text-xs sm:text-sm font-bold text-white group-hover:text-sky-300 transition-colors line-clamp-1">
                                                <?= htmlspecialchars($c['course_name']) ?>
                                            </h4>
                                            <p class="text-[11px] text-slate-300 flex items-center gap-1.5 font-mono">
                                                <i data-lucide="user-check" class="w-3.5 h-3.5 text-takalarGold-400"></i>
                                                <span class="truncate"><?= htmlspecialchars($c['teacher_name'] ?? 'Guru Pengampu') ?></span>
                                            </p>
                                        </div>

                                        <div class="pt-3 mt-3 border-t border-white/10 flex items-center justify-between text-[11px]">
                                            <span class="font-mono text-[10px] text-slate-300">
                                                <?= htmlspecialchars($c['start_time'] ? substr($c['start_time'], 0, 5) : '08:00') ?> - <?= htmlspecialchars($c['end_time'] ? substr($c['end_time'], 0, 5) : '10:00') ?> WITA
                                            </span>
                                            <a href="index.php?page=course_detail&id=<?= $c['id'] ?>" class="font-bold text-sky-400 hover:text-sky-300 inline-flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                                <span>Buka 16 Sesi</span>
                                                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Upcoming Tasks & Assignments (Frosted Liquid Glass To-Do List) -->
                    <div id="tasks" class="card-bento rounded-3xl p-6 sm:p-7 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-white/10">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-base font-bold text-white">Daftar Tugas & Praktikum (To-do List)</h3>
                                    <span id="student-task-count-badge" class="text-xs font-semibold bg-white/10 text-sky-300 px-3 py-0.5 rounded-full border border-white/15 shadow-2xs">
                                        Menampilkan <?= count($upcomingTasks) ?> tugas
                                    </span>
                                </div>
                                <p class="text-xs text-slate-300 mt-0.5">Selesaikan penugasan sebelum batas tenggat waktu untuk penilaian maksimal</p>
                            </div>
                        </div>

                        <!-- Search Bar & Multi-Type Filters for Tasks (Dark Liquid Glass) -->
                        <div class="flex flex-wrap items-center gap-2.5 pt-1">
                            <div class="relative flex-1 min-w-[200px]">
                                <i data-lucide="search" class="w-4 h-4 text-sky-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                                <input type="text" id="student-task-search" oninput="filterStudentTasks()" placeholder="Cari judul tugas atau mata pelajaran..." class="w-full pl-9 pr-8 py-2.5 bg-white/[0.06] border border-white/15 rounded-2xl text-xs font-medium text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 transition-all backdrop-blur-md">
                                <button id="student-task-search-clear" onclick="clearStudentTaskSearch()" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10">
                                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>

                            <select id="student-task-filter-status" onchange="filterStudentTasks()" class="px-3.5 py-2.5 bg-slate-900/90 border border-white/15 rounded-2xl text-xs font-semibold text-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 backdrop-blur-md">
                                <option value="ALL">Semua Status</option>
                                <option value="PENDING">Belum Dikumpulkan</option>
                                <option value="SUBMITTED">Menunggu Penilaian</option>
                                <option value="GRADED">Sudah Dinilai</option>
                            </select>

                            <select id="student-task-filter-category" onchange="filterStudentTasks()" class="px-3.5 py-2.5 bg-slate-900/90 border border-white/15 rounded-2xl text-xs font-semibold text-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 backdrop-blur-md">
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
                                <div class="student-task-card p-4 rounded-2xl border border-white/10 hover:border-sky-400/40 bg-white/[0.05] hover:bg-white/[0.08] backdrop-blur-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xl text-white"
                                    data-title="<?= htmlspecialchars(strtolower($task['title'])) ?>"
                                    data-course="<?= htmlspecialchars(strtolower($task['course_name'])) ?>"
                                    data-category="<?= htmlspecialchars($task['category']) ?>"
                                    data-status="<?= htmlspecialchars($statusVal) ?>">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold <?= $task['category'] === 'TASK' ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'bg-purple-500/20 text-purple-300 border border-purple-400/30' ?>">
                                                <?= $task['category'] === 'TASK' ? 'Tugas Praktikum' : 'Kuis Online' ?>
                                            </span>
                                            <span class="text-xs text-slate-300 font-medium"><?= htmlspecialchars($task['course_name']) ?></span>
                                        </div>
                                        <h4 class="text-sm font-bold text-white"><?= htmlspecialchars($task['title']) ?></h4>
                                        <p class="text-xs text-slate-300 flex items-center gap-1.5 font-mono">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-sky-400"></i>
                                            <span>Tenggat: <?= date('d M Y, H:i', strtotime($task['due_date'])) ?> WIB</span>
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <?php if ($task['submission_status'] === 'GRADED'): ?>
                                            <div class="text-right">
                                                <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold border border-emerald-400/30 shadow-2xs font-mono">
                                                    Dinilai: <?= $task['score'] ?> / <?= $task['max_score'] ?>
                                                </span>
                                            </div>
                                        <?php elseif ($task['submission_status'] === 'SUBMITTED'): ?>
                                            <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-takalarGold-300 text-xs font-bold border border-amber-400/30 shadow-2xs">
                                                Menunggu Penilaian
                                            </span>
                                        <?php else: ?>
                                            <button onclick="openSubmitModal(<?= $task['id'] ?>, '<?= htmlspecialchars(addslashes($task['title'])) ?>', <?= $task['requires_file'] ?? 1 ?>)" class="btn-press px-4 py-2 rounded-xl bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white text-xs font-bold shadow-md shadow-sky-600/20 transition-all flex items-center gap-1.5 border border-white/20">
                                                <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                                <span>Kumpulkan Tugas</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <!-- Empty Search Results Card -->
                            <div id="student-task-no-results" class="hidden p-8 rounded-2xl border border-dashed border-white/20 text-center space-y-2 bg-white/[0.04] backdrop-blur-md">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-sky-400 mx-auto">
                                    <i data-lucide="search-x" class="w-5 h-5"></i>
                                </div>
                                <p class="text-xs font-bold text-white">Tidak ada penugasan yang sesuai</p>
                                <p class="text-[11px] text-slate-300">Coba ubah kata kunci pencarian atau ganti filter status & kategori.</p>
                                <button onclick="resetStudentTaskFilters()" class="mt-1 px-3 py-1 bg-sky-500/20 text-sky-300 hover:bg-sky-500/30 rounded-lg text-xs font-bold transition-all border border-sky-400/30">
                                    Reset Filter
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right Sidebar Widgets (4 Cols) -->
                <div class="lg:col-span-4 space-y-6">
                    
                    <!-- Teacher Contact & Consultation Card (Frosted Liquid Glass) -->
                    <div class="card-bento rounded-3xl p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-white">Wali Kelas & Konsultasi</h3>
                            <span class="inline-flex items-center gap-1.5 text-[10px] bg-emerald-500/20 text-emerald-300 font-bold px-2.5 py-0.5 rounded-full border border-emerald-400/30 backdrop-blur-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> WhatsApp Aktif
                            </span>
                        </div>
                        <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.05] backdrop-blur-md border border-white/10 text-white">
                            <div class="w-11 h-11 rounded-2xl bg-emerald-500/20 text-emerald-300 font-bold flex items-center justify-center shrink-0 border border-emerald-400/30 shadow-inner">
                                <?= $homeroomInitials ?: 'IS' ?>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-xs font-bold text-white leading-tight truncate"><?= htmlspecialchars($homeroomName) ?></h4>
                                <p class="text-[11px] text-slate-300">Wali Kelas <?= htmlspecialchars($className) ?></p>
                                <p class="text-[11px] font-mono text-emerald-400 font-semibold mt-0.5 flex items-center gap-1">
                                    <i data-lucide="phone" class="w-3 h-3 text-emerald-400"></i>
                                    <span><?= htmlspecialchars($homeroomPhone ?: 'Nomor belum diatur') ?></span>
                                </p>
                            </div>
                        </div>
                        <button onclick="openModal('modal-whatsapp-consultation')" class="btn-press w-full py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-bold shadow-[0_10px_25px_-5px_rgba(16,185,129,0.4),inset_0_1px_1px_rgba(255,255,255,0.3)] transition-all flex items-center justify-center gap-2 border border-white/20">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Hubungi via WhatsApp</span>
                        </button>
                    </div>

                    <!-- Official School Report Download Quick Card (Luminous Emerald Liquid Glass) -->
                    <div class="rounded-3xl p-6 border border-emerald-500/30 shadow-2xl space-y-3 bg-gradient-to-br from-emerald-950/40 via-slate-900/60 to-emerald-900/20 backdrop-blur-2xl text-emerald-200">
                        <div class="flex items-center gap-2 text-emerald-300 font-bold text-xs">
                            <i data-lucide="printer" class="w-4 h-4 text-emerald-400"></i>
                            <span>Dokumen Resmi Akademik</span>
                        </div>
                        <p class="text-xs text-emerald-200/80 leading-relaxed">
                            Cetak lembar rapor resmi semester ganjil lengkap dengan kop surat sekolah, rekap nilai mata pelajaran, catatan karakter, dan stempel kepala sekolah.
                        </p>
                        <a href="index.php?page=print_report&student_id=<?= $studentId ?>" target="_blank" class="btn-press w-full py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white rounded-2xl text-xs font-bold shadow-[0_10px_25px_-5px_rgba(16,185,129,0.4),inset_0_1px_1px_rgba(255,255,255,0.3)] transition-all flex items-center justify-center gap-2 border border-white/20">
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
<div id="modal-submit-task" class="fixed inset-0 bg-slate-950/85 backdrop-blur-2xl z-50 hidden items-center justify-center p-4">
    <div class="liquid-glass-dark rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4 border border-white/20 text-white backdrop-blur-3xl animate-spring-pop">
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div>
                <h3 class="text-base font-bold text-white">Pengumpulan Tugas Siswa</h3>
                <p id="modal-task-title" class="text-xs text-sky-400 font-semibold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-submit-task')" class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Banner Dinamis Wajib File vs Opsional -->
        <div id="modal-submit-alert-required" class="p-3.5 rounded-2xl bg-amber-950/40 border border-amber-500/40 text-xs text-amber-200 flex items-start gap-2.5 backdrop-blur-md">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-takalarGold-400 shrink-0 mt-0.5"></i>
            <div>
                <span class="font-bold block text-takalarGold-300">Tugas Ini Mewajibkan Lampiran Berkas!</span>
                <span class="text-[11px] text-amber-200/90 leading-tight block mt-0.5">Guru mewajibkan berkas dokumen tugas (PDF / ZIP / DOCX). Anda tidak dapat mengirimkan tugas tanpa memilih file.</span>
            </div>
        </div>
        <div id="modal-submit-alert-optional" class="hidden p-3.5 rounded-2xl bg-sky-950/40 border border-sky-500/40 text-xs text-sky-200 flex items-start gap-2.5 backdrop-blur-md">
            <i data-lucide="info" class="w-4 h-4 text-sky-400 shrink-0 mt-0.5"></i>
            <div>
                <span class="font-bold block text-sky-300">Lampiran Berkas Bersifat Opsional</span>
                <span class="text-[11px] text-sky-200/90 leading-tight block mt-0.5">Tugas ini tidak mewajibkan file. Anda dapat mengisi catatan atau tautan link pengerjaan proyek.</span>
            </div>
        </div>

        <form action="index.php?action=submit_task" method="POST" enctype="multipart/form-data" class="space-y-4" onsubmit="return validateStudentTaskSubmit()">
            <input type="hidden" name="assignment_id" id="modal-assignment-id" value="">
            <input type="hidden" name="redirect_url" value="index.php?page=student_dashboard">
            <input type="hidden" id="modal-requires-file-flag" value="1">

            <div>
                <label id="modal-task-file-label" class="block text-xs font-bold text-slate-200 mb-1.5 flex items-center justify-between">
                    <span>Unggah Berkas Tugas (PDF / ZIP / DOCX / Foto)</span>
                    <span id="modal-file-badge" class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-400/30">Wajib Diunggah</span>
                </label>
                <input type="file" name="task_file" id="modal-task-file-input" required class="w-full text-xs text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-500/20 file:text-sky-300 hover:file:bg-sky-500/30 border border-white/15 bg-white/[0.04] rounded-xl cursor-pointer">
                <div class="mt-1 flex items-center justify-between text-[10px] text-slate-400 font-mono">
                    <span>Maksimal 15 MB &bull; Foto HP otomatis dikompres ke WebP</span>
                    <span class="text-emerald-400 font-bold flex items-center gap-1"><i data-lucide="cloud" class="w-3 h-3"></i> Cloud Ready</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-200 mb-1.5 flex items-center justify-between">
                    <span>Atau Tautan Repositori GitHub / Cloud Drive</span>
                    <span class="text-[10px] font-normal text-slate-400 bg-white/10 px-2 py-0.5 rounded-md">Opsional</span>
                </label>
                <input type="text" name="file_url" id="modal-task-url-input" placeholder="https://drive.google.com/... atau https://github.com/..." class="w-full px-3.5 py-2.5 bg-white/[0.06] border border-white/15 rounded-xl text-xs text-white placeholder-slate-400 focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 focus:outline-none">
                <p class="text-[10px] text-slate-400 mt-1">Disarankan untuk rekaman video praktikum berdurasi panjang agar menghemat kuota internet.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-200 mb-1.5 flex items-center justify-between">
                    <span>Catatan Siswa / Kendala Pengerjaan</span>
                    <span class="text-[10px] font-normal text-slate-400 bg-white/10 px-2 py-0.5 rounded-md">Opsional</span>
                </label>
                <textarea name="notes" id="modal-task-notes-input" rows="3" placeholder="Tuliskan catatan teknis atau cara menjalankan kode..." class="w-full px-3.5 py-2.5 bg-white/[0.06] border border-white/15 rounded-xl text-xs text-white placeholder-slate-400 focus:ring-2 focus:ring-sky-500/30 focus:border-sky-400 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-white/10">
                <button type="button" onclick="closeModal('modal-submit-task')" class="px-4 py-2.5 rounded-xl border border-white/15 text-xs font-semibold text-slate-300 hover:bg-white/10 transition-all">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white text-xs font-bold shadow-md shadow-sky-600/30 border border-white/20 transition-all">Kirim Tugas Sekarang</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Modal: WhatsApp Konsultasi Guru / Wali Kelas -->
<div id="modal-whatsapp-consultation" class="fixed inset-0 bg-slate-950/85 backdrop-blur-2xl z-50 hidden items-center justify-center p-4">
    <div class="liquid-glass-dark rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4 border border-white/20 text-white backdrop-blur-3xl animate-spring-pop">
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 text-emerald-300 font-bold flex items-center justify-center border border-emerald-400/30 shadow-inner">
                    <?= $homeroomInitials ?: 'IS' ?>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white"><?= htmlspecialchars($homeroomName) ?></h3>
                    <p class="text-[11px] text-emerald-400 font-medium flex items-center gap-1 font-mono">
                        <i data-lucide="message-square" class="w-3 h-3"></i>
                        <span>Wali Kelas &bull; <?= htmlspecialchars($homeroomPhone ?: 'Nomor HP Sinkron Database') ?></span>
                    </p>
                </div>
            </div>
            <button onclick="closeModal('modal-whatsapp-consultation')" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition-all">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="p-3.5 bg-emerald-950/40 border border-emerald-500/30 rounded-2xl text-xs text-emerald-200 flex items-start gap-2.5 backdrop-blur-md">
            <i data-lucide="info" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
            <div>
                <span class="font-bold block text-emerald-300">Pengalihan Langsung ke WhatsApp Resmi Guru</span>
                <span class="text-[11px] text-emerald-200/90 leading-relaxed block mt-0.5">
                    Sistem secara otomatis menyusun identitas lengkap (Nama, NISN, Kelas) dan perihal konsultasi sehingga dewan guru dapat langsung mengenali dan merespons pertanyaan Anda.
                </span>
            </div>
        </div>

        <div class="space-y-3.5 text-xs">
            <div>
                <label class="block font-bold text-slate-200 mb-1.5">Pilih Perihal / Topik Konsultasi</label>
                <select id="wa-topic-select" onchange="updateWhatsAppMessage()" class="w-full px-3.5 py-2.5 bg-slate-900/90 border border-white/15 rounded-xl text-xs font-medium text-white focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 focus:outline-none">
                    <option value="Konsultasi Nilai & Tugas Pembelajaran">Konsultasi Nilai & Tugas Pembelajaran</option>
                    <option value="Pemberitahuan Izin / Sakit / Kendala Presensi">Pemberitahuan Izin / Sakit / Kendala Presensi</option>
                    <option value="Bimbingan Wali Kelas & Catatan Karakter">Bimbingan Wali Kelas & Catatan Karakter</option>
                    <option value="Kendala Teknis Materi & Praktikum">Kendala Teknis Materi & Praktikum</option>
                    <option value="Pertanyaan / Konsultasi Lainnya">Pertanyaan / Konsultasi Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-200 mb-1.5 flex items-center justify-between">
                    <span>Rincian Pertanyaan / Catatan Tambahan</span>
                    <span class="text-[10px] text-slate-400 font-normal">Opsional</span>
                </label>
                <textarea id="wa-topic-notes" oninput="updateWhatsAppMessage()" rows="2" placeholder="Contoh: Saya ingin menanyakan materi modul pertemuan 5 mengenai routing..." class="w-full px-3.5 py-2 bg-white/[0.06] border border-white/15 rounded-xl text-xs text-white placeholder-slate-400 focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 focus:outline-none"></textarea>
            </div>

            <div>
                <label class="block font-bold text-slate-200 mb-1">Pratinjau Pesan yang Akan Terkirim</label>
                <div id="wa-preview-box" class="p-3 bg-black/40 text-emerald-300 rounded-xl text-[11px] font-mono leading-relaxed max-h-36 overflow-y-auto whitespace-pre-line border border-white/10 custom-scrollbar select-all">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-white/10">
            <button type="button" onclick="closeModal('modal-whatsapp-consultation')" class="px-4 py-2.5 rounded-xl border border-white/15 text-xs font-semibold text-slate-300 hover:bg-white/10 transition-all">
                Tutup
            </button>
            <a id="wa-direct-btn" href="<?= htmlspecialchars($defaultWaUrl) ?>" target="_blank" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white text-xs font-black shadow-[0_10px_25px_-5px_rgba(16,185,129,0.5),inset_0_1px_1px_rgba(255,255,255,0.4)] transition-all flex items-center gap-2 border border-white/20">
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                <span>Buka WhatsApp Sekarang</span>
            </a>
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
            fileBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-400/30';
        }
        if (fileInput) fileInput.required = true;
    } else {
        alertReq?.classList.add('hidden');
        alertOpt?.classList.remove('hidden');
        if (fileBadge) {
            fileBadge.textContent = 'Opsional';
            fileBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold bg-white/10 text-slate-300 border border-white/15';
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

// WhatsApp Real-Time Consultation Logic
const WA_TEACHER_PHONE = '<?= preg_replace('/[^0-9]/', '', $homeroomPhone ?: '') ?>';
const WA_TEACHER_NAME = <?= json_encode($homeroomName) ?>;
const WA_STUDENT_NAME = <?= json_encode($user['name']) ?>;
const WA_STUDENT_NISN = <?= json_encode($studentNisn) ?>;
const WA_CLASS_NAME = <?= json_encode($className) ?>;

function updateWhatsAppMessage() {
    const topicSelect = document.getElementById('wa-topic-select');
    const notesInput = document.getElementById('wa-topic-notes');
    const previewBox = document.getElementById('wa-preview-box');
    const directBtn = document.getElementById('wa-direct-btn');

    const topic = topicSelect ? topicSelect.value : 'Konsultasi Siswa';
    const notes = notesInput ? notesInput.value.trim() : '';

    let cleanPhone = WA_TEACHER_PHONE;
    if (cleanPhone.startsWith('0')) {
        cleanPhone = '62' + cleanPhone.substring(1);
    }

    let text = `Assalamu'alaikum Wr. Wb. / Selamat Pagi/Siang Bapak/Ibu ${WA_TEACHER_NAME},\n\n` +
               `Perkenalkan saya:\n` +
               `• Nama: ${WA_STUDENT_NAME}\n` +
               `• NISN: ${WA_STUDENT_NISN}\n` +
               `• Kelas: ${WA_CLASS_NAME}\n\n` +
               `Izin berkonsultasi mengenai:\n` +
               `*${topic}*\n`;

    if (notes) {
        text += `\nRincian / Catatan Tambahan:\n"${notes}"\n`;
    }

    text += `\nMohon arahan dan petunjuk dari Bapak/Ibu guru. Terima kasih banyak.`;

    if (previewBox) {
        previewBox.textContent = text;
    }

    if (directBtn) {
        if (!cleanPhone) {
            directBtn.removeAttribute('href');
            directBtn.classList.add('opacity-50', 'pointer-events-none');
            directBtn.innerHTML = '<i data-lucide="alert-circle" class="w-4 h-4"></i><span>Nomor HP Belum Terdaftar</span>';
        } else {
            directBtn.classList.remove('opacity-50', 'pointer-events-none');
            directBtn.href = `https://api.whatsapp.com/send?phone=${cleanPhone}&text=${encodeURIComponent(text)}`;
            directBtn.innerHTML = '<i data-lucide="message-circle" class="w-4 h-4"></i><span>Buka WhatsApp Sekarang</span>';
        }
        if (window.lucide) lucide.createIcons();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateWhatsAppMessage();
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
