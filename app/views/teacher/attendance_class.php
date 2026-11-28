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
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-700"></i> Otoritas Presensi Guru
                            </span>
                            <span class="text-xs text-slate-400">&bull;</span>
                            <span class="text-xs text-slate-500 font-semibold"><?= htmlspecialchars($course['class_name'] ?? '') ?></span>
                        </div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Presensi Kelas: <?= htmlspecialchars($course['course_name'] ?? '') ?></h2>
                        <p class="text-xs text-slate-500">Siswa berstatus <em>Read-Only</em> (hanya memantau). Data kehadiran diinput dan divalidasi langsung oleh dewan guru pengampu.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <?php if (!empty($teacherCourses) && count($teacherCourses) > 1): ?>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-400">Mapel:</span>
                                <select onchange="location.href='index.php?page=teacher_attendance_class&course_id=' + this.value" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 shadow-sm focus:ring-2 focus:ring-emerald-500">
                                    <?php foreach ($teacherCourses as $tc): ?>
                                        <option value="<?= $tc['id'] ?>" <?= ($course['id'] ?? 0) == $tc['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($tc['course_name']) ?> (<?= htmlspecialchars($tc['class_name']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <a href="index.php?page=print_attendance&course_id=<?= $courseId ?>" target="_blank" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-sm flex items-center gap-2 transition-all">
                            <i data-lucide="printer" class="w-4 h-4 text-emerald-600"></i>
                            <span>Cetak Rekap Presensi</span>
                        </a>
                    </div>
                </div>

                <!-- Session Selector Bar (16 Sesi) -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Pilih Sesi Pertemuan (1 s.d. 16):</span>
                            <span class="text-xs text-sky-600 font-bold bg-sky-50 px-2 py-0.5 rounded-full border border-sky-100">
                                Sesi Terpilih: Pertemuan Ke-<?= $sessionNumber ?>
                            </span>
                        </div>
                        <div class="flex items-center gap-3 text-[11px] text-slate-500">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span> Sudah Diabsen</span>
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-300 inline-block"></span> Belum Diabsen</span>
                        </div>
                    </div>

                    <!-- Session Pills -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-2 custom-scrollbar">
                        <?php foreach ($sessions as $s): 
                            $sId = (int)$s['id'];
                            $sNum = (int)$s['session_number'];
                            $stat = $sessionStats[$sId] ?? $sessionStats['num_' . $sNum] ?? null;
                            $hasRecorded = !empty($stat) && ((int)($stat['total_recorded'] ?? 0) > 0);
                            $isActive = ($sessionId === $sId || $sessionNumber === $sNum);
                        ?>
                            <a href="index.php?page=teacher_attendance_class&course_id=<?= $courseId ?>&session_id=<?= $sId ?>" 
                               class="px-3.5 py-2 rounded-xl text-xs font-bold shrink-0 transition-all flex items-center gap-1.5 <?= $isActive ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20 ring-2 ring-emerald-600/20' : ($hasRecorded ? 'bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200') ?>">
                                <span>Sesi <?= $sNum ?></span>
                                <?php if ($hasRecorded): ?>
                                    <span class="w-2 h-2 rounded-full <?= $isActive ? 'bg-white' : 'bg-emerald-500' ?>" title="Sesi Ke-<?= $sNum ?> Sudah Diabsen Resmi"></span>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Live Status Banner for the Active Session -->
                <?php if ($currentSessionStats['is_recorded']): ?>
                    <div class="bg-emerald-50/90 border border-emerald-200/90 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-xs">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                <i data-lucide="check-check" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-sm font-black text-emerald-950">Presensi Pertemuan Ke-<?= $sessionNumber ?> Sudah Tercatat Resmi</h4>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-200 text-emerald-900 font-extrabold uppercase">Tersimpan</span>
                                </div>
                                <p class="text-xs text-emerald-800 mt-0.5">
                                    Rincian Tersimpan: <strong class="text-emerald-950"><?= $currentSessionStats['present'] ?> Hadir</strong>, 
                                    <strong class="text-amber-800"><?= $currentSessionStats['sick'] ?> Sakit</strong>, 
                                    <strong class="text-indigo-800"><?= $currentSessionStats['permission'] ?> Izin</strong>, 
                                    <strong class="text-rose-800"><?= $currentSessionStats['absent'] ?> Alpa</strong>
                                    <?php if (!empty($currentSessionStats['recorded_at'])): ?>
                                        &bull; Terakhir Diperbarui: <span class="font-semibold"><?= date('d M Y', strtotime($currentSessionStats['recorded_at'])) ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="text-[11px] text-emerald-900 bg-white/80 px-3.5 py-2 rounded-xl border border-emerald-200/80 font-bold self-start md:self-center shadow-2xs">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5 inline mr-1 text-emerald-600"></i> Mode Pembaruan: Anda dapat mengubah status kehadiran kapan saja lalu klik tombol simpan di bawah.
                        </div>
                    </div>
                <?php else: ?>
                    <div class="bg-amber-50/90 border border-amber-200/90 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-xs">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                                <i data-lucide="clock" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-sm font-black text-amber-950">Presensi Pertemuan Ke-<?= $sessionNumber ?> Belum Diinput</h4>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-amber-200 text-amber-900 font-extrabold uppercase">Belum Diabsen</span>
                                </div>
                                <p class="text-xs text-amber-800 mt-0.5">Siswa saat ini berstatus <em>Belum Diabsen</em> di portal mereka. Silakan periksa kehadiran, pilih status, lalu simpan.</p>
                            </div>
                        </div>
                        <div class="text-[11px] text-amber-900 bg-white/80 px-3.5 py-2 rounded-xl border border-amber-200/80 font-bold self-start md:self-center shadow-2xs">
                            <i data-lucide="sparkles" class="w-3.5 h-3.5 inline mr-1 text-amber-600"></i> Tips: Gunakan tombol 'Tandai Semua Hadir' untuk mempercepat pengisian presensi.
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Attendance Marking Form -->
                <form id="attendance-form" action="index.php?action=teacher_attendance_class" method="POST" class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-6">
                    <input type="hidden" name="course_id" value="<?= $courseId ?>">
                    <input type="hidden" name="session_id" value="<?= $sessionId ?>">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                                <span>Lembar Presensi Siswa: Pertemuan Ke-<?= $sessionNumber ?></span>
                                <span class="text-xs font-bold text-slate-400 font-normal">(<?= htmlspecialchars($activeSession['title'] ?? "Pertemuan {$sessionNumber}") ?>)</span>
                            </h3>
                            <p class="text-xs text-slate-500">Tentukan status kehadiran untuk setiap peserta didik di bawah ini.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span id="att-count-badge" class="px-3 py-1.5 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl border border-slate-200">
                                <?= count($students) ?> Siswa
                            </span>
                            <button type="button" onclick="markAllPresent()" class="px-3.5 py-1.5 rounded-xl bg-sky-50 text-sky-700 hover:bg-sky-100 text-xs font-bold border border-sky-200 transition-colors flex items-center gap-1.5">
                                <i data-lucide="check-square" class="w-3.5 h-3.5"></i>
                                <span>Tandai Semua Hadir</span>
                            </button>
                        </div>
                    </div>

                    <!-- Live Dynamic Status Counter -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center text-xs">
                        <div class="bg-emerald-50/70 p-3 rounded-2xl border border-emerald-100">
                            <span class="text-[10px] font-bold text-emerald-600 block uppercase">Hadir</span>
                            <span id="cnt-present" class="text-lg font-black text-emerald-800">0</span>
                        </div>
                        <div class="bg-amber-50/70 p-3 rounded-2xl border border-amber-100">
                            <span class="text-[10px] font-bold text-amber-600 block uppercase">Sakit</span>
                            <span id="cnt-sick" class="text-lg font-black text-amber-800">0</span>
                        </div>
                        <div class="bg-indigo-50/70 p-3 rounded-2xl border border-indigo-100">
                            <span class="text-[10px] font-bold text-indigo-600 block uppercase">Izin</span>
                            <span id="cnt-permission" class="text-lg font-black text-indigo-800">0</span>
                        </div>
                        <div class="bg-rose-50/70 p-3 rounded-2xl border border-rose-100">
                            <span class="text-[10px] font-bold text-rose-600 block uppercase">Alpa</span>
                            <span id="cnt-absent" class="text-lg font-black text-rose-800">0</span>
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
                                    <th class="pb-3 w-12 text-center">No</th>
                                    <th class="pb-3 w-32">NISN</th>
                                    <th class="pb-3">Nama Siswa</th>
                                    <th class="pb-3 text-center w-24">Hadir (H)</th>
                                    <th class="pb-3 text-center w-24">Sakit (S)</th>
                                    <th class="pb-3 text-center w-24">Izin (I)</th>
                                    <th class="pb-3 text-center w-24">Alpa (A)</th>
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
                                        $hasRecorded = !empty($st['attendance_status']);
                                    ?>
                                        <tr class="att-row hover:bg-slate-50/70 transition-colors"
                                            data-name="<?= htmlspecialchars(strtolower($st['name'])) ?>"
                                            data-nisn="<?= htmlspecialchars(strtolower($st['nisn'])) ?>">
                                            <td class="py-3 font-semibold text-slate-400 text-center"><?= $no++ ?></td>
                                            <td class="py-3 font-mono font-medium text-slate-600"><?= htmlspecialchars($st['nisn']) ?></td>
                                            <td class="py-3 font-bold text-slate-900">
                                                <div class="flex items-center gap-2">
                                                    <span><?= htmlspecialchars($st['name']) ?></span>
                                                    <?php if ($hasRecorded): ?>
                                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-full <?= $currentStatus === 'PRESENT' ? 'bg-emerald-100 text-emerald-800' : ($currentStatus === 'SICK' ? 'bg-amber-100 text-amber-800' : ($currentStatus === 'PERMISSION' ? 'bg-indigo-100 text-indigo-800' : 'bg-rose-100 text-rose-800')) ?>">
                                                            <?= $currentStatus ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-[9px] font-medium px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-500">
                                                            Baru
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            
                                            <!-- Hadir -->
                                            <td class="py-3 text-center">
                                                <label class="inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-emerald-50 cursor-pointer">
                                                    <input type="radio" name="attendance[<?= $st['id'] ?>]" value="PRESENT" <?= $currentStatus === 'PRESENT' ? 'checked' : '' ?> class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 att-radio att-radio-present">
                                                </label>
                                            </td>

                                            <!-- Sakit -->
                                            <td class="py-3 text-center">
                                                <label class="inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-amber-50 cursor-pointer">
                                                    <input type="radio" name="attendance[<?= $st['id'] ?>]" value="SICK" <?= $currentStatus === 'SICK' ? 'checked' : '' ?> class="w-4 h-4 text-amber-500 focus:ring-amber-400 att-radio att-radio-sick">
                                                </label>
                                            </td>

                                            <!-- Izin -->
                                            <td class="py-3 text-center">
                                                <label class="inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-indigo-50 cursor-pointer">
                                                    <input type="radio" name="attendance[<?= $st['id'] ?>]" value="PERMISSION" <?= $currentStatus === 'PERMISSION' ? 'checked' : '' ?> class="w-4 h-4 text-indigo-500 focus:ring-indigo-400 att-radio att-radio-permission">
                                                </label>
                                            </td>

                                            <!-- Alpa -->
                                            <td class="py-3 text-center">
                                                <label class="inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-rose-50 cursor-pointer">
                                                    <input type="radio" name="attendance[<?= $st['id'] ?>]" value="ABSENT" <?= $currentStatus === 'ABSENT' ? 'checked' : '' ?> class="w-4 h-4 text-rose-500 focus:ring-rose-400 att-radio att-radio-absent">
                                                </label>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-500 font-medium">
                            Menyimpan presensi akan memperbarui status kehadiran di portal siswa secara real-time.
                        </div>
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <a href="index.php?page=teacher_dashboard" class="flex-1 sm:flex-none text-center px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                                Kembali ke Dashboard
                            </a>
                            <button type="submit" id="btn-save-att" class="flex-1 sm:flex-none px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 flex items-center justify-center gap-2 transition-all">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span id="btn-save-text"><?= $currentSessionStats['is_recorded'] ? "Simpan Perubahan Sesi {$sessionNumber}" : "Simpan Presensi Sesi {$sessionNumber}" ?></span>
                            </button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>

        </main>
    </div>
</div>

<script>
function updateLiveCounters() {
    const presentCount = document.querySelectorAll('.att-radio-present:checked').length;
    const sickCount = document.querySelectorAll('.att-radio-sick:checked').length;
    const permCount = document.querySelectorAll('.att-radio-permission:checked').length;
    const absentCount = document.querySelectorAll('.att-radio-absent:checked').length;

    const elP = document.getElementById('cnt-present');
    const elS = document.getElementById('cnt-sick');
    const elI = document.getElementById('cnt-permission');
    const elA = document.getElementById('cnt-absent');

    if (elP) elP.innerText = presentCount;
    if (elS) elS.innerText = sickCount;
    if (elI) elI.innerText = permCount;
    if (elA) elA.innerText = absentCount;
}

function markAllPresent() {
    document.querySelectorAll('.att-radio-present').forEach(el => el.checked = true);
    updateLiveCounters();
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

document.addEventListener('DOMContentLoaded', () => {
    updateLiveCounters();

    // Attach listener to all radio changes
    document.querySelectorAll('.att-radio').forEach(radio => {
        radio.addEventListener('change', updateLiveCounters);
    });

    // Form submit loading feedback
    const form = document.getElementById('attendance-form');
    const btn = document.getElementById('btn-save-att');
    const btnText = document.getElementById('btn-save-text');

    if (form && btn && btnText) {
        form.addEventListener('submit', () => {
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            btnText.innerText = 'Menyimpan Presensi...';
        });
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
