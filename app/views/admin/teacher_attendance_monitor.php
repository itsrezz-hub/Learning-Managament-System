<?php
// app/views/admin/teacher_attendance_monitor.php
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
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Supervisi & Pengawasan</span>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Pantauan Presensi Harian Dewan Guru</h2>
                    <p class="text-xs text-slate-500">Monitoring kehadiran mengajar mandiri guru oleh Kepala Sekolah & Tata Usaha</p>
                </div>

                <form method="GET" action="index.php" class="flex items-center gap-2">
                    <input type="hidden" name="page" value="admin_teacher_attendance">
                    <label class="text-xs font-bold text-slate-600">Pilih Tanggal:</label>
                    <input type="date" name="date" value="<?= htmlspecialchars($selectedDate) ?>" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 shadow-sm">
                </form>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Rekapitulasi Kehadiran Guru: <?= date('d F Y', strtotime($selectedDate)) ?></h3>
                        <p class="text-xs text-slate-500">Total <?= count($teacherAttendances) ?> Tenaga Pendidik</p>
                    </div>
                    <span id="tatt-count-badge" class="px-3 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-full border border-slate-200 self-start sm:self-auto">
                        Menampilkan <?= count($teacherAttendances) ?> Guru
                    </span>
                </div>

                <!-- Search & Filter Toolbar -->
                <div class="bg-slate-50/80 rounded-2xl p-3 border border-slate-200/80 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="tatt-search-input" oninput="filterTeacherAtt()" placeholder="Cari nama dewan guru, NIP, atau bidang mapel..." class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all">
                        <button type="button" id="tatt-search-clear" onclick="clearTattSearch()" class="hidden absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <select id="filter-tatt-status" onchange="filterTeacherAtt()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="ALL">Semua Status Presensi</option>
                            <option value="HADIR">✓ Sudah Check-In (Hadir)</option>
                            <option value="BELUM">⚠️ Belum Check-In</option>
                        </select>

                        <button type="button" onclick="resetTattFilters()" title="Reset Filter" class="p-2 bg-white hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider">
                                <th class="pb-3 w-10">No</th>
                                <th class="pb-3">NIP</th>
                                <th class="pb-3">Nama Dewan Guru</th>
                                <th class="pb-3">Spesialisasi Mapel</th>
                                <th class="pb-3 text-center">Jam Check-In</th>
                                <th class="pb-3 text-center">Status Kehadiran</th>
                                <th class="pb-3">Catatan Mengajar / Ruangan</th>
                            </tr>
                        </thead>
                        <tbody id="tatt-tbody" class="divide-y divide-slate-100">
                            <?php if (empty($teacherAttendances)): ?>
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">
                                        Belum ada data guru terdaftar.
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <!-- Empty Search Result Row -->
                            <tr id="tatt-no-results-row" class="hidden">
                                <td colspan="7" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <i data-lucide="search-x" class="w-8 h-8 text-slate-300"></i>
                                        <span class="font-bold text-slate-700">Tidak ada dewan guru yang cocok dengan filter</span>
                                        <button type="button" onclick="resetTattFilters()" class="px-3 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold text-xs rounded-lg border border-emerald-200">
                                            Reset Filter
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <?php $no = 1; foreach ($teacherAttendances as $ta): 
                                $attStatus = !empty($ta['check_in_time']) ? 'HADIR' : 'BELUM';
                            ?>
                                <tr class="tatt-row hover:bg-slate-50/50"
                                    data-name="<?= htmlspecialchars(strtolower($ta['teacher_name'])) ?>"
                                    data-nip="<?= htmlspecialchars(strtolower($ta['nip'])) ?>"
                                    data-specialty="<?= htmlspecialchars(strtolower($ta['specialty'])) ?>"
                                    data-status="<?= $attStatus ?>">
                                    <td class="py-3.5 font-semibold text-slate-400"><?= $no++ ?></td>
                                    <td class="py-3.5 font-mono text-slate-600"><?= htmlspecialchars($ta['nip']) ?></td>
                                    <td class="py-3.5 font-bold text-slate-900 flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-[10px]">
                                            <?= strtoupper(substr($ta['teacher_name'], 0, 1)) ?>
                                        </div>
                                        <span><?= htmlspecialchars($ta['teacher_name']) ?></span>
                                    </td>
                                    <td class="py-3.5 text-slate-600"><?= htmlspecialchars($ta['specialty']) ?></td>
                                    <td class="py-3.5 text-center font-mono font-bold text-emerald-700">
                                        <?= !empty($ta['check_in_time']) ? $ta['check_in_time'] . ' WIB' : '-' ?>
                                    </td>
                                    <td class="py-3.5 text-center">
                                        <?php if (!empty($ta['check_in_time'])): ?>
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                HADIR
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
                                                BELUM CHECK-IN
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 text-slate-600 italic">
                                        <?= htmlspecialchars($ta['notes'] ?? 'Hadir tepat waktu.') ?>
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

<script>
function filterTeacherAtt() {
    const query = (document.getElementById('tatt-search-input').value || '').trim().toLowerCase();
    const status = document.getElementById('filter-tatt-status').value;

    const clearBtn = document.getElementById('tatt-search-clear');
    if (clearBtn) clearBtn.classList.toggle('hidden', query.length === 0);

    const rows = document.querySelectorAll('.tatt-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const nip = row.getAttribute('data-nip') || '';
        const specialty = row.getAttribute('data-specialty') || '';
        const rowStatus = row.getAttribute('data-status') || '';

        const matchesQuery = query === '' || name.includes(query) || nip.includes(query) || specialty.includes(query);
        const matchesStatus = status === 'ALL' || rowStatus === status;

        if (matchesQuery && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('tatt-count-badge');
    if (badge) badge.innerText = 'Menampilkan ' + visibleCount + ' Guru';

    const noResults = document.getElementById('tatt-no-results-row');
    if (noResults) {
        noResults.classList.toggle('hidden', visibleCount > 0);
    }
}

function clearTattSearch() {
    document.getElementById('tatt-search-input').value = '';
    filterTeacherAtt();
    document.getElementById('tatt-search-input').focus();
}

function resetTattFilters() {
    document.getElementById('tatt-search-input').value = '';
    document.getElementById('filter-tatt-status').value = 'ALL';
    filterTeacherAtt();
}
</script>

        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
