<?php
// app/views/admin/courses.php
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
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Kurikulum & Pembelajaran</span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs text-slate-500 font-medium">Distribusi Mata Pelajaran</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Master Mata Pelajaran & Penugasan Guru</h2>
                    <p class="text-xs text-slate-500">Tambahkan mata pelajaran baru, tentukan guru pengampu, dan distribusikan ke beberapa rombel kelas sekaligus menggunakan checkbox</p>
                </div>

                <div class="flex items-center gap-3">
                    <button onclick="openModal('modal-add-course')" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Tambah Mata Pelajaran Baru</span>
                    </button>
                </div>
            </div>

            <!-- Features Banner -->
            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-3xl p-5 border border-emerald-100 text-xs text-emerald-950 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <i data-lucide="check-square" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-emerald-950">Kemudahan Distribusi Multi-Kelas (Checkbox):</p>
                        <p class="text-[11px] text-emerald-800 leading-relaxed mt-0.5">
                            Saat menambahkan mata pelajaran, staf TU cukup mencentang beberapa kelas sekaligus (misal: <em>XII RPL 1 & XII RPL 2</em>). Sistem akan langsung membuat penugasan mengajar untuk dewan guru dan otomatis mengalirkan jadwal ke siswa di kelas tersebut.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Table of Courses -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Daftar Kurikulum Mata Pelajaran (<?= count($courses) ?> Mapel)</h3>
                        <p class="text-xs text-slate-500">Tahun Ajaran Aktif &bull; Distribusi Mengajar Guru</p>
                    </div>
                    <span id="courses-count-badge" class="px-3 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-full border border-slate-200 self-start sm:self-auto">
                        Menampilkan <?= count($courses) ?> Mapel
                    </span>
                </div>

                <!-- Search & Multi-Type Filter Toolbar -->
                <div class="bg-slate-50/80 rounded-2xl p-3 border border-slate-200/80 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <!-- Search Input -->
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="course-search-input" oninput="filterCourses()" placeholder="Cari nama mapel (Laravel, AI, Matematika), kode (CS-301), atau guru..." class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all">
                        <button type="button" id="course-search-clear" onclick="clearCourseSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Filter 1: Status Guru Pengampu -->
                        <select id="filter-course-teacher" onchange="filterCourses()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="ALL">Semua Guru Pengampu</option>
                            <option value="YES">✓ Ada Guru Penanggung Jawab</option>
                            <option value="NO">⚠️ Belum Ditugaskan</option>
                        </select>

                        <!-- Filter 2: Status Distribusi Kelas -->
                        <select id="filter-course-distribution" onchange="filterCourses()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="ALL">Semua Status Distribusi</option>
                            <option value="YES">✓ Masuk Rombel Kelas</option>
                            <option value="NO">⚠️ Belum Ada Kelas</option>
                        </select>

                        <button type="button" onclick="resetCourseFilters()" title="Reset Filter" class="p-2 bg-white hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">Kode & Nama Mata Pelajaran</th>
                                <th class="pb-3">Guru Penanggung Jawab</th>
                                <th class="pb-3">Rombel Kelas yang Mengambil</th>
                                <th class="pb-3 text-center">Jumlah Kelas</th>
                                <th class="pb-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="courses-tbody" class="divide-y divide-slate-100">
                            <?php if (empty($courses)): ?>
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400">
                                        Belum ada mata pelajaran terdaftar. Klik <strong>"Tambah Mata Pelajaran Baru"</strong> di atas.
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <!-- Empty Search Result Row -->
                            <tr id="course-no-results-row" class="hidden">
                                <td colspan="6" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <i data-lucide="search-x" class="w-8 h-8 text-slate-300"></i>
                                        <span class="font-bold text-slate-700">Tidak ada mata pelajaran yang cocok dengan filter</span>
                                        <button type="button" onclick="resetCourseFilters()" class="px-3 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold text-xs rounded-lg border border-emerald-200">
                                            Reset Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <?php $no = 1; foreach ($courses as $co): 
                                $hasTeacher = !empty($co['assigned_teacher_names']) ? 'YES' : 'NO';
                                $hasClass = !empty($co['assigned_class_names']) ? 'YES' : 'NO';
                            ?>
                                <tr class="course-row hover:bg-slate-50/50"
                                    data-name="<?= htmlspecialchars(strtolower($co['name'])) ?>"
                                    data-code="<?= htmlspecialchars(strtolower($co['code'])) ?>"
                                    data-desc="<?= htmlspecialchars(strtolower($co['description'] ?? '')) ?>"
                                    data-teacher="<?= htmlspecialchars(strtolower($co['assigned_teacher_names'] ?? '')) ?>"
                                    data-classes="<?= htmlspecialchars(strtolower($co['assigned_class_names'] ?? '')) ?>"
                                    data-has-teacher="<?= $hasTeacher ?>"
                                    data-has-class="<?= $hasClass ?>">
                                    <td class="py-3.5 font-semibold text-slate-400"><?= $no++ ?></td>
                                    <td class="py-3.5">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono text-[10px] font-bold"><?= htmlspecialchars($co['code']) ?></span>
                                                <span class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($co['name']) ?></span>
                                            </div>
                                            <?php if (!empty($co['description'])): ?>
                                                <p class="text-[11px] text-slate-500 mt-0.5 max-w-md line-clamp-1"><?= htmlspecialchars($co['description']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="py-3.5">
                                        <?php if (!empty($co['assigned_teacher_names'])): ?>
                                            <span class="font-bold text-emerald-800"><?= htmlspecialchars($co['assigned_teacher_names']) ?></span>
                                        <?php else: ?>
                                            <span class="text-slate-400 italic">Belum ditentukan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5">
                                        <?php if (!empty($co['assigned_class_names'])): ?>
                                            <div class="flex flex-wrap gap-1">
                                                <?php foreach (explode(' • ', $co['assigned_class_names']) as $clsName): ?>
                                                    <span class="px-2 py-0.5 rounded-lg bg-sky-50 text-sky-700 text-[10px] font-bold border border-sky-100">
                                                        <?= htmlspecialchars($clsName) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-amber-600 text-[11px] font-medium italic">Belum dibagikan ke kelas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-black <?= $co['class_count'] > 0 ? 'bg-sky-100 text-sky-800' : 'bg-slate-100 text-slate-500' ?>">
                                            <?= $co['class_count'] ?> Rombel
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button onclick="openEditCourseModal(<?= htmlspecialchars(json_encode($co)) ?>)" class="p-2 rounded-xl bg-slate-100 hover:bg-sky-50 hover:text-sky-700 text-slate-600 transition-colors" title="Edit Mata Pelajaran">
                                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                            </button>
                                            <button onclick="openDeleteCourseModal(<?= htmlspecialchars(json_encode($co)) ?>)" class="p-2 rounded-xl bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-600 transition-colors" title="Hapus Mata Pelajaran">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: TAMBAH MATA PELAJARAN (MULTI-KELAS CHECKBOX) -->
<!-- ======================================================== -->
<div id="modal-add-course" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Tambah Mata Pelajaran & Distribusi Kelas</h3>
                <p class="text-xs text-slate-500">Tentukan guru pengampu dan centang kelas yang menerima mapel ini</p>
            </div>
            <button onclick="closeModal('modal-add-course')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=create_course" method="POST" class="space-y-4">
            
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mata Pelajaran</label>
                <input type="text" name="name" required placeholder="Contoh: Pemrograman Web Lanjut (Laravel & API)" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Mapel (Opsional)</label>
                    <input type="text" name="code" placeholder="Contoh: CS-305" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Guru Penanggung Jawab / Pengampu</label>
                    <select name="teacher_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800">
                        <option value="">-- Pilih Dewan Guru --</option>
                        <?php foreach ($teachers as $t): ?>
                            <option value="<?= $t['teacher_profile_id'] ?>">
                                <?= htmlspecialchars($t['name']) ?> (NIP: <?= htmlspecialchars($t['nip'] ?: '-') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat / Silabus Ringkas</label>
                <textarea name="description" rows="2" placeholder="Tuliskan kompetensi dasar atau cakupan materi yang dipelajari..." class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
            </div>

            <!-- ======================================================== -->
            <!-- CHECKBOX MULTI-KELAS (FITUR UTAMA YANG DIMINTA) -->
            <!-- ======================================================== -->
            <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-2xl space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-black text-emerald-950">☑️ Pilih Rombel Kelas yang Menerima Mapel Ini:</label>
                    <button type="button" onclick="selectAllClasses(true)" class="text-[11px] text-emerald-700 hover:underline font-bold">Pilih Semua</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-40 overflow-y-auto custom-scrollbar p-1">
                    <?php foreach ($classes as $cls): ?>
                        <label class="flex items-center gap-2.5 p-2 bg-white rounded-xl border border-emerald-200/80 cursor-pointer text-xs hover:border-emerald-500 transition-colors">
                            <input type="checkbox" name="class_ids[]" value="<?= $cls['id'] ?>" class="class-checkbox w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <span class="font-bold text-slate-900 block"><?= htmlspecialchars($cls['name']) ?></span>
                                <span class="text-[10px] text-slate-500">Tingkat Kelas <?= $cls['grade_level'] ?></span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
                <p class="text-[10px] text-emerald-800 italic">* Centang satu atau beberapa kelas sekaligus untuk langsung mendistribusikan kurikulum ini.</p>
            </div>

            <!-- Jadwal Default -->
            <div class="grid grid-cols-3 gap-2 p-3 bg-slate-50 rounded-2xl border border-slate-200">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Hari Belajar</label>
                    <select name="schedule_day" class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium">
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Jam Mulai</label>
                    <input type="time" name="start_time" value="08:00" class="w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-mono">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Jam Selesai</label>
                    <input type="time" name="end_time" value="10:00" class="w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-mono">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-add-course')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20">Simpan & Distribusikan</button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: EDIT MATA PELAJARAN -->
<!-- ======================================================== -->
<div id="modal-edit-course" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Edit Mata Pelajaran</h3>
                <p id="edit-course-subtitle" class="text-xs text-emerald-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-edit-course')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=edit_course" method="POST" class="space-y-4">
            <input type="hidden" name="course_id" id="edit-course-id" value="">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mata Pelajaran</label>
                <input type="text" name="name" id="edit-course-name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:bg-white focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Mapel</label>
                <input type="text" name="code" id="edit-course-code" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" id="edit-course-desc" rows="3" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-edit-course')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: HAPUS MATA PELAJARAN -->
<!-- ======================================================== -->
<div id="modal-delete-course" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Hapus Mata Pelajaran</h3>
                <p id="delete-course-name" class="text-xs text-rose-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-delete-course')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=delete_course" method="POST" class="space-y-4">
            <input type="hidden" name="course_id" id="delete-course-id" value="">

            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-2">
                <p class="font-bold">Konfirmasi Penghapusan Mapel:</p>
                <p class="text-[11px] leading-relaxed text-rose-800">
                    Menghapus mata pelajaran ini akan mencabut penugasan jadwal di seluruh rombel kelas terkait.
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-delete-course')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/20">Ya, Hapus Mapel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditCourseModal(co) {
    document.getElementById('edit-course-id').value = co.id;
    document.getElementById('edit-course-name').value = co.name;
    document.getElementById('edit-course-code').value = co.code;
    document.getElementById('edit-course-desc').value = co.description || '';
    document.getElementById('edit-course-subtitle').innerText = co.name + ' (' + co.code + ')';
    openModal('modal-edit-course');
}

function openDeleteCourseModal(co) {
    document.getElementById('delete-course-id').value = co.id;
    document.getElementById('delete-course-name').innerText = co.name + ' (' + co.code + ')';
    openModal('modal-delete-course');
}

function selectAllClasses(val) {
    const chks = document.querySelectorAll('.class-checkbox');
    chks.forEach(c => c.checked = val);
}

// ==================== FILTER & SEARCH MATA PELAJARAN ====================
function filterCourses() {
    const query = (document.getElementById('course-search-input').value || '').trim().toLowerCase();
    const teacherFilter = document.getElementById('filter-course-teacher').value;
    const distFilter = document.getElementById('filter-course-distribution').value;

    const clearBtn = document.getElementById('course-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const rows = document.querySelectorAll('.course-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const code = row.getAttribute('data-code') || '';
        const desc = row.getAttribute('data-desc') || '';
        const teacher = row.getAttribute('data-teacher') || '';
        const classes = row.getAttribute('data-classes') || '';
        const hasTeacher = row.getAttribute('data-has-teacher') || '';
        const hasClass = row.getAttribute('data-has-class') || '';

        const matchesQuery = query === '' || name.includes(query) || code.includes(query) || desc.includes(query) || teacher.includes(query) || classes.includes(query);
        const matchesTeacher = teacherFilter === 'ALL' || hasTeacher === teacherFilter;
        const matchesDist = distFilter === 'ALL' || hasClass === distFilter;

        if (matchesQuery && matchesTeacher && matchesDist) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('courses-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Mapel';

    const noResults = document.getElementById('course-no-results-row');
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearCourseSearch() {
    document.getElementById('course-search-input').value = '';
    filterCourses();
    document.getElementById('course-search-input').focus();
}

function resetCourseFilters() {
    document.getElementById('course-search-input').value = '';
    document.getElementById('filter-course-teacher').value = 'ALL';
    document.getElementById('filter-course-distribution').value = 'ALL';
    filterCourses();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
