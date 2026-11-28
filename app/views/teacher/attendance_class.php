<?php
// app/views/teacher/attendance_class.php
if (!defined('APP_INIT')) die('Direct access not permitted');
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="flex-1 flex overflow-hidden">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

        <main class="p-8 space-y-8">
            
            <?php if (empty($course)): ?>
                <!-- Empty State jika guru belum memiliki mapel / kelas -->
                <div class="flex items-center gap-4">
                    <a href="index.php?page=teacher_dashboard" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-slate-900 transition-colors shadow-sm">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    </a>
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Presensi Kelas Siswa</h2>
                        <p class="text-xs text-slate-500">Lembar presensi kehadiran per sesi tatap muka</p>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-xl mx-auto space-y-4">
                    <div class="w-16 h-16 rounded-3xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto border border-amber-100">
                        <i data-lucide="user-check" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Belum Ada Mata Pelajaran Ditugaskan</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Akun Anda saat ini belum dihubungkan dengan mata pelajaran atau kelas mana pun pada semester aktif. Silakan hubungi Staf Tata Usaha untuk penempatan pengampu kelas.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="index.php?page=teacher_dashboard" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs inline-flex items-center gap-2 shadow-md shadow-emerald-600/20">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            <span>Kembali ke Dashboard</span>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Header -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Otoritas Presensi Guru</span>
                            <span class="text-xs text-slate-400">&bull;</span>
                            <span class="text-xs text-slate-500 font-medium"><?= htmlspecialchars($course['class_name'] ?? '') ?></span>
                        </div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Presensi Kelas: <?= htmlspecialchars($course['course_name'] ?? '') ?></h2>
                        <p class="text-xs text-slate-500">Siswa tidak memiliki akses mengubah presensi. Kehadiran diberikan sepenuhnya oleh guru pengampu.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <?php if (!empty($teacherCourses) && count($teacherCourses) > 1): ?>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-400">Mapel:</span>
                                <select onchange="location.href='index.php?page=teacher_attendance_class&course_id=' + this.value" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 shadow-sm">
                                    <?php foreach ($teacherCourses as $tc): ?>
                                        <option value="<?= $tc['id'] ?>" <?= ($course['id'] ?? 0) == $tc['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($tc['course_name']) ?> (<?= htmlspecialchars($tc['class_name']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <a href="index.php?page=print_attendance&course_id=<?= $courseId ?>" target="_blank" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-sm flex items-center gap-2">
                            <i data-lucide="printer" class="w-4 h-4 text-emerald-600"></i>
                            <span>Cetak Rekap Presensi</span>
                        </a>
                    </div>
                </div>

                <!-- Session Selector Bar -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Pilih Sesi Pertemuan (1 s.d. 16):</span>
                        <span class="text-xs text-sky-600 font-semibold">Sesi Terpilih: Pertemuan <?= $sessionId ?></span>
                    </div>

                    <!-- Session Pills -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-2 custom-scrollbar">
                        <?php foreach ($sessions as $s): ?>
                            <a href="index.php?page=teacher_attendance_class&course_id=<?= $courseId ?>&session_id=<?= $s['session_number'] ?>" class="px-3.5 py-2 rounded-xl text-xs font-bold shrink-0 transition-all <?= $sessionId == $s['session_number'] ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200' ?>">
                                Sesi <?= $s['session_number'] ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Attendance Marking Form -->
                <form action="index.php?action=teacher_attendance_class" method="POST" class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-6">
                    <input type="hidden" name="course_id" value="<?= $courseId ?>">
                    <input type="hidden" name="session_id" value="<?= $sessionId ?>">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Lembar Kehadiran Siswa - Pertemuan Ke-<?= $sessionId ?></h3>
                            <p class="text-xs text-slate-500">Pilih status kehadiran untuk setiap siswa di bawah ini</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span id="att-count-badge" class="px-2.5 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-full border border-slate-200">
                                <?= count($students) ?> Siswa
                            </span>
                            <button type="button" onclick="markAllPresent()" class="px-3.5 py-1.5 rounded-xl bg-sky-50 text-sky-700 hover:bg-sky-100 text-xs font-bold border border-sky-200 transition-colors">
                                Tandai Semua Hadir
                            </button>
                        </div>
                    </div>

                    <!-- Search & Filter Toolbar -->
                    <div class="bg-slate-50/80 rounded-2xl p-3 border border-slate-200/80 flex flex-col sm:flex-row items-center gap-2">
                        <div class="relative flex-1 w-full">
                            <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-2.5"></i>
                            <input type="text" id="att-search-input" oninput="filterAttendanceStudents()" placeholder="Cari nama siswa atau NISN..." class="w-full pl-8 pr-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        </div>
                        <select id="filter-att-status" onchange="filterAttendanceStudents()" class="px-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 w-full sm:w-auto">
                            <option value="ALL">Semua Status Presensi</option>
                            <option value="PRESENT">Hadir (H)</option>
                            <option value="SICK">Sakit (S)</option>
                            <option value="PERMISSION">Izin (I)</option>
                            <option value="ABSENT">Alpa (A)</option>
                        </select>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                    <th class="pb-3 w-12">No</th>
                                    <th class="pb-3">NISN</th>
                                    <th class="pb-3">Nama Siswa</th>
                                    <th class="pb-3 text-center">Hadir (H)</th>
                                    <th class="pb-3 text-center">Sakit (S)</th>
                                    <th class="pb-3 text-center">Izin (I)</th>
                                    <th class="pb-3 text-center">Alpa (A)</th>
                                </tr>
                            </thead>
                            <tbody id="att-tbody" class="divide-y divide-slate-100">
                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="7" class="py-8 text-center text-slate-400">
                                            Belum ada data siswa di kelas ini.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <tr id="att-no-results-row" class="hidden">
                                        <td colspan="7" class="py-8 text-center text-slate-400">
                                            Tidak ada siswa yang cocok dengan filter pencarian presensi.
                                        </td>
                                    </tr>
                                    <?php $no = 1; foreach ($students as $st): 
                                        $currentStatus = $st['attendance_status'] ?? 'PRESENT';
                                    ?>
                                        <tr class="att-row hover:bg-slate-50/50"
                                            data-name="<?= htmlspecialchars(strtolower($st['name'])) ?>"
                                            data-nisn="<?= htmlspecialchars(strtolower($st['nisn'])) ?>">
                                            <td class="py-3 font-semibold text-slate-400"><?= $no++ ?></td>
                                            <td class="py-3 font-mono font-medium text-slate-600"><?= htmlspecialchars($st['nisn']) ?></td>
                                            <td class="py-3 font-bold text-slate-900"><?= htmlspecialchars($st['name']) ?></td>
                                            
                                            <!-- Hadir -->
                                            <td class="py-3 text-center">
                                                <label class="inline-flex items-center cursor-pointer">
                                                    <input type="radio" name="attendance[<?= $st['id'] ?>]" value="PRESENT" <?= $currentStatus === 'PRESENT' ? 'checked' : '' ?> class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 att-radio-present">
                                                </label>
                                            </td>

                                            <!-- Sakit -->
                                            <td class="py-3 text-center">
                                                <label class="inline-flex items-center cursor-pointer">
                                                    <input type="radio" name="attendance[<?= $st['id'] ?>]" value="SICK" <?= $currentStatus === 'SICK' ? 'checked' : '' ?> class="w-4 h-4 text-amber-500 focus:ring-amber-400">
                                                </label>
                                            </td>

                                            <!-- Izin -->
                                            <td class="py-3 text-center">
                                                <label class="inline-flex items-center cursor-pointer">
                                                    <input type="radio" name="attendance[<?= $st['id'] ?>]" value="PERMISSION" <?= $currentStatus === 'PERMISSION' ? 'checked' : '' ?> class="w-4 h-4 text-indigo-500 focus:ring-indigo-400">
                                                </label>
                                            </td>

                                            <!-- Alpa -->
                                            <td class="py-3 text-center">
                                                <label class="inline-flex items-center cursor-pointer">
                                                    <input type="radio" name="attendance[<?= $st['id'] ?>]" value="ABSENT" <?= $currentStatus === 'ABSENT' ? 'checked' : '' ?> class="w-4 h-4 text-rose-500 focus:ring-rose-400">
                                                </label>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="index.php?page=teacher_dashboard" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Kembali ke Dashboard</a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 flex items-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span>Simpan Presensi Sesi <?= $sessionId ?></span>
                        </button>
                    </div>
                </form>
            <?php endif; ?>

        </main>
    </div>
</div>

<script>
function markAllPresent() {
    document.querySelectorAll('.att-radio-present').forEach(el => el.checked = true);
}

function filterAttendanceStudents() {
    const q = (document.getElementById('att-search-input').value || '').trim().toLowerCase();
    const stFilter = document.getElementById('filter-att-status').value;

    const rows = document.querySelectorAll('.att-row');
    let visible = 0;

    rows.forEach(r => {
        const name = r.getAttribute('data-name') || '';
        const nisn = r.getAttribute('data-nisn') || '';
        const checkedRadio = r.querySelector('input[type="radio"]:checked');
        const currentAtt = checkedRadio ? checkedRadio.value : 'PRESENT';

        const matchesQuery = q === '' || name.includes(q) || nisn.includes(q);
        const matchesStatus = stFilter === 'ALL' || currentAtt === stFilter;

        if (matchesQuery && matchesStatus) {
            r.style.display = '';
            visible++;
        } else {
            r.style.display = 'none';
        }
    });

    const badge = document.getElementById('att-count-badge');
    if (badge) badge.innerText = visible + ' Siswa';

    const noRow = document.getElementById('att-no-results-row');
    if (noRow) noRow.classList.toggle('hidden', visible > 0);
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
