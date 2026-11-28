<?php
// app/views/teacher/sessions.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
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
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold"><?= htmlspecialchars($course['course_code']) ?></span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs text-slate-500 font-medium"><?= htmlspecialchars($course['class_name']) ?></span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Kelola 16 Pertemuan & Materi Perkuliahan</h2>
                    <p class="text-xs text-slate-500">Unggah modul pembelajaran, perbarui jurnal mengajar harian, dan pantau pengumpulan tugas siswa</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-3 flex-wrap">
                    <button onclick="openUploadModal(1)" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition-all flex items-center gap-2">
                        <i data-lucide="file-up" class="w-4 h-4"></i>
                        <span>Unggah Materi / Modul</span>
                    </button>
                    <button onclick="openCreateTaskModal(1)" class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 transition-all flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Buat Tugas Baru</span>
                    </button>
                    <a href="index.php?page=teacher_attendance_class&course_id=<?= $course['id'] ?>" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-sm flex items-center gap-2">
                        <i data-lucide="user-check" class="w-4 h-4 text-emerald-600"></i>
                        <span>Presensi Kelas</span>
                    </a>
                </div>
            </div>

            <!-- Course Switcher Pills if teacher teaches multiple courses -->
            <?php if (count($teacherCourses) > 1): ?>
                <div class="flex items-center gap-2 overflow-x-auto pb-1 custom-scrollbar">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mr-1">Pilih Mata Pelajaran:</span>
                    <?php foreach ($teacherCourses as $tc): ?>
                        <a href="index.php?page=teacher_sessions&course_id=<?= $tc['id'] ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shrink-0 <?= $course['id'] == $tc['id'] ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' ?>">
                            <?= htmlspecialchars($tc['course_name']) ?> (<?= htmlspecialchars($tc['class_name']) ?>)
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Sessions Timeline -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">Linimasa 16 Pertemuan Kelas</h3>
                        <p class="text-xs text-slate-500">Materi, Jurnal Mengajar, dan Penugasan yang dapat diakses oleh siswa di rombel ini</p>
                    </div>
                    <span id="sessions-count-badge" class="text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200 self-start sm:self-auto">
                        Menampilkan 16 Sesi
                    </span>
                </div>

                <!-- Search & Multi-Type Filter Toolbar -->
                <div class="bg-white rounded-3xl p-4 border border-slate-200 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <!-- Search Input -->
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="session-search-input" oninput="filterSessions()" placeholder="Cari sesi pertemuan (misal: Sesi 1, REST API, UTS, UAS, atau judul materi)..." class="w-full pl-10 pr-9 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:ring-2 focus:ring-emerald-500 focus:bg-white focus:outline-none transition-all">
                        <button type="button" id="session-search-clear" onclick="clearSessionSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Filter 1: Status Selesai / Terbuka -->
                        <select id="filter-session-completed" onchange="filterSessions()" class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="ALL">Semua Status Sesi</option>
                            <option value="YES">✓ Selesai Dilaksanakan</option>
                            <option value="NO">⏳ Mendatang / Terbuka</option>
                        </select>

                        <!-- Filter 2: Jenis Kelengkapan Konten -->
                        <select id="filter-session-content" onchange="filterSessions()" class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="ALL">Semua Jenis Konten</option>
                            <option value="MATERIAL">Ada Berkas Materi PDF/Modul</option>
                            <option value="ASSIGNMENT">Ada Penugasan / Kuis</option>
                        </select>

                        <button type="button" onclick="resetSessionFilters()" title="Reset Filter" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Empty State jika pencarian sesi nihil -->
                <div id="session-no-results" class="hidden bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-xs max-w-md mx-auto space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                        <i data-lucide="search-x" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Tidak Ada Sesi yang Cocok</h4>
                        <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian atau ubah opsi filter kelengkapan sesi.</p>
                    </div>
                    <button type="button" onclick="resetSessionFilters()" class="px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs rounded-xl border border-emerald-200 transition-colors">
                        Reset Filter Pencarian
                    </button>
                </div>

                <div id="sessions-list" class="space-y-5">
                    <?php foreach ($sessions as $ses): 
                        $isCompleted = !empty($ses['is_completed']);
                        $sesMats = $materialsBySession[$ses['id']] ?? [];
                        $sesAsg = $assignmentsBySession[$ses['id']] ?? [];
                        $hasMat = !empty($sesMats) ? 'YES' : 'NO';
                        $hasAsg = !empty($sesAsg) ? 'YES' : 'NO';
                        $matTitles = implode(' ', array_column($sesMats, 'title'));
                        $asgTitles = implode(' ', array_column($sesAsg, 'title'));
                    ?>
                        <div class="session-card bg-white rounded-3xl p-6 border <?= $isCompleted ? 'border-emerald-200/90 bg-emerald-50/15' : 'border-slate-200' ?> shadow-sm space-y-4"
                             data-number="<?= $ses['session_number'] ?>"
                             data-title="<?= htmlspecialchars(strtolower($ses['title'])) ?>"
                             data-topic="<?= htmlspecialchars(strtolower($ses['topic_description'] ?? '')) ?>"
                             data-journal="<?= htmlspecialchars(strtolower($ses['teaching_journal'] ?? '')) ?>"
                             data-completed="<?= $isCompleted ? 'YES' : 'NO' ?>"
                             data-has-material="<?= $hasMat ?>"
                             data-has-assignment="<?= $hasAsg ?>"
                             data-materials="<?= htmlspecialchars(strtolower($matTitles)) ?>"
                             data-assignments="<?= htmlspecialchars(strtolower($asgTitles)) ?>">
                            
                            <!-- Session Top Bar -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl <?= $isCompleted ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' ?> font-black text-sm flex items-center justify-center shrink-0">
                                        <?= $ses['session_number'] ?>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="text-sm font-bold text-slate-900"><?= htmlspecialchars($ses['title']) ?></h4>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $isCompleted ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' ?>">
                                                <?= $isCompleted ? 'Selesai Dilaksanakan' : 'Mendatang / Terbuka' ?>
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-2">
                                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>Tanggal: <?= date('d F Y', strtotime($ses['date'])) ?></span>
                                            <?php if (!empty($ses['zoom_link'])): ?>
                                                <span class="text-blue-600 font-semibold flex items-center gap-1">
                                                    &bull; <i data-lucide="video" class="w-3.5 h-3.5"></i> Ada Link Zoom
                                                </span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button onclick="openEditJournalModal(<?= htmlspecialchars(json_encode($ses)) ?>)" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition-colors">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                        <span>Edit Jurnal / Sesi</span>
                                    </button>
                                    <a href="index.php?page=teacher_attendance_class&course_id=<?= $course['id'] ?>&session_id=<?= $ses['id'] ?>" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-200 transition-colors flex items-center gap-1.5">
                                        <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                                        <span>Absen Sesi Ini</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Topic & Teaching Journal -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                                    <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Capaian & Topik Materi:</span>
                                    <p class="text-slate-700 leading-relaxed"><?= htmlspecialchars($ses['topic_description']) ?></p>
                                </div>
                                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                                    <span class="text-[10px] uppercase font-bold text-emerald-700 block mb-1">Jurnal Mengajar Guru:</span>
                                    <p class="text-slate-700 leading-relaxed"><?= htmlspecialchars($ses['teaching_journal'] ?? 'Belum ada catatan jurnal mengajar.') ?></p>
                                </div>
                            </div>

                            <!-- Materials & Assignments Row -->
                            <div class="pt-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                                
                                <!-- Materials Section -->
                                <div class="bg-slate-50/70 p-4 rounded-2xl border border-slate-200/80 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-1.5">
                                            <i data-lucide="folder-down" class="w-4 h-4 text-emerald-600"></i>
                                            <span class="text-xs font-bold text-slate-800">Modul / Materi Pembelajaran (<?= count($sesMats) ?>)</span>
                                        </div>
                                        <button onclick="openUploadModal(<?= $ses['id'] ?>)" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline flex items-center gap-1">
                                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                            <span>Tambah Materi</span>
                                        </button>
                                    </div>

                                    <?php if (empty($sesMats)): ?>
                                        <p class="text-xs text-slate-400 italic">Belum ada file materi diunggah untuk sesi ini.</p>
                                    <?php else: ?>
                                        <div class="space-y-2">
                                            <?php foreach ($sesMats as $mat): ?>
                                                <div class="flex items-center justify-between p-2.5 rounded-xl bg-white border border-slate-200 text-xs shadow-2xs">
                                                    <div class="flex items-center gap-2.5 truncate">
                                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-100 text-sky-800 shrink-0">
                                                            <?= htmlspecialchars($mat['file_type']) ?>
                                                        </span>
                                                        <div class="truncate">
                                                            <span class="font-bold text-slate-900 block truncate"><?= htmlspecialchars($mat['title']) ?></span>
                                                            <span class="text-[10px] text-slate-400"><?= htmlspecialchars($mat['file_size']) ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-2 shrink-0">
                                                        <a href="<?= htmlspecialchars($mat['file_url']) ?>" download class="p-1.5 rounded-lg bg-slate-50 hover:bg-sky-50 text-sky-700 border border-slate-200" title="Unduh File">
                                                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                                        </a>
                                                        <a href="index.php?action=delete_material&id=<?= $mat['id'] ?>&course_id=<?= $course['id'] ?>" onclick="return confirm('Hapus materi ini?')" class="p-1.5 rounded-lg bg-slate-50 hover:bg-rose-50 text-rose-600 border border-slate-200" title="Hapus Materi">
                                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Assignments Section -->
                                <div class="bg-slate-50/70 p-4 rounded-2xl border border-slate-200/80 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-1.5">
                                            <i data-lucide="check-square" class="w-4 h-4 text-sky-600"></i>
                                            <span class="text-xs font-bold text-slate-800">Tugas / Kuis Sesi Ini (<?= count($sesAsg) ?>)</span>
                                        </div>
                                        <button onclick="openCreateTaskModal(<?= $ses['id'] ?>)" class="text-xs font-bold text-sky-700 hover:text-sky-800 hover:underline flex items-center gap-1">
                                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                            <span>Tambah Tugas</span>
                                        </button>
                                    </div>

                                    <?php if (empty($sesAsg)): ?>
                                        <p class="text-xs text-slate-400 italic">Tidak ada tugas praktikum pada pertemuan ini.</p>
                                    <?php else: ?>
                                        <div class="space-y-2">
                                            <?php foreach ($sesAsg as $asg): ?>
                                                <div class="flex items-center justify-between p-2.5 rounded-xl bg-white border border-slate-200 text-xs shadow-2xs">
                                                    <div class="truncate">
                                                        <span class="font-bold text-slate-900 block truncate"><?= htmlspecialchars($asg['title']) ?></span>
                                                        <span class="text-[10px] text-slate-400">Tenggat: <?= date('d M Y, H:i', strtotime($asg['due_date'])) ?></span>
                                                    </div>
                                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold <?= $asg['category'] === 'TASK' ? 'bg-sky-100 text-sky-800' : 'bg-purple-100 text-purple-800' ?> shrink-0">
                                                        <?= $asg['category'] ?>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- ==================== MODALS UNTUK GURU ==================== -->

