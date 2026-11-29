<?php
// app/views/student/course_detail.php
if (!defined('APP_INIT')) die('Direct access not permitted');

$teacherName = $course['teacher_name'] ?? 'Guru Pengampu';
$teacherPhone = $course['teacher_phone'] ?? '';
$teacherInitials = strtoupper(substr(preg_replace('/^(Drs\.|Dr\.|Hj\.|H\.|Ir\.)\s*/i', '', $teacherName), 0, 2));
$studentNisn = $studentProfile['nisn'] ?? '-';
$studentClass = $course['class_name'] ?? ($studentProfile['class_name'] ?? 'Kelas');
$courseWaUrl = formatWhatsAppUrl($teacherPhone, $teacherName, $user['name'], $studentNisn, $studentClass, 'Konsultasi Materi & Tugas', $course['course_name']);

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <!-- Sidebar -->
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Breadcrumbs & Back Navigation -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <nav class="flex items-center gap-2 text-xs text-slate-400">
                    <a href="index.php?page=student_dashboard" class="hover:text-sky-300 transition-colors">Dashboard</a>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500"></i>
                    <a href="index.php?page=student_courses" class="hover:text-sky-300 font-semibold text-slate-300 transition-colors">Mata Pelajaran</a>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span class="text-sky-400 font-bold truncate max-w-[200px] sm:max-w-xs"><?= htmlspecialchars($course['course_name']) ?></span>
                </nav>
                <a href="index.php?page=student_courses" class="btn-press inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl border border-white/15 bg-white/5 hover:bg-white/10 text-xs font-bold text-slate-200 hover:text-white shadow-crisp transition-all self-start sm:self-auto backdrop-blur-md">
                    <i data-lucide="arrow-left" class="w-4 h-4 text-sky-400"></i>
                    <span>Kembali ke Daftar Mata Pelajaran</span>
                </a>
            </div>

            <!-- Course Header Banner (Luminous Liquid Glass Hero Banner) -->
            <div class="rounded-3xl p-6 sm:p-8 text-white shadow-2xl border border-white/20 relative overflow-hidden bg-gradient-to-r from-slate-950/90 via-brand-950/85 to-indigo-950/90 backdrop-blur-2xl flex flex-col md:flex-row md:items-center justify-between gap-6">
                <!-- Floating Liquid Glow Sweeps Inside Banner -->
                <div class="absolute -top-32 -left-32 w-64 h-64 bg-cyan-400/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-32 -right-32 w-64 h-64 bg-amber-400/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>

                <div class="space-y-2 relative z-10">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full font-mono text-[10px] font-bold bg-takalarGold-500/20 text-takalarGold-400 border border-takalarGold-400/30 uppercase tracking-wider backdrop-blur-md">
                            <?= htmlspecialchars($course['course_code']) ?>
                        </span>
                        <span class="text-xs font-mono text-slate-300">&bull; Rombel <?= htmlspecialchars($course['class_name']) ?></span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 backdrop-blur-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Kurikulum Merdeka SMK
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                        <?= htmlspecialchars($course['course_name']) ?>
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                        Silabus terstruktur 16 pertemuan akademik &bull; Ruang <?= htmlspecialchars($course['room_name'] ?? 'Ruang Teori') ?> &bull; <?= htmlspecialchars($course['schedule_day'] ?? 'Senin') ?>, <?= htmlspecialchars($course['start_time'] ? substr($course['start_time'], 0, 5) : '08:00') ?> - <?= htmlspecialchars($course['end_time'] ? substr($course['end_time'], 0, 5) : '10:00') ?>
                    </p>
                </div>

                <div class="flex items-center gap-3 relative z-10 shrink-0">
                    <div class="px-5 py-3 rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 text-center shadow-crisp">
                        <span class="block text-[10px] font-mono uppercase tracking-wider text-slate-300">Total Sesi</span>
                        <span class="text-xl font-mono font-bold text-takalarGold-400">16 Pertemuan</span>
                    </div>
                </div>
            </div>

            <!-- Course Overview & Grading Contract Card (Frosted Liquid Glass) -->
            <div class="card-bento rounded-3xl p-6 sm:p-7 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                    
                    <!-- Left: Description & Teacher (7 Cols) -->
                    <div class="md:col-span-7 space-y-3">
                        <p class="text-xs text-slate-600 leading-relaxed">
                            <?= htmlspecialchars($course['description']) ?>
                        </p>
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center shrink-0 border border-emerald-200">
                                    <?= $teacherInitials ?: 'GP' ?>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900"><?= htmlspecialchars($teacherName) ?></h4>
                                    <p class="text-[11px] text-slate-500">NIP: <?= htmlspecialchars($course['teacher_nip'] ?? '-') ?> &bull; <?= htmlspecialchars($course['teacher_specialty'] ?? 'Guru Pengampu') ?></p>
                                    <?php if ($teacherPhone): ?>
                                        <p class="text-[10px] font-mono text-emerald-600 font-semibold mt-0.5"><?= htmlspecialchars($teacherPhone) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if ($teacherPhone): ?>
                                <a href="<?= htmlspecialchars($courseWaUrl) ?>" target="_blank" class="btn-press px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-crisp transition-all inline-flex items-center gap-2">
                                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                                    <span>Chat Guru Mapel (WA)</span>
                                </a>
                            <?php else: ?>
                                <span class="text-[11px] text-slate-400 italic">Nomor WA guru belum disinkronkan</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Right: Flexible Course Contract (Bobot Penilaian Guru) (5 Cols) -->
                    <div class="md:col-span-5 bg-white/[0.04] rounded-2xl p-5 border border-white/10 space-y-3 backdrop-blur-md">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-white flex items-center gap-1.5">
                                <i data-lucide="scale" class="w-4 h-4 text-sky-400"></i> Kontrak Belajar Bobot Nilai
                            </span>
                            <span class="text-[10px] bg-sky-500/20 text-sky-300 font-bold px-2.5 py-0.5 rounded-full border border-sky-400/30">Total: 100%</span>
                        </div>
                        <p class="text-[11px] text-slate-300 leading-normal">
                            Dikonfigurasi mandiri oleh dewan guru pengampu sesuai silabus akademik:
                        </p>
                        <div class="grid grid-cols-4 gap-2 text-center pt-1">
                            <div class="bg-white/[0.06] p-2.5 rounded-xl border border-white/10 shadow-2xs">
                                <span class="text-[10px] text-slate-300 block font-semibold">Tugas</span>
                                <span class="text-sm font-black text-sky-400"><?= $course['weight_tasks'] ?>%</span>
                            </div>
                            <div class="bg-white/[0.06] p-2.5 rounded-xl border border-white/10 shadow-2xs">
                                <span class="text-[10px] text-slate-300 block font-semibold">Kuis</span>
                                <span class="text-sm font-black text-indigo-400"><?= $course['weight_quiz'] ?>%</span>
                            </div>
                            <div class="bg-white/[0.06] p-2.5 rounded-xl border border-white/10 shadow-2xs">
                                <span class="text-[10px] text-slate-300 block font-semibold">UTS</span>
                                <span class="text-sm font-black text-takalarGold-400"><?= $course['weight_mid_exam'] ?>%</span>
                            </div>
                            <div class="bg-white/[0.06] p-2.5 rounded-xl border border-white/10 shadow-2xs">
                                <span class="text-[10px] text-slate-300 block font-semibold">UAS</span>
                                <span class="text-sm font-black text-emerald-400"><?= $course['weight_final_exam'] ?>%</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Rekapitulasi Presensi 16 Pertemuan Siswa (Frosted Liquid Glass Card) -->
            <div class="card-bento rounded-3xl p-6 sm:p-7 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-white/10">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-2xl bg-sky-500/20 text-sky-300 flex items-center justify-center shrink-0 border border-sky-400/30">
                            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-white flex items-center gap-2">
                                <span>Rekapitulasi Presensi 16 Pertemuan</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-slate-300 text-[10px] font-bold flex items-center gap-1 border border-white/15" title="Data presensi dicatat resmi oleh dewan guru dan terkunci (Read-Only) bagi siswa">
                                    <i data-lucide="lock" class="w-3 h-3 text-sky-400"></i> Mode Pantau (Read-Only)
                                </span>
                            </h3>
                            <p class="text-[11px] text-slate-300 mt-0.5">Status kehadiran Anda pada setiap pertemuan yang diverifikasi langsung oleh guru pengampu saat jam pelajaran.</p>
                        </div>
                    </div>
                    
                    <!-- Rate Gauge -->
                    <div class="flex items-center gap-2 self-start sm:self-auto bg-white/[0.05] px-3.5 py-2 rounded-2xl border border-white/10 backdrop-blur-md">
                        <span class="text-xs text-slate-300 font-medium">Tingkat Kehadiran:</span>
                        <span class="text-xs font-black <?= ($attSummary['rate'] ?? 100) >= 75 ? 'text-emerald-400' : 'text-takalarGold-400' ?>">
                            <?= $attSummary['rate'] ?? 100 ?>%
                        </span>
                    </div>
                </div>

                <!-- Metrics Summary Pills -->
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 text-center text-xs">
                    <div class="p-2.5 rounded-2xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-300">
                        <span class="text-[10px] font-bold text-emerald-400 block uppercase">Hadir</span>
                        <span class="text-base font-black text-white"><?= $attSummary['present'] ?? 0 ?> <span class="text-[10px] font-normal text-emerald-300">Sesi</span></span>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-sky-500/20 border border-sky-400/30 text-sky-300">
                        <span class="text-[10px] font-bold text-sky-400 block uppercase">Izin</span>
                        <span class="text-base font-black text-white"><?= $attSummary['permission'] ?? 0 ?> <span class="text-[10px] font-normal text-sky-300">Sesi</span></span>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-amber-500/20 border border-amber-400/30 text-takalarGold-300">
                        <span class="text-[10px] font-bold text-takalarGold-400 block uppercase">Sakit</span>
                        <span class="text-base font-black text-white"><?= $attSummary['sick'] ?? 0 ?> <span class="text-[10px] font-normal text-takalarGold-300">Sesi</span></span>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-rose-500/20 border border-rose-400/30 text-rose-300">
                        <span class="text-[10px] font-bold text-rose-400 block uppercase">Alpha</span>
                        <span class="text-base font-black text-white"><?= $attSummary['absent'] ?? 0 ?> <span class="text-[10px] font-normal text-rose-300">Sesi</span></span>
                    </div>
                    <div class="col-span-2 sm:col-span-1 p-2.5 rounded-2xl bg-white/[0.05] border border-white/10 text-slate-300">
                        <span class="text-[10px] font-bold text-slate-400 block uppercase">Belum Diabsen</span>
                        <span class="text-base font-black text-white"><?= $attSummary['unrecorded'] ?? 0 ?> <span class="text-[10px] font-normal text-slate-400">Sesi</span></span>
                    </div>
                </div>

                <!-- 16-Meeting Visual Attendance Matrix (Read-Only) -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">Matriks Kehadiran Pertemuan 1 s.d. 16:</span>
                        <span class="text-[10px] text-slate-400 italic flex items-center gap-1">
                            <i data-lucide="shield" class="w-3.5 h-3.5 text-sky-400"></i> Terverifikasi Sistem Presensi Guru
                        </span>
                    </div>
                    <div class="grid grid-cols-4 sm:grid-cols-8 md:grid-cols-16 gap-1.5 text-center">
                        <?php foreach ($sessions as $s): 
                            $st = $s['attendance_status'] ?? null;
                            $pNum = $s['session_number'];
                            if ($st === 'PRESENT') {
                                $boxClass = 'bg-emerald-500 text-white border-emerald-600 shadow-2xs';
                                $badgeText = 'Hadir';
                            } elseif ($st === 'PERMISSION') {
                                $boxClass = 'bg-sky-500 text-white border-sky-600 shadow-2xs';
                                $badgeText = 'Izin';
                            } elseif ($st === 'SICK') {
                                $boxClass = 'bg-amber-500 text-white border-amber-600 shadow-2xs';
                                $badgeText = 'Sakit';
                            } elseif ($st === 'ABSENT') {
                                $boxClass = 'bg-rose-500 text-white border-rose-600 shadow-2xs';
                                $badgeText = 'Alpha';
                            } else {
                                $boxClass = 'bg-slate-100 text-slate-400 border-slate-200';
                                $badgeText = 'Belum';
                            }
                        ?>
                            <div class="p-1.5 rounded-xl border flex flex-col items-center justify-center transition hover:scale-105 <?= $boxClass ?>"
                                 title="Pertemuan <?= $pNum ?>: <?= $badgeText ?> (<?= !empty($s['date']) ? date('d/m/Y', strtotime($s['date'])) : '-' ?>)">
                                <span class="text-[9px] font-bold opacity-80">P<?= $pNum ?></span>
                                <span class="text-[11px] font-black leading-tight"><?= substr($badgeText, 0, 1) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 pt-2 text-[10px] text-slate-500">
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> H: Hadir</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span> I: Izin</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> S: Sakit</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> A: Alpha</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span> B: Belum Diabsen</span>
                    </div>
                </div>
            </div>

            <!-- 16 Sessions Timeline Section -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Linimasa 16 Pertemuan Semester Ganjil</h3>
                        <p class="text-xs text-slate-500">Struktur kurikulum sesi perkuliahan, jurnal mengajar, materi, dan penugasan</p>
                    </div>
                    <span id="student-sessions-count-badge" class="text-xs font-bold text-slate-500 bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-sm self-start sm:self-auto">
                        Menampilkan 16 Sesi Terjadwal
                    </span>
                </div>

                <!-- Search & Multi-Type Filter Toolbar -->
                <div class="card-bento rounded-3xl p-4 border border-white/10 shadow-md flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="st-session-search-input" oninput="filterStudentSessions()" placeholder="Cari materi kuliah, topik pertemuan, atau penugasan praktikum..." class="w-full pl-10 pr-9 py-2.5 bg-white/[0.06] border border-white/15 rounded-2xl text-xs font-medium text-white placeholder-slate-400 focus:ring-2 focus:ring-sky-500 focus:bg-white/10 focus:outline-none transition-all">
                        <button type="button" id="st-session-search-clear" onclick="clearStudentSessionSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-white">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <select id="filter-st-session-completed" onchange="filterStudentSessions()" class="px-3 py-2.5 bg-slate-900 border border-white/15 rounded-2xl text-xs font-bold text-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <option value="ALL">Semua Sesi</option>
                            <option value="YES">✓ Selesai</option>
                            <option value="NO">⏳ Terjadwal</option>
                        </select>

                        <select id="filter-st-session-content" onchange="filterStudentSessions()" class="px-3 py-2.5 bg-slate-900 border border-white/15 rounded-2xl text-xs font-bold text-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <option value="ALL">Semua Jenis Konten</option>
                            <option value="MATERIAL">Ada Modul Materi PDF</option>
                            <option value="ASSIGNMENT">Ada Tugas / Kuis</option>
                        </select>

                        <button type="button" onclick="resetStudentSessionFilters()" title="Reset Filter" class="p-2.5 bg-white/10 hover:bg-white/15 text-slate-300 border border-white/10 rounded-2xl transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Empty State jika pencarian sesi nihil -->
                <div id="st-session-no-results" class="hidden card-bento rounded-3xl p-12 text-center border border-white/10 shadow-md max-w-md mx-auto space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                        <i data-lucide="search-x" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Tidak Ada Sesi yang Cocok</h4>
                        <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian materi atau topik.</p>
                    </div>
                    <button type="button" onclick="resetStudentSessionFilters()" class="px-4 py-2 bg-sky-50 hover:bg-sky-100 text-sky-700 font-bold text-xs rounded-xl border border-sky-200 transition-colors">
                        Reset Filter Pencarian
                    </button>
                </div>

                <!-- Sessions List Accordion / Timeline -->
                <div id="student-sessions-list" class="space-y-4">
                    <?php foreach ($sessions as $ses): 
                        $isCompleted = !empty($ses['is_completed']);
                        $sesMats = $materialsBySession[$ses['id']] ?? [];
                        $sesAsg = $assignmentsBySession[$ses['id']] ?? [];
                        $hasMat = !empty($sesMats) ? 'YES' : 'NO';
                        $hasAsg = !empty($sesAsg) ? 'YES' : 'NO';
                        $matTitles = implode(' ', array_column($sesMats, 'title'));
                        $asgTitles = implode(' ', array_column($sesAsg, 'title'));
                    ?>
                        <div class="st-session-card card-bento rounded-3xl p-6 border <?= $isCompleted ? 'border-emerald-500/40 bg-emerald-950/20' : 'border-white/10' ?> shadow-md space-y-4"
                             data-number="<?= $ses['session_number'] ?>"
                             data-title="<?= htmlspecialchars(strtolower($ses['title'])) ?>"
                             data-topic="<?= htmlspecialchars(strtolower($ses['topic_description'] ?? '')) ?>"
                             data-completed="<?= $isCompleted ? 'YES' : 'NO' ?>"
                             data-has-material="<?= $hasMat ?>"
                             data-has-assignment="<?= $hasAsg ?>"
                             data-materials="<?= htmlspecialchars(strtolower($matTitles)) ?>"
                             data-assignments="<?= htmlspecialchars(strtolower($asgTitles)) ?>">
                            
                            <!-- Session Header -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-white/10">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl <?= $isCompleted ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'bg-white/10 text-slate-300 border border-white/15' ?> font-black text-sm flex items-center justify-center shrink-0">
                                        <?= $ses['session_number'] ?>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-white"><?= htmlspecialchars($ses['title']) ?></span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $isCompleted ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-white/10 text-slate-300 border border-white/10' ?>">
                                                <?= $isCompleted ? 'Selesai' : 'Terjadwal' ?>
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-2">
                                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>Tanggal: <?= date('d F Y', strtotime($ses['date'])) ?></span>
                                            <?php if (!empty($ses['zoom_link'])): ?>
                                                <a href="<?= htmlspecialchars($ses['zoom_link']) ?>" target="_blank" class="text-sky-400 hover:text-sky-300 font-semibold flex items-center gap-1 hover:underline">
                                                    &bull; <i data-lucide="video" class="w-3.5 h-3.5"></i> Link Tatap Muka
                                                </a>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>

                                <!-- Attendance Status Badge for this session (Read-Only) -->
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <?php if ($ses['attendance_status'] === 'PRESENT'): ?>
                                        <span class="px-3 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold flex items-center gap-1.5 shadow-sm" title="Terverifikasi hadir oleh guru (Read-Only)">
                                            <i data-lucide="check-circle" class="w-3.5 h-3.5 text-emerald-400"></i>
                                            <span>Kehadiran: <strong>HADIR</strong></span>
                                            <i data-lucide="lock" class="w-2.5 h-2.5 text-emerald-400/70 ml-0.5" title="Terkunci (Hanya Guru Pengampu yang dapat mengubah)"></i>
                                        </span>
                                    <?php elseif ($ses['attendance_status'] === 'PERMISSION'): ?>
                                        <span class="px-3 py-1.5 rounded-full bg-sky-500/20 border border-sky-400/30 text-sky-300 text-xs font-bold flex items-center gap-1.5 shadow-sm" title="Tercatat izin oleh guru (Read-Only)">
                                            <i data-lucide="info" class="w-3.5 h-3.5 text-sky-400"></i>
                                            <span>Kehadiran: <strong>IZIN</strong></span>
                                            <i data-lucide="lock" class="w-2.5 h-2.5 text-sky-400/70 ml-0.5" title="Terkunci (Hanya Guru Pengampu yang dapat mengubah)"></i>
                                        </span>
                                    <?php elseif ($ses['attendance_status'] === 'SICK'): ?>
                                        <span class="px-3 py-1.5 rounded-full bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold flex items-center gap-1.5 shadow-sm" title="Tercatat sakit oleh guru (Read-Only)">
                                            <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-amber-400"></i>
                                            <span>Kehadiran: <strong>SAKIT</strong></span>
                                            <i data-lucide="lock" class="w-2.5 h-2.5 text-amber-400/70 ml-0.5" title="Terkunci (Hanya Guru Pengampu yang dapat mengubah)"></i>
                                        </span>
                                    <?php elseif ($ses['attendance_status'] === 'ABSENT'): ?>
                                        <span class="px-3 py-1.5 rounded-full bg-rose-500/20 border border-rose-400/30 text-rose-300 text-xs font-bold flex items-center gap-1.5 shadow-sm" title="Tercatat alpha oleh guru (Read-Only)">
                                            <i data-lucide="x-circle" class="w-3.5 h-3.5 text-rose-400"></i>
                                            <span>Kehadiran: <strong>ALPHA</strong></span>
                                            <i data-lucide="lock" class="w-2.5 h-2.5 text-rose-400/70 ml-0.5" title="Terkunci (Hanya Guru Pengampu yang dapat mengubah)"></i>
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-slate-400 text-xs font-medium flex items-center gap-1.5 shadow-sm" title="Belum diabsen oleh guru untuk pertemuan ini">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>Presensi: <strong>Belum Diabsen</strong></span>
                                            <i data-lucide="lock" class="w-2.5 h-2.5 text-slate-400 ml-0.5"></i>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Topic Description & Teaching Journal (Jurnal Mengajar Guru) -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                <div class="bg-white/[0.04] p-3.5 rounded-2xl border border-white/10">
                                    <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Capaian & Topik Materi:</span>
                                    <p class="text-slate-200 leading-relaxed"><?= htmlspecialchars($ses['topic_description']) ?></p>
                                </div>
                                <div class="bg-white/[0.04] p-3.5 rounded-2xl border border-white/10">
                                    <span class="text-[10px] uppercase font-bold text-sky-400 block mb-1">Jurnal Mengajar Guru:</span>
                                    <p class="text-slate-200 leading-relaxed"><?= htmlspecialchars($ses['teaching_journal'] ?? 'Belum ada catatan jurnal mengajar.') ?></p>
                                </div>
                            </div>

                            <!-- Bukti Dokumentasi Pembelajaran Sesi (Jika Ada) -->
                            <?php if (!empty($ses['documentation_display_url'])): ?>
                                <div class="bg-white/[0.03] rounded-2xl p-3.5 border border-white/10 flex flex-col sm:flex-row items-start sm:items-center gap-3.5">
                                    <div class="relative group cursor-pointer shrink-0 overflow-hidden rounded-xl border border-white/20 shadow-sm w-full sm:w-32 h-20 bg-slate-900"
                                         onclick="openStudentImageLightbox('<?= htmlspecialchars($ses['documentation_display_url']) ?>', '<?= htmlspecialchars(addslashes($ses['documentation_caption'] ?? 'Dokumentasi Pembelajaran')) ?>', 'Pertemuan <?= $ses['session_number'] ?>: <?= htmlspecialchars(addslashes($ses['title'])) ?>')">
                                        <img src="<?= htmlspecialchars($ses['documentation_display_url']) ?>" 
                                             data-raw-src="<?= htmlspecialchars($ses['documentation_display_url']) ?>" 
                                             onerror="if(!this.dataset.fallback){this.dataset.fallback=1; this.src='index.php?action=view_file&file=' + encodeURIComponent(this.getAttribute('data-raw-src'));}"
                                             alt="Dokumentasi KBM" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                                            <i data-lucide="zoom-in" class="w-4 h-4 drop-shadow-md"></i>
                                        </div>
                                    </div>
                                    <div class="space-y-1 text-xs flex-1 min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold font-mono <?= $ses['documentation_type'] === 'ZOOM' ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : ($ses['documentation_type'] === 'LAB' ? 'bg-purple-500/20 text-purple-300 border border-purple-400/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30') ?>">
                                                <?= $ses['documentation_type'] === 'ZOOM' ? 'Tatap Maya (Zoom)' : ($ses['documentation_type'] === 'LAB' ? 'Praktikum Bengkel/Lab' : 'Tatap Muka di Kelas') ?>
                                            </span>
                                            <span class="text-[10px] font-bold text-emerald-300 bg-emerald-500/20 px-2 py-0.5 rounded-full border border-emerald-400/30 flex items-center gap-1 font-mono">
                                                <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-400"></i> Bukti KBM Guru Terverifikasi
                                            </span>
                                            <?php if (!empty($ses['documentation_uploaded_at'])): ?>
                                                <span class="text-[10px] text-slate-400 font-mono">
                                                    Diunggah: <?= date('d M Y, H:i', strtotime($ses['documentation_uploaded_at'])) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="font-bold text-white text-xs">
                                            <?= htmlspecialchars($ses['documentation_caption'] ?? 'Foto dokumentasi kegiatan belajar mengajar') ?>
                                        </p>
                                        <button type="button" onclick="openStudentImageLightbox('<?= htmlspecialchars($ses['documentation_display_url']) ?>', '<?= htmlspecialchars(addslashes($ses['documentation_caption'] ?? 'Dokumentasi Pembelajaran')) ?>', 'Pertemuan <?= $ses['session_number'] ?>: <?= htmlspecialchars(addslashes($ses['title'])) ?>')" class="text-[11px] font-bold text-indigo-400 hover:text-indigo-300 flex items-center gap-1 mt-0.5 hover:underline">
                                            <i data-lucide="eye" class="w-3 h-3"></i>
                                            <span>Lihat Foto Dokumentasi Ukuran Penuh</span>
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Materials & Assignments for this Session -->
                            <?php if (!empty($sesMats) || !empty($sesAsg) || !empty($ses['zoom_link'])): ?>
                            <div class="pt-2 flex flex-col sm:flex-row gap-4">
                                <?php if (!empty($sesMats) || !empty($ses['zoom_link'])): ?>
                                    <div class="flex-1 space-y-2">
                                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Materi Perkuliahan & Tautan:</span>
                                        
                                        <!-- Tautan Tatap Muka Online dari Guru jika ada -->
                                        <?php if (!empty($ses['zoom_link'])): ?>
                                            <div class="flex items-center justify-between p-2.5 rounded-xl bg-sky-500/10 border border-sky-400/20 text-xs">
                                                <div class="flex items-center gap-2.5 truncate">
                                                    <div class="w-7 h-7 rounded-lg bg-sky-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                                        <i data-lucide="video" class="w-4 h-4"></i>
                                                    </div>
                                                    <div class="truncate">
                                                        <span class="font-bold text-white block truncate">Tautan Tatap Muka Online (Zoom / Meet)</span>
                                                        <span class="text-[10px] text-sky-400 truncate"><?= htmlspecialchars($ses['zoom_link']) ?></span>
                                                    </div>
                                                </div>
                                                <a href="<?= htmlspecialchars($ses['zoom_link']) ?>" target="_blank" class="px-2.5 py-1 bg-sky-600 hover:bg-sky-500 text-white rounded-lg text-xs font-bold shrink-0 flex items-center gap-1 shadow-sm transition-colors">
                                                    <span>Buka Link</span>
                                                    <i data-lucide="external-link" class="w-3 h-3"></i>
                                                </a>
                                            </div>
                                        <?php endif; ?>

                                        <?php foreach ($sesMats as $mat): ?>
                                            <div class="flex items-center justify-between p-2.5 rounded-xl bg-white/[0.04] border border-white/10 text-xs">
                                                <div class="flex items-center gap-2 truncate">
                                                    <i data-lucide="file" class="w-4 h-4 text-sky-400 shrink-0"></i>
                                                    <span class="font-medium text-white truncate"><?= htmlspecialchars($mat['title']) ?></span>
                                                </div>
                                                <a href="<?= htmlspecialchars($mat['file_url']) ?>" target="_blank" class="px-2 py-1 bg-white/10 hover:bg-white/20 text-sky-300 rounded-lg text-xs font-bold border border-white/10 shrink-0 transition-colors">
                                                    <?= (strpos($mat['file_url'], 'http') === 0 && !preg_match('/\.(pdf|zip|docx|pptx)$/i', $mat['file_url'])) ? 'Buka Tautan' : 'Unduh' ?>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($sesAsg)): ?>
                                    <div class="flex-1 space-y-2">
                                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Tugas Sesi Ini:</span>
                                        <?php foreach ($sesAsg as $asg): ?>
                                            <div class="flex items-center justify-between p-2.5 rounded-xl bg-white/[0.04] border border-white/10 text-xs">
                                                <div class="truncate">
                                                    <span class="font-bold text-white block truncate"><?= htmlspecialchars($asg['title']) ?></span>
                                                    <span class="text-[10px] text-slate-400">Tenggat: <?= date('d M Y', strtotime($asg['due_date'])) ?></span>
                                                </div>
                                                <?php if ($asg['sub_status'] === 'GRADED'): ?>
                                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-bold text-xs shrink-0 font-mono">Nilai: <?= $asg['sub_score'] ?></span>
                                                <?php elseif ($asg['sub_status'] === 'SUBMITTED'): ?>
                                                    <span class="px-2.5 py-1 rounded-lg bg-amber-500/20 text-amber-300 border border-amber-400/30 font-bold text-xs shrink-0">Sudah Dikumpul</span>
                                                <?php else: ?>
                                                    <button onclick="openSubmitModal(<?= $asg['id'] ?>, '<?= htmlspecialchars(addslashes($asg['title'])) ?>', <?= $asg['requires_file'] ?? 1 ?>)" class="px-2.5 py-1 bg-sky-600 hover:bg-sky-500 text-white rounded-lg font-bold text-xs shrink-0 shadow-sm transition-colors">Kumpulkan</button>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- Modal Submit Task reuse (Dark Liquid Glass) -->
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
                <span class="text-[11px] text-amber-200/90 leading-tight block mt-0.5">Guru mewajibkan berkas dokumen tugas (PDF / ZIP / DOCX / Foto). Anda tidak dapat mengirimkan tugas tanpa memilih file.</span>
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
            <input type="hidden" name="redirect_url" value="index.php?page=course_detail&id=<?= $courseId ?>">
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

