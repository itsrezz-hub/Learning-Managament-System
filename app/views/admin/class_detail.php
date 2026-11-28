<?php
// app/views/admin/class_detail.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <!-- Header & Navigation -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="index.php?page=admin_classes" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-slate-900 transition-colors shadow-sm">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    </a>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-800 text-xs font-bold">Rombel Kelas <?= $class['grade_level'] ?></span>
                            <span class="text-xs text-slate-400">&bull;</span>
                            <span class="text-xs text-slate-500 font-medium"><?= htmlspecialchars($class['academic_year_name']) ?> (<?= $class['academic_semester'] ?>)</span>
                        </div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight"><?= htmlspecialchars($class['name']) ?></h2>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button onclick="openModal('modal-assign-students')" class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20 flex items-center gap-2">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Tambahkan Siswa</span>
                    </button>
                    <button onclick="openModal('modal-add-course')" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 flex items-center gap-2">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Tambah Mapel & Guru</span>
                    </button>
                </div>
            </div>

            <!-- Class Profile & Wali Kelas Info Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white flex items-center justify-center font-black text-xl shadow-md shadow-emerald-600/20">
                        <?= !empty($class['homeroom_teacher_name']) ? strtoupper(substr($class['homeroom_teacher_name'], 0, 1)) : '?' ?>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Wali Kelas Resmi:</span>
                        <?php if (!empty($class['homeroom_teacher_name'])): ?>
                            <h3 class="text-base font-black text-slate-900"><?= htmlspecialchars($class['homeroom_teacher_name']) ?></h3>
                            <p class="text-xs text-slate-500">NIP: <?= htmlspecialchars($class['homeroom_teacher_nip'] ?: '-') ?> &bull; <?= htmlspecialchars($class['homeroom_teacher_specialty'] ?: 'Dewan Guru') ?></p>
                        <?php else: ?>
                            <h3 class="text-sm font-bold text-amber-700">Belum Ditentukan</h3>
                            <p class="text-xs text-slate-400">Silakan tentukan guru yang menjadi wali kelas rombel ini.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex items-center gap-6 border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-6 text-xs">
                    <div>
                        <span class="text-slate-400 block font-bold">Total Siswa Aktif:</span>
                        <span class="text-xl font-black text-slate-900"><?= count($enrolledStudents) ?> Siswa</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-bold">Mata Pelajaran:</span>
                        <span class="text-xl font-black text-slate-900"><?= count($classCourses) ?> Mapel</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-bold">Semester:</span>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 inline-block mt-0.5"><?= $class['academic_semester'] ?></span>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- TAB 1: DAFTAR SISWA ANGGOTA KELAS (ROSTER) -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">👥 Anggota Siswa dalam Rombel Ini (<?= count($enrolledStudents) ?> Siswa)</h3>
                        <p class="text-xs text-slate-500">Daftar siswa yang aktif mengikuti proses pembelajaran di kelas ini</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span id="cl-student-count-badge" class="px-3 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-full border border-slate-200">
                            Menampilkan <?= count($enrolledStudents) ?> Siswa
                        </span>
                        <button onclick="openModal('modal-assign-students')" class="px-3.5 py-2 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-xl text-xs font-bold border border-sky-200 flex items-center gap-1.5 transition-colors">
                            <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                            <span>Alokasikan Siswa Lain</span>
                        </button>
                    </div>
                </div>

                <!-- Search & Filter Toolbar for Enrolled Students -->
                <div class="bg-slate-50/80 rounded-2xl p-3 border border-slate-200/80 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="cl-student-search-input" oninput="filterClassStudents()" placeholder="Cari nama siswa, NISN, email, atau nama wali murid..." class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-sky-500 focus:outline-none transition-all">
                        <button type="button" id="cl-student-search-clear" onclick="clearClassStudentSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <select id="filter-cl-parent" onchange="filterClassStudents()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <option value="ALL">Semua Akun Ortu</option>
                            <option value="YES">✓ Tertaut Wali Murid</option>
                            <option value="NO">⚠️ Belum Ditautkan</option>
                        </select>

                        <button type="button" onclick="resetClassStudentFilters()" title="Reset Filter" class="p-2 bg-white hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">Nama Lengkap Siswa</th>
                                <th class="pb-3">NISN</th>
                                <th class="pb-3">Email Siswa</th>
                                <th class="pb-3">No. WhatsApp</th>
                                <th class="pb-3">Orang Tua / Wali Terhubung</th>
                                <th class="pb-3 text-center">Status</th>
                                <th class="pb-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cl-students-tbody" class="divide-y divide-slate-100">
                            <?php if (empty($enrolledStudents)): ?>
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-slate-400">
                                        Belum ada siswa yang dimasukkan ke dalam kelas ini. Silakan klik tombol <strong>"Alokasikan Siswa Lain"</strong> di atas.
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <!-- Empty Search Result Row -->
                            <tr id="cl-student-no-results-row" class="hidden">
                                <td colspan="8" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <i data-lucide="search-x" class="w-8 h-8 text-slate-300"></i>
                                        <span class="font-bold text-slate-700">Tidak ada siswa yang cocok dengan filter</span>
                                        <button type="button" onclick="resetClassStudentFilters()" class="px-3 py-1 bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold text-xs rounded-lg border border-sky-200">
                                            Reset Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <?php $no = 1; foreach ($enrolledStudents as $s): 
                                $hasParent = !empty($s['parent_name']) ? 'YES' : 'NO';
                            ?>
                                <tr class="cl-student-row hover:bg-slate-50/50"
                                    data-name="<?= htmlspecialchars(strtolower($s['student_name'])) ?>"
                                    data-nisn="<?= htmlspecialchars(strtolower($s['nisn'])) ?>"
                                    data-email="<?= htmlspecialchars(strtolower($s['student_email'])) ?>"
                                    data-parent="<?= htmlspecialchars(strtolower($s['parent_name'] ?? '')) ?>"
                                    data-has-parent="<?= $hasParent ?>">
                                    <td class="py-3.5 font-semibold text-slate-400"><?= $no++ ?></td>
                                    <td class="py-3.5 font-bold text-slate-900 flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-full bg-sky-100 text-sky-800 font-bold flex items-center justify-center text-[10px]">
                                            <?= strtoupper(substr($s['student_name'], 0, 1)) ?>
                                        </div>
                                        <span><?= htmlspecialchars($s['student_name']) ?></span>
                                    </td>
                                    <td class="py-3.5 font-mono text-slate-600"><?= htmlspecialchars($s['nisn']) ?></td>
                                    <td class="py-3.5 font-mono text-slate-500"><?= htmlspecialchars($s['student_email']) ?></td>
                                    <td class="py-3.5 text-slate-500"><?= htmlspecialchars($s['phone_number'] ?: '-') ?></td>
                                    <td class="py-3.5">
                                        <?php if (!empty($s['parent_name'])): ?>
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-md border border-purple-100">
                                                <i data-lucide="users" class="w-3 h-3"></i>
                                                <span><?= htmlspecialchars($s['parent_name']) ?></span>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-slate-400 text-[11px] italic">Belum Ditautkan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                                            <?= $s['status'] ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <form action="index.php?action=remove_class_student" method="POST" onsubmit="return confirm('Keluarkan siswa ini dari kelas? Siswa akan berstatus belum memiliki kelas dan dapat dipindahkan ke rombel lain.')" class="inline">
                                            <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                                            <input type="hidden" name="student_profile_id" value="<?= $s['id'] ?>">
                                            <button type="submit" class="p-1.5 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-500 transition-colors" title="Keluarkan dari Kelas">
                                                <i data-lucide="user-minus" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- TAB 2: MATA PELAJARAN & DEWAN GURU PENGAJAR -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">📚 Mata Pelajaran & Jadwal Pengajar (<?= count($classCourses) ?> Mapel)</h3>
                        <p class="text-xs text-slate-500">Penugasan dewan guru dan jadwal mata pelajaran yang aktif di kelas ini</p>
                    </div>
                    <button onclick="openModal('modal-add-course')" class="px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl text-xs font-bold border border-emerald-200 flex items-center gap-1.5">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Mapel & Guru</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">Kode & Mata Pelajaran</th>
                                <th class="pb-3">Guru Pengampu</th>
                                <th class="pb-3">Jadwal Mengajar</th>
                                <th class="pb-3">Ruangan</th>
                                <th class="pb-3 text-center">Bobot Kontrak</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (empty($classCourses)): ?>
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400">
                                        Belum ada jadwal mata pelajaran di kelas ini. Klik <strong>"Tambah Mapel & Guru"</strong> untuk menempatkan pengajar.
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <?php $no = 1; foreach ($classCourses as $cc): ?>
                                <tr class="hover:bg-slate-50/50">
                                    <td class="py-3.5 font-semibold text-slate-400"><?= $no++ ?></td>
                                    <td class="py-3.5">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-mono text-[10px] font-bold"><?= htmlspecialchars($cc['code'] ?: 'MAPEL') ?></span>
                                            <span class="font-bold text-slate-900"><?= htmlspecialchars($cc['course_name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 font-bold text-emerald-800">
                                        <?= htmlspecialchars($cc['teacher_name']) ?>
                                    </td>
                                    <td class="py-3.5 font-medium text-slate-700">
                                        <?= htmlspecialchars($cc['schedule_day'] ?: 'Senin') ?>, <?= substr($cc['start_time'] ?? '08:00', 0, 5) ?> - <?= substr($cc['end_time'] ?? '10:00', 0, 5) ?> WIB
                                    </td>
                                    <td class="py-3.5 text-slate-500">
                                        <?= htmlspecialchars($cc['room'] ?: 'Ruang Teori') ?>
                                    </td>
                                    <td class="py-3.5 text-center text-[10px] font-bold text-slate-600">
                                        T: <?= $cc['weight_tasks'] ?>% &bull; K: <?= $cc['weight_quiz'] ?>% &bull; UTS: <?= $cc['weight_mid_exam'] ?>% &bull; UAS: <?= $cc['weight_final_exam'] ?>%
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
<!-- MODAL: TAMBAH SISWA KE DALAM KELAS INI -->
<!-- ======================================================== -->
<div id="modal-assign-students" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Alokasikan Siswa ke <?= htmlspecialchars($class['name']) ?></h3>
                <p class="text-xs text-slate-500">Pilih siswa yang belum memiliki kelas atau pindahan dari rombel lain</p>
            </div>
            <button onclick="closeModal('modal-assign-students')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=assign_class_students" method="POST" class="space-y-4">
            <input type="hidden" name="class_id" value="<?= $class['id'] ?>">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Pilih Siswa Calon (Centang untuk Memasukkan):</label>
                
                <?php if (empty($candidateStudents)): ?>
                    <div class="p-6 text-center text-slate-400 bg-slate-50 rounded-2xl border border-slate-200">
                        <i data-lucide="check-circle" class="w-8 h-8 text-emerald-500 mx-auto mb-2"></i>
                        <p class="text-xs font-bold text-slate-700">Semua siswa aktif sudah terdaftar di kelas ini atau kelas lain.</p>
                        <p class="text-[11px] text-slate-400 mt-1">Gunakan tab Master Akun untuk mendaftarkan siswa baru.</p>
                    </div>
                <?php else: ?>
                    <div class="relative mb-2">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-2.5"></i>
                        <input type="text" id="modal-cand-search" oninput="filterCandidateStudents()" placeholder="Cari nama calon siswa atau NISN..." class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div id="modal-cand-list" class="max-h-60 overflow-y-auto custom-scrollbar space-y-2 p-2 bg-slate-50 rounded-2xl border border-slate-200">
                        <?php foreach ($candidateStudents as $cand): ?>
                            <label class="candidate-item flex items-center justify-between p-2.5 bg-white hover:bg-sky-50/50 rounded-xl border border-slate-200/80 cursor-pointer text-xs transition-colors"
                                   data-name="<?= htmlspecialchars(strtolower($cand['student_name'])) ?>"
                                   data-nisn="<?= htmlspecialchars(strtolower($cand['nisn'])) ?>">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="student_ids[]" value="<?= $cand['id'] ?>" class="w-4 h-4 rounded text-sky-600 focus:ring-sky-500">
                                    <div>
                                        <span class="font-bold text-slate-900 block"><?= htmlspecialchars($cand['student_name']) ?></span>
                                        <span class="text-slate-400 font-mono text-[10px]">NISN: <?= htmlspecialchars($cand['nisn']) ?></span>
                                    </div>
                                </div>
                                <div>
                                    <?php if (empty($cand['class_id'])): ?>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">Belum Punya Kelas</span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">Pindahan: <?= htmlspecialchars($cand['current_class_name']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-assign-students')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <?php if (!empty($candidateStudents)): ?>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-md shadow-sky-600/20">Masukkan ke Kelas Ini</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: TAMBAH MATA PELAJARAN & JADWAL GURU -->
<!-- ======================================================== -->
<div id="modal-add-course" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Tambah Mata Pelajaran & Jadwal Guru</h3>
                <p class="text-xs text-slate-500">Tempatkan guru pengajar dan waktu mengajar di <?= htmlspecialchars($class['name']) ?></p>
            </div>
            <button onclick="closeModal('modal-add-course')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="index.php?action=assign_class_course" method="POST" class="space-y-4">
            <input type="hidden" name="class_id" value="<?= $class['id'] ?>">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Mata Pelajaran</label>
                <select name="course_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                    <?php foreach ($allCourses as $co): ?>
                        <option value="<?= $co['id'] ?>"><?= htmlspecialchars($co['code']) ?> - <?= htmlspecialchars($co['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Guru Pengampu</label>
                <select name="teacher_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800">
                    <?php foreach ($allTeachers as $te): ?>
                        <option value="<?= $te['teacher_profile_id'] ?>">
                            <?= htmlspecialchars($te['name']) ?> (NIP: <?= htmlspecialchars($te['nip'] ?: '-') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hari Belajar</label>
                    <select name="schedule_day" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium">
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam Mulai</label>
                    <input type="time" name="start_time" value="08:00" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam Selesai</label>
                    <input type="time" name="end_time" value="10:00" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ruangan / Lab</label>
                <input type="text" name="room" value="Lab Komputer 3" placeholder="Contoh: Lab Komputer 3 atau Ruang 302" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('modal-add-course')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20">Simpan Jadwal Mapel</button>
            </div>
        </form>
    </div>
</div>

<script>
// ==================== FILTER & SEARCH SISWA KELAS ====================
function filterClassStudents() {
    const query = (document.getElementById('cl-student-search-input').value || '').trim().toLowerCase();
    const parentFilter = document.getElementById('filter-cl-parent').value;

    const clearBtn = document.getElementById('cl-student-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const rows = document.querySelectorAll('.cl-student-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const nisn = row.getAttribute('data-nisn') || '';
        const email = row.getAttribute('data-email') || '';
        const parent = row.getAttribute('data-parent') || '';
        const hasParent = row.getAttribute('data-has-parent') || '';

        const matchesQuery = query === '' || name.includes(query) || nisn.includes(query) || email.includes(query) || parent.includes(query);
        const matchesParent = parentFilter === 'ALL' || hasParent === parentFilter;

        if (matchesQuery && matchesParent) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('cl-student-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Siswa';

    const noResults = document.getElementById('cl-student-no-results-row');
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearClassStudentSearch() {
    document.getElementById('cl-student-search-input').value = '';
    filterClassStudents();
    document.getElementById('cl-student-search-input').focus();
}

function resetClassStudentFilters() {
    document.getElementById('cl-student-search-input').value = '';
    document.getElementById('filter-cl-parent').value = 'ALL';
    filterClassStudents();
}

// ==================== FILTER CALON SISWA DI MODAL ====================
function filterCandidateStudents() {
    const q = (document.getElementById('modal-cand-search').value || '').trim().toLowerCase();
    const items = document.querySelectorAll('.candidate-item');
    items.forEach(item => {
        const name = item.getAttribute('data-name') || '';
        const nisn = item.getAttribute('data-nisn') || '';
        if (q === '' || name.includes(q) || nisn.includes(q)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