<!-- 1. Modal: Upload Material (Modul / Materi Perkuliahan) -->
<div id="modal-upload-material" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Unggah Materi Pembelajaran</h3>
                <p class="text-xs text-slate-500">Mata Pelajaran: <?= htmlspecialchars($course['course_name']) ?></p>
            </div>
            <button onclick="closeModal('modal-upload-material')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=upload_material" method="POST" enctype="multipart/form-data" class="space-y-4" onsubmit="return validateMaterialUpload('sess')">
            <input type="hidden" name="class_course_id" value="<?= $course['id'] ?>">
            <input type="hidden" name="redirect_url" value="index.php?page=teacher_sessions&course_id=<?= $course['id'] ?>">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pertemuan Sesi Ke- <span class="text-rose-600">*</span></label>
                <select name="session_id" id="upload-session-select" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                    <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>">Pertemuan <?= $s['session_number'] ?>: <?= htmlspecialchars($s['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Materi / Modul <span class="text-rose-600">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: Modul 4: Validasi Form & File Upload Handling.pdf" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat Materi <span class="text-rose-600">*</span></label>
                <textarea name="description" rows="2" required placeholder="Jelaskan ringkasan materi atau tujuan modul ini..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <!-- Checkbox Pilihan Upload Berkas File -->
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="upload_file_toggle" id="sess-material-has-file" value="1" checked onchange="toggleMaterialFileInput('sess')" class="mt-0.5 w-4 h-4 text-emerald-600 focus:ring-emerald-500 rounded border-slate-300">
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Lampirkan Berkas Dokumen Modul (PDF, PPT, DOCX, XLS, ZIP)</span>
                        <span class="text-[11px] text-slate-500 block leading-tight">Wajib melampirkan berkas jika dicentang. Hapus centang jika materi hanya berupa ringkasan teks atau tautan web online.</span>
                    </div>
                </label>

                <!-- Container Berkas File -->
                <div id="sess-material-file-container" class="pt-2 border-t border-slate-200/80">
                    <label class="block text-[11px] font-bold text-slate-700 mb-1 flex items-center justify-between">
                        <span>Pilih Berkas File <span class="text-rose-600">* Wajib Diunggah</span></span>
                        <span class="text-[10px] text-emerald-600 font-mono font-bold">Maks. 30 MB &bull; Cloud Optimized</span>
                    </label>
                    <input type="file" name="material_file" id="sess-material-file-input" required class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-200 rounded-xl cursor-pointer bg-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                    <span>Atau Tautan Materi / Video / Link Tatap Muka Online (Zoom/Meet)</span>
                    <span class="text-[10px] font-normal text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">Opsional</span>
                </label>
                <input type="text" name="file_url" placeholder="https://drive.google.com/... atau https://zoom.us/... atau https://meet.google.com/..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-upload-material')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20">Unggah Materi Sekarang</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Modal: Edit Teaching Journal & Session Details -->