// ==================== FILTER & SEARCH 16 SESI SISWA ====================
function filterStudentSessions() {
    const query = (document.getElementById('st-session-search-input').value || '').trim().toLowerCase();
    const completedFilter = document.getElementById('filter-st-session-completed').value;
    const contentFilter = document.getElementById('filter-st-session-content').value;

    const clearBtn = document.getElementById('st-session-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const cards = document.querySelectorAll('.st-session-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const num = card.getAttribute('data-number') || '';
        const title = card.getAttribute('data-title') || '';
        const topic = card.getAttribute('data-topic') || '';
        const completed = card.getAttribute('data-completed') || '';
        const hasMat = card.getAttribute('data-has-material') || '';
        const hasAsg = card.getAttribute('data-has-assignment') || '';
        const mats = card.getAttribute('data-materials') || '';
        const asgs = card.getAttribute('data-assignments') || '';

        const matchesQuery = query === '' || 
            num === query || 
            ('sesi ' + num).includes(query) || 
            ('pertemuan ' + num).includes(query) || 
            title.includes(query) || 
            topic.includes(query) || 
            mats.includes(query) ||
            asgs.includes(query);

        const matchesCompleted = completedFilter === 'ALL' || completed === completedFilter;
        let matchesContent = true;
        if (contentFilter === 'MATERIAL') matchesContent = (hasMat === 'YES');
        if (contentFilter === 'ASSIGNMENT') matchesContent = (hasAsg === 'YES');

        if (matchesQuery && matchesCompleted && matchesContent) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    const badge = document.getElementById('student-sessions-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Sesi';

    const noResults = document.getElementById('st-session-no-results');
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearStudentSessionSearch() {
    document.getElementById('st-session-search-input').value = '';
    filterStudentSessions();
    document.getElementById('st-session-search-input').focus();
}

function resetStudentSessionFilters() {
    document.getElementById('st-session-search-input').value = '';
    document.getElementById('filter-st-session-completed').value = 'ALL';
    document.getElementById('filter-st-session-content').value = 'ALL';
    filterStudentSessions();
}

function openStudentImageLightbox(imgUrl, caption, title) {
    const img = document.getElementById('st-lightbox-img');
    const titleEl = document.getElementById('st-lightbox-title');
    const capEl = document.getElementById('st-lightbox-caption');
    const linkEl = document.getElementById('st-lightbox-open-external');
    if (img) {
        img.dataset.retry = "";
        img.onerror = function() {
            if (!this.dataset.retry) {
                this.dataset.retry = "1";
                this.src = 'index.php?action=view_file&file=' + encodeURIComponent(imgUrl);
            }
        };
        img.src = imgUrl;
    }
    if (titleEl) titleEl.innerText = title || 'Dokumentasi Pembelajaran';
    if (capEl) capEl.innerText = caption || 'Bukti pelaksanaan kegiatan belajar mengajar';
    if (linkEl) {
        linkEl.href = imgUrl;
        linkEl.onclick = function() {
            if (img && img.dataset.retry === "1") {
                this.href = 'index.php?action=view_file&file=' + encodeURIComponent(imgUrl);
            }
        };
    }
    const modal = document.getElementById('modal-student-image-lightbox');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    if (window.lucide) lucide.createIcons();
}

function closeStudentImageLightbox() {
    const modal = document.getElementById('modal-student-image-lightbox');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}
</script>

<!-- Modal: Lightbox Zoom Preview Foto Dokumentasi untuk Siswa -->
<div id="modal-student-image-lightbox" class="fixed inset-0 bg-slate-950/85 backdrop-blur-md z-50 hidden items-center justify-center p-4" onclick="if(event.target === this) closeStudentImageLightbox()">
    <div class="relative max-w-4xl w-full flex flex-col items-center">
        <!-- Close Button -->
        <button onclick="closeStudentImageLightbox()" class="absolute -top-12 right-0 p-2 text-white/80 hover:text-white rounded-full bg-white/10 hover:bg-white/20 transition-colors">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>

        <!-- Image Container -->
        <div class="w-full max-h-[80vh] flex items-center justify-center overflow-hidden rounded-2xl bg-black/40 border border-white/10 shadow-2xl p-1">
            <img id="st-lightbox-img" src="" alt="Dokumentasi Pembelajaran" class="max-h-[78vh] w-auto max-w-full object-contain rounded-xl">
        </div>

        <!-- Caption & Details -->
        <div class="w-full mt-3 px-4 py-3 bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <div>
                <h4 id="st-lightbox-title" class="text-sm font-bold"></h4>
                <p id="st-lightbox-caption" class="text-xs text-white/80 mt-0.5 font-medium"></p>
            </div>
            <a id="st-lightbox-open-external" href="#" target="_blank" class="px-3 py-1.5 rounded-xl bg-white/20 hover:bg-white/30 text-white text-xs font-bold shrink-0 flex items-center gap-1.5 transition-colors">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                <span>Buka Ukuran Penuh</span>
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
