<?php
// app/views/admin/classes.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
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
                        <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-800 text-xs font-bold">Struktur Organisasi Sekolah</span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs text-slate-500 font-medium">Manajemen Rombel & Wali Kelas</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Kelola Kelas & Rombongan Belajar (Rombel)</h2>
                    <p class="text-xs text-slate-500">Atur judul kelas, tentukan tahun ajaran, tempatkan dewan guru sebagai wali kelas, dan kelola alokasi siswa</p>
                </div>

                <div class="flex items-center gap-3">
                    <button onclick="openModal('modal-add-class')" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Buat Kelas / Rombel Baru</span>
                    </button>
                </div>
            </div>

            <!-- Stats Metrics -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Rombel Kelas</p>
                        <h3 class="text-2xl font-black text-slate-900 mt-1"><?= $totalClasses ?> Rombel</h3>
                        <p class="text-[11px] text-sky-600 font-medium mt-1">Terbagi jenjang Kelas 10, 11, & 12</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100">
                        <i data-lucide="layers" class="w-6 h-6"></i>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Siswa Terdistribusi</p>
                        <h3 class="text-2xl font-black text-slate-900 mt-1"><?= $totalStudentsInClass ?> Siswa</h3>
                        <p class="text-[11px] text-emerald-600 font-medium mt-1">Aktif dalam rombongan belajar</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Siswa Belum Punya Kelas</p>
                        <h3 class="text-2xl font-black <?= $totalUnassignedStudents > 0 ? 'text-amber-600' : 'text-slate-900' ?> mt-1">
                            <?= $totalUnassignedStudents ?> Siswa
                        </h3>
                        <p class="text-[11px] text-slate-500 font-medium mt-1">Siap dialokasikan ke kelas baru</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                        <i data-lucide="user-plus" class="w-6 h-6"></i>
                    </div>
                </div>
            </div>

            <!-- Notice if unassigned students exist -->
            <?php if ($totalUnassignedStudents > 0): ?>
                <div class="p-4 bg-amber-50 border border-amber-200/80 rounded-2xl flex items-center justify-between gap-4 text-xs text-amber-900">
                    <div class="flex items-center gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-amber-600 shrink-0"></i>
                        <div>
                            <span class="font-bold block">Terdapat <?= $totalUnassignedStudents ?> siswa terdaftar yang belum memiliki kelas!</span>
                            <span class="text-[11px] text-amber-800">Klik "Atur Anggota Siswa" pada salah satu kelas di bawah untuk memasukkan siswa ini, atau buat kelas baru.</span>
                        </div>
                    </div>
                    <button onclick="openModal('modal-add-class')" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl whitespace-nowrap text-xs shadow-sm">
                        Alokasikan Sekarang
                    </button>
                </div>
            <?php endif; ?>

            <!-- Classes Grid Section -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-black text-slate-900">Daftar Rombongan Belajar (Rombel)</h3>
                        <p class="text-xs text-slate-500">Pilih kelas untuk melihat siapa saja anggotanya atau mengatur jadwal mata pelajarannya</p>
                    </div>
                    <span id="classes-count-badge" class="px-3 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-full border border-slate-200 self-start sm:self-auto">
                        Menampilkan <?= count($classes) ?> Rombel
                    </span>
                </div>

                <!-- Search & Multi-Type Filter Toolbar -->
                <div class="bg-white rounded-3xl p-4 border border-slate-200 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <!-- Search Input -->
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="class-search-input" oninput="filterClasses()" placeholder="Cari nama rombel (misal: XII RPL 1) atau nama wali kelas..." class="w-full pl-10 pr-9 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition-all">
                        <button type="button" id="class-search-clear" onclick="clearClassSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Filter 1: Tingkat Kelas -->
                        <div class="flex items-center gap-1.5">
                            <span class="text-[11px] font-bold text-slate-400 uppercase hidden sm:inline">Tingkat:</span>
                            <select id="filter-class-grade" onchange="filterClasses()" class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                                <option value="ALL">Semua Tingkat (10, 11, 12)</option>
                                <option value="10">Kelas 10 (Fase E)</option>
                                <option value="11">Kelas 11 (Fase F)</option>
                                <option value="12">Kelas 12 (Tingkat Akhir)</option>
                            </select>
                        </div>

                        <!-- Filter 2: Status Wali Kelas -->
                        <div class="flex items-center gap-1.5">
                            <select id="filter-class-homeroom" onchange="filterClasses()" class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                                <option value="ALL">Semua Status Wali Kelas</option>
                                <option value="YES">✓ Ada Wali Kelas</option>
                                <option value="NO">⚠️ Belum Ditugaskan</option>
                            </select>
                        </div>

                        <!-- Filter 3: Kepadatan Siswa -->
                        <div class="flex items-center gap-1.5">
                            <select id="filter-class-students" onchange="filterClasses()" class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                                <option value="ALL">Semua Alokasi Siswa</option>
                                <option value="YES">Terisi Siswa</option>
                                <option value="NO">Rombel Kosong (0 Siswa)</option>
                            </select>
                        </div>

                        <button type="button" onclick="resetClassFilters()" title="Reset Semua Filter" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Empty State jika pencarian/filter nihil -->
                <div id="class-no-results" class="hidden bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-xs max-w-md mx-auto space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                        <i data-lucide="search-x" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Tidak Ada Rombel yang Cocok</h4>
                        <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian atau ubah opsi filter tingkat rombel.</p>
                    </div>
                    <button type="button" onclick="resetClassFilters()" class="px-4 py-2 bg-sky-50 hover:bg-sky-100 text-sky-700 font-bold text-xs rounded-xl border border-sky-200 transition-colors">
                        Reset Filter Pencarian
                    </button>
                </div>

                <div id="classes-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($classes as $c): 
                        $gradeColor = [
                            10 => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            11 => 'bg-purple-100 text-purple-800 border-purple-200',
                            12 => 'bg-sky-100 text-sky-800 border-sky-200',
                        ][$c['grade_level']] ?? 'bg-slate-100 text-slate-800 border-slate-200';
                        $hasTeacher = !empty($c['homeroom_teacher_name']) ? 'YES' : 'NO';
                        $hasStudents = ($c['student_count'] > 0) ? 'YES' : 'NO';
                    ?>
                        <div class="class-card bg-white rounded-3xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-5"
                             data-name="<?= htmlspecialchars(strtolower($c['name'])) ?>"
                             data-teacher="<?= htmlspecialchars(strtolower($c['homeroom_teacher_name'] ?? '')) ?>"
                             data-nip="<?= htmlspecialchars(strtolower($c['homeroom_teacher_nip'] ?? '')) ?>"
                             data-grade="<?= $c['grade_level'] ?>"
                             data-has-teacher="<?= $hasTeacher ?>"
                             data-has-students="<?= $hasStudents ?>">
                            
                            <!-- Top Info & Badges -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black border uppercase <?= $gradeColor ?>">
                                        Kelas <?= $c['grade_level'] ?>
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">
                                        <?= htmlspecialchars($c['academic_year_name']) ?> (<?= $c['academic_semester'] ?>)
                                    </span>
                                </div>

                                <div>
                                    <h4 class="text-base font-black text-slate-900 tracking-tight leading-snug">
                                        <?= htmlspecialchars($c['name']) ?>
                                    </h4>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Tahun Ajaran Aktif &bull; SMK Negeri 1 Takalar</p>
                                </div>

                                <!-- Wali Kelas Card -->
                                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/70 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white font-black flex items-center justify-center text-xs shrink-0 shadow-sm">
                                        <?= !empty($c['homeroom_teacher_name']) ? strtoupper(substr($c['homeroom_teacher_name'], 0, 1)) : '?' ?>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Wali Kelas:</span>
                                        <?php if (!empty($c['homeroom_teacher_name'])): ?>
                                            <p class="text-xs font-bold text-slate-900 truncate"><?= htmlspecialchars($c['homeroom_teacher_name']) ?></p>
                                            <p class="text-[10px] font-mono text-slate-500">NIP: <?= htmlspecialchars($c['homeroom_teacher_nip'] ?: '-') ?></p>
                                        <?php else: ?>
                                            <p class="text-xs font-semibold text-amber-700 italic">Belum Ditugaskan</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Metric Counters -->
                                <div class="grid grid-cols-2 gap-2 pt-1 text-center">
                                    <div class="p-2.5 rounded-2xl bg-sky-50 border border-sky-100">
                                        <span class="text-base font-black text-sky-800 block"><?= $c['student_count'] ?></span>
                                        <span class="text-[10px] font-bold text-sky-600">Siswa Terdaftar</span>
                                    </div>
                                    <div class="p-2.5 rounded-2xl bg-indigo-50 border border-indigo-100">
                                        <span class="text-base font-black text-indigo-800 block"><?= $c['course_count'] ?></span>
                                        <span class="text-[10px] font-bold text-indigo-600">Mata Pelajaran</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                                <a href="index.php?page=admin_class_detail&id=<?= $c['id'] ?>" class="flex-1 py-2.5 px-3 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl text-xs flex items-center justify-center gap-1.5 shadow-sm shadow-sky-600/20 transition-all">
                                    <i data-lucide="users" class="w-3.5 h-3.5"></i>
                                    <span>Kelola Anggota Siswa</span>
                                </a>

                                <button onclick="openEditClassModal(<?= htmlspecialchars(json_encode($c)) ?>)" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl transition-colors" title="Edit Informasi Kelas">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>

                                <button onclick="openDeleteClassModal(<?= htmlspecialchars(json_encode($c)) ?>)" class="p-2.5 bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-700 rounded-xl transition-colors" title="Hapus Kelas">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: BUAT KELAS / ROMBEL BARU -->