<div id="modal-edit-journal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Edit Jurnal Mengajar & Detail Sesi</h3>
                <p id="journal-session-title" class="text-xs text-emerald-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-edit-journal')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=update_session_journal" method="POST" class="space-y-4">
            <input type="hidden" name="session_id" id="journal-session-id" value="">
            <input type="hidden" name="course_id" value="<?= $course['id'] ?>">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Topik & Capaian Pembelajaran</label>
                <textarea name="topic_description" id="journal-topic" rows="2" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Jurnal Mengajar Guru</label>
                <textarea name="teaching_journal" id="journal-text" rows="3" placeholder="Tuliskan kendala di kelas, siswa yang aktif, dan capaian materi hari ini..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tautan Pertemuan Video Zoom (Opsional)</label>
                <input type="text" name="zoom_link" id="journal-zoom" placeholder="https://zoom.us/j/..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_completed" id="journal-completed" value="1" class="w-4 h-4 text-emerald-600 rounded">
                <label for="journal-completed" class="text-xs font-bold text-slate-800 cursor-pointer">Tandai Sesi Pertemuan Ini Sudah Selesai Dilaksanakan</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-edit-journal')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20">Simpan Jurnal Mengajar</button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Modal: Create Task for this course -->
<div id="modal-create-task" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Buat Penugasan Baru</h3>
                <p class="text-xs text-slate-500">Mata Pelajaran: <?= htmlspecialchars($course['course_name']) ?></p>
            </div>
            <button onclick="closeModal('modal-create-task')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=create_assignment" method="POST" class="space-y-4">
            <input type="hidden" name="class_course_id" value="<?= $course['id'] ?>">
            <input type="hidden" name="redirect_url" value="index.php?page=teacher_sessions&course_id=<?= $course['id'] ?>">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Sesi Pertemuan Ke- <span class="text-rose-600">*</span></label>
                <select name="session_id" id="task-session-select" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold">
                    <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>">Pertemuan <?= $s['session_number'] ?>: <?= htmlspecialchars($s['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Penugasan <span class="text-rose-600">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: Praktikum Form Validation & Middleware" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500">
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
                <textarea name="description" rows="3" required placeholder="Tuliskan spesifikasi teknis pengerjaan tugas..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500"></textarea>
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
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20">Publikasikan Tugas</button>
            </div>
        </form>
    </div>
</div>

<script>
function openUploadModal(sessionId) {
    if (sessionId) {
        document.getElementById('upload-session-select').value = sessionId;
    }
    openModal('modal-upload-material');
}

function openCreateTaskModal(sessionId) {
    if (sessionId) {
        document.getElementById('task-session-select').value = sessionId;
    }
    openModal('modal-create-task');
}

function openEditJournalModal(session) {
    document.getElementById('journal-session-id').value = session.id;
    document.getElementById('journal-session-title').innerText = 'Pertemuan ' + session.session_number + ': ' + session.title;
    document.getElementById('journal-topic').value = session.topic_description || '';
    document.getElementById('journal-text').value = session.teaching_journal || '';
    document.getElementById('journal-zoom').value = session.zoom_link || '';
    document.getElementById('journal-completed').checked = session.is_completed == 1;
    openModal('modal-edit-journal');
}

// ==================== FILTER & SEARCH 16 SESI ====================
function filterSessions() {
    const query = (document.getElementById('session-search-input').value || '').trim().toLowerCase();
    const completedFilter = document.getElementById('filter-session-completed').value;
    const contentFilter = document.getElementById('filter-session-content').value;

    const clearBtn = document.getElementById('session-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const cards = document.querySelectorAll('.session-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const num = card.getAttribute('data-number') || '';
        const title = card.getAttribute('data-title') || '';
        const topic = card.getAttribute('data-topic') || '';
        const journal = card.getAttribute('data-journal') || '';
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
            journal.includes(query) ||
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

    const badge = document.getElementById('sessions-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Sesi';

    const noResults = document.getElementById('session-no-results');
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearSessionSearch() {
    document.getElementById('session-search-input').value = '';
    filterSessions();
    document.getElementById('session-search-input').focus();
}

function resetSessionFilters() {
    document.getElementById('session-search-input').value = '';
    document.getElementById('filter-session-completed').value = 'ALL';
    document.getElementById('filter-session-content').value = 'ALL';
    filterSessions();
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