<!-- ======================================================== -->
<div id="modal-add-class" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Buat Rombongan Belajar (Rombel) Baru</h3>
                <p class="text-xs text-slate-500">Atur judul rombel, wali kelas, tahun ajaran, dan penempatan siswa</p>
            </div>
            <button onclick="closeModal('modal-add-class')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=create_class" method="POST" class="space-y-4">
            
            <!-- Judul Kelas -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Nama Kelas</label>
                <input type="text" name="name" required placeholder="Contoh: X Rekayasa Perangkat Lunak 1" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>

            <!-- Tingkat & Tahun Ajaran -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tingkatan / Jenjang</label>
                    <select name="grade_level" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                        <option value="10">Kelas 10 (Fase E)</option>
                        <option value="11">Kelas 11 (Fase F)</option>
                        <option value="12" selected>Kelas 12 (Fase F Lanjut)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Ajaran & Semester</label>
                    <select name="academic_year_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                        <?php foreach ($academicYears as $ay): ?>
                            <option value="<?= $ay['id'] ?>"><?= htmlspecialchars($ay['name']) ?> (<?= $ay['semester'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Wali Kelas -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Wali Kelas (Dewan Guru)</label>
                <select name="homeroom_teacher_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800">
                    <option value="">-- Tentukan Wali Kelas Nanti --</option>
                    <?php foreach ($teachers as $t): ?>
                        <option value="<?= $t['teacher_profile_id'] ?>">
                            <?= htmlspecialchars($t['name']) ?> (NIP: <?= htmlspecialchars($t['nip'] ?: '-') ?>) - <?= htmlspecialchars($t['specialty'] ?: 'Umum') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Penempatan Siswa Awal -->
            <?php if (!empty($unassignedStudents)): ?>
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-700">Tempatkan Siswa Awal (Opsional):</label>
                        <span class="text-[10px] text-amber-600 font-bold"><?= count($unassignedStudents) ?> Siswa Belum Punya Kelas</span>
                    </div>
                    <div class="max-h-36 overflow-y-auto custom-scrollbar space-y-1.5 p-1 bg-white rounded-xl border border-slate-200/80">
                        <?php foreach ($unassignedStudents as $st): ?>
                            <label class="flex items-center gap-2 p-1.5 hover:bg-slate-50 rounded-lg text-xs cursor-pointer">
                                <input type="checkbox" name="student_ids[]" value="<?= $st['id'] ?>" class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500">
                                <span class="font-bold text-slate-900"><?= htmlspecialchars($st['student_name']) ?></span>
                                <span class="text-slate-400 font-mono text-[10px]">(NISN: <?= htmlspecialchars($st['nisn']) ?>)</span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-[10px] text-slate-400 italic">* Anda juga dapat menambahkan siswa lain sewaktu-waktu di halaman kelola anggota kelas.</p>
                </div>
            <?php endif; ?>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-add-class')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20">Buat Kelas Sekarang</button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: EDIT INFORMASI KELAS -->
<!-- ======================================================== -->
<div id="modal-edit-class" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Edit Informasi Rombel Kelas</h3>
                <p id="edit-class-subtitle" class="text-xs text-sky-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-edit-class')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=edit_class" method="POST" class="space-y-4">
            <input type="hidden" name="class_id" id="edit-class-id" value="">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Nama Kelas</label>
                <input type="text" name="name" id="edit-class-name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:bg-white focus:ring-2 focus:ring-sky-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tingkatan / Jenjang</label>
                    <select name="grade_level" id="edit-class-grade" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                        <option value="10">Kelas 10 (Fase E)</option>
                        <option value="11">Kelas 11 (Fase F)</option>
                        <option value="12">Kelas 12 (Fase F Lanjut)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Ajaran & Semester</label>
                    <select name="academic_year_id" id="edit-class-ay" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                        <?php foreach ($academicYears as $ay): ?>
                            <option value="<?= $ay['id'] ?>"><?= htmlspecialchars($ay['name']) ?> (<?= $ay['semester'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Wali Kelas (Dewan Guru)</label>
                <select name="homeroom_teacher_id" id="edit-class-teacher" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800">
                    <option value="">-- Kosongkan / Belum Ditugaskan --</option>
                    <?php foreach ($teachers as $t): ?>
                        <option value="<?= $t['teacher_profile_id'] ?>">
                            <?= htmlspecialchars($t['name']) ?> (NIP: <?= htmlspecialchars($t['nip'] ?: '-') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-edit-class')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: HAPUS KELAS -->
<!-- ======================================================== -->
<div id="modal-delete-class" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Hapus Rombel Kelas</h3>
                <p id="delete-class-name" class="text-xs text-rose-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-delete-class')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=delete_class" method="POST" class="space-y-4">
            <input type="hidden" name="class_id" id="delete-class-id" value="">

            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-2">
                <div class="flex items-center gap-2 font-bold text-rose-950">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                    <span>Konfirmasi Penghapusan Rombel</span>
                </div>
                <p class="text-[11px] leading-relaxed text-rose-800">
                    Siswa yang sebelumnya berada di kelas ini <strong>tidak akan dihapus</strong>, melainkan akan dialihkan statusnya menjadi <em>belum memiliki kelas</em> sehingga dapat dialokasikan kembali.
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-delete-class')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/20">Ya, Hapus Kelas Ini</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditClassModal(c) {
    document.getElementById('edit-class-id').value = c.id;
    document.getElementById('edit-class-name').value = c.name;
    document.getElementById('edit-class-grade').value = c.grade_level;
    document.getElementById('edit-class-ay').value = c.academic_year_id;
    document.getElementById('edit-class-teacher').value = c.homeroom_teacher_id || '';
    document.getElementById('edit-class-subtitle').innerText = c.name + ' (ID: #' + c.id + ')';
    openModal('modal-edit-class');
}

function openDeleteClassModal(c) {
    document.getElementById('delete-class-id').value = c.id;
    document.getElementById('delete-class-name').innerText = 'Kelas: ' + c.name + ' (' + c.student_count + ' Siswa)';
    openModal('modal-delete-class');
}

// ==================== FILTER & SEARCH KELAS ====================
function filterClasses() {
    const query = (document.getElementById('class-search-input').value || '').trim().toLowerCase();
    const grade = document.getElementById('filter-class-grade').value;
    const homeroom = document.getElementById('filter-class-homeroom').value;
    const students = document.getElementById('filter-class-students').value;
    
    // Toggle clear search button
    const clearBtn = document.getElementById('class-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const cards = document.querySelectorAll('.class-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const name = card.getAttribute('data-name') || '';
        const teacher = card.getAttribute('data-teacher') || '';
        const nip = card.getAttribute('data-nip') || '';
        const cardGrade = card.getAttribute('data-grade') || '';
        const cardTeacherStatus = card.getAttribute('data-has-teacher') || '';
        const cardStudentStatus = card.getAttribute('data-has-students') || '';

        const matchesQuery = query === '' || name.includes(query) || teacher.includes(query) || nip.includes(query);
        const matchesGrade = grade === 'ALL' || cardGrade === grade;
        const matchesHomeroom = homeroom === 'ALL' || cardTeacherStatus === homeroom;
        const matchesStudents = students === 'ALL' || cardStudentStatus === students;

        if (matchesQuery && matchesGrade && matchesHomeroom && matchesStudents) {
            card.style.display = 'flex';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    const badge = document.getElementById('classes-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Rombel';

    const noResults = document.getElementById('class-no-results');
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearClassSearch() {
    document.getElementById('class-search-input').value = '';
    filterClasses();
    document.getElementById('class-search-input').focus();
}

function resetClassFilters() {
    document.getElementById('class-search-input').value = '';
    document.getElementById('filter-class-grade').value = 'ALL';
    document.getElementById('filter-class-homeroom').value = 'ALL';
    document.getElementById('filter-class-students').value = 'ALL';
    filterClasses();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
